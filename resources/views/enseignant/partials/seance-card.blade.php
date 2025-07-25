<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <!-- Image dynamique selon le type de cours -->
    <div class="h-48 bg-gradient-to-br relative overflow-hidden">
        @if($seance->type === 'presentiel')
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                <div class="text-center text-white">
                    <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <h3 class="text-xl font-bold">Cours Présentiel</h3>
                    <p class="text-blue-100">En salle de classe</p>
                </div>
            </div>
        @elseif($seance->type === 'elearning')
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center">
                <div class="text-center text-white">
                    <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5l-1 1v2h8v-2l-1-1h5c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 12H3V5h18v10z"/>
                    </svg>
                    <h3 class="text-xl font-bold">E-Learning</h3>
                    <p class="text-purple-100">Cours en ligne</p>
                </div>
            </div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-orange-500 to-orange-700 flex items-center justify-center">
                <div class="text-center text-white">
                    <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                    <h3 class="text-xl font-bold">Workshop</h3>
                    <p class="text-orange-100">Exercices pratiques</p>
                </div>
            </div>
        @endif
        <!-- Badge de statut sur l'image -->
        <div class="absolute top-4 right-4 flex flex-col items-end space-y-1">
            @php
                $dateDebut = \Carbon\Carbon::parse($seance->date_debut);
                $dateFin = \Carbon\Carbon::parse($seance->date_fin);
                $now = \Carbon\Carbon::now();
            @endphp
            @if($seance->etat === 'annulee')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 shadow-lg">Annulée</span>
            @elseif($seance->etat === 'reportee')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 shadow-lg">Reportée</span>
            @else
                @if($dateDebut <= $now && $dateFin >= $now)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 shadow-lg">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        En cours
                    </span>
                @elseif($dateDebut > $now)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 shadow-lg">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        À venir
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 shadow-lg">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Terminée
                    </span>
                @endif
            @endif
        </div>
    </div>
    <!-- Contenu de la carte -->
    <div class="p-6">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900 mb-1">
                    {{ $seance->module->nom ?? 'Module non défini' }}
                </h3>
                <p class="text-sm text-gray-600">
                    {{ $seance->classe->nom ?? 'Classe non définie' }}
                </p>
            </div>
        </div>
        <!-- Type de cours avec icône -->
        <div class="flex items-center mb-3">
            @if($seance->type === 'presentiel')
                <div class="flex items-center text-blue-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">Présentiel</span>
                </div>
            @elseif($seance->type === 'elearning')
                <div class="flex items-center text-purple-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm font-medium">E-learning</span>
                </div>
            @else
                <div class="flex items-center text-orange-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"></path>
                    </svg>
                    <span class="text-sm font-medium">Workshop</span>
                </div>
            @endif
        </div>
        <!-- Horaires -->
        <div class="flex items-center text-gray-600 text-sm mb-2">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ $dateDebut->format('d/m/Y') }}</span>
            <span class="mx-2">•</span>
            <span>{{ $dateDebut->format('H:i') }} - {{ $dateFin->format('H:i') }}</span>
        </div>
        @if($seance->salle)
        <div class="flex items-center text-gray-600 text-sm mb-4">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <span>{{ $seance->salle }}</span>
        </div>
        @endif
        <!-- Actions -->
        <div class="flex space-x-3">
            @php
                $user = auth()->user();
                $canSaisir = false;
                // L'enseignant ne peut saisir que les séances présentiel
                if ($user->isEnseignant() && $seance->type === 'presentiel' && $dateDebut <= $now && $seance->etat === 'normale') {
                    $canSaisir = true;
                }
                // Le coordinateur peut saisir e-learning et workshop
                if ($user->isCoordinateur() && in_array($seance->type, ['elearning', 'workshop']) && $dateDebut <= $now && $seance->etat === 'normale') {
                    $canSaisir = true;
                }
            @endphp
            @if($canSaisir)
                <a href="{{ route('seances.saisie', $seance->id) }}"
                   class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Saisir présence
                </a>
            @elseif($seance->etat === 'annulee')
                <span class="flex-1 bg-red-100 text-red-800 text-center py-2 px-4 rounded-lg flex items-center justify-center text-sm">Séance annulée</span>
            @elseif($seance->etat === 'reportee')
                <span class="flex-1 bg-yellow-100 text-yellow-800 text-center py-2 px-4 rounded-lg flex items-center justify-center text-sm">Séance reportée</span>
            @elseif($dateDebut > $now)
                <button disabled class="flex-1 bg-gray-300 text-gray-500 text-center py-2 px-4 rounded-lg cursor-not-allowed flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Pas encore commencé
                </button>
            @else
                <span class="flex-1 bg-yellow-100 text-yellow-800 text-center py-2 px-4 rounded-lg flex items-center justify-center text-sm">Saisie non autorisée</span>
            @endif
            {{-- L'enseignant ne doit pas voir le bouton "vue" pour e-learning et workshop --}}
            @if($user->isEnseignant() && $seance->type === 'presentiel')
                <a href="{{ route('seances.saisie', $seance->id) }}"
                   class="bg-gray-200 text-gray-700 p-2 rounded-lg hover:bg-gray-300 transition-colors duration-200"
                   title="Voir les détails">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </a>
            @endif
        </div>
        @if($dateDebut <= $now && !$canSaisir)
            <div class="mt-3 p-2 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-xs text-yellow-800">
                    <strong>Info :</strong>
                    @if($user->isEnseignant())
                        Seuls les coordinateurs peuvent saisir les présences pour les cours {{ $seance->type }}.
                    @else
                        Vous ne pouvez saisir que les cours e-learning et workshop.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
