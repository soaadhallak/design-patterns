<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Factories\NotificationFactory;
use App\Http\Requests\SendNotificationRequest;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __construct(private NotificationFactory $factory) {}

    public function send(SendNotificationRequest $request) : JsonResponse
    {
        $notificationType = $request->input('type');
        $data = $request->validated();
        $sender = $this->factory->create($notificationType);

        $sender->send($data['message'], $data['to']);

        return response()->json([
            'message' => "Send notification successfully"
        ]);
    }
}
