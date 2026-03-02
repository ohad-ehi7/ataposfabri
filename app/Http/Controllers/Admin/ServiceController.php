<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use App\Models\Currency;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('currency')->get();
        $currencies = Currency::all();
        return view('admin.service.service', compact('services', 'currencies'));
    }

    private function generateServiceCode(string $name): string
    {
        $prefix = strtoupper(Str::substr(Str::slug($name), 0, 3));
        $randomDigits = mt_rand(100000, 9999999);
        
        return 'SVC' . $prefix . $randomDigits;
    }

    public function addService(ServiceRequest $request)
    {
        try {
            $data = $request->validated();
            
            // Debug: Vérifiez les données reçues
            Log::info('Données reçues pour l\'ajout de service:', $data);
            
            $data['service_code'] = $this->generateServiceCode($data['name']);
            $data['user_id'] = Auth::id();
            $data['quantity'] = 1;
            
            // Les champs cost_price et profit_margin sont déjà gérés par la validation
            // Si l'utilisateur laisse les champs vides, ils seront automatiquement null
            // grâce à la règle 'nullable' dans ServiceRequest
            
            $service = Service::create($data);
            
            // Debug: Vérifiez le service créé
            Log::info('Service créé:', $service->toArray());
            
            return response()->json([
                'success' => true,
                'message' => 'Service added successfully'
            ]);
        } 
        catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found.'
            ], 404);
        }
        catch (QueryException $e) {
            Log::error('Database error in addService: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Database error occurred'
            ], 500);
        }
        catch (\Exception $e) {
            Log::error('Unexpected error in addService: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred'
            ], 500);
        }
    }

    public function updateService(ServiceRequest $request)
    {
        try {
            $id = $request->input('id');
            $service = Service::findOrFail($id); 
            
            $data = $request->validated();
            
            // Debug: Vérifiez les données reçues
            Log::info('Données reçues pour la mise à jour du service:', $data);
            
            $data['quantity'] = 1;
            
            // Les champs cost_price et profit_margin sont déjà gérés par la validation
            // Si l'utilisateur laisse les champs vides, ils seront automatiquement null
            
            $service->update($data);
            
            // Debug: Vérifiez le service mis à jour
            Log::info('Service mis à jour:', $service->fresh()->toArray());
            
            return response()->json([
                'success' => true,
                'message' => 'Service updated successfully'
            ]);
        }
        catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found.'
            ], 404);
        }
        catch (\Exception $e) {
            Log::error('Unexpected error in updateService: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred'
            ], 500);
        }
    }

    public function deleteService(Service $service)
{
    try {

        // Vérifier si service gen ventes
        if ($service->saleItem()->count() > 0) {
            return response()->json([
                'error' => 'Impossible de supprimer ce service : il contient des ventes.'
            ], 400);
        }

        $service->delete();

        return response()->json([
            'success' => 'Service supprimé avec succès'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

}