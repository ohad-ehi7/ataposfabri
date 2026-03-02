<?php

namespace App\Http\Controllers\Admin;

use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StationRequest;
use App\Models\Setting;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\ResponseSequence;
use PDO;

class StationController extends Controller
{

	public function index()
	{
		// Vérifier si les settings existent
		$settings = Setting::first();

		if (!$settings) {
			// Rediriger vers une page (par exemple dashboard ou settings.create)
			return redirect()->route('admin.settings.setting') // à adapter selon ta route
				->with('error', 'Please configure the information in the Settings module before accessing the stations.');
		}

		$station_number = $settings->station_number;

		$allStations = Station::leftJoin('sessions', 'stations.ip_address', '=', 'sessions.ip_address')
			->leftJoin('users', 'sessions.user_id', '=', 'users.id')
			->leftJoin('employees', 'users.id', '=', 'employees.user_id')
			->select(
				'stations.*',
				'sessions.user_id',
				'sessions.last_activity',
				'employees.fname',
				'employees.lname'
			)
			->get();

		return view('admin.station.index', compact('allStations', 'station_number'));
	}



	public function addStation(Request $request)
	{

		$stationCount = Station::count();
		$station_number = Setting::first()->station_number;

		if ($stationCount >= $station_number) {
			return response()->json(['status' => 'info', 'message' => 'Unable to create a New Station Contact Atalou Microsystem for more info']);
		}
		try {
			$validatedData = $request->validate([
				'station_number' => 'required|unique:stations',
				'ip_address' => 'required|ip|unique:stations',
			]);

			// Create the station using the validated data
			Station::create($validatedData);

			return response()->json(['status' => 'success', 'message' => 'New station added successfully']);
		} catch (\Exception $e) {
			return response()->json(['status' => 'error', 'message' => 'Error occured while adding the new station, ERR: ' . $e->getMessage()]);
		}
	}

	public function heartbeat(Request $request)
	{
		$ipAddress = $request->ip();

		$station = Station::where('ip_address', $ipAddress)->first();

		if ($station) {
			$station->update([
				'last_seen_at' => now(),
				'is_online' => true,
			]);

			return response()->json([
				'status' => 'success',
				'station_number' => $station->station_number,
			]);
		}

		return response()->json([
			'status' => 'error',
			'message' => 'Station not registered',
		], 404);
	}

	public function forceLogout($ip)
	{
		DB::table('sessions')->where('ip_address', $ip)->delete();

		Station::where('ip_address', $ip)->update(['is_online' => false]);

		return response()->json(['status' => 'success', 'message' => 'Station logged out']);
	}

	public function editStation(StationRequest $request)
	{
		$id = $request->input('id');
		try {
			$station = Station::findOrFail($id);
			$station->update($request->validated());

			return response()->json([
				'status' => 'success',
				'message' => 'Station Edited Succesfully '
			], 200);
		} catch (\Exception $e) {
			return response()->json([
				'status' => 'error',
				'message' => 'Error while editing station: ' . $e->getMessage()
			], 500);
		} catch (QueryException $e) {
			return response()->json([
				'status' => 'error',
				'message' => 'Error while editing station: ' . $e->getMessage()
			], 500);
		} catch (ModelNotFoundException $e) {
			return response()->json([
				'status' => 'error',
				'message' => 'Error while editing station: ' . $e->getMessage()
			], 500);
		}
	}

	public function stationSelect(Request $request)
	{

		$setting = Setting::first();
		if (!$setting) {
			return response()->json(['status' => 'error', 'message' => 'Company Settings are missing please Add Settings before Modifying the quantity of allowed Stations'], 400);
		}

		// server-side validation
		$validated = $request->validate([
			'station' => 'required|integer|min:5',
		]);

		$stationAmount = (int) $validated['station'];

		try {
			// If you only have one settings row, update it; otherwise create a new one.
			$setting = Setting::first();
			if ($setting) {
				$setting->station_number = $stationAmount;
				$setting->save();
			} else {
				// Make sure Setting::$fillable includes 'station_number'
				$setting = Setting::create(['station_number' => $stationAmount]);
			}

			return response()->json([
				'status' => 'success',
				'message' => 'The number of stations has been updated successfully',
				'value' => $setting->station_number
			], 200);
		} catch (QueryException $e) {
			return response()->json([
				'status' => 'error',
				'message' => 'Database error while updating station: ' . $e->getMessage()
			], 500);
		} catch (\Exception $e) {
			return response()->json([
				'status' => 'error',
				'message' => 'Unexpected error while updating station: ' . $e->getMessage()
			], 500);
		}
	}
}
