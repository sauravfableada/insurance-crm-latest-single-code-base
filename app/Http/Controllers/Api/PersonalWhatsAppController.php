<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PersonalWhatsAppSetting;
use App\Services\WhatsappSessionService;
use Illuminate\Http\Request;

class PersonalWhatsAppController extends Controller
{
    public function __construct(
        protected WhatsappSessionService $sessionService
    ) {}

    protected function resolveSessionId(): string
    {
        $userId = auth()->id() ?? 'default';
        return 'insurance_crm_' . $userId;
    }

    public function status()
    {
        $sessionId = $this->resolveSessionId();
        $remote = $this->sessionService->getStatus($sessionId);

        $setting = PersonalWhatsAppSetting::firstOrCreate(
            ['session_id' => $sessionId],
            ['user_id' => auth()->id(), 'status' => 'disconnected', 'is_active' => true]
        );

        if (!empty($remote['status']) && $remote['status'] !== $setting->status) {
            $setting->status = $remote['status'];
            if ($remote['status'] === 'connected') {
                $setting->connected_at = now();
                if (!empty($remote['phone'])) {
                    $setting->phone_number = $remote['phone'];
                }
            }
            $setting->save();
        }

        return response()->json([
            'status' => true,
            'data' => array_merge($remote, ['setting' => $setting]),
        ]);
    }

    public function start()
    {
        $sessionId = $this->resolveSessionId();
        PersonalWhatsAppSetting::firstOrCreate(
            ['session_id' => $sessionId],
            ['user_id' => auth()->id(), 'status' => 'connecting', 'is_active' => true]
        );

        $res = $this->sessionService->startSession($sessionId);
        return response()->json(['status' => true, 'data' => $res]);
    }

    public function logout()
    {
        $sessionId = $this->resolveSessionId();
        $res = $this->sessionService->logout($sessionId);

        PersonalWhatsAppSetting::where('session_id', $sessionId)->update([
            'status' => 'disconnected',
            'phone_number' => null,
        ]);

        return response()->json(['status' => true, 'data' => $res]);
    }
}
