@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Emploi du Temps</h1>
                <p class="text-gray-600 mt-2">Planning hebdomadaire des cours</p>
            </div>
            <div class="flex items-center space-x-4">
                <select id="classeSelect" class="border border-gray-300 rounded-lg px-4 py-2">
                    @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ $classeSelectionnee && $classeSelectionnee->id == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                    @endforeach
                </select>

                            @if($peutModifier)
            <div class="flex space-x-2">
                <a href="{{ route('admin.emplois.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span>Ajouter</span>
                </a>
                <a href="{{ route('admin.emplois.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
                    </svg>
                    <span>Gérer</span>
                </a>
            </div>
            @endif

            <!-- Bouton pour voir l'historique -->
            @if(!empty($historiqueParSemaine))
            <div class="mt-4">
                <button onclick="scrollToHistory()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Voir l'historique ({{ count($historiqueParSemaine) }} semaines)</span>
                </button>
            </div>
            @endif
            </div>
        </div>
    </div>

        @if($classeSelectionnee)
    <!-- Informations de la classe -->
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <div>
                    <h2 class="text-lg font-semibold text-blue-900">{{ $classeSelectionnee->nom }}</h2>
                    <p class="text-blue-700">Emploi du temps et historique des semaines</p>
                </div>
            </div>

            @if($peutModifier)
            <div class="bg-green-100 border border-green-300 rounded-lg px-3 py-2">
                <div class="flex items-center text-green-800 text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Mode édition activé</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Grille de l'emploi du temps -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- En-tête du tableau -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Planning hebdomadaire - {{ $classeSelectionnee->nom }}</h2>
        </div>

        <!-- Tableau de l'emploi du temps -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                        @foreach($joursSemaine as $jour)
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ ucfirst($jour) }}
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $horaires = [
                            '09:00' => '09:00-12:00',
                            '14:00' => '14:00-17:00'
                        ];
                    @endphp

                    @foreach($horaires as $heure => $plage)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $plage }}
                        </td>
                        @foreach($joursSemaine as $jour)
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $emplois = $emploisDuTemps[$jour] ?? collect();
                                $emploi = $emplois->where('heure_debut', $heure . ':00')->first();
                            @endphp

                            @if($emploi)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold text-blue-900">
                                            {{ $emploi->module->nom ?? 'Module non défini' }}
                                        </h4>
                                        <p class="text-xs text-blue-700 mt-1">
                                            {{ $emploi->enseignant->full_name ?? 'Enseignant non défini' }}
                                        </p>
                                        <p class="text-xs text-blue-600 mt-1">
                                            {{ $emploi->salle }}
                                        </p>
                                    </div>
                                    <div class="ml-2 flex flex-col items-end space-y-1">
                                        @if($emploi->type === 'presentiel')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Présentiel
                                            </span>
                                        @elseif($emploi->type === 'elearning')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                E-learning
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                Workshop
                                            </span>
                                        @endif

                                        @if($peutModifier)
                                        <div class="flex space-x-1">
                                            <a href="{{ route('admin.emplois.edit', $emploi->id) }}" class="text-blue-600 hover:text-blue-800" title="Modifier">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.emplois.destroy', $emploi->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="text-gray-400 text-sm">-</div>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historique des Emplois du Temps -->
    @if(!empty($historiqueParSemaine))
    <div class="mt-12" data-history-section>
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Historique des Emplois du Temps
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($historiqueParSemaine as $semaine)
            <div class="bg-white rounded-2xl shadow-xl border-0 overflow-hidden hover:shadow-2xl hover:scale-105 transition-all duration-500 transform" data-history-card>
                <!-- En-tête de la semaine -->
                <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 px-6 py-5 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white">
                                Semaine du {{ \Carbon\Carbon::parse($semaine['date_debut'])->format('d/m/Y') }}
                            </h3>
                            <p class="text-blue-100 text-sm">
                                {{ \Carbon\Carbon::parse($semaine['date_debut'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($semaine['date_fin'])->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="bg-white bg-opacity-25 backdrop-blur-sm rounded-full px-4 py-2 shadow-lg">
                                <span class="text-white font-bold text-lg">{{ $semaine['nombre_cours'] }}</span>
                                <span class="text-white text-sm ml-1">cours</span>
                            </div>
                            @if($semaine['est_actuelle'])
                            <div class="mt-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-400 text-white shadow-lg">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Actuelle
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                    </div>
                </div>

                <!-- Contenu de la semaine -->
                <div class="p-8">
                    @if($semaine['emplois']->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($semaine['emplois'] as $jour => $emplois)
                            <div class="border-l-4 border-gradient-to-b from-indigo-500 to-purple-500 pl-5">
                                <h4 class="font-bold text-gray-800 capitalize mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $jour }}
                                </h4>
                                @foreach($emplois as $emploi)
                                <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 mb-3 shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h5 class="font-medium text-gray-900 text-sm">
                                                {{ $emploi->module->nom ?? 'Module non défini' }}
                                            </h5>
                                            <p class="text-xs text-gray-600 mt-1">
                                                {{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $emploi->enseignant->full_name ?? 'Enseignant non défini' }}
                                            </p>
                                        </div>
                                        <div class="ml-3">
                                            @if($emploi->type === 'presentiel')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-500 text-white shadow-md">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Présentiel
                                                </span>
                                            @elseif($emploi->type === 'elearning')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-500 text-white shadow-md">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                                    </svg>
                                                    E-Learning
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-500 text-white shadow-md">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Workshop
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun cours programmé</h3>
                            <p class="mt-1 text-sm text-gray-500">Cette semaine n'a pas d'emploi du temps publié.</p>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 font-medium flex items-center">
                            <svg class="w-4 h-4 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $semaine['nombre_cours'] }} cours programmés
                        </span>
                        @if($peutModifier)
                        <div class="flex space-x-2">
                            <button class="text-indigo-600 hover:text-indigo-800 text-sm font-medium transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <!-- Aucun historique -->
    <div class="mt-12 bg-yellow-50 border border-yellow-200 rounded-xl p-8 text-center">
        <div class="mx-auto w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-lg font-medium text-yellow-900 mb-2">Aucun historique disponible</h3>
        <p class="text-yellow-700">Aucun emploi du temps n'a encore été publié pour cette classe.</p>
    </div>
    @endif

    <!-- Légende -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-50 rounded-lg p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-blue-900">Cours Présentiel</h3>
                    <p class="text-sm text-blue-700">En salle de classe</p>
                </div>
            </div>
        </div>

        <div class="bg-purple-50 rounded-lg p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-purple-900">E-Learning</h3>
                    <p class="text-sm text-purple-700">Cours en ligne</p>
                </div>
            </div>
        </div>

        <div class="bg-orange-50 rounded-lg p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-orange-900">Workshop</h3>
                    <p class="text-sm text-orange-700">Exercices pratiques</p>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Aucune classe sélectionnée -->
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune classe sélectionnée</h3>
        <p class="mt-1 text-sm text-gray-500">Veuillez sélectionner une classe pour voir son emploi du temps.</p>
    </div>
    @endif

    @if($classeSelectionnee && $emploisDuTemps->isEmpty())
    <!-- Emploi du temps vide -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-8 text-center">
        <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h3 class="text-lg font-medium text-blue-900 mb-2">Aucun emploi du temps actuel</h3>
        <p class="text-blue-700 mb-4">Aucun emploi du temps n'est actuellement publié pour la semaine en cours.</p>
        <div class="flex justify-center space-x-4">
            <div class="bg-white rounded-lg p-3">
                <div class="text-2xl font-bold text-blue-600">{{ count($historiqueParSemaine) }}</div>
                <div class="text-sm text-blue-700">Semaines disponibles</div>
            </div>
            <div class="bg-white rounded-lg p-3">
                <div class="text-2xl font-bold text-green-600">
                    {{ collect($historiqueParSemaine)->sum('nombre_cours') }}
                </div>
                <div class="text-sm text-green-700">Cours au total</div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.getElementById('classeSelect').addEventListener('change', function() {
    const classeId = this.value;
    window.location.href = `/emploi-du-temps/${classeId}`;
});

function scrollToHistory() {
    const historySection = document.querySelector('[data-history-section]');
    if (historySection) {
        historySection.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Animation pour les cartes d'historique
document.addEventListener('DOMContentLoaded', function() {
    const historyCards = document.querySelectorAll('[data-history-card]');
    historyCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';

        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection
