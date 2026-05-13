<?php

namespace App\Console\Commands;

use App\User;
use App\vendors;
use App\subjects;
use App\catalogue;
use Carbon\Carbon;
use App\BookCategory;
use App\Events\MPesaPaymentUpdated;
use App\Services\MediaService;
use Illuminate\Console\Command;
use App\Imports\CatalogueImport;
use App\inventory_requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class Testing extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'testing {param?}';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'tests code';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Execute the console command.
   *
   * @return int
   */
  public function handle()
  {
    Artisan::call('log:clear');
    info(inventory_requests::latest()->first());

    // $user = User::where('email', 'admin@tierdata.co.ke')->first();
  }
}
