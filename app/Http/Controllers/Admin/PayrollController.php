<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PayrollRequest;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Setting;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PayrollController extends Controller
{
    /**
     * Affiche la page principale de la paie avec les données nécessaires
     */
    public function index()
    {
        // Vérifier si les paramètres et stations existent
        $hasSettings = Setting::exists();

        if (! $hasSettings) {
            return redirect()->route('admin.dashboard')->with(
                'info',  // Note: utiliser 'warning' et non 'warnning'
                '⚠️ Please configure the company settings and access the payroll module.'
            );
        }

        // Récupère toutes les fiches de paie avec leurs relations
        $payrolls = Payroll::with(['employee', 'shift', 'setting'])->get();

        // Récupère tous les employés et tous les shifts
        $employees = Employee::all();
        $shifts = Shift::all();

        // Récupère la première entrée des paramètres
        $setting = Setting::first();

        return view('admin.payroll.payroll', compact('payrolls', 'employees', 'shifts', 'setting'));
    }

    /**
     * Génère un code unique pour une nouvelle fiche de paie
     * Format: YYMMDD + 4 chiffres incrémentaux (ex: 2507220001)
     */
    private function generatePayrollCode()
    {
        // Partie date: 6 chiffres (année sur 2, mois, jour)
        $datePart = Carbon::now()->format('ymd');

        // Partie incrémentale: 4 chiffres (nombre total de paies +1)
        $countPart = str_pad((string) (Payroll::count() + 1), 4, '0', STR_PAD_LEFT);

        return (int) ($datePart.$countPart);
    }

    /**
     * Ajoute une nouvelle fiche de paie
     * Gère à la fois les requêtes normales et AJAX
     */
    public function addPayroll(PayrollRequest $request)
    {
        try {
            // Validation des données via PayrollRequest
            $payrollData = $request->validated();

            // Génération du code unique
            $payrollData['payroll_code'] = $this->generatePayrollCode();

            // Gestion du champ booléen 'overtime'
            $payrollData['overtime'] = $request->has('overtime');

            // Création de la fiche de paie
            Payroll::create($payrollData);

            // Réponse pour requête AJAX
            if ($request->ajax()) {
                return response()->json(['success' => 'Fiche de paie ajoutée avec succès']);
            }

            // Redirection pour requête normale
            return redirect()->back()->with('success', 'Fiche de paie ajoutée avec succès');
        } catch (\Exception $e) {
            // Gestion des erreurs
            $errorMessage = 'Erreur lors de l\'ajout : '.$e->getMessage();

            if ($request->ajax()) {
                return response()->json(['error' => $errorMessage], 500);
            }

            return redirect()->back()->with('error', $errorMessage);
        }
    }

    /**
     * Modifie une fiche de paie existante
     */
    public function editPayroll(PayrollRequest $request)
    {
        try {
            $payrollData = $request->validated();

            // CORRECTION : Utiliser input() au lieu de la propriété directe
            $id = $request->input('id'); // Récupère l'ID depuis les données de la requête

            $payroll = Payroll::findOrFail($id); // Utilisation de l'ID récupéré

            $payrollData['overtime'] = $request->has('overtime');
            $payroll->update($payrollData);

            if ($request->ajax()) {
                return response()->json(['success' => 'Fiche de paie mise à jour avec succès']);
            }

            return redirect()->back()->with('success', 'Fiche de paie mise à jour avec succès');
        } catch (\Exception $e) {
            $errorMessage = 'Échec de la mise à jour : '.$e->getMessage();

            if ($request->ajax()) {
                return response()->json(['error' => $errorMessage], 500);
            }

            return redirect()->back()->with('error', $errorMessage);
        }
    }

    /**
     * Supprime une fiche de paie (toujours en AJAX)
     */
    public function deletePayroll(Request $request)
    {
        try {
            // CORRECTION : Utiliser input() pour plus de cohérence
            $id = $request->input('payrollId');

            Payroll::findOrFail($id)->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de suppression: '.$e->getMessage(),
            ], 500);
        }
    }
}
