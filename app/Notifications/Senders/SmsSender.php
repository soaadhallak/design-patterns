<?php
namespace App\Notifications\Senders;
use App\Notifications\Contracts\NotificationSender;

class SmsSender implements NotificationSender
{
    public function send(string $message, string $to): void 
    {
        logger("Sending sms to {$to}: {$message}");
    }
}