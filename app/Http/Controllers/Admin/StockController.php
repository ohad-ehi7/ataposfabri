<?php

namespace App\Http\Controllers\Admin;

use App\Models\Stock;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;

class StockController extends Controller
{
    /* Function to display the product with the calculation of the product status depending on the alert_threshold:
        ** If the alert_threshold is greater than or equal to the quantity, then Stock is sufficient
        ** Else if the alert_threshold is less than or equal to alert_threshold, then Stock is running low
        ** Else if the quantity is less than 50% of the alert_threshold, then Stock is critically low
    */



    public function index()
    {
        $allProducts = Product::with(['subcategory', 'currency'])->get()->map(function ($product) {
            $difference = $product->quantity - $product->alert_threshold;

            if ($difference >= 0) {
                $product->colorClass = 'badge bg-success';
                $product->status = 'Stock is sufficient';
            } elseif ($product->quantity > $product->alert_threshold / 2) {
                $product->colorClass = 'badge bg-warning';
                $product->status = 'Stock is running low';
            } else {
                $product->colorClass = 'badge bg-danger';
                $product->status = 'Stock is critically low';
            }

            return $product;
        });

        return view('admin.stock.stock', compact('allProducts'));
    }

    public function getStockNotify()
    {
        // Récupérer tous les produits sans pagination Laravel
        $allProducts = Product::with('subcategory')->get()->map(function ($product) {
            $difference = $product->quantity - $product->alert_threshold;

            if ($difference >= 0) {
                $product->colorClass = 'badge bg-success';
                $product->status = 'Stock is sufficient';
            } elseif ($product->quantity > $product->alert_threshold / 2) {
                $product->colorClass = 'badge bg-warning';
                $product->status = 'Stock is running low';
            } else {
                $product->colorClass = 'badge bg-danger';
                $product->status = 'Stock is critically low';
            }

            return $product;
        });

        // Trier les produits : d'abord les stocks bas, puis les autres
        $lowStockProducts = $allProducts->filter(function ($product) {
            return $product->status === 'Stock is running low' || $product->status === 'Stock is critically low';
        });

        $otherProducts = $allProducts->reject(function ($product) {
            return $product->status === 'Stock is running low' || $product->status === 'Stock is critically low';
        });

        $mergedProducts = $lowStockProducts->merge($otherProducts);

        return view('admin.stock.stockNotify', compact('mergedProducts'));
    }

    /*
      ** Function to update the quantity, price, and alert threshold in the product table.
      ** If the update is successful, insert a record into the stock table.
    */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'integer|min:0',
            'price' => 'numeric|min:0',
            'alert_threshold' => 'integer|min:0',
        ]);

        $product = Product::findOrFail($id);

        // Ancienne quantité
        $oldQuantity = $product->quantity;

        // Nouvelle quantité (ajoutée à l’ancienne)
        $newQuantity = $oldQuantity + (int) $request->quantity;

        // Ancien prix (au cas où tu veux le loguer)
        $price = $product->price;

        // Mise à jour des infos
        $product->update([
            'quantity' => $newQuantity,
            'price' => $request->price ?? $product->price,
            'alert_threshold' => $request->alert_threshold ?? $product->alert_threshold,
        ]);

        // Historique dans la table stocks
        Stock::create([
            'product_id' => $product->id,
            'old_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'price' => $price,
            'alert_threshold' => $request->alert_threshold,
        ]);

        return redirect()
            ->route('admin.stock.stock')
            ->with('success', $product->product_name . ' updated successfully with new quantity: ' . $newQuantity);
    }

    // function that display all updated of stock
    public function getStockInventory()
    {
        $inventories = Stock::with([
            'product.subcategory.category',
            'product.currency'
        ])->orderBy('created_at', 'desc')->get(); // Remplacez paginate(20) par get()

        // Pour les filtres
        $categories = Category::all();
        $products = Product::with('subcategory.category')->get();

        return view('admin.stock.stockInventory', compact('inventories', 'categories', 'products'));
    }
}
