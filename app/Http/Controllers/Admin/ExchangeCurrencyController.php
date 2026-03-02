<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExchangeCurrencyRequest;
use App\Models\ExchangeCurrency;
use App\Models\ExchangeRate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExchangeCurrencyController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $currentDate = Carbon::now()->toDateString();

        $allExchangeCurrency = ExchangeCurrency::with(['user.employee', 'currency', 'exchangeRate'])
            ->whereDate('created_at', $currentDate)
            ->get();

        $exchangeData = $allExchangeCurrency->map(function ($exchange) {
            $isBuying = $exchange->type_exchange == 1;

            return [
                'id' => $exchange->id,
                'code' => $exchange->code,
                'created_at' => $exchange->created_at,
                'customer_fullname' => $exchange->customer_fullname ?? 'N/A',
                'type_exchange' => $exchange->type_exchange,
                'exchange_amount' => $exchange->exchange_amount,
                'equivalent_amount' => $exchange->equivalent_amount,

                'user_name' => $exchange->user && $exchange->user->employee
                    ? $exchange->user->employee->fname.' '.$exchange->user->employee->lname
                    : ($exchange->user->name ?? 'Unknown'),

                'currency_name' => $exchange->currency->currency_name ?? 'Unknown',
                'currency_code' => $exchange->currency->currency_abbrv ?? 'N/A',

                'exchange_rate_value' => $exchange->exchangeRate
                    ? ($isBuying
                        ? $exchange->exchangeRate->rate_buying
                        : $exchange->exchangeRate->rate_sale)
                    : null,

                'rate_currency_abbrv' => 'HTG',
                'amount_currency_abbrv' => $isBuying ? $exchange->currency->currency_abbrv : 'HTG',
                'equivalent_currency_abbrv' => $isBuying ? 'HTG' : $exchange->currency->currency_abbrv,
            ];
        });

        // CORRECTION ICI : Utilisez whereDate() au lieu de where()
        $summary = ExchangeCurrency::select('type_exchange', 'currency_id', DB::raw('count(*) as total_exchanges'), DB::raw('sum(exchange_amount) as total_amount'))
            ->whereDate('created_at', $currentDate) // CHANGÉ ICI
            ->groupBy('type_exchange', 'currency_id')
            ->with('currency')
            ->get();

        $totalExchange = $summary->sum('total_exchanges');
        $totalAmount = $summary->sum('total_amount');

        // Ajoutez ceci pour déboguer
        // dd($summary, $totalExchange, $totalAmount);

        return view('admin.exchange.exchangeCurrency', compact('exchangeData', 'summary', 'totalExchange', 'totalAmount'));
    }

    // ADD FUNCTION

    public function addExchangeCurrency(ExchangeCurrencyRequest $request)
    {
        try {
            $incomingData = $request->validated();
            $incomingData['user_id'] = Auth::id();

            $date = Carbon::now()->format('Ymd');
            $randomNumber = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $incomingData['code'] = 'EXC-'.$date.'-'.$randomNumber;

            $exchange = ExchangeCurrency::create($incomingData);

            return response()->json([
                'message' => 'Exchange currency added successfully.',
                'data' => $exchange,
            ], 201);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'An Error as occured',
                $e,
                'data' => $e,
            ], 500);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'An Error as occured',
                $e,
                'data' => $e,
            ], 404);
        }
    }

    // DELETE FUNCTION

    public function deleEchangeCurrency(Request $request)
    {
        $echangeCurrId = $request->echangeCurrId;
        $exchangeCurrency = ExchangeCurrency::findOrFail($echangeCurrId);

        if (! $exchangeCurrency) {
            return redirect()->back()->with('error', 'Cannot delete this exchangeCurrency: Exchange currency not found');
        }

        $exchangeCurrency->delete();

        return redirect()->back()->with('success', 'Exchange Currency successfully deleted!');
    }
    // UPDATE FUNCTION

    // FETCH EXCHANGE RATE FUNCTION

    public function fetchRate(Request $request)
    {
        $currencyId = $request->query('currency_id');

        $latestRate = ExchangeRate::where('currency_id', $currencyId)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestRate) {
            return response()->json([
                'exchange_rate_id' => $latestRate->id,
                'rate_buying' => $latestRate->rate_buying,
                'rate_sale' => $latestRate->rate_sale,
            ]);
        }

        // No rate found at all
        return response()->json(['error' => 'Taux de change non trouvé.'], 404);
    }
}
