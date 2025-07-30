<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CoordinateurClasseMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Si l'utilisateur n'est pas connecté ou n'est pas un coordinateur, passer au middleware suivant
        if (!$user || $user->role !== 'coordinateur') {
            return $next($request);
        }

        // Récupérer les IDs des classes du coordinateur
        $classeIds = $user->classes()->pluck('classes.id')->toArray();

        // Si le coordinateur n'a aucune classe assignée, refuser l'accès
        if (empty($classeIds)) {
            abort(403, 'Vous n\'avez aucune classe assignée. Contactez l\'administrateur.');
        }

        // Ajouter les IDs des classes à la requête pour utilisation dans le contrôleur
        $request->attributes->set('coordinateur_classe_ids', $classeIds);

        return $next($request);
    }
}
