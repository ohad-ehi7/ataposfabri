<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Currency;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits
     *
     * - Récupère toutes les sous-catégories et devises
     * - Charge tous les produits avec leurs relations (sous-catégorie et devise)
     * - Compte le nombre total de produits
     * - Génère un code-barres PNG pour chaque produit pour l’affichage
     */
    public function index(Request $request)
    {
        $allSubCategories = SubCategory::all();
        $allCurrency = Currency::all();
        $allProducts = Product::with(['subcategory', 'currency'])->get();
        $totalProducts = Product::count();

        foreach ($allProducts as $product) {
            $product->barcodePNG = DNS1D::getBarcodePNG($product->barcode, 'C128', 2, 50);
        }

        return view('admin.product.product', compact('allSubCategories', 'allProducts', 'allCurrency', 'totalProducts'));
    }

    /**
     * Affiche la vue pour ajouter un nouveau produit
     *
     * - Récupère toutes les sous-catégories et devises pour les listes déroulantes
     */
    public function addProdView()
    {
        $subcategories = SubCategory::all();
        $allCurrency = Currency::all();

        return view('admin.product.add', compact('subcategories', 'allCurrency'));
    }

    /**
     * Crée un nouveau produit
     *
     * - Utilise ProductRequest pour la validation
     * - Calcul du seuil d’alerte (30% de la quantité)
     * - Génère un code-barres si aucun n’est fourni
     * - Sauvegarde le produit en base
     */
    public function addProduct(ProductRequest $request)
    {
        $alert_threshold = $request->quantity * 0.30;
        $productData = $request->validated();
        $productData['alert_threshold'] = $alert_threshold;

        if (empty($productData['barcode'])) {
            $productData['barcode'] = $this->generateBarcode();
        }

        Product::create($productData);

        return redirect()->route('admin.product.product')
            ->with('success', 'Product successfully Created');
    }

    /**
     * Génère un code-barres unique au format EAN13
     *
     * - Préfixe '200'
     * - Compteur basé sur le nombre de produits existants
     * - Vérifie l’unicité en base
     */
    private function generateBarcode()
    {
        do {
            $productCount = Product::count() + 1;
            $prefix = '200';
            $counter = str_pad($productCount, 9, '0', STR_PAD_LEFT);
            $barcodeWithoutChecksum = $prefix.$counter;
            $checksum = $this->calculateEAN13Checksum($barcodeWithoutChecksum);
            $barcode = $barcodeWithoutChecksum.$checksum;
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }

    /**
     * Calcule le chiffre de contrôle EAN13
     *
     * - Basé sur la somme pondérée des 12 premiers chiffres
     */
    private function calculateEAN13Checksum($code)
    {
        $code = str_pad($code, 12, '0', STR_PAD_LEFT);

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $code[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }

        $checksum = (10 - ($sum % 10)) % 10;

        return $checksum;
    }

    /**
     * Affiche la vue pour éditer un produit
     *
     * - Charge le produit par son ID
     * - Récupère toutes les sous-catégories et devises pour les listes déroulantes
     */
    public function editProdView($id)
    {
        $product = Product::findOrFail($id);
        $allSubcategories = SubCategory::all();
        $allCurrency = Currency::all();

        return view('admin.product.edit', compact('product', 'allSubcategories', 'allCurrency'));
    }

    /**
     * Met à jour un produit existant
     *
     * - Utilise ProductRequest pour la validation
     * - Gestion des exceptions :
     *   - ModelNotFoundException si le produit n’existe pas
     *   - QueryException pour les erreurs SQL
     *   - Exception générale pour tout autre problème
     */
    public function updateProduct(ProductRequest $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->update($request->validated());

            return redirect()->route('admin.product.product')
                ->with('success', 'Product successfully updated');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Product not found.');
        } catch (QueryException $e) {
            $errorMessage = 'Database error occurred: '.$e->getMessage();

            return redirect()->back()->with('error', $errorMessage);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An unexpected error occurred: '.$e->getMessage());
        }
    }

    /**
     * Supprime un produit
     *
     * - Vérifie que le produit existe
     * - Empêche la suppression si le produit est lié à des ventes
     */
    public function deleteProduct(Request $request)
    {
        $prodId = $request->prodId;
        $product = Product::find($prodId);

        if (! $product) {
            return redirect()->route('admin.product.product')
                ->with('error', 'Produit introuvable.');
        }

        if ($product->saleItem()->count() > 0) {
            return redirect()->route('admin.product.product')
                ->with('error', 'Impossible de supprimer ce produit : elle contient des ventes.');
        }

        $product->delete();

        return redirect()->route('admin.product.product')
            ->with('success', 'Produit supprimé avec succès.');
    }

    /**
     * Compte le nombre de produits en stock critique
     *
     * - Utilise le seuil d’alerte pour déterminer les produits à faible stock
     */
    public static function countOutOfStockProducts()
    {
        $outOfStockCount = Product::whereRaw('quantity <= alert_threshold')->count();

        return $outOfStockCount;
    }

    /**
     * Retourne certaines données d’un produit en JSON
     *
     * - Utile pour les modals ou AJAX
     */
    public function getProduct(Product $product)
    {
        return response()->json([
            'avg_cost' => $product->avrg_cost,
            'quantity' => $product->quantity,
        ]);
    }

    /**
     * Retourne les données d’un produit pour le modal avec son code-barres
     */
    public function getProductBarcodeData($id)
    {
        $product = Product::findOrFail($id);
        $barcodePNG = DNS1D::getBarcodePNG($product->barcode, 'C128', 2, 50);

        return response()->json([
            'success' => true,
            'product_name' => $product->product_name,
            'price' => number_format($product->price, 2),
            'currency' => $product->currency->currency_abbrv,
            'barcode' => $product->barcode,
            'barcode_png' => $barcodePNG,
            'quantity' => $product->quantity,
        ]);
    }

    /**
     * Affiche la page de génération de codes-barres multiples
     *
     * - Permet de filtrer par sous-catégorie ou produit
     * - Génère les codes-barres pour les produits filtrés
     */
    public function allBarcode(Request $request)
    {
        $allSubCategories = SubCategory::all();
        $products = Product::with(['subcategory', 'currency'])->orderBy('product_name', 'asc')->get();

        $selectedSubcategory = $request->get('subcategory_id');
        $selectedProduct = $request->get('product_id');
        $filteredProducts = collect();

        if ($selectedSubcategory || $selectedProduct) {
            $query = Product::with(['subcategory', 'currency']);

            if ($selectedSubcategory) {
                $query->where('subcategory_id', $selectedSubcategory);
            }

            if ($selectedProduct) {
                $query->where('id', $selectedProduct);
            }

            $filteredProducts = $query->orderBy('product_name', 'asc')->get();
        } else {
            $filteredProducts = $products;
        }

        foreach ($filteredProducts as $product) {
            $product->barcodePNG = DNS1D::getBarcodePNG($product->barcode, 'C128', 2, 50);
        }

        return view('admin.product.product_barcode', compact(
            'allSubCategories',
            'products',
            'filteredProducts',
            'selectedSubcategory',
            'selectedProduct'
        ));
    }
}
