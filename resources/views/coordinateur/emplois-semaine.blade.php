@extends('layouts.app')

@section('title', 'Planning Hebdomadaire - IFRAN Presence')

@section('page-header')
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-xl p-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold mb-2">Planning Hebdomadaire</h1>
            <p class="text-blue-100 text-lg">Emplois du temps des classes gérées</p>
            <div class="flex items-center mt-4 space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm">En ligne</span>
                </div>
                <span class="text-sm text-blue-200">•</span>
                <span class="text-sm text-blue-200">Coordinateur</span>
            </div>
        </div>
        <div class="hidden md:block">
            <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Messages de statut -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg animate-fade-in-up">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                <div class="flex items-center space-x-4">
                    <h2 class="text-xl font-semibold text-gray-800">Semaine du {{ $lundi->format('d/m/Y') }} au {{ $vendredi->format('d/m/Y') }}</h2>
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                    <form method="GET" class="flex items-center space-x-2">
                        <label for="semaine" class="text-sm font-medium text-gray-700">Semaine :</label>
                        <input type="week" name="semaine" id="semaine" value="{{ $lundi->format('Y-\WW') }}" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                            Voir
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Planning par classe -->
        @forelse($emploisParClasse as $classeId => $data)
            @php
                $classe = $data['classe'];
                $emplois = $data['emplois'];
            @endphp
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $classe->nom }}</h3>
                        <div class="flex space-x-2">
                            <a href="{{ route('coordinateur.index') }}" class="text-blue-600 hover:text-blue-800 bg-blue-100 hover:bg-blue-200 px-3 py-1 rounded-md text-xs transition-colors">
                                Relever présences
                            </a>
                            <a href="{{ route('coordinateur.absences', ['classe' => $classe->id]) }}" class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-1 rounded-md text-xs transition-colors">
                                Absences
                            </a>
                            <a href="{{ route('coordinateur.statistiques', ['classe' => $classe->id]) }}" class="text-green-600 hover:text-green-800 bg-green-100 hover:bg-green-200 px-3 py-1 rounded-md text-xs transition-colors">
                                Statistiques
                            </a>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour/Période</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($joursSemaine as $jour)
                                @foreach($periodes as $periodeKey => $periode)
                                    @php
                                        $emplois = $emplois[$jour][$periodeKey] ?? collect();
                                    @endphp

                                    <tr class="hover:bg-blue-50 transition-all duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 capitalize">{{ $jour }}</div>
                                            <div class="text-sm text-gray-500">{{ $periode['heure_debut'] }} - {{ $periode['heure_fin'] }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($emplois->count() > 0)
                                                @foreach($emplois as $emploi)
                                                    <div class="mb-2">
                                                        <div class="text-sm font-medium text-gray-900">{{ $emploi->module->nom ?? 'N/A' }}</div>
                                                        <div class="text-sm text-gray-500">{{ $emploi->module->code ?? '' }}</div>
                                                        <div class="text-xs text-gray-400">{{ $emploi->heure_debut }}-{{ $emploi->heure_fin }}</div>
                                                    </div>
                                                    @if(!$loop->last)
                                                        <hr class="my-1">
                                                    @endif
                                                @endforeach
                                            @else
                                                <div class="text-sm text-gray-400 italic">Aucun cours planifié</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($emplois->count() > 0)
                                                @foreach($emplois as $emploi)
                                                    <div class="mb-2">
                                                        @if($emploi->enseignant)
                                                            <div class="text-sm font-medium text-gray-900">{{ $emploi->enseignant->prenom }} {{ $emploi->enseignant->nom }}</div>
                                                            <div class="text-sm text-gray-500">{{ $emploi->enseignant->email }}</div>
                                                        @else
                                                            <div class="text-sm text-gray-400 italic">-</div>
                                                        @endif
                                                    </div>
                                                    @if(!$loop->last)
                                                        <hr class="my-1">
                                                    @endif
                                                @endforeach
                                            @else
                                                <div class="text-sm text-gray-400 italic">-</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($emplois->count() > 0)
                                                @foreach($emplois as $emploi)
                                                    <div class="mb-2">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                            </svg>
                                                            {{ ucfirst($emploi->statut ?? 'Planifié') }}
                                                        </span>
                                                    </div>
                                                    @if(!$loop->last)
                                                        <hr class="my-1">
                                                    @endif
                                                @endforeach
                                            @else
                                                <span class="text-sm text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($emplois->count() > 0)
                                                @foreach($emplois as $emploi)
                                                    <div class="mb-2">
                                                        @if($emploi->salle)
                                                            <div class="text-sm text-gray-900">{{ $emploi->salle }}</div>
                                                        @else
                                                            <div class="text-sm text-gray-400 italic">-</div>
                                                        @endif
                                                    </div>
                                                    @if(!$loop->last)
                                                        <hr class="my-1">
                                                    @endif
                                                @endforeach
                                            @else
                                                <div class="text-sm text-gray-400 italic">-</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($emplois->count() > 0)
                                                @foreach($emplois as $emploi)
                                                    <div class="mb-2">
                                                        <div class="flex space-x-2">
                                                            @php
                                                                $coordinateurClasseIds = auth()->user()->classes()->pluck('classes.id')->toArray();
                                                                $peutModifier = in_array($emploi->classe_id, $coordinateurClasseIds);
                                                            @endphp

                                                            @if($peutModifier)
                                                                <a href="{{ route('coordinateur.emplois.edit', $emploi) }}" class="text-blue-600 hover:text-blue-900 bg-blue-100 hover:bg-blue-200 px-2 py-1 rounded text-xs transition-colors">
                                                                    Modifier
                                                                </a>
                                                            @else
                                                                <span class="text-gray-400 bg-gray-100 px-2 py-1 rounded text-xs cursor-not-allowed" title="Vous ne pouvez pas modifier cet emploi du temps">
                                                                    Lecture seule
                                                                </span>
                                                            @endif

                                                            @if($emploi->type === 'elearning' || $emploi->type === 'workshop')
                                                                <span class="text-purple-600 bg-purple-100 px-2 py-1 rounded text-xs">
                                                                    E-learning/Workshop
                                                                </span>
                                                                <a href="{{ route('coordinateur.presences.classe', ['classe_id' => $emploi->classe_id]) }}"
                                                                   class="text-green-600 hover:text-green-900 bg-green-100 hover:bg-green-200 px-2 py-1 rounded text-xs transition-colors">
                                                                    Relever présences
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if(!$loop->last)
                                                        <hr class="my-1">
                                                    @endif
                                                @endforeach
                                            @else
                                                <span class="text-gray-400 text-xs">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune classe assignée</h3>
                <p class="text-gray-500">Vous n'avez pas encore de classes assignées. Contactez l'administrateur.</p>
            </div>
        @endforelse


    </div>
</div>
@endsection
