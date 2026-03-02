<?php

namespace App\Http\Controllers\Admin;

use App\Models\Shift;
use App\Models\Employee;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleRequest;

class ScheduleController extends Controller
{
    /**
     * Affiche la liste de tous les horaires (schedules)
     * avec les employés disponibles (sauf ceux du DevTeam - role_id = 4)
     * et tous les shifts pour les formulaires de création/édition
     * 
     * @return \Illuminate\View\View Vue admin.schedule.schedule
     */
    public function index()
    {
        // Récupère tous les horaires avec leurs relations (utilisateur, rôle, employé, shift)
        $allSchedule = Schedule::with(['user.role', 'employee', 'shift'])->get();

        // Récupère tous les employés SAUF ceux du DevTeam (role_id = 4)
        // via une requête avec contrainte sur la relation user
        $allEmployee = Employee::whereHas('user', function($query) {
            $query->where('role_id', '!=', 4);
        })->get();

        // Récupère tous les shifts (créneaux horaires) disponibles
        $allShift = Shift::all();

        // Retourne la vue avec les données nécessaires
        return view('admin.schedule.schedule', compact('allSchedule', 'allEmployee', 'allShift'));
    }

    /**
     * Crée un nouvel horaire (schedule)
     * Utilise le ScheduleRequest pour la validation des données
     * 
     * @param ScheduleRequest $request Données validées du formulaire
     * @return \Illuminate\Http\JsonResponse Réponse JSON avec succès/erreur
     */
    public function setSchedule(ScheduleRequest $request)
    {
        try {
            // Crée un nouvel horaire avec les données validées
            $schedule = Schedule::create($request->validated());
            
            // Retourne une réponse JSON de succès avec les données créées
            return response()->json([
                'success' => true,
                'message' => 'Schedule added successfully',
                'data' => $schedule
            ], 200);
            
        } catch (\Exception $e) {
            // En cas d'erreur, retourne une réponse JSON d'erreur avec le message
            return response()->json([
                'success' => false,
                'message' => 'Failed to create schedule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Met à jour un horaire existant
     * Vérifie d'abord l'existence de l'horaire, de l'employé et du shift
     * 
     * @param ScheduleRequest $request Données validées du formulaire
     * @return \Illuminate\Http\JsonResponse Réponse JSON avec succès/erreur
     */
    public function updateSchedule(ScheduleRequest $request)
    {
        try {
            // Recherche l'horaire à mettre à jour, retourne 404 si non trouvé
            $schedule = Schedule::findOrFail($request->id);

            // Vérifie si l'employé sélectionné existe
            $employee = Employee::find($request->employee_id);
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'errors' => ['employee_id' => 'Selected employee does not exist']
                ], 422); // Statut 422: Unprocessable Entity
            }

            // Vérifie si le shift sélectionné existe
            $shift = Shift::find($request->shift_id);
            if (!$shift) {
                return response()->json([
                    'success' => false,
                    'errors' => ['shift_id' => 'Selected shift does not exist']
                ], 422);
            }

            // Récupère les données validées
            $data = $request->validated();

            // Si l'ID utilisateur est fourni, l'ajoute aux données
            if ($request->has('user_id')) {
                $data['user_id'] = $request->input('user_id');
            }

            // Met à jour l'horaire avec les nouvelles données
            $schedule->update($data);

            // Retourne une réponse JSON de succès
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            // En cas d'erreur, retourne une réponse JSON d'erreur
            return response()->json([
                'success' => false,
                'errors' => ['message' => 'Failed to update schedule. Please try again.']
            ], 500); // Statut 500: Internal Server Error
        }
    }

    /**
     * Supprime un horaire (schedule)
     * 
     * @param Request $request Contient l'ID de l'horaire à supprimer
     * @return \Illuminate\Http\JsonResponse Réponse JSON avec succès/erreur
     */
    public function delSchedule(Request $request)
    {
        // Recherche l'horaire par son ID
        $schedule = Schedule::find($request->schedule_id);

        // Si l'horaire n'existe pas, retourne une erreur 404
        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404); // Statut 404: Not Found
        }

        // Supprime l'horaire de la base de données
        $schedule->delete();

        // Retourne une réponse JSON de succès
        return response()->json([
            'success' => true,
            'message' => 'Schedule deleted successfully'
        ]);
    }
}