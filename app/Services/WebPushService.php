<?php

namespace App\Services;

use App\Models\User;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class WebPushService
{
    public static function sendToUser(User $user, array $data): int
    {
        $auth = [
            'VAPID' => [
                'subject' => config('services.webpush.vapid.subject'),
                'publicKey' => config('services.webpush.vapid.public_key'),
                'privateKey' => config('services.webpush.vapid.private_key'),
            ],
        ];

        $webPush = new WebPush($auth);

        $sentCount = 0;

        foreach ($user->pushSubscriptions as $row) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $row->endpoint,
                    'publicKey' => $row->public_key,
                    'authToken' => $row->auth_token,
                    'contentEncoding' => $row->content_encoding,
                ]);

                $report = $webPush->sendOneNotification(
                    $subscription,
                    json_encode($data)
                );

                if ($report->isSuccess()) {
                    $sentCount++;
                } elseif ($report->isSubscriptionExpired()) {
                    $row->delete();
                }

            } catch (\Throwable $e) {
                \Log::error('Web Push error: ' . $e->getMessage());
            }
        }

        return $sentCount;
    }
}