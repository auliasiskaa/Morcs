<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusUpdatedNotification extends Notification
{
    use Queueable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['database']; // Anda bisa menambahkan saluran lain seperti 'mail', 'sms', dll.
    }

    public function toArray($notifiable)
    {
        return [
            'message' => $this->data['message'], // Sesuaikan dengan data yang Anda kirim
        ];
    }
}
