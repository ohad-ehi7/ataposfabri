<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
	/**
	 * Affiche la liste de tous les fournisseurs
	 * 
	 * @return \Illuminate\View\View Retourne la vue avec tous les fournisseurs
	 */
	public function index()
	{
		// Récupère tous les fournisseurs depuis la base de données
		$allSupplier = Supplier::get();

		// Retourne la vue 'supplier' avec la liste des fournisseurs
		return view('admin.supplier.supplier')->with('allSupplier', $allSupplier);
	}

	/**
	 * Ajoute un nouveau fournisseur
	 * 
	 * @param SupplierRequest $request Requête validée contenant les données du fournisseur
	 * @return \Illuminate\Http\RedirectResponse Redirection avec message de succès ou d'erreur
	 */
	public function add(SupplierRequest $request)
	{
		try {
			// Crée un nouveau fournisseur avec les données validées
			Supplier::create($request->validated());

			// Redirection avec message de succès (à ajouter si nécessaire)
			return redirect()->back()->with('success', 'Fournisseur ajouté avec succès');
		} catch (\Exception $e) {
			// En cas d'erreur, redirige avec un message d'erreur détaillé
			return redirect()->back()->with('error', 'Supplier did not add successfully, ERR: ' . $e);
		}
	}

	/**
	 * Met à jour les informations d'un fournisseur existant
	 * 
	 * @param SupplierRequest $request Requête validée contenant les données à modifier
	 * @return \Illuminate\Http\JsonResponse Réponse JSON indiquant le succès ou l'échec de l'opération
	 */
	public function edit(SupplierRequest $request)
	{
		// Récupère l'ID du fournisseur depuis la requête
		$id = $request->input('supplierId');

		try {
			// Recherche le fournisseur par son ID, échoue si non trouvé
			$supplier = Supplier::findOrFail($id);

			// Met à jour le fournisseur avec les données validées
			$supplier->update($request->validated());

			// Retourne une réponse JSON de succès
			return response()->json(['success' => 'Supplier edited successfully']);
		} catch (\Exception $e) {
			// En cas d'erreur, retourne une réponse JSON d'erreur avec statut 500
			return response()->json(['error' => 'Error while editing supplier'], 500);
		}
	}

	/**
	 * Supprime un fournisseur s'il n'a pas d'achats associés
	 * 
	 * @param Request $request Requête contenant l'ID du fournisseur à supprimer
	 * @return \Illuminate\Http\RedirectResponse Redirection avec message de succès ou d'erreur
	 */
	public function deleteSupplier(Request $request)
	{
		// Récupère l'ID du fournisseur depuis la requête
		$supplierId = $request->supplierId;

		// Recherche le fournisseur par son ID, échoue si non trouvé
		$supplier = Supplier::findOrFail($supplierId);

		// Vérifie si le fournisseur a des achats associés
		if ($supplier->purchases()->exists()) {
			// Si des achats existent, empêche la suppression et retourne un message d'erreur
			return redirect()->back()->with('error', "Impossible de supprimer ce fournisseur : il contient des achats.");
		}

		// Si aucun achat n'est associé, procède à la suppression du fournisseur
		$supplier->delete();

		// Redirige avec un message de succès
		return redirect()->back()->with('success', "Fournisseur supprimé avec succès !");
	}
}
