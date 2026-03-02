<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Le trait AuthenticatesUsers fournit
     * toute la logique standard d’authentification Laravel
     * (login, logout, redirections, etc.).
     */
    use AuthenticatesUsers;

    /**
     * URL de redirection par défaut après une connexion réussie.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Constructeur
     *
     * - Empêche les utilisateurs déjà connectés
     *   d’accéder aux pages de connexion
     * - Autorise uniquement la méthode logout
     *   pour les utilisateurs authentifiés
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Affiche la page de connexion
     *
     * - Si l’utilisateur est déjà authentifié,
     *   il est redirigé vers le dashboard
     * - Sinon, la vue de login est affichée
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }

        return view('auth.login');
    }

    /**
     * Gère le processus de connexion utilisateur
     *
     * Étapes :
     * 1. Validation des champs email et mot de passe
     * 2. Vérification de l’existence de l’utilisateur
     * 3. Vérification d’une session active existante
     *    (empêche la connexion simultanée sur plusieurs postes)
     * 4. Tentative d’authentification
     * 5. Vérification du statut et du rôle
     */
    public function login(Request $request)
    {
        /**
         * Validation des données envoyées par le formulaire
         * - Email obligatoire et valide
         * - Mot de passe obligatoire
         */
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ],
            'password' => 'required|string',
        ]);

        // Redirection avec erreurs si validation échoue
        if ($validator->fails()) {
            return redirect()
                ->route('login')
                ->withErrors($validator)
                ->withInput();
        }

        /**
         * Vérifie si l’utilisateur existe dans la base de données
         * avant toute tentative d’authentification
         */
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return redirect()
                ->route('login')
                ->with('error', 'Email ou mot de passe incorrect.');
        }

        /**
         * Vérifie si l’utilisateur possède déjà
         * une session active dans la table sessions
         *
         * Objectif : empêcher une connexion simultanée
         * depuis plusieurs postes
         */
        $existingSession = DB::table('sessions')
            ->where('user_id', $user->id)
            ->first();

        if ($existingSession) {
            return redirect()
                ->route('login')
                ->with('error', 'This user is already logged in on another station');
        }

        /**
         * Tentative d’authentification avec email et mot de passe
         */
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {

            $user = Auth::user();

            /**
             * Si le compte est désactivé (status = 0),
             * on force la déconnexion
             */
            if ($user->status == 0) {
                Auth::logout();

                return redirect()
                    ->route('login')
                    ->with('error', 'OOPS! Access Denied');
            }

            /**
             * Redirection selon le rôle de l’utilisateur
             * - role_id = 3 → interface POS
             * - autres rôles → dashboard principal
             */
            // if ($user->role_id == 3) {

            //     return redirect()->route('admin.pos.index');
            // }
            // VÉRIFICATION SPÉCIFIQUE POUR LES CAISSIERS (role_id == 3)
            if ($user->role_id == 3) {
                // Vérifier si les paramètres de l'entreprise sont configurés
                $hasSettings = Setting::exists();
                if (! $hasSettings) {
                    Auth::logout();

                    return redirect()
                        ->route('login')
                        ->with('error', '⚠️ Company settings are not configured. Please contact the superadmin to configure settings before accessing the POS.');
                }

                // Toutes les vérifications sont passées, rediriger vers le POS
                return redirect()->route('admin.pos.index');
            }

            return redirect('dashboard')
                ->with('success', 'Login successful!');
        }

        /**
         * Échec d’authentification
         */
        return redirect()
            ->route('login')
            ->with('error', 'Email ou mot de passe incorrect.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Déconnexion réussie !');
    }
}
