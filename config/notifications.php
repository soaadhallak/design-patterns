<?php

return [
    'types' => [
        'email' => \App\Notifications\Senders\EmailSender::class,
        'sms'   => \App\Notifications\Senders\SmsSender::class,
        'push'  => \App\Notifications\Senders\PushSender::class,
    ],
];