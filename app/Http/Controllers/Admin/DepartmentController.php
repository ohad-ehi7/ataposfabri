<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class DepartmentController extends Controller
{
    public function index()
    {
        $allDepartments = Department::get();
        return view('admin.department.department', compact('allDepartments'));
    }

    private function generateDepartmentCode(string $name): string
    {
        $prefix = strtoupper(Str::substr(Str::slug($name), 0, 3));
        $randomDigits = mt_rand(100000, 9999999);
        return $prefix . $randomDigits;
    }

    public function addDepartment(DepartmentRequest $request)
    {
        try {
            $data = $request->validated();
            $data['department_code'] = $this->generateDepartmentCode($data['name']);
            
            Department::create($data);
            
            return response()->json([
                'success' => true,
                'message' => 'Département ajouté avec succès'
            ]);
        } 
        catch (QueryException $e) {
            Log::error('Database error in addDepartment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur de base de données'
            ], 500);
        }
        catch (\Exception $e) {
            Log::error('Unexpected error in addDepartment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur inattendue'
            ], 500);
        }
    }

    public function updateDepartment(DepartmentRequest $request)
    {
        try {
            $id = $request->input('id');
            $department = Department::findOrFail($id); 
            
            $department->update($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Département mis à jour avec succès'
            ]);
        }
        catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Département non trouvé'
            ], 404);
        }
        catch (\Exception $e) {
            Log::error('Unexpected error in updateDepartment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur inattendue'
            ], 500);
        }
    }

    public function deleteDepartment(Department $department)
    {
        try {
            $department->delete();
            return response()->json(['success' => 'Département supprimé avec succès']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}