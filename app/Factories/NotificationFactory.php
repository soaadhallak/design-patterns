<?php
namespace App\Factories;
use App\Notifications\Contracts\NotificationSender;

class NotificationFactory
{
    public function create(string $type): NotificationSender
    {
        $map = config('notifications.types');

        if(!isset($map[$type])) {
            throw new \InvalidArgumentException("Invalid notification type");
        }

        return app($map[$type]);
    }
}