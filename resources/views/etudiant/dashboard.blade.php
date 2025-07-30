@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Tableau de bord</h1>
                <p class="text-gray-600 mt-2">Bienvenue, {{ auth()->user()->name }}</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('etudiant.emploi-du-temps.pdf') }}"
                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    📄 Emploi du temps PDF
                </a>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    En ligne
                </span>
            </div>
        </div>
    </div>

    @if(isset($error))
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h3 class="text-sm font-medium text-red-800">Attention</h3>
                <p class="text-sm text-red-700 mt-1">{{ $error }}</p>
            </div>
        </div>
    </div>
    @endif

        <!-- Emploi du temps -->
    @if(!empty($emploisParClasse))
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Emploi du Temps - Planning des Semaines</h2>

        @foreach($emploisParClasse as $classeId => $data)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
            <!-- En-tête de la classe -->
            <div class="bg-blue-50 px-6 py-4 border-b border-blue-200">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-blue-900">{{ $data['classe']->nom }}</h3>
                        <p class="text-blue-700">Planning des semaines précédente, actuelle et suivante</p>
                    </div>
                </div>
            </div>

            <!-- Navigation des semaines -->
            <div class="bg-gray-50 px-6 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex space-x-4">
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-yellow-400 rounded-full mr-2"></span>
                            <span class="text-sm text-gray-600">Semaine précédente ({{ $data['semaines']['precedente']->format('d/m/Y') }} - {{ $data['semaines']['precedente']->copy()->addDays(4)->format('d/m/Y') }})</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-green-400 rounded-full mr-2"></span>
                            <span class="text-sm text-gray-600">Semaine actuelle ({{ $data['semaines']['actuelle']->format('d/m/Y') }} - {{ $data['semaines']['actuelle']->copy()->addDays(4)->format('d/m/Y') }})</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-3 h-3 bg-blue-400 rounded-full mr-2"></span>
                            <span class="text-sm text-gray-600">Semaine suivante ({{ $data['semaines']['suivante']->format('d/m/Y') }} - {{ $data['semaines']['suivante']->copy()->addDays(4)->format('d/m/Y') }})</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques personnelles et de classe -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Taux de présence personnel -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Mon taux de présence</p>
                            <p class="text-3xl font-bold">{{ $tauxGlobal }}%</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Taux de présence de la classe -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Taux de la classe</p>
                            <p class="text-3xl font-bold">85%</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Séances cette semaine -->
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Séances cette semaine</p>
                            <p class="text-3xl font-bold">{{ $seancesThisWeek->count() }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Absences non justifiées -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100 text-sm font-medium">Absences non justifiées</p>
                            <p class="text-3xl font-bold">{{ $absencesNonJustifiees }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Résumé des semaines -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Résumé des cours par semaine :</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @php
                        $resumeSemaines = [
                            'precedente' => ['couleur' => 'bg-yellow-100', 'texte' => 'text-yellow-800', 'label' => 'Semaine précédente'],
                            'actuelle' => ['couleur' => 'bg-green-100', 'texte' => 'text-green-800', 'label' => 'Semaine actuelle'],
                            'suivante' => ['couleur' => 'bg-blue-100', 'texte' => 'text-blue-800', 'label' => 'Semaine suivante']
                        ];
                    @endphp

                    @foreach($resumeSemaines as $semaine => $style)
                        @php
                            $emploisSemaine = $data['emplois']->filter(function($emplois, $semaineJour) use ($data, $semaine) {
                                list($dateSemaine, $jour) = explode('|', $semaineJour);
                                $dateSemaineObj = \Carbon\Carbon::parse($dateSemaine);
                                return $dateSemaineObj->format('Y-m-d') === $data['semaines'][$semaine]->format('Y-m-d');
                            });
                            $nombreCours = $emploisSemaine->sum(function($emplois) {
                                return $emplois->count();
                            });
                        @endphp

                        <div class="{{ $style['couleur'] }} {{ $style['texte'] }} rounded-lg p-3">
                            <div class="font-semibold text-sm">{{ $style['label'] }}</div>
                            <div class="text-xs mt-1">
                                {{ $data['semaines'][$semaine]->format('d/m/Y') }} - {{ $data['semaines'][$semaine]->copy()->addDays(4)->format('d/m/Y') }}
                            </div>
                            <div class="text-lg font-bold mt-2">{{ $nombreCours }} cours</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if(!empty($historiqueEmplois))
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Historique des semaines publiées
        </h2>
        @foreach($historiqueEmplois as $classeId => $data)
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">Classe : {{ $data['classe']->nom }}</h3>
                <div id="accordion-{{ $classeId }}">
                    @forelse($data['emplois'] as $dateSemaine => $emplois)
                        @php
                            $dateDebut = \Carbon\Carbon::parse($dateSemaine);
                            $dateFin = $emplois->first()->date_fin_semaine;
                        @endphp
                        <div class="border rounded-lg mb-2 overflow-hidden">
                            <button type="button" class="w-full flex justify-between items-center px-6 py-4 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:bg-blue-100 transition" data-accordion-toggle="accordion-{{ $classeId }}-{{ $dateSemaine }}">
                                <span class="font-semibold text-blue-800">Semaine du {{ $dateDebut->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}</span>
                                <svg class="w-5 h-5 text-blue-600 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="hidden bg-white px-6 py-4" id="accordion-{{ $classeId }}-{{ $dateSemaine }}">
                                <table class="min-w-full divide-y divide-gray-200 mb-2">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salle</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($emplois as $emploi)
                                        <tr>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ ucfirst($emploi->jour_semaine) }}
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                                {{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $emploi->module->nom ?? 'Module non défini' }}
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                                {{ $emploi->enseignant->full_name ?? 'Enseignant non défini' }}
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">
                                                {{ $emploi->salle ?? 'Salle non définie' }}
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap">
                                                @if($emploi->type === 'presentiel')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Présentiel</span>
                                                @elseif($emploi->type === 'elearning')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">E-Learning</span>
                                                @elseif($emploi->type === 'workshop')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Workshop</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-500">Aucun emploi du temps publié pour cette classe.</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-accordion-toggle]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const targetId = btn.getAttribute('data-accordion-toggle');
                const target = document.getElementById(targetId);
                if (target.classList.contains('hidden')) {
                    target.classList.remove('hidden');
                    btn.querySelector('svg').classList.add('transform', 'rotate-180');
                } else {
                    target.classList.add('hidden');
                    btn.querySelector('svg').classList.remove('transform', 'rotate-180');
                }
            });
        });
    });
    </script>
    @endif

    <!-- Séances futures -->
    @if($seancesUpcoming->isNotEmpty())
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Prochaines séances</h2>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salle</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($seancesUpcoming as $seance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $seance->date_debut->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $seance->module->nom ?? 'Module non défini' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $seance->date_debut->format('H:i') }} - {{ $seance->date_fin->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $seance->enseignant->full_name ?? 'Enseignant non défini' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $seance->salle ?? 'Salle non définie' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($seancesThisWeek->isEmpty() && $seancesUpcoming->isEmpty() && empty($emploisParClasse))
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune séance programmée</h3>
        <p class="mt-1 text-sm text-gray-500">Aucune séance n'est prévue pour le moment.</p>
    </div>
    @endif
</div>
@endsection
