<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusRevisiNotification extends Notification
{
    use Queueable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => $this->data['message'],
            'masalah_id' => $this->data['masalah_id'],
            'user_name' => $this->data['user_name'],
            'tracker' => $this->data['tracker'],
        ];
    }
}
