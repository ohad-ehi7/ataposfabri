<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
	/**
	 * Define the application's command schedule.
	 */
	// protected function schedule(Schedule $schedule): void
	// {
	// 	$schedule->command('app:check-stock')->everyFiveSeconds()->withoutOverlapping();
	// }

	protected function schedule(Schedule $schedule)
	{
		// Put your scheduled task here
		$schedule->call(function () {
			\App\Models\Station::where('last_seen_at', '<', now()->subMinutes(2))
				->update(['is_online' => false]);
		})->everyMinute();
	}
	/**
	 * Register the commands for the application.
	 */
	protected function commands(): void
	{
		$this->load(__DIR__ . '/Commands');

		require base_path('routes/console.php');
	}
}
