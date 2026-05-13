<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ExternalRequisitionRejected extends Mailable
{
    use Queueable, SerializesModels;
    public $comments;
    public $irf;
    public $user;
    public $rejected_by;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($comments, $irf, $user, $rejected_by)
    {
        $this->comments = $comments;
        $this->irf = $irf;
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

        return $this->markdown('emails.external_requisition_rejected')->subject("External Requisition rejected - ".$this->irf->irf_no);
    }
}
