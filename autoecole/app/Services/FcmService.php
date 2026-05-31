<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FcmService
{
    protected $messaging;

    public function __construct()
    {
        $factory = (new Factory)->withServiceAccount(storage_path('app/firebase-service-account.json'));
        $this->messaging = $factory->createMessaging();
    }

    public function sendToUser($token, $title, $body, $data = [])
    {
        if (!$token)
            return;

        $message = CloudMessage::withTarget('token', $token)
            ->withNotification(Notification::create($title, $body))
            ->withData($data);

        try {
            $this->messaging->send($message);
        } catch (\Exception $e) {
            \Log::error('FCM Send Error: ' . $e->getMessage());
        }
    }
}
