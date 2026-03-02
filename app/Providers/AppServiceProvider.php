<?php

namespace App\Providers;

use App\Models\Notifications;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 */
	public function register(): void
	{
		//
	}

	/**
	 * Bootstrap any application services.
	 */
	public function boot(): void
	{
		Schema::defaultStringLength(200);
		Paginator::useBootstrapFive();
		if (Schema::hasTable('notifications')) {
			view()->share('GlobalNotifications', \App\Models\Notifications::limit(15)->get());
		}
	}
}
