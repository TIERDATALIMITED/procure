<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PORejected extends Mailable
{
    use Queueable, SerializesModels;
    public $comments;
    public $po;
    public $user;
    public $rejected_by;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($comments, $po, $user, $rejected_by)
    {
        $this->comments = $comments;
        $this->po = $po;
        $this->user = $user;
        $this->rejected_by = $rejected_by;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        try{
            return $this->markdown('emails.po_rejected')->subject("Purchase Order rejected - ".$this->po->po_number);
        }
        catch (\Exception $e){

        }

    }
}
