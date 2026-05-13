<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use App\Mail\POGenerationRequest;

class POGenerationRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $irf;
    public $procurement_user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($irf,$procurement_user)
    {
        $this->irf = $irf;
        $this->procurement_user = $procurement_user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->procurement_user->email)->send(new POGenerationRequest($this->irf, $this->procurement_user));
    }
}
