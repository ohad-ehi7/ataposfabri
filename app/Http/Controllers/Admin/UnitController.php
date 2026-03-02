<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UnitController extends Controller
{
    /**
     * Affiche la liste des unités de mesure
     */
    public function index()
    {
        $units = Unit::orderBy('created_at', 'desc')->get();
        return view('admin.fabrication.units.index', compact('units'));
    }

    /**
     * Enregistre une nouvelle unité
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:units,name',
            'abbreviation' => 'required|string|max:50|unique:units,abbreviation',
        ]);

        Unit::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => 'Unité créée avec succès.']);
        }

        Session::flash('success', 'Unité créée avec succès.');
        return redirect()->route('admin.fabrication.units.index');
    }

    /**
     * Met à jour une unité
     */
    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:units,name,' . $unit->id,
            'abbreviation' => 'required|string|max:50|unique:units,abbreviation,' . $unit->id,
        ]);

        $unit->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => 'Unité mise à jour avec succès.']);
        }

        Session::flash('success', 'Unité mise à jour avec succès.');
        return redirect()->route('admin.fabrication.units.index');
    }

    /**
     * Supprime une unité
     */
    public function destroy(Request $request, Unit $unit)
    {
        // Vérifier si l'unité est utilisée par des ingrédients
        if ($unit->ingredients()->count() > 0) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Impossible de supprimer cette unité car elle est utilisée par des ingrédients.'], 422);
            }
            Session::flash('error', 'Impossible de supprimer cette unité car elle est utilisée par des ingrédients.');
            return redirect()->route('admin.fabrication.units.index');
        }

        $unit->delete();

        if ($request->ajax()) {
            return response()->json(['success' => 'Unité supprimée avec succès.']);
        }

        Session::flash('success', 'Unité supprimée avec succès.');
        return redirect()->route('admin.fabrication.units.index');
    }
}


