<div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
    <!-- En-tête -->
    <div class="relative h-32 bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center">
        <div class="text-center text-white">
            <h3 class="text-lg font-semibold">
                {{ $seance->type_francais ?? 'Cours' }}
            </h3>
            <p class="text-sm text-blue-100">{{ $seance->salle ?? 'En ligne / Salle non définie' }}</p>
        </div>

        <!-- Badge (utilise les accessors du modèle) -->
        <div class="absolute top-3 right-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $seance->couleur_statut }}">
                {{ $seance->statut }}
            </span>
        </div>
    </div>

    <!-- Corps -->
    <div class="p-5">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">
            {{ $seance->module->nom ?? 'Module non défini' }}
        </h3>
        <p class="text-sm text-gray-600 mb-3">
            {{ $seance->classe->nom ?? 'Classe non définie' }}
        </p>

        <!-- Horaires (utilise les accessors du modèle) -->
        <div class="flex items-center text-gray-600 text-sm mb-3">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ $seance->debut_formate }} - {{ $seance->fin_formate }}</span>
        </div>

        <!-- Actions -->
        <div class="flex items-center space-x-3">
            @if($seance->canSaisir(auth()->user()))
                <a href="{{ route('enseignant.saisir-presence', $seance->id) }}"
                   class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-md btn-primary text-sm">
                    Saisir présence
                </a>
            @else
                <span class="flex-1 bg-gray-100 text-gray-600 text-center py-2 px-4 rounded-md text-sm">
                    Non disponible
                </span>
            @endif
        </div>
    </div>
</div>
