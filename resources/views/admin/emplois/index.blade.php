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
                <h1 class="text-3xl font-bold text-indigo-900">Emplois du Temps - Semaine publiée</h1>
                <p class="text-gray-600 mt-2">Planification hebdomadaire des cours par classe</p>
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
                <a href="{{ route('admin.emplois.create', array_filter([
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
                    $nbCours = collect($emploisParClasse)
                        ->flatMap(function($data) use ($jour) {
                            return $data['emplois']->get($jour, collect());
                        })
                        ->count();
                @endphp
                <div class="text-3xl font-extrabold text-indigo-700">{{ $nbCours }}</div>
                <div class="text-xs text-gray-500">créneau{{ $nbCours > 1 ? 'x' : '' }}</div>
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
        // Forcer le rafraîchissement de la page après 3 secondes pour afficher le nouveau cours
        setTimeout(function() {
            window.location.reload();
        }, 3000);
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
            <label class="text-sm font-medium text-gray-700">Filtrer par jour :</label>
            <select id="jourFilter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="" {{ request('jour') == '' ? 'selected' : '' }}>Tous les jours</option>
                <option value="lundi" {{ request('jour') == 'lundi' ? 'selected' : '' }}>Lundi</option>
                <option value="mardi" {{ request('jour') == 'mardi' ? 'selected' : '' }}>Mardi</option>
                <option value="mercredi" {{ request('jour') == 'mercredi' ? 'selected' : '' }}>Mercredi</option>
                <option value="jeudi" {{ request('jour') == 'jeudi' ? 'selected' : '' }}>Jeudi</option>
                <option value="vendredi" {{ request('jour') == 'vendredi' ? 'selected' : '' }}>Vendredi</option>
            </select>

            <label class="text-sm font-medium text-gray-700">Filtrer par type :</label>
            <select id="typeFilter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="" {{ request('type') == '' ? 'selected' : '' }}>Tous les types</option>
                <option value="presentiel" {{ request('type') == 'presentiel' ? 'selected' : '' }}>Présentiel</option>
                <option value="elearning" {{ request('type') == 'elearning' ? 'selected' : '' }}>E-learning</option>
                <option value="workshop" {{ request('type') == 'workshop' ? 'selected' : '' }}>Workshop</option>
            </select>

            <button id="resetFilters" class="text-sm text-gray-500 hover:text-gray-700 underline">
                Réinitialiser les filtres
            </button>
        </div>
    </div>

    <!-- Liste des emplois du temps -->
    @foreach($emploisParClasse as $classeId => $data)
        @php
            $classe = $data['classe'];
            $emplois = $data['emplois'];
            $periodes = [
                'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
                'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
            ];


        @endphp
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-10 border border-blue-100 classe-section" data-classe="{{ $classeId }}">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4 text-white flex items-center justify-between">
                <h2 class="text-2xl font-bold tracking-wide">{{ $classe->nom }}</h2>
                <a href="{{ route('admin.emplois.create', array_filter([
                    'classe_id' => $classeId,
                    'date_debut_semaine' => $semaineDebut ? \Carbon\Carbon::parse($semaineDebut)->format('Y-m-d') : null,
                    'date_fin_semaine' => $semaineFin ? \Carbon\Carbon::parse($semaineFin)->format('Y-m-d') : null
                ])) }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    {{ isset($emplois[$classe->id]) ? 'Modifier la semaine' : 'Planifier la semaine' }}
                </a>
            </div>
            @include('partials.table-creneaux', [
                'emplois' => $emplois,
                'joursSemaine' => $joursSemaine,
                'classeId' => $classeId
            ])
        </div>
    @endforeach
</div>

