<?php
namespace App\Notifications\Senders;
use App\Notifications\Contracts\NotificationSender;

class EmailSender implements NotificationSender
{
    public function send(string $message, string $to): void 
    {
        logger("Sending email to {$to}: {$message}");
    }
}