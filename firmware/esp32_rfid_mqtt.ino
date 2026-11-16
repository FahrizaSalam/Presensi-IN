/*
 * Firmware ESP32 + RC522 RFID Reader
 * Protokol: MQTT via HiveMQ
 * Program Studi: Teknik Komputer
 *
 * Library Arduino yang diperlukan:
 * 1. MFRC522 by GithubCommunity
 * 2. PubSubClient by Nick O'Leary
 * 3. ArduinoJson by Benoit Blanchon (v6 atau v7)
 */

#include <WiFi.h>
#include <PubSubClient.h>
#include <SPI.h>
#include <MFRC522.h>
#include <ArduinoJson.h>

// ================= KONFIGURASI WIFI & MQTT =================
const char* ssid = "NAMA_WIFI_ANDA";
const char* password = "PASSWORD_WIFI";

// Broker HiveMQ
const char* mqtt_broker = "broker.hivemq.com";
const int mqtt_port = 1883;
const char* mqtt_user = "";     // Kosongkan jika pakai HiveMQ Public
const char* mqtt_pass = "";

// Topik MQTT
const char* topic_session_status = "prodi/tekkom/session/status";
const char* topic_rfid_tap       = "prodi/tekkom/rfid/tap";
const char* topic_rfid_feedback  = "prodi/tekkom/rfid/feedback";

// ================= PINOUT HARDWARE ESP32 =================
#define SS_PIN    5   // SDA / SS pada RC522
#define RST_PIN   22  // RST pada RC522
#define LED_GREEN 2   // LED Indikator Sesi Terbuka / Sukses (atau Built-in LED)
#define LED_RED   4   // LED Indikator Sesi Tertutup / Ditolak
#define BUZZER    15  // Pin Buzzer Aktif

MFRC522 rfc(SS_PIN, RST_PIN);
WiFiClient espClient;
PubSubClient client(espClient);

bool isSessionOpen = false;
String currentCourseName = "Tidak Ada Sesi";
unsigned long lastTapTime = 0;
const unsigned long tapCooldown = 2000; // 2 detik jeda antar tap

// ================= BUZZER & LED HELPER =================
void beep(int count, int durationMs) {
  for (int i = 0; i < count; i++) {
    digitalWrite(BUZZER, HIGH);
    delay(durationMs);
    digitalWrite(BUZZER, LOW);
    if (i < count - 1) delay(100);
  }
}

void setupWifi() {
  delay(10);
  Serial.println();
  Serial.print("Menghubungkan ke WiFi: ");
  Serial.println(ssid);

  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi Terhubung!");
  Serial.print("IP Address: ");
  Serial.println(WiFi.localIP());
}

// Callback saat pesan MQTT diterima dari Laravel
void mqttCallback(char* topic, byte* payload, unsigned int length) {
  String message = "";
  for (unsigned int i = 0; i < length; i++) {
    message += (char)payload[i];
  }

  Serial.print("\n[MQTT Diterima] Topik: ");
  Serial.println(topic);
  Serial.print("Payload: ");
  Serial.println(message);

  JsonDocument doc;
  DeserializationError error = deserializeJson(doc, message);
  if (error) {
    Serial.print("deserializeJson() gagal: ");
    Serial.println(error.c_str());
    return;
  }

  // 1. Notifikasi Perubahan Status Sesi dari Laravel
  if (String(topic) == topic_session_status) {
    String status = doc["status"].as<String>();
    if (status == "OPEN") {
      isSessionOpen = true;
      currentCourseName = doc["course_name"].as<String>();
      digitalWrite(LED_GREEN, HIGH);
      digitalWrite(LED_RED, LOW);
      beep(1, 150); // Beep tanda sesi dimulai
      Serial.println("======================================");
      Serial.print("SESI DIBUKA: ");
      Serial.println(currentCourseName);
      Serial.println("Silakan tap kartu RFID...");
      Serial.println("======================================");
    } else {
      isSessionOpen = false;
      currentCourseName = "Tidak Ada Sesi";
      digitalWrite(LED_GREEN, LOW);
      digitalWrite(LED_RED, HIGH);
      beep(2, 200); // 2 kali beep tanda sesi ditutup
      Serial.println("======================================");
      Serial.println("SESI PRESENSI DITUTUP");
      Serial.println("======================================");
    }
  }

  // 2. Feedback Hasil Tap dari Laravel
  if (String(topic) == topic_rfid_feedback) {
    String status = doc["status"].as<String>();
    String msg = doc["message"].as<String>();

    if (status == "SUCCESS") {
      String studentName = doc["student"]["name"].as<String>();
      Serial.println("[BERHASIL] " + msg + " (" + studentName + ")");
      digitalWrite(LED_GREEN, HIGH);
      beep(1, 200); // 1 beep panjang = Sukses
    } else if (status == "WARNING") {
      Serial.println("[PERINGATAN] " + msg);
      beep(2, 100); // 2 beep pendek = Warning
    } else {
      Serial.println("[DITOLAK] " + msg);
      digitalWrite(LED_RED, HIGH);
      beep(3, 80); // 3 beep cepat = Ditolak
    }
  }
}

