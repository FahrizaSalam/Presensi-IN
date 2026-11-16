<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Student;
use App\Services\MqttService;
use Illuminate\Console\Command;
use PhpMqtt\Client\ConnectionSettings;
use Throwable;

class MqttListenPresensi extends Command
{
    protected $signature = 'mqtt:listen-presensi {--topic= : Override tap topic}';
    protected $description = 'Listen to MQTT HiveMQ topic for RFID tap events and record attendance';

    public function handle(MqttService $mqttService): int
    {
        $tapTopic = $this->option('topic') ?: config('mqtt.topics.tap', 'prodi/tekkom/rfid/tap');
        $this->info("=================================================");
        $this->info("   PRESENSI IoT WORKER - PRODI TEKNIK KOMPUTER   ");
        $this->info("=================================================");
        $this->line("Broker   : " . config('mqtt.host'));
        $this->line("Port     : " . config('mqtt.port'));
        $this->line("Subscribing to topic: <fg=yellow>{$tapTopic}</>");
        $this->comment("Menunggu tap kartu RFID dari perangkat IoT (ESP32 / Simulator)...");

        try {
            $client = $mqttService->createClient('laravel_worker_' . uniqid());

            $settings = (new ConnectionSettings)
                ->setKeepAliveInterval(60);

            if ($username = config('mqtt.username')) {
                $settings->setUsername($username)
                    ->setPassword(config('mqtt.password') ?? '');
            }

            if (config('mqtt.tls', false)) {
                $settings->setUseTls(true);
            }

            $client->connect($settings, true);

            $client->subscribe($tapTopic, function (string $topic, string $message) use ($mqttService) {
                $this->processTapMessage($message, $mqttService);
            }, 0);

            // Loop and wait for incoming messages
            $client->loop(true);

            $client->disconnect();
            return Command::SUCCESS;
        } catch (Throwable $e) {
            $this->error("MQTT Worker Error: " . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Process incoming RFID tap payload
     */
    protected function processTapMessage(string $rawMessage, MqttService $mqttService): void
    {
        $this->line("\n[ " . now()->format('H:i:s') . " ] Payload Masuk: " . $rawMessage);

        $data = json_decode($rawMessage, true);
        if (!is_array($data) || empty($data['rfid_uid'])) {
            $this->warn("[-] Format JSON tidak valid atau field 'rfid_uid' kosong.");
            $mqttService->publishFeedback('ERROR', 'Format data tidak valid.');
            return;
        }

        $rfidUid = strtoupper(trim($data['rfid_uid']));
        $this->line("-> Memproses UID: <fg=cyan>{$rfidUid}</>");

        // 1. Cek apakah ada Mata Kuliah yang sesinya sedang AKTIF (OPEN)
        $activeCourse = Course::where('is_session_active', true)->first();
        if (!$activeCourse) {
            $this->warn("[-] DITOLAK: Tidak ada mata kuliah dengan sesi aktif!");
            $mqttService->publishFeedback('ERROR', 'Presensi belum dibuka / Tidak ada sesi aktif.');
            return;
        }

        // Ambil record sesi aktif untuk mata kuliah tersebut
        $activeSession = AttendanceSession::where('course_id', $activeCourse->id)
            ->where('status', 'OPEN')
            ->latest('opened_at')
            ->first();

        if (!$activeSession) {
            $this->warn("[-] DITOLAK: Sesi aktif untuk mata kuliah {$activeCourse->name} tidak ditemukan.");
            $mqttService->publishFeedback('ERROR', 'Sesi perkuliahan tidak aktif.');
            return;
        }

        // 2. Cari data Mahasiswa Teknik Komputer berdasarkan RFID UID
        $student = Student::where('rfid_uid', $rfidUid)->first();
        if (!$student) {
            $this->error("[-] DITOLAK: Kartu RFID ({$rfidUid}) belum terdaftar pada sistem.");
            $mqttService->publishFeedback('ERROR', "Kartu RFID ({$rfidUid}) belum terdaftar!", null, $activeCourse);
            return;
        }

        // 3. Cek apakah mahasiswa sudah tap pada sesi ini (mencegah double tap)
        $alreadyTapped = Attendance::where('attendance_session_id', $activeSession->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($alreadyTapped) {
            $this->comment("[!] PERINGATAN: Mahasiswa {$student->name} ({$student->nim}) sudah presensi sebelumnya.");
            $mqttService->publishFeedback('WARNING', "Anda sudah melakukan presensi!", $student, $activeCourse);
            return;
        }

        // 4. Catat kehadiran ke MySQL
        $attendance = Attendance::create([
            'attendance_session_id' => $activeSession->id,
            'course_id' => $activeCourse->id,
            'student_id' => $student->id,
            'rfid_uid' => $rfidUid,
            'tapped_at' => now(),
            'status' => 'HADIR',
        ]);

        $this->info("[+] SUKSES: Presensi dicatat untuk {$student->name} ({$student->nim}) pada mata kuliah {$activeCourse->name}!");

        // 5. Kirim feedback sukses ke HiveMQ untuk respon hardware ESP32
        $mqttService->publishFeedback('SUCCESS', "Presensi Berhasil: {$student->name}", $student, $activeCourse);
    }
}
