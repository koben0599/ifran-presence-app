@extends('layouts.app')

@section('content')
@php
    $joursSemaine = ['lundi','mardi','mercredi','jeudi','vendredi'];
    $types = ['presentiel' => 'Présentiel', 'distanciel' => 'Distanciel', 'hybride' => 'Hybride'];
    $filtreJour = request('jour', '');
    $filtreType = request('type', '');
@endphp

<div class="container mx-auto px-4 py-8">
    <!-- En-tête avec sélecteur de semaine -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-indigo-900">Planification des Emplois du Temps</h1>
                <p class="text-gray-600 mt-2">Planification hebdomadaire des cours pour vos classes</p>
                @if($semaineDebut && $semaineFin)
                    <p class="text-lg font-bold text-indigo-700 mt-1">
                        Semaine du {{ \Carbon\Carbon::parse($semaineDebut)->format('d/m/Y') }}
                        au {{ \Carbon\Carbon::parse($semaineFin)->format('d/m/Y') }}
                    </p>
                @else
                    <p class="text-sm text-gray-500 mt-1">Aucune semaine publiée</p>
                @endif

                @include('admin.emplois._semaine_selector')
            </div>
            <div class="flex items-center space-x-4">
                <form action="{{ route('coordinateur.emplois.generer-seances') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Générer les séances
                    </button>
                </form>
                <a href="{{ route('coordinateur.emplois.create', array_filter([
                    'date_debut_semaine' => $semaineDebut ? \Carbon\Carbon::parse($semaineDebut)->format('Y-m-d') : null,
                    'date_fin_semaine' => $semaineFin ? \Carbon\Carbon::parse($semaineFin)->format('Y-m-d') : null,
                    'semaine_affichee' => $semaineDebut ? \Carbon\Carbon::parse($semaineDebut)->format('Y-m-d') : null
                ])) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Ajouter un créneau
                </a>
            </div>
        </div>
    </div>

    <!-- Résumé visuel de la semaine -->
    @if($semaineDebut && $semaineFin)
    <div class="mb-8 grid grid-cols-1 md:grid-cols-5 gap-4">
        @foreach(['lundi','mardi','mercredi','jeudi','vendredi'] as $jour)
            <div class="bg-gradient-to-br from-blue-100 to-indigo-100 rounded-xl shadow p-4 flex flex-col items-center">
                <div class="text-lg font-bold text-indigo-800 mb-1 capitalize">{{ $jour }}</div>
                @php
                    // Compter les emplois du temps planifiés pour ce jour
                    $nbEmplois = collect($emploisParClasse)
                        ->flatMap(function($data) use ($jour) {
                            return $data['emplois']->get($jour, collect());
                        })
                        ->count();

                    // Essayer de compter les séances générées aussi
                    $jourMapping = [
                        'lundi' => 1,
                        'mardi' => 2,
                        'mercredi' => 3,
                        'jeudi' => 4,
                        'vendredi' => 5
                    ];

                    $jourNum = $jourMapping[$jour];
                    $dateJour = \Carbon\Carbon::parse($semaineDebut)->addDays($jourNum - 1);

                    $nbSeances = \App\Models\Seance::where('date_debut', '>=', $dateJour->startOfDay())
                        ->where('date_debut', '<', $dateJour->endOfDay())
                        ->count();

                    // Afficher les séances si elles existent, sinon les emplois planifiés
                    $nbAfficher = $nbSeances > 0 ? $nbSeances : $nbEmplois;
                @endphp
                <div class="text-3xl font-extrabold text-indigo-700">{{ $nbAfficher }}</div>
                <div class="text-xs text-gray-500">séance{{ $nbAfficher > 1 ? 's' : '' }}</div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- Messages de succès/erreur -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4" id="success-message">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
                @if(session('new_emploi_details'))
                    @php $details = session('new_emploi_details'); @endphp
                    <p class="text-green-700 text-sm mt-1">
                        Détails: {{ ucfirst($details['jour']) }} {{ $details['heure_debut'] }}-{{ $details['heure_fin'] }} - {{ $details['module'] }}
                    </p>
                @endif
            </div>
        </div>
    </div>
    <script>
        // Forcer le rafraîchissement de la page après 2 secondes pour afficher le nouveau cours
        setTimeout(function() {
            window.location.reload();
        }, 2000);
    </script>
    @endif

    @if(session('refresh'))
    <script>
        // Rafraîchissement immédiat si demandé
        setTimeout(function() {
            window.location.reload();
        }, 1000);
    </script>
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

    <!-- Navigation par classe avec onglets - Fixe pendant le scroll -->
    <div class="sticky top-20 z-10 mb-6 bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="border-b border-gray-200">
            <div class="overflow-x-auto">
                <nav class="flex space-x-4 px-6 min-w-max" aria-label="Tabs">
                    <button class="classe-tab active py-4 px-3 border-b-2 border-blue-500 font-medium text-sm text-blue-600 whitespace-nowrap flex-shrink-0"
                            data-classe="all">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Toutes les classes
                            <span class="ml-2 bg-blue-100 text-blue-600 py-0.5 px-2.5 rounded-full text-xs font-medium">
                                {{ collect($emploisParClasse)->flatMap(fn($data) => $data['emplois']->flatMap(fn($c) => $c))->count() }}
                            </span>
                        </span>
                    </button>
                    @foreach($classes as $classe)
                        @php
                            $emploisCount = isset($emploisParClasse[$classe->id])
                                ? $emploisParClasse[$classe->id]['emplois']->flatMap(fn($c) => $c)->count()
                                : 0;
                        @endphp
                        <button class="classe-tab py-4 px-3 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap flex-shrink-0 transition-colors duration-200"
                                data-classe="{{ $classe->id }}">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                {{ $classe->nom }}
                                <span class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2.5 rounded-full text-xs font-medium">
                                    {{ $emploisCount }}
                                </span>
                            </span>
                        </button>
                    @endforeach
                </nav>
            </div>
        </div>
    </div>

    <!-- Filtres - Fixes pendant le scroll -->
    <div class="sticky top-32 z-10 mb-6 bg-white rounded-lg shadow p-4">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700">Filtrer par jour :</label>
                <select id="filtre-jour" class="border border-gray-300 rounded-md px-3 py-1 text-sm">
                    <option value="">Tous les jours</option>
                    @foreach($joursSemaine as $jour)
                        <option value="{{ $jour }}" {{ $filtreJour === $jour ? 'selected' : '' }}>{{ ucfirst($jour) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700">Filtrer par type :</label>
                <select id="filtre-type" class="border border-gray-300 rounded-md px-3 py-1 text-sm">
                    <option value="">Tous les types</option>
                    @foreach($types as $key => $type)
                        <option value="{{ $key }}" {{ $filtreType === $key ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <button onclick="reinitialiserFiltres()" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200 transition-colors">
                Réinitialiser les filtres
            </button>
        </div>
    </div>

    <!-- Contenu des emplois du temps par classe -->
    <div class="space-y-8">
        @foreach($classes as $classe)
            @php $emplois = $emploisParClasse[$classe->id] ?? null; @endphp
            <div class="classe-section" data-classe="{{ $classe->id }}">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <h2 class="text-xl font-bold text-white">{{ $classe->nom }}</h2>
                                <span class="ml-3 bg-white bg-opacity-20 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $emplois ? $emplois['emplois']->flatMap(fn($c) => $c)->count() : 0 }} créneaux
                                </span>
                            </div>
                            <a href="{{ route('coordinateur.emplois.create', array_filter([
                                'classe_id' => $classe->id,
                                'date_debut_semaine' => $semaineDebut ? \Carbon\Carbon::parse($semaineDebut)->format('Y-m-d') : null,
                                'date_fin_semaine' => $semaineFin ? \Carbon\Carbon::parse($semaineFin)->format('Y-m-d') : null,
                                'semaine_affichee' => $semaineDebut ? \Carbon\Carbon::parse($semaineDebut)->format('Y-m-d') : null
                            ])) }}" class="inline-flex items-center px-3 py-2 bg-white bg-opacity-20 text-white text-sm rounded-lg hover:bg-opacity-30 transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                {{ isset($emplois[$classe->id]) ? 'Modifier la semaine' : 'Planifier la semaine' }}
                            </a>
                        </div>
                    </div>
                    @include('partials.table-creneaux', [
                        'emplois' => $emplois,
                        'joursSemaine' => $joursSemaine,
                        'classeId' => $classe->id
                    ])
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal pour générer les séances -->
<div id="genererModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Générer les séances</h3>
            <p class="text-sm text-gray-500 mb-4">Générer automatiquement les séances pour la semaine courante</p>
            <div class="flex justify-end space-x-3">
                <button onclick="closeGenererModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                    Annuler
                </button>
                <form action="{{ route('coordinateur.emplois.generer-seances') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Générer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Gestion des onglets de classe
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.classe-tab');
    const sections = document.querySelectorAll('.classe-section');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const classeId = this.getAttribute('data-classe');

            // Mettre à jour les onglets
            tabs.forEach(t => {
                t.classList.remove('active', 'border-blue-500', 'text-blue-600');
                t.classList.add('border-transparent', 'text-gray-500');
            });
            this.classList.add('active', 'border-blue-500', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');

            // Afficher/masquer les sections
            sections.forEach(section => {
                if (classeId === 'all' || section.getAttribute('data-classe') === classeId) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });
});

// Gestion des filtres
document.getElementById('filtre-jour').addEventListener('change', function() {
    const jour = this.value;
    const type = document.getElementById('filtre-type').value;
    const url = new URL(window.location);

    if (jour) url.searchParams.set('jour', jour);
    else url.searchParams.delete('jour');

    if (type) url.searchParams.set('type', type);
    else url.searchParams.delete('type');

    window.location.href = url.toString();
});

document.getElementById('filtre-type').addEventListener('change', function() {
    const type = this.value;
    const jour = document.getElementById('filtre-jour').value;
    const url = new URL(window.location);

    if (type) url.searchParams.set('type', type);
    else url.searchParams.delete('type');

    if (jour) url.searchParams.set('jour', jour);
    else url.searchParams.delete('jour');

    window.location.href = url.toString();
});

function reinitialiserFiltres() {
    const url = new URL(window.location);
    url.searchParams.delete('jour');
    url.searchParams.delete('type');
    window.location.href = url.toString();
}

// Modal pour générer les séances
function openGenererModal() {
    document.getElementById('genererModal').classList.remove('hidden');
}

function closeGenererModal() {
    document.getElementById('genererModal').classList.add('hidden');
}
</script>
@endsection
