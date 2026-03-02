<?php
	namespace App\Http\Controllers\Admin;

	use App\Http\Controllers\Controller;
	use App\Http\Requests\ShiftRequest;
	use App\Models\Shift;
	use Illuminate\Database\Eloquent\ModelNotFoundException;
	use Illuminate\Database\QueryException;
	use Illuminate\Http\Request;

	class ShiftController extends Controller
	{
		public function index()
		{
			$allShift = Shift::get();
			return view('admin.schedule.shift')->with('allShift', $allShift);
		}

		public function addShift(ShiftRequest $request)
		{
			Shift::create($request->validated());
			return redirect()->back()->with('success', 'New shift added successfully');
		}

		public function editShift(ShiftRequest $request)
		{
			$shiftId = $request->input('id');
			$shift = Shift::findOrFail($shiftId);

			$shift->update($request->validated());
			return redirect()->back()->with('success', 'Shift edited successfully');
		}

		public function deleteShift(Request $request)
		{
			$shiftId = $request->shiftId;
			try
			{
				$shift = Shift::findOrFail($shiftId);
			 $shift->delete();

			 return redirect()->back()->with('success', 'Shift deleted successfully');
			}
			catch (ModelNotFoundException $e)
			{
				return redirect()->back()->with('error', 'Shift not found');
			}
			catch(QueryException $e)
			{
				return redirect()->back()->with('error', 'Database error occurred: ' . $e->getMessage());
			}
			catch(\Exception $e)
			{
				return redirect()->back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
			}
		}
	}