<!-- Historique des emplois du temps publiés par classe -->
<div class="container mx-auto px-4 py-8 mt-12">
    <h2 class="text-2xl font-bold text-indigo-900 mb-6">Historique des emplois du temps publiés</h2>
    @foreach($classes as $classe)
        <div class="mb-10">
            <h3 class="text-xl font-semibold text-blue-700 mb-2">{{ $classe->nom }}</h3>
            @php $histos = $historiquesParClasse[$classe->id] ?? collect(); @endphp
            @if($histos->isEmpty())
                <p class="text-gray-400 italic mb-4">Aucun emploi du temps publié pour cette classe.</p>
            @else
                @foreach($histos as $periode => $emplois)
                    @php
                        [$debut, $fin] = explode('|', $periode);
                        $debut = \Carbon\Carbon::parse($debut);
                        $fin = \Carbon\Carbon::parse($fin);
                    @endphp
                    <div class="mb-4 border border-gray-200 rounded-lg shadow-sm">
                        <div class="bg-gray-50 px-4 py-2 flex items-center justify-between">
                            <span class="font-medium text-gray-800">Semaine du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</span>
                            <span class="text-xs text-gray-500">Publication : {{ $emplois->first()->date_publication ? $emplois->first()->date_publication->format('d/m/Y H:i') : '-' }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Jour</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Heure</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Module</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Enseignant</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Type</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-700 uppercase">Salle</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($emplois->sortBy([['jour_semaine','asc'],['heure_debut','asc']]) as $emploi)
                                        <tr>
                                            <td class="px-4 py-2">{{ ucfirst($emploi->jour_semaine) }}</td>
                                            <td class="px-4 py-2">{{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}</td>
                                            <td class="px-4 py-2">{{ $emploi->module->nom ?? '-' }}</td>
                                            <td class="px-4 py-2">{{ $emploi->enseignant->prenom ?? '' }} {{ $emploi->enseignant->nom ?? '' }}</td>
                                            <td class="px-4 py-2">{{ ucfirst($emploi->type) }}</td>
                                            <td class="px-4 py-2">{{ $emploi->salle }}</td>
                                </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
                    </div>
                @endforeach
            @endif
        </div>
    @endforeach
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
                <form action="{{ route('emplois.generer-seances') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Générer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour générer les séances depuis les emplois du temps -->
<div id="genererSeancesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Générer les séances depuis les emplois du temps</h3>
            <p class="text-sm text-gray-500 mb-4">Générer automatiquement les séances à partir des emplois du temps publiés</p>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Semaine :</label>
                <input type="date" id="semaineSeances" name="semaine"
                       value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" id="forceSeances" name="force" class="mr-2">
                    <span class="text-sm text-gray-700">Forcer la régénération (écraser les séances existantes)</span>
                </label>
            </div>
            <div class="flex justify-end space-x-3">
                <button onclick="closeGenererSeancesModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                    Annuler
                </button>
                <form action="{{ route('admin.emplois.generer-seances-from-edt') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="semaine" id="semaineSeancesHidden">
                    <input type="hidden" name="force" id="forceSeancesHidden">
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Générer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script section -->
<script>
    // Navigation par onglets
    document.querySelectorAll('.classe-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            // Retirer la classe active de tous les onglets
            document.querySelectorAll('.classe-tab').forEach(t => {
                t.classList.remove('active', 'border-blue-500', 'text-blue-600');
                t.classList.add('border-transparent', 'text-gray-500');
            });

            // Ajouter la classe active à l'onglet cliqué
            this.classList.add('active', 'border-blue-500', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');

            // Afficher/masquer les sections
            const classeId = this.dataset.classe;
            document.querySelectorAll('.classe-section').forEach(section => {
                if (classeId === 'all' || section.dataset.classe === classeId) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });

    // Affichage initial
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.classe-section').forEach(section => {
            section.style.display = 'block';
        });
    });

    // Filtres dynamiques
    function updateFilters() {
        const jour = document.getElementById('jourFilter').value;
        const type = document.getElementById('typeFilter').value;
        let params = new URLSearchParams(window.location.search);
        if (jour) {
            params.set('jour', jour);
        } else {
            params.delete('jour');
        }
        if (type) {
            params.set('type', type);
        } else {
            params.delete('type');
        }
        window.location.search = params.toString();
    }

    document.getElementById('jourFilter').addEventListener('change', updateFilters);
    document.getElementById('typeFilter').addEventListener('change', updateFilters);

    document.getElementById('resetFilters').addEventListener('click', function() {
        document.getElementById('jourFilter').value = '';
        document.getElementById('typeFilter').value = '';
        let params = new URLSearchParams(window.location.search);
        params.delete('jour');
        params.delete('type');
        window.location.search = params.toString();
    });

    // Modal functions
    function openGenererModal() {
        document.getElementById('genererModal').classList.remove('hidden');
    }
    function closeGenererModal() {
        document.getElementById('genererModal').classList.add('hidden');
    }
    function openGenererSeancesModal() {
        document.getElementById('genererSeancesModal').classList.remove('hidden');
    }
    function closeGenererSeancesModal() {
        document.getElementById('genererSeancesModal').classList.add('hidden');
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        const newRow = document.getElementById('new-emploi-row');
        if (newRow) {
            newRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => {
                newRow.classList.remove('animate-pulse', 'bg-green-100');
            }, 4000);
        }
    });
</script>
@endsection