void reconnectMqtt() {
  while (!client.connected()) {
    Serial.print("Menghubungkan ke MQTT HiveMQ...");
    String clientId = "ESP32_Presensi_Tekkom_" + String(random(0xffff), HEX);

    bool connected = false;
    if (strlen(mqtt_user) > 0) {
      connected = client.connect(clientId.c_str(), mqtt_user, mqtt_pass);
    } else {
      connected = client.connect(clientId.c_str());
    }

    if (connected) {
      Serial.println(" Terhubung!");
      client.subscribe(topic_session_status);
      client.subscribe(topic_rfid_feedback);
      Serial.println("Subscribed ke topic session status & feedback.");
    } else {
      Serial.print(" Gagal, rc=");
      Serial.print(client.state());
      Serial.println(" Coba lagi dalam 5 detik...");
      delay(5000);
    }
  }
}

void setup() {
  Serial.begin(115200);
  SPI.begin();
  rfc.PCD_Init();

  pinMode(LED_GREEN, OUTPUT);
  pinMode(LED_RED, OUTPUT);
  pinMode(BUZZER, OUTPUT);

  digitalWrite(LED_GREEN, LOW);
  digitalWrite(LED_RED, HIGH); // Standby merah tanda belum dibuka

  setupWifi();

  client.setServer(mqtt_broker, mqtt_port);
  client.setCallback(mqttCallback);

  Serial.println("Sistem Reader RFID Siap. Menunggu sinkronisasi sesi dari Dashboard Laravel...");
}

void loop() {
  if (!client.connected()) {
    reconnectMqtt();
  }
  client.loop();

  // Pembacaan Kartu RFID MFRC522
  if (!rfc.PICC_IsNewCardPresent()) {
    return;
  }
  if (!rfc.PICC_ReadCardSerial()) {
    return;
  }

  // Cooldown pencegahan spam tap
  if (millis() - lastTapTime < tapCooldown) {
    rfc.PICC_HaltA();
    return;
  }
  lastTapTime = millis();

  // Konversi UID kartu ke String Hexadecimal (uppercase)
  String uidString = "";
  for (byte i = 0; i < rfc.uid.size; i++) {
    if (rfc.uid.uidByte[i] < 0x10) {
      uidString += "0";
    }
    uidString += String(rfc.uid.uidByte[i], HEX);
  }
  uidString.toUpperCase();

  Serial.print("\n[KARTU DITAP] UID: ");
  Serial.println(uidString);

  // Jika sesi belum dibuka oleh admin, beri peringatan lokal langsung
  if (!isSessionOpen) {
    Serial.println("[-] DITOLAK: Admin belum membuka sesi presensi di dashboard!");
    beep(3, 100);
  }

  // Kirim payload tap ke HiveMQ MQTT broker
  JsonDocument doc;
  doc["rfid_uid"] = uidString;
  doc["device_id"] = "ESP32-TEKKOM-01";
  doc["timestamp"] = millis();

  char buffer[256];
  serializeJson(doc, buffer);

  bool published = client.publish(topic_rfid_tap, buffer);
  if (published) {
    Serial.println("[MQTT] UID berhasil dipublikasikan ke topic: " + String(topic_rfid_tap));
  } else {
    Serial.println("[MQTT] Gagal mempublikasikan UID.");
  }

  rfc.PICC_HaltA();
  rfc.PCD_StopCrypto1();
}
