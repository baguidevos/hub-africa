<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureFormCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est authentifié en tant qu'entrepreneur
        if (Auth::guard('entrepreneur')->check()) {
            $entrepreneur = Auth::guard('entrepreneur')->user();
            
            // Vérifier si l'entrepreneur doit remplir un formulaire
            if ($entrepreneur->doitRemplirUnFormulaire()) {
                // Récupérer la demande en attente
                $pendingDemande = $entrepreneur->aPendingFormulaire();
                
                // Routes autorisées même avec formulaire en attente
                $allowedRoutes = [
                    'filament.entrepreneur.pages.complete-form',
                    'filament.entrepreneur.auth.logout',
                    'filament.entrepreneur.auth.profile',
                ];
                
                // Si l'utilisateur n'est pas déjà sur la page de formulaire, le rediriger
                if (!in_array($request->route()->getName(), $allowedRoutes)) {
                    return redirect()->route('filament.entrepreneur.pages.complete-form', [
                        'demande' => $pendingDemande->id
                    ]);
                }
            }
        }
        
        return $next($request);
    }
}
