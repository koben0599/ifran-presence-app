@extends('layouts.app')

@section('content')
<div class="mx-auto xl:ml-64 px-4 py-20 sm:px-6 lg:px-8">
    <!-- En-tête enseignant -->
    <x-enseignant-header :enseignant="$seance->enseignant" />

    <!-- En-tête de la séance -->
    <x-seance-header :seance="$seance" />

    @if($canSaisir)
        <!-- Formulaire de saisie -->
        @foreach($alerts as $alert)
            <x-alert color="{{ $alert['color'] }}" title="{{ $alert['title'] }}" :message="$alert['message']" />
        @endforeach

        <form method="POST" action="{{ route('enseignant.enregistrer-presence', $seance->id) }}" class="bg-white rounded-lg shadow-lg" id="presenceForm">
            @csrf
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">Liste des étudiants</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $etudiants->count() }} étudiants</span>
                        <div class="flex items-center space-x-2">
                            <button type="button" id="selectAll" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Tout sélectionner</button>
                            <span class="text-gray-400">|</span>
                            <button type="button" id="deselectAll" class="text-sm text-gray-600 hover:text-gray-800 font-medium">Tout désélectionner</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" id="masterCheckbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut de présence</th>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions rapides</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($etudiants as $etudiant)
                            <tr class="hover:bg-blue-50 transition-colors student-row">
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" class="student-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" data-student-id="{{ $etudiant->id }}">
                                </td>
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img src="{{ $etudiant->avatar_url }}" alt="Avatar" class="h-10 w-10 rounded-full shadow object-cover">
                                        </div>
                                        <div class="ml-2 md:ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $etudiant->full_name }}</div>
                                            <div class="text-xs md:text-sm text-gray-500">{{ $etudiant->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                                    <select name="presences[{{ $etudiant->id }}]" class="presence-select rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm {{ $etudiant->has_error ? 'border-red-500' : '' }}">
                                        <option value="present" class="text-green-600" {{ $etudiant->selected_status == 'present' ? 'selected' : '' }}>✅ Présent</option>
                                        <option value="retard" class="text-yellow-600" {{ $etudiant->selected_status == 'retard' ? 'selected' : '' }}>⏰ Retard</option>
                                        <option value="absent" class="text-red-600" {{ $etudiant->selected_status == 'absent' ? 'selected' : '' }}>❌ Absent</option>
                                    </select>
                                </td>
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button type="button" class="quick-present text-green-600 hover:text-green-900 font-medium" data-student-id="{{ $etudiant->id }}">Présent</button>
                                        <button type="button" class="quick-retard text-yellow-600 hover:text-yellow-900 font-medium" data-student-id="{{ $etudiant->id }}">Retard</button>
                                        <button type="button" class="quick-absent text-red-600 hover:text-red-900 font-medium" data-student-id="{{ $etudiant->id }}">Absent</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 px-4 md:px-6 py-4 border-t border-gray-200">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-4 mb-2 md:mb-0">
                        <x-presence-legend />
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('enseignant.dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md text-xs md:text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Annuler</a>
                        <button type="submit" id="submitBtn" class="px-6 py-2 bg-blue-600 text-white rounded-md text-xs md:text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center justify-center">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span id="submitText">Enregistrer les présences</span>
                            <svg id="spinner" class="w-4 h-4 ml-2 hidden animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @elseif($seance->etat === 'annulee')
        <x-alert color="red" title="Séance annulée" message="La saisie des présences est impossible car cette séance a été annulée." />
    @elseif($seance->etat === 'reportee')
        <x-alert color="yellow" title="Séance reportée" message="La saisie des présences est impossible car cette séance a été reportée." />
    @elseif($etudiants->isEmpty())
        <x-empty-class-alert :classe="$seance->classe" />
    @else
        <x-read-only-presences :etudiants="$etudiants" :message="$message" />
    @endif

    <!-- Conseils de saisie -->
    <x-tips-section />
</div>


    <link rel="stylesheet" href="{{ asset('css/presence.css') }}">



    @vite(['resources/js/presence.js'])

