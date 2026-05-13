<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use App\Mail\IRFApprovalRequest;

class IRFApprovalRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $irf;
    public $user;
    public $raised_by;
    public $department;

    /**
     * Create a new job instance.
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
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->user->email)->send(new IRFApprovalRequest($this->irf, $this->user, $this->raised_by, $this->department));
    }
}
