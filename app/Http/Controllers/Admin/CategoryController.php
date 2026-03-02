<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::get();
        return view('admin.category.category', compact('categories'));
    }

    private function generateCategoryCode(string $name): string
    {
        $prefix = strtoupper(Str::substr(Str::slug($name), 0, 3));
        $randomDigits = mt_rand(100000, 9999999);
        
        return $prefix . $randomDigits;
    }

    public function addCategory(CategoryRequest $request)
    {
        try {
            $data = $request->validated();
            $data['category_code'] = $this->generateCategoryCode($data['name']);
            
            Category::create($data);
            
            return response()->json([
                'success' => true,
                'message' => 'Category added successfully'
            ]);
        } 
        catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found.'
            ], 404);
        }
        catch (QueryException $e) {
            Log::error('Database error in addCategory: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Database error occurred'
            ], 500);
        }
        catch (\Exception $e) {
            Log::error('Unexpected error in addCategory: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred'
            ], 500);
        }
    }

    public function updateCategory(CategoryRequest $request)
    {
        try {
            $id = $request->input('id');
            $category = Category::findOrFail($id); 
            
            $category->update($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully'
            ]);
        }
        catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found.'
            ], 404);
        }
        catch (\Exception $e) {
            Log::error('Unexpected error in updateCategory: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred'
            ], 500);
        }
    }
public function deleteCategory(Category $category)
{
    try {
        // Vérifier si la catégorie contient des sous-catégories
        if ($category->subcategory()->count() > 0) {
            return response()->json([
                'error' => 'Cannot delete this category: it contains subcategories.'
            ], 400);
        }

        $category->delete();

        return response()->json(['success' => 'Category successfully deleted']);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}