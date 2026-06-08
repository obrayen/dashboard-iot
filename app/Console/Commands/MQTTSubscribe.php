<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Services\MQTTService;
use App\Models\Sensor;
use App\Models\Device;

class MQTTSubscribe extends Command
{
    protected $signature = 'mqtt:subscribe';

    protected $description = 'Subscribe MQTT Topics';

    public function handle()
    {
        try {
            $mqtt = MQTTService::connect('laravel-subscriber');
            Log::info('MQTT Subscriber: Connected to MQTT broker');
            $this->info('MQTT Listening...');
        } catch (\Exception $e) {
            Log::error('MQTT Subscriber Connection Error: ' . $e->getMessage());
            $this->error('Failed to connect to MQTT: ' . $e->getMessage());
            return;
        }

        $mqtt->subscribe('iot/sensor/suhu', function ($topic, $message) {
            $this->info("TOPIC: $topic");
            $this->info("MESSAGE: $message");

            Sensor::create([
                'nama_sensor' => 'Suhu',
                'data' => $message,
                'status' => 1,
                'type' => 'suhu',
                'value' => $message,
            ]);
        }, 0);

        $mqtt->subscribe('iot/sensor/kelembapan', function ($topic, $message) {
            $this->info("TOPIC: $topic");
            $this->info("MESSAGE: $message");

            Sensor::create([
                'nama_sensor' => 'Kelembapan',
                'data' => $message,
                'status' => 1,
                'type' => 'kelembapan',
                'value' => $message,
            ]);
        }, 0);

        $mqtt->subscribe('iot/device/status', function ($topic, $message) {
            $this->info("TOPIC: $topic");
            $this->info("MESSAGE: $message");

            $data = json_decode($message, true);

            $device = Device::where('serial_number', $data['device_id'])->first();

            if (!$device) {
                $device = new Device();
                $device->serial_number = $data['device_id'];
            }

            $device->status = $data['status'];
            $device->topic = $topic;
            $device->updated_at = now();
            $device->save();

            Device::updateOrCreate(
                [
                    'serial_number' => $data['device_id']
                ],
                [
                    'status' => $data['status'],
                    'topic' => $topic,
                    'updated_at' => now(),
                ]
            );
        }, 0);

        // Debug subscriptions for LCD and Servo (optional logging)
        $mqtt->subscribe('iot/lcd/message', function ($topic, $message) {
            Log::info('LCD message forwarded', ['topic' => $topic, 'message' => $message]);
            $this->info("LCD MESSAGE: $message");
        }, 0);

        $mqtt->subscribe('iot/servo/control', function ($topic, $message) {
            Log::info('Servo message forwarded', ['topic' => $topic, 'angle' => $message]);
            $this->info("SERVO ANGLE: $message");
        }, 0);

        try {
            $mqtt->loop(true);
        } catch (\Exception $e) {
            Log::error('MQTT Loop Error: ' . $e->getMessage());
            $this->error('MQTT loop error: ' . $e->getMessage());
        }
    }
}
