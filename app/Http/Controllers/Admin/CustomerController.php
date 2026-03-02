<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Currency; 
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequest;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class CustomerController extends Controller
{
        public function index()
    {
        $allCustomers = Customer::with('currency')->get(); // Modifier pour inclure la devise
        $currencies = Currency::all(); // Ajouter cette ligne
        return view('admin.customer.customer', compact('allCustomers', 'currencies'));
    }

   private function generateCustomerCode()
{
    // Heure au format HHiiss (6 chiffres)
    $time = \Carbon\Carbon::now()->format('His');

    // Compteur de clients créés aujourd'hui (4 chiffres)
    $countToday = Customer::whereDate('created_at', \Carbon\Carbon::today())->count() + 1;
    $counter = str_pad($countToday, 4, '0', STR_PAD_LEFT);

    // Concaténation = 6 + 4 = 10 chiffres
    return $time . $counter;
}

    // ADD CUSTOMER FUNCTION
    public function addCustomer(CustomerRequest $request)
    {
        $incomingData = $request->validated();

        try {
            // ✅ Générer automatiquement le code_customer
            $incomingData['code_customer'] = $this->generateCustomerCode();

            // Créer le client
            Customer::create($incomingData);

            return redirect()->back()->with('success', 'Customer added successfully');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Customer not found.');
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Database error occurred: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

    // UPDATE CUSTOMER FUNCTION
    public function updCustomer(CustomerRequest $request)
    {
        $id = $request->input('id');
        $customer = Customer::findOrFail($id);
        $customer->update($request->validated());

        return redirect()->back()->with('success', 'Customer edited successfully');
    }

    // UPDATE CREDIT LIMIT FOR CUSTOMER
    public function updCustomerLimitSale(Request $request, $id)
{
    try {
        $customer = Customer::findOrFail($id);
        $customer->update(['limit_sale' => $request->limit_sale]);
        return response()->json(['success' => true, 'message' => 'Limite mise à jour.']);
    } catch (\Exception $e) {
        \Log::error('Erreur updCustomerLimitSale : ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Erreur interne'], 500);
    }
}

public function customerDetails($customerId)
{
    \Log::info('Recherche des ventes pour le client ID: ' . $customerId);

    $customer = Customer::with('currency')->find($customerId);
    if (!$customer) {
        return response()->json(['error' => 'Customer not found'], 404);
    }

    $sales = Sale::where('customer_id', $customerId)
        ->with('currency')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($sale) use ($customer) {
            // Utiliser les montants convertis si disponibles
            $amountInCustomerCurrency = $sale->amount_in_customer_currency ?? $sale->total;
            $paidInCustomerCurrency = $sale->paid_in_customer_currency ?? 0;
            $balanceInCustomerCurrency = $amountInCustomerCurrency - $paidInCustomerCurrency;

            return [
                'id' => $sale->id,
                'sale_code' => $sale->sale_code,
                'total_items' => $sale->total_items,
                'total' => $sale->total,                      // montant en devise de vente
                'amount_in_customer_currency' => $amountInCustomerCurrency,
                'paid_in_customer_currency' => $paidInCustomerCurrency,
                'balance_in_customer_currency' => $balanceInCustomerCurrency,
                'is_paid' => $sale->is_paid,
                'payment_method' => $sale->payment_method,
                'tendered_amount' => $sale->tendered_amount,
                'created_at' => $sale->created_at,
                'sale_currency' => $sale->currency ? $sale->currency->currency_abbrv : 'HTG',
            ];
        });

    return response()->json([
        'customer' => [
            'id' => $customer->id,
            'currency_abbrv' => $customer->currency->currency_abbrv ?? 'HTG'
        ],
        'sales' => $sales
    ]);
}
   
public function updatePaymentStatus(Request $request, $saleId)
{
    try {
        $sale = Sale::with('currency', 'customer.currency')->findOrFail($saleId);
        $customer = $sale->customer;

        $paymentType = $request->payment_type;
        $amountPaid = (float) $request->amount_paid;
        $paymentDetails = $request->payment_details;

        // Montant payé converti dans la devise du client
        $amountPaidInCustomerCurrency = $amountPaid;

        if ($customer && $sale->rate_used_customer && $sale->currency_id != $customer->currency_id) {
            $saleCurrency = $sale->currency->currency_abbrv;
            $customerCurrency = $customer->currency->currency_abbrv;

            if ($saleCurrency === 'HTG' && $customerCurrency === 'USD') {
                // Montant HTG → USD : diviser par le taux d'achat (rate_used_customer)
                $amountPaidInCustomerCurrency = $amountPaid / $sale->rate_used_customer;
            } elseif ($saleCurrency === 'USD' && $customerCurrency === 'HTG') {
                // Montant USD → HTG : multiplier par le taux de vente (rate_used_customer)
                $amountPaidInCustomerCurrency = $amountPaid * $sale->rate_used_customer;
            }
        }

        // Mettre à jour les cumuls dans la vente
        $currentPaid = $sale->tendered_amount ?? 0;
        $newTotalPaid = $currentPaid + $amountPaid;
        $balance = $sale->total - $newTotalPaid;

        $currentPaidInCustomerCurrency = $sale->paid_in_customer_currency ?? 0;
        $newPaidInCustomerCurrency = $currentPaidInCustomerCurrency + $amountPaidInCustomerCurrency;
        $balanceInCustomerCurrency = ($sale->amount_in_customer_currency ?? $sale->total) - $newPaidInCustomerCurrency;

        $sale->tendered_amount = $newTotalPaid;
        $sale->paid_in_customer_currency = $newPaidInCustomerCurrency;
        $sale->payment_method = $paymentType;
        $sale->is_paid = ($newTotalPaid >= $sale->total) ? 1 : 0;
        $sale->save();

        // Mettre à jour le crédit du client (dans sa devise)
        if ($customer) {
            $oldLimit = $customer->limit_sale ?? 0;
            $customer->limit_sale = $oldLimit + $amountPaidInCustomerCurrency; // ajout du montant converti
            $customer->payment_type = $paymentType;
            $customer->amount_paid = $newPaidInCustomerCurrency; // total payé dans la devise du client
            $customer->balance = $balanceInCustomerCurrency; // solde restant dans la devise du client
            if ($paymentType !== 'cash') {
                $customer->payment_details = $paymentDetails;
            }
            $customer->save();

            return response()->json([
                'success' => true,
                'message' => 'Paiement enregistré et crédit client mis à jour',
                'customer_id' => $customer->id,
                'new_limit_sale' => $customer->limit_sale,
                'sale_data' => [
                    'id' => $sale->id,
                    'is_paid' => $sale->is_paid,
                    'payment_method' => $sale->payment_method,
                    'tendered_amount' => $sale->tendered_amount,
                    'balance' => $balance,
                    'balance_in_customer_currency' => $balanceInCustomerCurrency
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Paiement enregistré (client non trouvé)',
            'sale_data' => [
                'id' => $sale->id,
                'is_paid' => $sale->is_paid,
                'payment_method' => $sale->payment_method,
                'tendered_amount' => $sale->tendered_amount,
                'balance' => $balance,
            ]
        ]);

    } catch (\Exception $e) {
        \Log::error('Erreur updatePaymentStatus: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur : ' . $e->getMessage()
        ]);
    }
}
    // DELETE CUSTOMER FUNCTION

    public function delCustomer(Request $request)
    {
        $custId = $request->custId;
        $customer = Customer::findOrFail($custId);

        // Vérifier si le client a des ventes
        if ($customer->sale()->exists()) {
            return redirect()->back()->with('error', "Cannot delete this customer: it contains sales.");
        }

        // Pas de ventes -> suppression OK
        $customer->delete();
        return redirect()->back()->with('success', "Client successfully deleted!");
    }

    // OPTIMIZE SEARCH FOR THE SELECTIZE FUNCTION

    // OPTIMIZE SEARCH FOR THE SELECTIZE FUNCTION
    public function search(Request $request)
    {
        $search = $request->get('q');

        $query = Customer::query();

        if ($search) {
            $query->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('nif_cin', 'like', "%{$search}%");
        }

        $results = $query->limit(25)->get();

        return response()->json($results->map(function ($customer) {
            return [
                'value' => $customer->id,
                'text' => strtoupper($customer->first_name) . ', ' . $customer->last_name . ' / {' . $customer->nif_cin . '} - ' . $customer->currency->currency_abbrv, // Ajouter la devise
            ];
        }));
    }
}