<?php

namespace App\Services;

class NotificationService
{
    public function sendNotification(string $name, string $message): string
    {
        return "Notificação enviada para {$name}: {$message}";
    }
}