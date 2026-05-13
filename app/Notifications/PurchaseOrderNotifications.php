<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PurchaseOrderNotifications extends Notification
{
    use Queueable;

    public $purchaseOrderId;
    public $from;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($purchaseOrderId, $from)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        $this->from = $from;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }


    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            "po_id" => $this->purchaseOrderId,
            "from" => $this->from
        ];
    }
}
