<?php

namespace App\Http\Controllers\Admin;

use App\Models\Department;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
	public function index()
	{
		$users = User::all();

		return view('admin.user.index', ['users' => $users]);
	}

	// ---------- DISPLAY THE VIEW TO ADDING A `New User`
	public function addUserView()
	{
		$allDepartements = Department::all();
		return view('admin.user.add', compact('allDepartements'));
	}

	public function addUser(UserRequest $request)
	{
		$validatedData = $request->validated();
		$password_hash = Hash::make($validatedData['password']);

		// Convertir status checkbox en 1 ou 0
		$validatedData['status'] = $request->has('status') ? 1 : 0;

		// Nouveau : récupérer department_id du formulaire
		$department_id = $request->input('department_id');

		try {
			DB::beginTransaction();

			// Création de l'utilisateur dans la table users
			$user = User::create([
				'email' => $validatedData['email'],
				'role_id' => $validatedData['role_id'],
				'status' => $validatedData['status'],
				'password' => $password_hash,
			]);

			// Création de l'employé dans la table employees avec gestion des champs optionnels
			$employeeData = [
				'user_id' => $user->id,
				'department_id' => $department_id,
				'fname' => $validatedData['fname'],
				'lname' => $validatedData['lname'],
				'birthday' => $validatedData['birthday'],
				'ssn_id' => $validatedData['ssn_id'],
				'phone' => $validatedData['phone'],
				'address' => $validatedData['address'],
				'city' => $request->input('city', null), // Champ optionnel
				'state' => $request->input('state', null), // Champ optionnel
				'zip_code' => $request->input('zip_code', null), // Champ optionnel
			];

			$employee = Employee::create($employeeData);

			DB::commit();

			return redirect()->back()->with('success', 'Nouvel utilisateur ajouté avec succès');
		} catch (\Exception $e) {
			DB::rollBack();
			return redirect()->back()->with('error', 'Erreur lors de l\'ajout de l\'utilisateur : ' . $e->getMessage());
		}
	}

	// ---------- DISPLAYING THE `SuperAdmins & Admins`
	public function allAdmin()
	{
		$allDepartements = Department::all();

		$query = User::with('employee.department', 'role')
			->where('is_delete', 0);

		if (Auth::user()->role_id == 1) {
			$query->whereIn('role_id', [1, 2]);
		} elseif (Auth::user()->role_id == 2) {
			$query->where('role_id', 2);
		}

		$allAdmins = $query->paginate(15);

		// Ajouter les utilisateurs supprimés
		$deletedUsers = User::with('employee.department', 'role')
			->where('is_delete', 1)
			->get();

		return view('admin.user.admins', compact('allAdmins', 'allDepartements', 'deletedUsers'));
	}



	// ---------- DISPLAYING THE `Simple users (Cashier)`
	public function allEmployee()
	{
		$allDepartements = Department::all();
		$allClerks = User::with([
			'employee.department',
			'role'
		])
			->where('id', '!=', Auth::user()->id)
			->where('role_id', 3)
			->where('is_delete', 0)
			->paginate(15);

		return view('admin.user.employee', compact('allClerks', 'allDepartements'));
	}

	// ---------- UPDATE `User` STATUS (1 for actived & 0 for inactived) -
	public function updateStatus(Request $request)
	{
		// Retrieve data from the request
		$userId = $request->user_id;
		$status = $request->status;

		try {
			$user = User::findOrFail($userId);
			$user->update(['status' => $status]);

			return redirect()->back()->with('success', 'User status updated successfully.');
		} catch (ModelNotFoundException $e) {
			return redirect()->back()->with('error', 'Employee not found');
		} catch (QueryException $e) {
			return redirect()->back()->with('error', 'Database error occurred: ' . $e->getMessage());
		} catch (\Exception $e) {
			return redirect()->back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
		}
	}

	// ---------- FUNCTION TO DELETE a `user` (putting the `is_delete` column to TRUE intead of permatnently delete the user) -
	public function deleteUser(Request $request)
	{
		$userId = $request->user_id;
		$isDelete = 1;

		try {
			$user = User::findOrFail($userId);
			$user->update(['is_delete' => $isDelete]);

			return redirect()->back()->with('success', 'User deleted successfully');
		} catch (ModelNotFoundException $e) {
			return redirect()->back()->with('error', 'User not found!');
		} catch (QueryException $e) {
			return redirect()->back()->with('error', 'A DB error occured, ERROR: ' . $e->getMessage());
		} catch (\Exception $e) {
			return redirect()->back()->with('error', 'An unexpected error ocurred, ERROR: ' . $e->getMessage());
		}
	}

	// ---------- FUNCTION TO UPDATE A `User` AND HIS/HER `Employee` DETAILS
	public function updateUser(UserRequest $request)
	{
		$id = $request->input('id');
		$validatedData = $request->validated();

		try {
			DB::beginTransaction();

			// Mettre à jour l'utilisateur
			$user = User::findOrFail($id);
			$user->update([
				'email' => $validatedData['email'],
				'role_id' => $validatedData['role_id'],
			]);

			// Récupérer ou créer l'employé lié
			$employee = Employee::where('user_id', $user->id)->first();

			$employeeData = [
				'department_id' => $validatedData['department_id'],
				'fname' => $validatedData['fname'],
				'lname' => $validatedData['lname'],
				'birthday' => $validatedData['birthday'],
				'ssn_id' => $validatedData['ssn_id'],
				'phone' => $validatedData['phone'],
				'address' => $validatedData['address'],
				'city' => $validatedData['city'] ?? null, // Permet null
				'state' => $validatedData['state'] ?? null, // Permet null
				'zip_code' => $validatedData['zip_code'] ?? null, // Permet null
			];

			if ($employee) {
				$employee->update($employeeData);
			} else {
				$employeeData['user_id'] = $user->id;
				Employee::create($employeeData);
			}

			DB::commit();

			return response()->json([
				'success' => true,
				'message' => 'Utilisateur mis à jour avec succès.'
			]);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'success' => false,
				'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
			], 500);
		}
	}


	//---------- FUNCTION TO CHECK WHETHER THE CONNECTED ACOUNT IS AND `Adm`
	public function admAccountCheck(Request $request)
	{
		$request->validate([
			'adm_email' => 'required|email',
			'adm_pswd' => 'required'
		]);

		try {
			$user = User::where('email', $request->adm_email)->first();

			if (!$user || !Hash::check($request->adm_pswd, $user->password)) {
				return response()->json(['success' => false, 'message' => 'Invalid credentials']);
			}

			if ($user->role_id == 3) {
				return response()->json(['success' => false, 'message' => 'You dont have admin privileges']);
			}

			return response()->json(['success' => true, 'message' => 'Success!']);
		} catch (\Exception $e) {
			return response()->json(['success' => false, 'message' => $e->getMessage()], 401);
		}
	}

	// ---------- AFFICHER LE PROFIL UTILISATEUR
	public function ShowProfileUser()
	{
		$user = User::with('employee')->findOrFail(Auth::id());
		return view('admin.user.profile', compact('user'));
	}

	// ---------- METTRE À JOUR LE PROFIL UTILISATEUR
	public function updateProfile(Request $request)
	{
		try {
			$user = User::with('employee')->findOrFail(Auth::id());

			$validatedData = $request->validate([
				'name' => 'required|string|max:255',
				'email' => 'required|email|unique:users,email,' . $user->id,
				'fname' => 'required|string|max:255',
				'lname' => 'required|string|max:255',
				'phone' => 'required|string|max:20',
				'address' => 'required|string|max:255',
				'city' => 'nullable|string|max:255',
				'state' => 'nullable|string|max:255',
				'zip_code' => 'nullable|string|max:20',
			]);

			DB::beginTransaction();

			// Mettre à jour les informations de l'utilisateur
			$user->update([
				'name' => $validatedData['name'],
				'email' => $validatedData['email'],
			]);

			// Mettre à jour les informations de l'employé
			if ($user->employee) {
				$user->employee->update([
					'fname' => $validatedData['fname'],
					'lname' => $validatedData['lname'],
					'phone' => $validatedData['phone'],
					'address' => $validatedData['address'],
					'city' => $validatedData['city'] ?? null, // Permet null
					'state' => $validatedData['state'] ?? null, // Permet null
					'zip_code' => $validatedData['zip_code'] ?? null, // Permet null
				]);
			}

			DB::commit();

			return response()->json(['success' => true, 'message' => 'Profile updated successfully']);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['success' => false, 'message' => 'Error updating profile: ' . $e->getMessage()], 500);
		}
	}

	// ---------- AFFICHER LE FORMULAIRE DE CHANGEMENT DE MOT DE PASSE
	public function changePassword()
	{
		return view('admin.user.change-password');
	}

	// ---------- METTRE À JOUR LE MOT DE PASSE
	public function updatePassword(Request $request)
	{
		$new_password = $request->input('new_password');
		$new_password_confirmation = $request->input('new_password_confirmation');
		$current_password = $request->input('current_password');

		try {
			$user = Auth::user();

			if ($current_password == "") {
				return response()->json(['success' => false, 'message' => 'Veuillez insérer l\'ancien mot de passe.']);
			}

			if ($new_password == "") {
				return response()->json(['success' => false, 'message' => 'Veuillez insérer le nouveau mot de passe.']);
			}

			if (!Hash::check($current_password, $user->password)) {
				return response()->json(['success' => false, 'message' => 'Ancien mot de passe incorrect.']);
			}

			if ($new_password_confirmation != $new_password) {
				return response()->json(['success' => false, 'message' => 'Le nouveau mot de passe et la confirmation ne correspondent pas.']);
			}

			$user->password = Hash::make($new_password);
			/** @var User $user */
			$user->save();

			return response()->json(['success' => true, 'message' => 'Mot de passe mis à jour avec succès.']);
		} catch (ModelNotFoundException $e) {
			return response()->json(['success' => false, 'message' => 'Utilisateur non trouvé.']);
		} catch (QueryException $e) {
			return response()->json(['success' => false, 'message' => 'Erreur base de données: ' . $e->getMessage()]);
		} catch (\Exception $e) {
			return response()->json(['success' => false, 'message' => 'Erreur inattendue: ' . $e->getMessage()]);
		}
	}


	public function getDeletedUsers()
	{
		try {
			$deletedUsers = User::with(['employee.department', 'role'])
				->where('is_delete', 1)
				->get();

			return response()->json($deletedUsers);
		} catch (\Exception $e) {
			return response()->json([
				'error' => 'Erreur lors du chargement des utilisateurs supprimés: ' . $e->getMessage()
			], 500);
		}
	}
	public function restoreUser($id)
	{
		$user = User::where('is_delete', 1)->find($id);

		if ($user) {
			$user->update(['is_delete' => 0]);
			return response()->json([
				'success' => true,
				'message' => 'Utilisateur restauré avec succès'
			]);
		}

		return response()->json([
			'success' => false,
			'message' => 'Utilisateur non trouvé'
		]);
	}
}
