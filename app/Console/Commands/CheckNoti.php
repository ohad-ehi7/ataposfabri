<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Admin\NotificationsController;

class CheckNoti extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'app:check-noti';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Check if any products are below their alert threshold and create notifications.';

	/**
	 * Execute the console command.
	 */
	public function handle()
	{
		while (true) {
			$controller = new NotificationsController();
			$controller->checkNotifications(); 
			Log::info('check completed.');


			sleep(5);
		}
	}
}
