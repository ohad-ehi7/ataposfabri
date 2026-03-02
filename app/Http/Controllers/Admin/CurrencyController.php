<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CurrencyRequest;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CurrencyController extends Controller
{
	public function index()
	{

		$allCurrencies = Currency::all();
		$allExcangeRate = ExchangeRate::all();

		return view('admin.settings.currency_exchange', compact('allCurrencies', 'allExcangeRate'));
	}

	// ---ADD FUNCTION
	public function addCurrency(CurrencyRequest $request)
	{
		try {
			Currency::create($request->validated());

			return redirect()->back()->with('success', 'Currency Created Successfully');
		} catch (ModelNotFoundException $e) {
			return redirect()->back()->with('Currency not found. ' . $e->getMessage());
		} catch (QueryException $e) {
			return redirect()->back()->with('An Error found. ' . $e->getMessage());
		} catch (\Exception $e) {
			return redirect()->back()->with('An Error  found. ' . $e->getMessage());
		}
	}

	// ---DELETE FUNCTION

	public function delCurrency(Request $request)
{
    $currId = $request->currId;

    // Empêche la suppression de la devise initiale
    if ($currId == 1) {
        return redirect()->back()->with('error', 'Unable to delete initial currency from system.');
    }

    $currency = Currency::findOrFail($currId);

    // Vérifie si des produits utilisent cette devise
    $productsUsingCurrency = Product::where('currency_id', $currId)->count();
    if ($productsUsingCurrency > 0) {
        return redirect()->back()->with('error', 'Cannot delete this currency because it is used by ' . $productsUsingCurrency . ' produit(s).');
    }

    // Vérifie si des taux de change utilisent cette devise
    $exchangeRatesUsingCurrency = ExchangeRate::where('currency_id', $currId)->count();
    if ($exchangeRatesUsingCurrency > 0) {
        return redirect()->back()->with('error', 'Cannot delete this currency because it is used by ' . $exchangeRatesUsingCurrency . ' taux de change.');
    }

    $currency->delete();
    return redirect()->back()->with('success', 'Currency successfully deleted.');
}


	// ---UPDATE FUNCTION

	public function updCurrency(CurrencyRequest $request)
	{
		$id = $request->input('currencyId');
		$currency = Currency::findOrFail($id);
		$currency->update($request->validated());

		return redirect()->back()->with('success', 'Currency edited successfully');
	}
}
