<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\ExternalRequisitionApproved;
use Illuminate\Support\Facades\Mail;
use App\User;

class ExternalRequisitionApprovedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public $irf;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($irf)
    {
        $this->irf = $irf;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $raised_by_user = User::find($this->irf->from_user_id);

        Mail::to($raised_by_user->email)->send(new ExternalRequisitionApproved($this->irf, $raised_by_user));
    }
}
