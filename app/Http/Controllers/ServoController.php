<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\MQTTService;

class ServoController extends Controller
{
    public function send(Request $request)
    {
        try {
            $request->validate([
                // support BOTH formats:
                // 1) {"angle": 0-180}
                // 2) {"state": "on"|"off"}
                'angle' => 'nullable|integer|min:0|max:180',
                'state' => 'nullable|in:on,off',
            ]);

            $angle = $request->filled('angle')
                ? (int) $request->angle
                : ($request->state === 'off' ? 0 : 90);

            $mqtt = MQTTService::connect('laravel-servo-' . uniqid());
            Log::info('Servo: MQTT connected', ['clientId' => 'laravel-servo']);

            $mqtt->publish(
                'iot/   servo/control',
                (string) $angle,
                0,
                false
            );
            usleep(100000); // 100ms delay to ensure message is sent
            Log::info('Servo: Angle published', ['angle' => $angle]);

            $mqtt->disconnect();
            Log::info('Servo: Disconnected');

            return response()->json([
                'success' => true,
                'message' => 'Servo angle sent',
                'angle' => $angle,
            ]);
        } catch (\Exception $e) {
            Log::error('Servo Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}