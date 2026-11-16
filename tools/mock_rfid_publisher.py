#!/usr/bin/env python3
"""
Mock RFID Hardware Simulator (ESP32 + RC522 Simulation)
Protokol: MQTT via HiveMQ
Prodi: Teknik Komputer
"""

import sys
import json
import time
import argparse
import paho.mqtt.client as mqtt

BROKER = "broker.hivemq.com"
PORT = 1883
TOPIC_TAP = "prodi/tekkom/rfid/tap"
TOPIC_STATUS = "prodi/tekkom/session/status"
TOPIC_FEEDBACK = "prodi/tekkom/rfid/feedback"

SAMPLE_STUDENTS = [
    {"nim": "2210511001", "name": "Ahmad Fauzi", "uid": "E28068A1"},
    {"nim": "2210511002", "name": "Siti Nurhaliza", "uid": "A345B6C7"},
    {"nim": "2210511003", "name": "Budi Santoso", "uid": "D4E5F601"},
    {"nim": "2210511004", "name": "Dewi Lestari", "uid": "90AB12CD"},
    {"nim": "2210511005", "name": "Rizky Pratama", "uid": "11223344"},
    {"nim": "9999999999", "name": "Kartu Asing / Belum Terdaftar", "uid": "998877AA"},
]

def on_connect(client, userdata, flags, rc):
    if rc == 0:
        print("[+] Terhubung ke Broker HiveMQ (broker.hivemq.com:1883)")
        client.subscribe(TOPIC_STATUS)
        client.subscribe(TOPIC_FEEDBACK)
    else:
        print(f"[-] Gagal terhubung ke MQTT broker, kode: {rc}")

def on_message(client, userdata, msg):
    try:
        payload = json.loads(msg.payload.decode('utf-8'))
        if msg.topic == TOPIC_STATUS:
            status = payload.get('status')
            course = payload.get('course_name', 'Mata Kuliah')
            print(f"\n[NOTIFIKASI SESI MQTT] Status: {status} | Mata Kuliah: {course}")
        elif msg.topic == TOPIC_FEEDBACK:
            status = payload.get('status')
            message = payload.get('message')
            student = payload.get('student', {}).get('name', '-')
            print(f"\n[FEEDBACK HARDWARE ESP32] [{status}] {message} (Mahasiswa: {student})")
    except Exception as e:
        print(f"[-] Error parse pesan MQTT: {e}")

def publish_tap(client, uid):
    payload = {
        "rfid_uid": uid,
        "device_id": "SIMULATOR-ESP32-TK",
        "timestamp": int(time.time())
    }
    msg = json.dumps(payload)
    client.publish(TOPIC_TAP, msg)
    print(f"\n>> [TAP RFID DILAKUKAN] Mengirim UID: {uid} ke topic: {TOPIC_TAP}")

def main():
    parser = argparse.ArgumentParser(description="Simulator Tap Kartu RFID Presensi IoT")
    parser.add_argument("--uid", type=str, help="RFID UID yang ingin di-tap (contoh: E28068A1)")
    args = parser.parse_args()

    client = mqtt.Client(client_id=f"rfid_simulator_{int(time.time())}")
    client.on_connect = on_connect
    client.on_message = on_message

    print("==================================================")
    print("      SIMULATOR HARDWARE RFID PRESENSI IoT        ")
    print("      Program Studi: Teknik Komputer              ")
    print("==================================================")
    client.connect(BROKER, PORT, 60)
    client.loop_start()

    time.sleep(1)

    if args.uid:
        publish_tap(client, args.uid)
        time.sleep(2)
        client.loop_stop()
        sys.exit(0)

    # Mode Interaktif
    print("\nPilih Mahasiswa / Kartu untuk disimulasikan tap:")
    for idx, s in enumerate(SAMPLE_STUDENTS, start=1):
        print(f"  [{idx}] {s['name']} (NIM: {s['nim']} | UID: {s['uid']})")
    print("  [0] Keluar")

    try:
        while True:
            choice = input("\nMasukkan nomor pilihan [0-6] atau ketik UID manual: ").strip()
            if choice == "0":
                break
            elif choice.isdigit() and 1 <= int(choice) <= len(SAMPLE_STUDENTS):
                selected = SAMPLE_STUDENTS[int(choice) - 1]
                publish_tap(client, selected["uid"])
            elif len(choice) >= 4:
                publish_tap(client, choice.upper())
            else:
                print("Pilihan tidak valid.")
            time.sleep(1.5)
    except KeyboardInterrupt:
        pass
    finally:
        client.loop_stop()
        print("\nSimulator dimatikan.")

if __name__ == "__main__":
    main()
