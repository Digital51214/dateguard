<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ExpiryReminder extends Notification
{
    use Queueable;

    public $item; 
    public function __construct($item)
    {
        $this->item = $item;
    }

 
    public function via($notifiable)
    {
        return ['database']; 
    }


    public function toDatabase($notifiable)
    {
        return [
            'item_id' => $this->item->id,
            'item_name' => $this->item->item_name,
            'message' => $this->item->item_name . "is near to expiry",
            'expiry_date' => $this->item->expiry_date,
        ];
    }
}