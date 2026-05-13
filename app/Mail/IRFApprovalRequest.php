<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class IRFApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $irf;
    public $user;
    public $raised_by;
    public $department;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($irf,$user,$raised_by,$department)
    {
        $this->irf = $irf;
        $this->user = $user;
        $this->raised_by = $raised_by;
        $this->department = $department;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.irf_approval_request')->subject("External Requisition Approval");
    }
}
