<?php
namespace App\Notifications\Senders;
use App\Notifications\Contracts\NotificationSender;

class PushSender implements NotificationSender
{
    public function send(string $message, string $to): void 
    {
        logger("Sending push to {$to}: {$message}");
    }
}