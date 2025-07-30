@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Tableau de bord Parent</h1>
        <p class="text-gray-600 mt-2">Bienvenue, {{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
    </div>

    @if($enfants->isEmpty())
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800">Aucun enfant enregistré</h3>
                <div class="mt-2 text-sm text-yellow-700">
                    <p>Vous n'avez pas encore d'enfants associés à votre compte. Contactez l'administration pour associer vos enfants.</p>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($enfants as $enfant)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-white">{{ $enfant->prenom }} {{ $enfant->nom }}</h3>
                        <p class="text-blue-100">{{ $enfant->classes->first()?->nom ?? 'Classe non assignée' }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-white">{{ $stats[$enfant->id]['taux_presence'] }}%</div>
                        <div class="text-blue-100 text-sm">Taux de présence</div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $stats[$enfant->id]['presents'] }}</div>
                        <div class="text-sm text-gray-600">Présences</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-600">{{ $stats[$enfant->id]['absences'] }}</div>
                        <div class="text-sm text-gray-600">Absences</div>
                    </div>
                </div>

                @if($stats[$enfant->id]['absences_non_justifiees'] > 0)
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <span class="text-sm font-medium text-red-800">
                            {{ $stats[$enfant->id]['absences_non_justifiees'] }} absence(s) non justifiée(s)
                        </span>
                    </div>
                </div>
                @endif

                <div class="space-y-2">
                    <a href="{{ route('parent.absences') }}"
                       class="w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors block">
                        Voir les absences
                    </a>
                    <a href="{{ route('parent.statistiques') }}"
                       class="w-full bg-gray-600 text-white text-center py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors block">
                        Statistiques détaillées
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Actions rapides</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('parent.enfants') }}"
               class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-8 w-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">Mes enfants</h3>
                    <p class="text-sm text-gray-600">Voir les détails de mes enfants</p>
                </div>
            </a>

            <a href="{{ route('parent.absences') }}"
               class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-8 w-8 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">Absences</h3>
                    <p class="text-sm text-gray-600">Consulter les absences</p>
                </div>
            </a>

            <a href="{{ route('parent.statistiques') }}"
               class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="h-8 w-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">Statistiques</h3>
                    <p class="text-sm text-gray-600">Analyses détaillées</p>
                </div>
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
