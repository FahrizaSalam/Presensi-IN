<?php

return [
    'host' => env('MQTT_HOST', 'broker.hivemq.com'),
    'port' => (int) env('MQTT_PORT', 1883),
    'tls' => filter_var(env('MQTT_TLS', false), FILTER_VALIDATE_BOOLEAN),
    'client_id' => env('MQTT_CLIENT_ID', 'laravel_tekkom_' . uniqid()),
    'username' => env('MQTT_USERNAME', null),
    'password' => env('MQTT_PASSWORD', null),
    'topics' => [
        'status' => env('MQTT_TOPIC_STATUS', 'prodi/tekkom/session/status'),
        'tap' => env('MQTT_TOPIC_TAP', 'prodi/tekkom/rfid/tap'),
        'feedback' => env('MQTT_TOPIC_FEEDBACK', 'prodi/tekkom/rfid/feedback'),
    ],
];
