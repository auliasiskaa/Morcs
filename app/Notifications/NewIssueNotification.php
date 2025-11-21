<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewIssueNotification extends Notification
{
    use Queueable;

    protected $data; //mengmabil tabel data

    public function __construct($data) //notif fitur
    {
        $this->data = $data;
    }

    public function via($notifiable) //
    {
        return ['database']; 
    }

    public function toArray($notifiable)
    {
        return [
            'message' => $this->data['message'], // Sesuaikan dengan data yang Anda kirim
        ];
    }
}
