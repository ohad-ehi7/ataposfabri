<?php

namespace App\Http\Controllers\Admin;

use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubCategoryRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;

class SubCategoryController extends Controller
{
    // -------- Index (vue standard)
    public function index()
    {
        $allSubcategories = SubCategory::with('category')->get();
        $allCategories = Category::all();

        return view('admin.subcategory.subcategory', compact('allSubcategories', 'allCategories'));
    }

    // -------- Générer un code unique
    private function generateSubCategoryCode(string $name): string
    {
        $prefix = strtoupper(Str::substr(Str::slug($name), 0, 3));
        $randomDigits = mt_rand(100000, 9999999);
        return $prefix . $randomDigits;
    }

    // -------- Ajouter une sous-catégorie (JSON)
    public function addSubCategory(SubCategoryRequest $request)
    {
        try {
            $data = $request->validated();

            // Ajouter le code généré
            $data['sub_category_code'] = $this->generateSubCategoryCode($data['name']);

            // Vérifier les données complètes

            SubCategory::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Sous-catégorie ajoutée avec succès.'
            ]);
        } catch (QueryException $e) {
            Log::error('Erreur base de données addSubCategory: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur base de données.'
            ], 500);
        } catch (\Exception $e) {
            Log::error('Erreur inattendue addSubCategory: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur inattendue.'
            ], 500);
        }
    }



    // -------- Modifier une sous-catégorie (JSON)
    public function updateSubCategory(SubCategoryRequest $request)
    {
        try {
            $id = $request->input('id');
            $subcategory = SubCategory::findOrFail($id);

            $subcategory->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Sous-catégorie mise à jour avec succès.'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sous-catégorie introuvable.'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Erreur updateSubCategory: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur inattendue.'
            ], 500);
        }
    }

    public function deleteSubCategory(SubCategory $subcategory)
    {
        try {
            // Vérifier si la sous-catégorie contient des produits
            if ($subcategory->product()->count() > 0) {
                return response()->json([
                    'error' => 'Cannot delete this subcategory: it contains products.'
                ], 400);
            }

            // Suppression si pas de produits
            $subcategory->delete();

            return response()->json(['success' => 'Subcategory successfully deleted']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
