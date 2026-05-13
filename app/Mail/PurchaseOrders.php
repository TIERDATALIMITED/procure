<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PurchaseOrders extends Mailable
{
    use Queueable, SerializesModels;

    public $file_name;
    public $file_path;
    public $purchase_order_arr;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($purchase_order_arr,$file_path,$file_name)
    {
        $this->file_name = $file_name;
        $this->file_path = $file_path;
        $this->purchase_order_arr = $purchase_order_arr;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('purchase_orders_email')->attach($this->file_path, [
            'as' =>  $this->file_name,
            'mime' => 'application/pdf',
        ]);
    }
}
