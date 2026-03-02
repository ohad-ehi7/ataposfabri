<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.setting', compact('setting'));
    }



    public function addSetting(SettingRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $imageName = time() . '.' . $logo->getClientOriginalExtension();

            // Chemin de destination
            $destinationPath = public_path('assets/img/setting');

            // Créer le dossier s'il n'existe pas
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Déplacer le fichier
            $logo->move($destinationPath, $imageName);

            // Enregistrer le chemin relatif
            $data['logo'] = $imageName; // juste le nom du fichier


        }

        Setting::create($data);

        return redirect()->route('admin.settings.setting')
            ->with('success', 'Compagnie créés avec succès');
    }

    public function updateSetting(SettingRequest $request)
    {
        $setting = Setting::firstOrFail();
        $data = $request->validated();

        // Gestion du logo
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $imageName = time() . '.' . $logo->getClientOriginalExtension();

            // Chemin de destination
            $destinationPath = public_path('assets/img/setting');

            // Créer le dossier s'il n'existe pas
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Supprimer l'ancien logo s'il existe
            if ($setting->logo && file_exists($destinationPath . '/' . $setting->logo)) {
                unlink($destinationPath . '/' . $setting->logo);
            }

            // Déplacer le nouveau fichier
            $logo->move($destinationPath, $imageName);

            // Enregistrer le nom du fichier (sans le chemin)
            $data['logo'] = $imageName;
        } elseif ($request->has('remove_logo') && $setting->logo) {
            // Supprimer le logo si demandé
            $oldPath = public_path('assets/img/setting/' . $setting->logo);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            $data['logo'] = null;
        }

        $setting->update($data);

        return redirect()->route('admin.settings.setting')
            ->with('success', 'Compagnie mis à jour avec succès');
    }
    public function deleteLogo(Request $request)
    {
        $setting = Setting::firstOrFail();

        if ($setting->logo) {
            $logoPath = public_path('assets/img/setting/' . $setting->logo);

            // Vérifier que le fichier existe avant suppression
            if (file_exists($logoPath) && is_file($logoPath)) {
                unlink($logoPath);
            }

            $setting->update(['logo' => null]);
        }

        return response()->json(['success' => true, 'message' => 'Logo supprimé avec succès']);
    }
    // app/Http/Controllers/Admin/SettingController.php
public function toggleCashback(Request $request)
{
    try {
        $setting = Setting::first();
        if (!$setting) {
            return response()->json(['success' => false, 'message' => 'Paramètres introuvables.']);
        }

        // Inverser la valeur
        $setting->cashback_enabled = !$setting->cashback_enabled;
        $setting->save();

        return response()->json([
            'success' => true,
            'cashback_enabled' => $setting->cashback_enabled,
            'message' => $setting->cashback_enabled ? 'Cashback activé' : 'Cashback désactivé'
        ]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
}
