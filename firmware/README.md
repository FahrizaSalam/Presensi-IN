# Panduan Hardware & Firmware ESP32 + MFRC522 RFID (Presensi IoT)

Firmware ini digunakan pada mikrokontroler **ESP32** yang terhubung dengan modul pemindai kartu **MFRC522 RFID**, LED indikator, dan Buzzer untuk presensi perkuliahan berbasis protokol **MQTT (HiveMQ)**.

---

## 1. Skema Pengkabelan (Wiring Pinout)

| Pin Modul RC522 | Pin ESP32 | Keterangan |
| :--- | :--- | :--- |
| **3.3V / VCC** | **3V3** | **PERHATIAN: Jangan hubungkan ke 5V** (RC522 bekerja pada level tegangan 3.3V) |
| **RST** | **GPIO 22** | Reset pin |
| **GND** | **GND** | Ground |
| **MISO** | **GPIO 19** | SPI Master In Slave Out |
| **MOSI** | **GPIO 23** | SPI Master Out Slave In |
| **SCK** | **GPIO 18** | SPI Clock |
| **SDA / SS** | **GPIO 5** | SPI Chip Select |

### Indikator Tambahan:
- **LED Hijau (Sesi Aktif / Sukses)**: Anoda ke **GPIO 2** (via resistor 220 ohm), Katoda ke GND.
- **LED Merah (Sesi Tutup / Ditolak)**: Anoda ke **GPIO 4** (via resistor 220 ohm), Katoda ke GND.
- **Buzzer Aktif (+)**: Positif ke **GPIO 15**, Negatif ke GND.

---

## 2. Dependensi Library Arduino IDE

Pastikan library berikut telah terpasang melalui **Library Manager** di Arduino IDE:
1. `MFRC522` by GithubCommunity
2. `PubSubClient` by Nick O'Leary
3. `ArduinoJson` by Benoit Blanchon (versi 6 atau 7)

---

## 3. Cara Mengunggah (Upload) Program

1. Buka file `firmware/esp32_rfid_mqtt.ino` di Arduino IDE.
2. Pilih Board: **ESP32 Dev Module** (atau sesuai tipe board ESP32 Anda).
3. Sesuaikan konstanta jaringan:
   ```cpp
   const char* ssid = "NAMA_WIFI_ANDA";
   const char* password = "PASSWORD_WIFI";
   ```
4. Pastikan parameter broker MQTT mengarah ke:
   ```cpp
   const char* mqtt_broker = "broker.hivemq.com";
   const int mqtt_port = 1883;
   ```
5. Tekan tombol **Upload**.
6. Buka **Serial Monitor** pada baudrate `115200`.

---

## 4. Alur Kerja Hardware

1. **Saat Standby (Sesi Belum Dibuka di Web)**:
   - LED Merah menyala.
   - Jika ada kartu di-tap, buzzer berbunyi 3 kali dan ditolak oleh sistem.
2. **Saat Admin Mengklik "Nyalakan Sesi" di Web Laravel**:
   - ESP32 menerima notifikasi MQTT `status: OPEN`.
   - LED Hijau menyala, buzzer berbunyi 1 kali tanda siap memindai.
3. **Saat Mahasiswa Melakukan Tap Kartu**:
   - ESP32 membaca UID dan mengirimkannya ke topic `prodi/tekkom/rfid/tap`.
   - Worker Laravel memverifikasi data dan mengirim balik feedback ke topic `prodi/tekkom/rfid/feedback`.
   - Jika berhasil: Buzzer berbunyi 1 kali dan nama mahasiswa tampil di Serial Monitor / LCD.
