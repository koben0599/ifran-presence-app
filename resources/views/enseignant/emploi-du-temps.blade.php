@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Bloc Semaine courante -->
    <div class="mb-12">
        <h1 class="text-3xl font-bold text-blue-900 mb-2">Mon Emploi du Temps</h1>

        <!-- Sélecteur de semaine -->
        <div class="mb-6 bg-white rounded-lg shadow p-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Sélectionner une semaine</h2>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('enseignant.emploi-du-temps', ['semaine' => $lundi->copy()->subWeek()->format('Y-m-d')]) }}"
                       class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Semaine précédente
                    </a>

                    <a href="{{ route('enseignant.emploi-du-temps') }}"
                       class="inline-flex items-center px-3 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Semaine actuelle
                    </a>

                    <a href="{{ route('enseignant.emploi-du-temps', ['semaine' => $lundi->copy()->addWeek()->format('Y-m-d')]) }}"
                       class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Semaine suivante
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($semainesDisponibles as $semaine)
                <a href="{{ route('enseignant.emploi-du-temps', ['semaine' => $semaine['lundi']]) }}"
                   class="block p-4 border rounded-lg hover:bg-blue-50 hover:border-blue-300 transition-colors {{ $semaine['lundi'] === $lundi->format('Y-m-d') ? 'bg-blue-100 border-blue-400' : 'bg-white border-gray-200' }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">Semaine {{ $semaine['semaine'] }}</p>
                            <p class="text-sm text-gray-600">{{ $semaine['periode'] }}</p>
                        </div>
                        @if($semaine['lundi'] === $lundi->format('Y-m-d'))
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        <p class="text-gray-600 mb-1">Semaine {{ $lundi->weekOfYear }} ({{ $lundi->format('d/m/Y') }} au {{ $lundi->copy()->addDays(4)->format('d/m/Y') }})</p>

        <!-- Filtres -->
        <div class="mb-6 bg-white rounded-lg shadow p-4 flex flex-wrap gap-4 items-center">
            <label class="text-sm font-medium text-gray-700">Classe :</label>
            <select id="classeFilter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Toutes les classes</option>
                @foreach($emploiParClasse as $classeId => $data)
                    <option value="{{ $classeId }}">{{ $data['classe']->nom }}</option>
                @endforeach
            </select>

            <label class="text-sm font-medium text-gray-700">Type :</label>
            <select id="typeFilter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Tous les types</option>
                <option value="presentiel">Présentiel</option>
                <option value="elearning">E-learning</option>
                <option value="workshop">Workshop</option>
            </select>

            <label class="text-sm font-medium text-gray-700">Jour :</label>
            <select id="jourFilter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Tous les jours</option>
                <option value="lundi">Lundi</option>
                <option value="mardi">Mardi</option>
                <option value="mercredi">Mercredi</option>
                <option value="jeudi">Jeudi</option>
                <option value="vendredi">Vendredi</option>
            </select>

            <label class="text-sm font-medium text-gray-700">Module :</label>
            <input id="moduleFilter" type="text" placeholder="Nom du module" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">

            <button id="resetFilters" class="text-sm text-gray-500 hover:text-gray-700 underline ml-2">Réinitialiser</button>
        </div>
        @if(empty($emploiParClasse))
            <div class="bg-white rounded-lg shadow p-8 text-center mt-6">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun emploi du temps pour cette semaine</h3>
                <p class="mt-1 text-sm text-gray-500">Vous n'avez pas encore d'emploi du temps assigné pour cette semaine.</p>
            </div>
        @else
            <div class="space-y-8 mt-6">
                @foreach($emploiParClasse as $classeId => $data)

                <div class="bg-white rounded-lg shadow-lg overflow-hidden classe-section" data-classe="{{ $classeId }}">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-xl font-semibold">{{ $data['classe']->nom }}</h2>
                                <p class="text-blue-100 text-sm">{{ $data['emplois']->flatten()->count() }} séances cette semaine</p>
                                <p class="text-blue-100 text-xs">
                                    Semaine du {{ $lundi->format('d/m/Y') }} au {{ $lundi->copy()->addDays(4)->format('d/m/Y') }}
                                </p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-3 py-1 bg-blue-700 text-white rounded text-sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    {{ $data['classe']->etudiants->count() }} étudiants
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        @include('partials.table-creneaux',
                        [
                                    'emplois' => $data['emplois'],
                                    'joursSemaine' => ['lundi','mardi','mercredi','jeudi','vendredi'],
                                    'periodes' => [
                                        'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
                                        'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
                                    ],
                                    'classeId' => $classeId,
                                    'actions' => false
                            ])
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Séparateur visuel -->
    <hr class="my-12 border-t-2 border-gray-200">

    <!-- Bloc Historique -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Historique de mes emplois du temps</h2>
        @if($historiqueEmplois->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semaine</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salle</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($historiqueEmplois as $emploi)
                    <tr>
                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                            Semaine {{ \Carbon\Carbon::parse($emploi->date_debut_semaine)->weekOfYear }}<br>
                            <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($emploi->date_debut_semaine)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($emploi->date_fin_semaine)->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">{{ $emploi->classe->nom ?? '-' }}</td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">{{ $emploi->module->nom ?? '-' }}</td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($emploi->jour_semaine) }}</td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">{{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}</td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                            @if($emploi->type === 'presentiel')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Présentiel</span>
                            @elseif($emploi->type === 'elearning')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">E-learning</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Workshop</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">{{ $emploi->salle }}</td>
                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Publié</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun emploi du temps passé</h3>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classeFilter = document.getElementById('classeFilter');
    const typeFilter = document.getElementById('typeFilter');
    const jourFilter = document.getElementById('jourFilter');
    const moduleFilter = document.getElementById('moduleFilter');
    const resetBtn = document.getElementById('resetFilters');

    function filterRows() {
        const selectedClasse = classeFilter.value;
        const selectedType = typeFilter.value;
        const selectedJour = jourFilter.value;
        const moduleText = moduleFilter.value.toLowerCase();

        document.querySelectorAll('.classe-section').forEach(section => {
            // Filtre par classe (affiche/masque la section)
            let sectionVisible = !selectedClasse || section.dataset.classe === selectedClasse;
            let hasVisibleRow = false;

            section.querySelectorAll('.emploi-row').forEach(row => {
                // Sélectionne les bonnes colonnes
                const tds = row.querySelectorAll('td');
                const jour = tds[0].innerText.trim().toLowerCase();
                const moduleNom = tds[3].querySelector('.text-gray-900').innerText.trim().toLowerCase();
                const type = row.dataset.type;

                let show = true;
                if (selectedType && type !== selectedType) show = false;
                if (selectedJour && jour !== selectedJour) show = false;
                if (moduleText && !moduleNom.includes(moduleText)) show = false;

                // Si la section est masquée par le filtre classe, on masque tout
                if (!sectionVisible) show = false;

                row.style.display = show ? '' : 'none';
                if (show) hasVisibleRow = true;
            });

            // Affiche la section seulement si au moins une ligne est visible
            section.style.display = hasVisibleRow ? '' : 'none';
        });
    }

    classeFilter.addEventListener('change', filterRows);
    typeFilter.addEventListener('change', filterRows);
    jourFilter.addEventListener('change', filterRows);
    moduleFilter.addEventListener('input', filterRows);
    resetBtn.addEventListener('click', function(e) {
        e.preventDefault();
        classeFilter.value = '';
        typeFilter.value = '';
        jourFilter.value = '';
        moduleFilter.value = '';
        filterRows();
    });
});
</script>
@endsection
