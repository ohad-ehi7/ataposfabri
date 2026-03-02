<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Notifications;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Purchase;
use Carbon\Carbon;

class NotificationsController extends Controller
{
	public function index()
	{
		$GlobalNotifications = Notifications::where('status', 1)->paginate(15);

		return view('admin.notification.noti', compact('GlobalNotifications'));
	}

	public function fetchNotifications()
	{
		$notifications = Notifications::where('status', 1)->orderBy('created_at', 'desc')->get();

		return response()->json([
			'count' => $notifications->count(),
			'notifications' => $notifications
		]);
	}

	public function markAsRead(Request $request)
	{
		$notification = Notifications::find($request->notificationId);
		if ($notification) {
			$notification->status = 0;
			$notification->save();
			return response()->json(['success' => true, 'message' => 'Notification marked as read.']);
		}
		return response()->json(['success' => false, 'message' => 'Notification not found.'], 404);
	}


	public function checkNotifications()
	{
		$this->checkStock();
		$this->checkPurchases();

		Log::info("Notification checks completed.");
	}


	private function checkStock()
	{
		$products = Product::all();

		foreach ($products as $product) {
			if ($product->quantity <= $product->alert_threshold) {
				$this->createNotification($product->id, Product::class, "The stock of product '{$product->product_name}' is below or close to the alert threshold.", 3);
			}
		}

		Log::info("Stock check completed.");
	}

	private function checkPurchases()
	{
		$purchases = Purchase::all();
		$today = Carbon::today();

		foreach ($purchases as $purchase) {
			$dueDate = Carbon::parse($purchase->due_date);
			$isCloseOrPastDue = $dueDate <= $today->copy()->addDays(2);

			if ($isCloseOrPastDue) {
				$message = ($dueDate < $today)
					? "The due date of '{$purchase->product->name}' has passed."
					: "The due date of '{$purchase->product_id}' is approaching.";

				$this->createNotification($purchase->id, Purchase::class, $message, 2);
			}
		}

		Log::info("Purchases check completed.");
	}

	private function createNotification($id, $type, $message, $objectType)
	{
		$existingNotification = Notifications::where('notifiable_id', $id)
			->where('notifiable_type', $type)
			->where('status', 1)
			->exists();

		if (!$existingNotification) {
			Notifications::create([
				'notifiable_id' => $id,
				'notifiable_type' => $type,
				'message' => $message, // 1 = Product, 2 = Purchase, 3 = Stock
				'status' => 1,
			]);

			Log::info("Notification sent for {$type} ID: {$id}");
		}
	}



	public function fetch()
	{
		$notifications = Notifications::latest()->limit(15)
			->where('status', 1)
			->get();
		return response()->json([
			'count' => $notifications->count(),
			'notifications' => $notifications
		]);
	}

	public function read(Request $request)
	{
		$notiId = $request->notificationId;

		$notification = Notifications::where('id', $notiId)->first();

		if ($notification) {
			$notification->status = 0;
			$notification->save();

			return response()->json([
				'status' => 'success',
				'message' => 'Notification marked as read.'
			]);
		} else {
			return response()->json([
				'status' => 'error',
				'message' => 'Notification not found.'
			]);
		}
	}

	public function readall(Request $request)
	{
		$notificationIds = $request->input('notificationIds');

		if ($notificationIds && is_array($notificationIds)) {
			Notifications::whereIn('id', $notificationIds)->delete();

			return response()->json([
				'status' => 'success',
				'message' => 'All notifications deleted successfully.'
			]);
		} else {
			return response()->json([
				'status' => 'error',
				'message' => 'No notifications selected or invalid data.'
			]);
		}
	}
}
