<?php

namespace App\Services;

use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;
use Throwable;

class MqttService
{
    protected string $host;
    protected int $port;
    protected bool $tls;
    protected ?string $username;
    protected ?string $password;

    public function __construct()
    {
        $this->host = config('mqtt.host', 'broker.hivemq.com');
        $this->port = (int) config('mqtt.port', 1883);
        $this->tls = (bool) config('mqtt.tls', false);
        $this->username = config('mqtt.username');
        $this->password = config('mqtt.password');
    }

    /**
     * Create and return a configured MqttClient instance
     */
    public function createClient(?string $customClientId = null): MqttClient
    {
        $clientId = $customClientId ?: 'laravel_presensi_' . uniqid();
        return new MqttClient($this->host, $this->port, $clientId);
    }

    /**
     * Publish JSON payload to a given topic
     */
    public function publish(string $topic, array $payload, int $qos = 0): bool
    {
        try {
            $client = $this->createClient();

            $settings = (new ConnectionSettings)
                ->setKeepAliveInterval(60);

            if (!empty($this->username)) {
                $settings->setUsername($this->username)
                    ->setPassword($this->password ?? '');
            }

            if ($this->tls) {
                $settings->setUseTls(true);
            }

            $client->connect($settings, true);
            $client->publish($topic, json_encode($payload), $qos);
            $client->disconnect();

            Log::info("MQTT Published to [{$topic}]: " . json_encode($payload));
            return true;
        } catch (Throwable $e) {
            Log::error("MQTT Publish Error to [{$topic}]: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Publish course attendance session status (OPEN / CLOSED)
     */
    public function publishSessionStatus(string $status, ?Course $course = null, ?AttendanceSession $session = null): bool
    {
        $topic = config('mqtt.topics.status', 'prodi/tekkom/session/status');

        $payload = [
            'status' => strtoupper($status),
            'timestamp' => now()->toIso8601String(),
            'prodi' => 'Teknik Komputer',
        ];

        if ($course) {
            $payload['course_id'] = $course->id;
            $payload['course_code'] = $course->code;
            $payload['course_name'] = $course->name;
            $payload['lecturer'] = $course->lecturer;
        }

        if ($session) {
            $payload['session_id'] = $session->id;
            $payload['session_title'] = $session->title;
        }

        return $this->publish($topic, $payload);
    }

    /**
     * Publish feedback response for RFID Reader (ESP32)
     */
    public function publishFeedback(string $status, string $message, ?Student $student = null, ?Course $course = null): bool
    {
        $topic = config('mqtt.topics.feedback', 'prodi/tekkom/rfid/feedback');

        $payload = [
            'status' => strtoupper($status), // 'SUCCESS' or 'ERROR'
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ];

        if ($student) {
            $payload['student'] = [
                'id' => $student->id,
                'nim' => $student->nim,
                'name' => $student->name,
                'class' => $student->class_group,
            ];
        }

        if ($course) {
            $payload['course'] = [
                'id' => $course->id,
                'code' => $course->code,
                'name' => $course->name,
            ];
        }

        return $this->publish($topic, $payload);
    }
}
