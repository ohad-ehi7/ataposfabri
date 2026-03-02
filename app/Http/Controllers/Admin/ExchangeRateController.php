<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use App\Http\Requests\ExchangeRateRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ExchangeRateController extends Controller
{


	public function addExchange(ExchangeRateRequest $request)
	{
		try {
			ExchangeRate::create($request->validated());
			return redirect()->back()->with('success', 'Exchange Rate Added Successfully');
		} catch (ModelNotFoundException $e) {
			return redirect()->back()->with('an Model error occured', $e->getMessage());
		} catch (QueryException $e) {
			return redirect()->back()->with('an queryExeption error occured', $e->getMessage());
		} catch (\Exception $e) {
			return redirect()->back()->with('an exception error occured', $e->getMessage());
		}
	}


	// ---DELETE FUNCTION
    public function delExchange(Request $request)
{
    $exchange_id = $request->exchange_id;

    $exchangeRate = ExchangeRate::findOrFail($exchange_id);

    // Vérifie si des produits utilisent cette devise
    $currencyId = $exchangeRate->currency_id;
    $productsUsingCurrency = Product::where('currency_id', $currencyId)->count();
    if ($productsUsingCurrency > 0) {
        return redirect()->back()->with('error', 'Unable to delete this exchange rate because the associated currency is used by ' . $productsUsingCurrency . ' produit(s).');
    }

    $exchangeRate->delete();
    return redirect()->back()->with('success', 'Exchange rate successfully deleted.');
}


	public function updExchange(ExchangeRateRequest $request)
	{
		$id = $request->input('exchangeCurrId');
		$exchange = ExchangeRate::findOrFail($id);
		$exchange->update($request->validated());

		return redirect()->back()->with('success', 'Exchange edited successfully');
	}
}
