@extends('layouts.app')

@section('title', 'Mes Classes - IFRAN Presence')

@section('page-header')
<div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-xl shadow-xl p-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold mb-2">Mes Classes</h1>
            <p class="text-purple-100 text-lg">Gestion des classes dont vous êtes coordinateur</p>
            <div class="flex items-center mt-4 space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm">En ligne</span>
                </div>
                <span class="text-sm text-purple-200">•</span>
                <span class="text-sm text-purple-200">Coordinateur</span>
            </div>
        </div>
        <div class="hidden md:block">
            <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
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

        <!-- Statistiques globales -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-4 md:p-6 flex flex-col items-center">
                <span class="text-xl md:text-2xl font-bold text-blue-700">{{ $classes->count() }}</span>
                <span class="text-gray-600 mt-2 text-xs md:text-base">Classes gérées</span>
            </div>
            <div class="bg-white rounded-lg shadow p-4 md:p-6 flex flex-col items-center">
                <span class="text-xl md:text-2xl font-bold text-green-600">{{ $classes->sum(function($classe) { return $classe->etudiants->count(); }) }}</span>
                <span class="text-gray-600 mt-2 text-xs md:text-base">Étudiants total</span>
            </div>
            <div class="bg-white rounded-lg shadow p-4 md:p-6 flex flex-col items-center">
                <span class="text-xl md:text-2xl font-bold text-orange-600">{{ collect($statsParClasse)->sum('absences_non_justifiees') }}</span>
                <span class="text-gray-600 mt-2 text-xs md:text-base">Absences non justifiées</span>
            </div>
        </div>

        <!-- Liste des classes -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Classes assignées</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiants</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Séances cette semaine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absences non justifiées</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($classes as $classe)
                            @php
                                $stats = $statsParClasse[$classe->id] ?? [];
                            @endphp
                            <tr class="hover:bg-blue-50 transition-all duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $classe->nom }}</div>
                                            <div class="text-sm text-gray-500">{{ $classe->anneeScolaire->nom ?? 'Année scolaire non définie' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $stats['total_etudiants'] ?? 0 }}</div>
                                    <div class="text-sm text-gray-500">étudiants</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $stats['seances_semaine'] ?? 0 }}</div>
                                    <div class="text-sm text-gray-500">séances</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $stats['absences_non_justifiees'] ?? 0 }}</div>
                                    <div class="text-sm text-gray-500">absences</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('coordinateur.emplois.semaine', ['classe' => $classe->id]) }}" class="text-blue-600 hover:text-blue-900 bg-blue-100 hover:bg-blue-200 px-3 py-1 rounded-md text-xs transition-colors">
                                            Emploi du temps
                                        </a>
                                        <a href="{{ route('coordinateur.absences', ['classe' => $classe->id]) }}" class="text-red-600 hover:text-red-900 bg-red-100 hover:bg-red-200 px-3 py-1 rounded-md text-xs transition-colors">
                                            Absences
                                        </a>
                                        <a href="{{ route('coordinateur.statistiques', ['classe' => $classe->id]) }}" class="text-green-600 hover:text-green-900 bg-green-100 hover:bg-green-200 px-3 py-1 rounded-md text-xs transition-colors">
                                            Statistiques
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Aucune classe assignée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
