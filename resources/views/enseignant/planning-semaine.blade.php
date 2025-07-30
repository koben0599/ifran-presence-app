@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Planning de la Semaine</h1>
                <p class="text-gray-600 mt-2">Du {{ $lundi->format('d/m/Y') }} au {{ $vendredi->format('d/m/Y') }}</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('enseignant.emploi-du-temps') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Emploi du temps
                </a>
                <form method="GET" action="" class="inline">
                    <label for="semaine" class="mr-2 text-sm font-medium text-gray-700">Semaine :</label>
                    <select name="semaine" id="semaine" class="border rounded px-2 py-1" onchange="this.form.submit()">
                        @foreach($semainesPubliees as $s)
                            <option value="{{ $s['lundi'] }}" @if($lundi->format('Y-m-d') == $s['lundi']) selected @endif>
                                Du {{ \Carbon\Carbon::parse($s['lundi'])->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($s['vendredi'])->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <form method="POST" action="{{ route('enseignant.generer-seances') }}" class="inline">
                    @csrf
                    <input type="hidden" name="date_semaine" value="{{ $lundi->format('Y-m-d') }}">
                    <div class="flex items-center space-x-2">
                        <label class="flex items-center text-sm text-gray-700">
                            <input type="checkbox" name="force" value="1" class="mr-1">
                            Forcer
                        </label>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Régénérer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <p class="text-red-800">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <!-- Note explicative sur la régénération -->
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="text-sm text-blue-800 font-medium mb-1">Régénération des séances</p>
                <p class="text-sm text-blue-700">
                    La régénération conserve tous les cours assignés par les coordinateurs ou administrateurs.
                    Cochez "Forcer" pour écraser les séances existantes.
                </p>
            </div>
        </div>
    </div>

    <!-- Grille du planning moderne -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        @php
            $joursFrancais = [
                'Monday' => 'Lundi',
                'Tuesday' => 'Mardi',
                'Wednesday' => 'Mercredi',
                'Thursday' => 'Jeudi',
                'Friday' => 'Vendredi'
            ];
            $jourCourant = \Carbon\Carbon::now()->englishDayOfWeek;
        @endphp

        @foreach($joursSemaine as $jour)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden relative border border-gray-100 flex flex-col min-h-[320px]">
            <!-- En-tête du jour -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3 text-white flex justify-between items-center">
                <h3 class="text-lg font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke-width="2" />
                    </svg>
                    {{ $joursFrancais[$jour] }}
                </h3>
                @if($jourCourant == $jour)
                    <span class="bg-yellow-300 text-yellow-900 px-2 py-1 rounded text-xs font-bold animate-pulse">Aujourd'hui</span>
                @endif
            </div>

            <!-- Créneaux matin et après-midi -->
            <div class="p-4 flex-1 flex flex-col gap-4">
                @php
                    $seancesJour = $planningOrganise[$jour] ?? collect();
                    $seancesJour = $seancesJour->sortBy('date_debut');
                    // Créneaux fixes selon les besoins
                    $creneaux = [
                        'Matin' => ['09:00:00', '12:00:00'],
                        'Après-midi' => ['14:00:00', '17:00:00'],
                    ];
                @endphp
                @foreach($creneaux as $label => [$heureDebut, $heureFin])
                <div class="bg-gray-100 rounded-xl p-3 flex flex-col gap-2">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="inline-block px-2 py-1 rounded bg-blue-200 text-blue-900 text-xs font-bold">{{ $label }}</span>
                        <span class="text-xs text-gray-500">{{ substr($heureDebut,0,5) }} - {{ substr($heureFin,0,5) }}</span>
                    </div>
                    @php
                        $seancesCreneau = $seancesJour->filter(function($seance) use ($heureDebut, $heureFin) {
                            $debut = $seance->date_debut instanceof \Carbon\Carbon ? $seance->date_debut : \Carbon\Carbon::parse($seance->date_debut);
                            $heure = $debut->format('H:i:s');
                            return $heure >= $heureDebut && $heure < $heureFin;
                        })->sortBy('date_debut')->take(1); // Maximum 1 séance par créneau
                    @endphp
                    @if($seancesCreneau->count() > 0)
                        @foreach($seancesCreneau as $seanceCreneau)
                        <div class="border border-gray-200 rounded-lg p-3 bg-white hover:bg-blue-50 transition-shadow">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-bold text-blue-900 truncate">
                                        {{ $seanceCreneau->module->nom ?? 'Module non défini' }}
                                    </div>
                                    <div class="text-xs text-blue-700 font-medium">
                                        {{ $seanceCreneau->classe->nom ?? 'Classe non définie' }}
                                    </div>
                                </div>
                                <div class="ml-2 flex-shrink-0">
                                    @if($seanceCreneau->type === 'presentiel')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Présentiel
                                        </span>
                                    @elseif($seanceCreneau->type === 'elearning')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            E-learning
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            Workshop
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center text-xs text-gray-500 gap-3 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $seanceCreneau->date_debut->format('H:i') }} - {{ $seanceCreneau->date_fin->format('H:i') }}
                                </span>
                                @if($seanceCreneau->salle)
                                <span class="flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    {{ $seanceCreneau->salle }}
                                </span>
                                @endif
                            </div>

                            @if($seanceCreneau->commentaires)
                            <div class="text-xs text-gray-500 bg-gray-100 p-2 rounded mb-2">
                                <strong>Note :</strong> {{ Str::limit($seanceCreneau->commentaires, 50) }}
                            </div>
                            @endif

                            <div class="flex space-x-2 flex-wrap">
                            @php
                                $now = now();
                                $user = auth()->user();
                                $canSaisir = false;

                                // L'enseignant peut saisir les séances présentiel
                                if ($user->isEnseignant() && $seanceCreneau->type === 'presentiel' && $seanceCreneau->date_debut <= $now) {
                                    $canSaisir = true;
                                }

                                // Le coordinateur peut saisir les séances e-learning et workshop
                                if ($user->isCoordinateur() && in_array($seanceCreneau->type, ['elearning', 'workshop']) && $seanceCreneau->date_debut <= $now) {
                                    $canSaisir = true;
                                }

                                // L'admin peut saisir tous les types de séances
                                if ($user->hasRole('admin') && $seanceCreneau->date_debut <= $now) {
                                    $canSaisir = true;
                                }
                            @endphp
                            @if($canSaisir)
                                    <a href="{{ route('seances.saisie', $seanceCreneau->id) }}"
                                       class="bg-blue-600 text-white text-xs px-3 py-1 rounded hover:bg-blue-700 transition-colors">
                                        Saisir
                                    </a>
                                    <a href="{{ route('seances.saisie', $seanceCreneau->id) }}"
                                   class="bg-gray-200 text-gray-700 p-1 rounded text-xs hover:bg-gray-300 transition-colors"
                                   title="Voir détails">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                            @elseif($seanceCreneau->type === 'workshop' && $user->isCoordinateur())
                                <span class="bg-orange-100 text-orange-800 text-xs px-3 py-1 rounded font-medium">
                                    Workshop
                                </span>
                                <a href="{{ route('coordinateur.seances.presences', $seanceCreneau) }}"
                                   class="bg-orange-200 text-orange-700 p-1 rounded text-xs hover:bg-orange-300 transition-colors"
                                   title="Gérer workshop">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </a>
                            @elseif($seanceCreneau->type === 'elearning' && $user->isCoordinateur())
                                <span class="bg-purple-100 text-purple-800 text-xs px-3 py-1 rounded font-medium">
                                    E-learning
                                </span>
                                <a href="{{ route('coordinateur.seances.presences', $seanceCreneau) }}"
                                   class="bg-purple-200 text-purple-700 p-1 rounded text-xs hover:bg-purple-300 transition-colors"
                                   title="Gérer e-learning">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                        </div>
                        @endforeach
                    @else
                        <div class="flex flex-col justify-center items-center py-4 text-gray-400">
                            <svg class="mx-auto h-6 w-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-gray-500 text-xs mt-1">Aucune séance</p>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <!-- Statistiques de la semaine -->
    @php
        $user = auth()->user();
        $totalSeances = 0;
        $seancesPresentiel = 0;
        $seancesElearning = 0;
        $seancesWorkshop = 0;

        // Calculer les statistiques sur les séances réellement affichées dans le planning
        // (1 séance par créneau maximum)
        foreach($planningOrganise as $jour => $seancesJour) {
            $seancesJour = $seancesJour->sortBy('date_debut');

            // Créneaux fixes comme dans l'affichage
            $creneaux = [
                'Matin' => ['09:00:00', '12:00:00'],
                'Après-midi' => ['14:00:00', '17:00:00'],
            ];

            foreach($creneaux as $label => [$heureDebut, $heureFin]) {
                $seancesCreneau = $seancesJour->filter(function($seance) use ($heureDebut, $heureFin) {
                    $debut = $seance->date_debut instanceof \Carbon\Carbon ? $seance->date_debut : \Carbon\Carbon::parse($seance->date_debut);
                    $heure = $debut->format('H:i:s');
                    return $heure >= $heureDebut && $heure < $heureFin;
                })->sortBy('date_debut')->take(1); // Maximum 1 séance par créneau comme dans l'affichage

                if ($seancesCreneau->count() > 0) {
                    $seance = $seancesCreneau->first();
                    $totalSeances++;

                    if ($seance->type === 'presentiel') {
                        $seancesPresentiel++;
                    } elseif ($seance->type === 'elearning') {
                        $seancesElearning++;
                    } elseif ($seance->type === 'workshop') {
                        $seancesWorkshop++;
                    }
                }
            }
        }
    @endphp

    <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Statistiques de la Semaine</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total séances</p>
                        <p class="text-2xl font-bold">{{ $totalSeances }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-100">Présentiel</p>
                        <p class="text-2xl font-bold">{{ $seancesPresentiel }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-400 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-purple-100">E-learning</p>
                        <p class="text-2xl font-bold">{{ $seancesElearning }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-orange-400 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-orange-100">Workshop</p>
                        <p class="text-2xl font-bold">{{ $seancesWorkshop }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Animations personnalisées */
.card-hover {
    transition: all 0.3s ease;
}

.card-hover:hover {
    transform: translateY(-2px);
}

/* Responsive design */
@media (max-width: 768px) {
    .grid {
        grid-template-columns: 1fr;
    }
    .inline-flex.items-center.px-2.py-1.rounded-full.text-xs.font-medium {
        display: inline-block !important;
        margin-top: 0.25rem;
        margin-bottom: 0.25rem;
    }
}
</style>
@endsection
