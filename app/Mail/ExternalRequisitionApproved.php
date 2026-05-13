<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ExternalRequisitionApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $irf;
    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($irf,$user)
    {
        $this->irf = $irf;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.external_requisition_approved')->subject("External Requisition Approved");
    }
}
