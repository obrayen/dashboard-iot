<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\MQTTService;

class LCDController extends Controller
{
    public function send(Request $request)
    {
        try {
            $request->validate([
                'message' => 'required|string|max:32'
            ]);

            $mqtt = MQTTService::connect('laravel-lcd-' . uniqid());
            Log::info('LCD: MQTT connected', ['clientId' => 'laravel-lcd']);

            $mqtt->publish(
                'iot/lcd/message',
                $request->message,
                0,
                false
            );
            usleep(100000); // 100ms delay to ensure message is sent
            Log::info('LCD: Message published', ['message' => $request->message]);

            $mqtt->disconnect();
            Log::info('LCD: Disconnected');

            return response()->json([
                'success' => true,
                'message' => 'Message sent to LCD'
            ]);
        } catch (\Exception $e) {
            Log::error('LCD Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
