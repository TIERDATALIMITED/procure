<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class POApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $po;
    public $user;
    public $raised_by;
    public $department;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($po,$user,$raised_by,$department)
    {
        $this->po = $po;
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
        return $this->markdown('emails.po_approval_request')->subject("Purchase Order Approval");
    }
}
