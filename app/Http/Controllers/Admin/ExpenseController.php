<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\Currency;
use App\Models\Sale;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    /**
     * Affiche la liste des dépenses.
     */
    public function index()
    {
        $expenses = Expense::with(['user.role', 'currency'])
            ->orderBy('created_at', 'desc')
            ->get();
        $currencies = Currency::orderBy('currency_abbrv')->get();

        return view('admin.expense.expense', compact('expenses', 'currencies'));
    }

    /* ---------------------------------------------------------------------
       |  UTILITAIRES (calculs en HTG)
       --------------------------------------------------------------------- */

    /**
     * Génère un code unique pour la dépense.
     */
    private function generateExpenseCode(string $name): string
    {
        $prefix = strtoupper(Str::substr(Str::slug($name), 0, 3));
        $randomDigits = mt_rand(100000, 9999999);
        return 'EXP' . $prefix . $randomDigits;
    }

    /**
     * Total des ventes converti en HTG.
     * Utilise la colonne `total` de la table `sales` (montant TTC de la vente).
     * Pour les ventes en USD, le taux de change est récupéré depuis la devise
     * (table `currencies`, champ `exchange_rate`).
     */
    private function getTotalSalesInHTG(): float
    {
        // On charge toutes les ventes avec leur devise associée
        $sales = Sale::with('currency')->get();

        $total = 0;
        foreach ($sales as $sale) {
            $amount = $sale->total; // Montant réel de la vente

            // Vérifie si la devise associée est USD
            if ($sale->currency && $sale->currency->currency_abbrv === 'USD') {
                // Récupération du taux de change depuis la devise
                // Assurez-vous que la table `currencies` possède une colonne `exchange_rate`
                $rate = $sale->currency->exchange_rate ?? 1;
                $total += $amount * $rate;
            } else {
                // Devise locale (HTG) ou autre – pas de conversion
                $total += $amount;
            }
        }
        return $total;
    }

    /**
     * Total des dépenses converti en HTG.
     */
    private function getTotalExpensesInHTG(): float
    {
        $expenses = Expense::with('currency')->get();

        $total = 0;
        foreach ($expenses as $expense) {
            if ($expense->currency && $expense->currency->currency_abbrv === 'USD') {
                $rate = $expense->exchange_rate ?? 1;
                $total += $expense->amount * $rate;
            } else {
                $total += $expense->amount;
            }
        }
        return $total;
    }

    /**
     * Vérifie si le montant en HTG peut être déduit du solde disponible.
     *
     * @param float $htgAmount    Montant en HTG de la nouvelle dépense (ou modifiée)
     * @param int|null $excludeExpenseId ID de la dépense à exclure (en cas de modification)
     * @return array ['allowed' => bool, 'message' => ?string, 'availableBalance' => float]
     */
    private function checkAvailableFunds(float $htgAmount, ?int $excludeExpenseId = null): array
    {
        $totalSales = $this->getTotalSalesInHTG();
        $totalExpenses = $this->getTotalExpensesInHTG();

        // Si modification, on retire l'ancien montant de la dépense du total des dépenses
        if ($excludeExpenseId) {
            $expense = Expense::with('currency')->find($excludeExpenseId);
            if ($expense) {
                $oldHtgAmount = $expense->currency && $expense->currency->currency_abbrv === 'USD'
                    ? $expense->amount * ($expense->exchange_rate ?? 1)
                    : $expense->amount;
                $totalExpenses -= $oldHtgAmount;
            }
        }

        $availableBalance = $totalSales - $totalExpenses;

        if ($htgAmount > $availableBalance) {
            return [
                'allowed' => false,
                'message' => "Fonds insuffisants. Solde disponible : " . number_format($availableBalance, 2) . " HTG",
                'availableBalance' => $availableBalance
            ];
        }

        return [
            'allowed' => true,
            'availableBalance' => $availableBalance
        ];
    }

    /* ---------------------------------------------------------------------
       |  CRUD DEPENSES
       --------------------------------------------------------------------- */

    /**
     * Ajouter une nouvelle dépense.
     */
    public function addExpense(ExpenseRequest $request)
    {
        try {
            $data = $request->validated();

            // Déterminer si la devise est USD
            $currency = Currency::find($data['currency_id']);
            $isUSD = $currency && $currency->currency_abbrv === 'USD';

            // Conversion en HTG pour la vérification des fonds
            $htgAmount = $isUSD
                ? $data['amount'] * $data['exchange_rate']
                : $data['amount'];

            // Vérifier le solde disponible
            $fundCheck = $this->checkAvailableFunds($htgAmount);
            if (!$fundCheck['allowed']) {
                return response()->json([
                    'success' => false,
                    'message' => $fundCheck['message'],
                    'availableBalance' => number_format($fundCheck['availableBalance'], 2)
                ], 422);
            }

            // Compléter les données
            $data['expense_code'] = $this->generateExpenseCode($data['name']);
            $data['user_id'] = Auth::id();

            // Pour HTG, on force exchange_rate à NULL
            if (!$isUSD) {
                $data['exchange_rate'] = null;
            }

            Expense::create($data);

            // Recalcul du solde après ajout
            $totalSalesHTG    = $this->getTotalSalesInHTG();
            $totalExpensesHTG = $this->getTotalExpensesInHTG();
            $balance          = $totalSalesHTG - $totalExpensesHTG;

            return response()->json([
                'success' => true,
                'message' => 'Dépense ajoutée avec succès',
                'totalSalesAdjusted' => number_format($balance, 2),
                'newBalance'        => number_format($balance, 2)
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur addExpense: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'ajout.'
            ], 500);
        }
    }

    /**
     * Modifier une dépense existante.
     */
    public function updateExpense(ExpenseRequest $request)
    {
        try {
            $id = $request->input('id');
            $expense = Expense::findOrFail($id);
            $data = $request->validated();

            // Devise et taux
            $currency = Currency::find($data['currency_id']);
            $isUSD = $currency && $currency->currency_abbrv === 'USD';

            // Nouveau montant en HTG
            $newHtgAmount = $isUSD
                ? $data['amount'] * $data['exchange_rate']
                : $data['amount'];

            // Vérification des fonds (en excluant l'ancien montant)
            $fundCheck = $this->checkAvailableFunds($newHtgAmount, $id);
            if (!$fundCheck['allowed']) {
                return response()->json([
                    'success' => false,
                    'message' => $fundCheck['message'],
                    'availableBalance' => number_format($fundCheck['availableBalance'], 2)
                ], 422);
            }

            // Préparer les données : si HTG, on met exchange_rate à null
            if (!$isUSD) {
                $data['exchange_rate'] = null;
            }
            $expense->update($data);

            // Recalcul du solde après modification
            $totalSalesHTG    = $this->getTotalSalesInHTG();
            $totalExpensesHTG = $this->getTotalExpensesInHTG();
            $balance          = $totalSalesHTG - $totalExpensesHTG;

            return response()->json([
                'success' => true,
                'message' => 'Dépense mise à jour avec succès',
                'totalSalesAdjusted' => number_format($balance, 2),
                'newBalance'        => number_format($balance, 2)
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dépense introuvable.'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Erreur updateExpense: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour.'
            ], 500);
        }
    }

    /**
     * Supprimer une dépense.
     */
    public function deleteExpense(Expense $expense)
    {
        try {
            $expense->delete();

            // Recalcul du solde après suppression
            $totalSalesHTG    = $this->getTotalSalesInHTG();
            $totalExpensesHTG = $this->getTotalExpensesInHTG();
            $balance          = $totalSalesHTG - $totalExpensesHTG;

            return response()->json([
                'success' => true,
                'message' => 'Dépense supprimée avec succès',
                'totalSalesAdjusted' => number_format($balance, 2),
                'newBalance'        => number_format($balance, 2)
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur deleteExpense: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression.'
            ], 500);
        }
    }
}