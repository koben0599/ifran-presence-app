@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6 flex items-center gap-3 p-4 bg-gradient-to-r from-blue-100 to-blue-50 border-l-4 border-blue-400 rounded shadow-sm">
        <div class="flex-shrink-0">
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <div>
            <div class="text-sm text-blue-700 font-semibold">Enseignant de la séance :</div>
            <div class="text-lg font-bold text-blue-900">
                {{ $seance->enseignant->prenom ?? '' }} {{ $seance->enseignant->nom ?? '' }}
            </div>
        </div>
    </div>
    <!-- En-tête avec informations de la séance -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Saisie des Présences</h1>
                    <div class="space-y-1">
                        <p class="text-blue-100">
                            <span class="font-semibold">Module :</span> {{ $seance->module->nom ?? 'Module non défini' }}
                        </p>
                        <p class="text-blue-100">
                            <span class="font-semibold">Classe :</span> {{ $seance->classe->nom ?? 'Classe non définie' }}
                        </p>
                        <p class="text-blue-100">
                            <span class="font-semibold">Date :</span> {{ \Carbon\Carbon::parse($seance->date_debut)->format('d/m/Y') }}
                        </p>
                        <p class="text-blue-100">
                            <span class="font-semibold">Horaire :</span>
                            {{ \Carbon\Carbon::parse($seance->date_debut)->format('H:i') }} - {{ \Carbon\Carbon::parse($seance->date_fin)->format('H:i') }}
                        </p>
                        @if($seance->salle)
                        <p class="text-blue-100">
                            <span class="font-semibold">Salle :</span> {{ $seance->salle }}
                        </p>
                        @endif
                        <!-- Affichage de l'état de la séance -->
                        <p>
                            @if($seance->etat === 'annulee')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Séance annulée</span>
                            @elseif($seance->etat === 'reportee')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Séance reportée</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Séance normale</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="bg-blue-400 rounded-full p-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <p class="text-blue-100 text-sm mt-2">Cours Présentiel</p>
                </div>
            </div>
        </div>
    </div>

@php $isEnseignant = auth()->user()->id === $seance->enseignant_id; @endphp

@if($isEnseignant && $modifiable && $seance->etat === 'normale')
    <!-- Affichage des erreurs de validation -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Erreur&nbsp;:</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Formulaire de saisie -->
    <form method="POST" action="{{ route('seances.saisie.store', $seance->id) }}" class="bg-white rounded-lg shadow-lg" id="presenceForm">
        @csrf

        <!-- En-tête du tableau -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-900">Liste des étudiants</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ $etudiants->count() }} étudiants</span>
                    <div class="flex items-center space-x-2">
                        <button type="button" id="selectAll" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            Tout sélectionner
                        </button>
                        <span class="text-gray-400">|</span>
                        <button type="button" id="deselectAll" class="text-sm text-gray-600 hover:text-gray-800 font-medium">
                            Tout désélectionner
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des présences -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="masterCheckbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Étudiant
                        </th>
                        <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Statut de présence
                        </th>
                        <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions rapides
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($etudiants as $etudiant)
                    <tr class="hover:bg-blue-50 transition-colors student-row">
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="student-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   data-student-id="{{ $etudiant->id }}">
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img src="{{ $etudiant->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($etudiant->nom.' '.$etudiant->prenom).'&background=random&color=fff&rounded=true&size=64' }}" alt="Avatar" class="h-10 w-10 rounded-full shadow object-cover">
                                </div>
                                <div class="ml-2 md:ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                    </div>
                                    <div class="text-xs md:text-sm text-gray-500">
                                        {{ $etudiant->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            @php
                                $presence = $seance->presences->where('etudiant_id', $etudiant->id)->first();
                                $statut = old('presences.'.$etudiant->id, $presence ? $presence->statut : 'present');
                            @endphp
                            <select name="presences[{{ $etudiant->id }}]"
                                    class="presence-select rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm @error('presences.' . $etudiant->id) border-red-500 @enderror">
                                <option value="present" class="text-green-600" @if($statut=='present') selected @endif>✅ Présent</option>
                                <option value="retard" class="text-yellow-600" @if($statut=='retard') selected @endif>⏰ Retard</option>
                                <option value="absent" class="text-red-600" @if($statut=='absent') selected @endif>❌ Absent</option>
                            </select>
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button type="button"
                                        class="quick-present text-green-600 hover:text-green-900 font-medium"
                                        data-student-id="{{ $etudiant->id }}">
                                    Présent
                                </button>
                                <button type="button"
                                        class="quick-retard text-yellow-600 hover:text-yellow-900 font-medium"
                                        data-student-id="{{ $etudiant->id }}">
                                    Retard
                                </button>
                                <button type="button"
                                        class="quick-absent text-red-600 hover:text-red-900 font-medium"
                                        data-student-id="{{ $etudiant->id }}">
                                    Absent
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Actions du formulaire -->
        <div class="bg-gray-50 px-4 md:px-6 py-4 border-t border-gray-200">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-4 mb-2 md:mb-0">
                    <div class="flex items-center space-x-6">
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 text-xs">✅</span>
                            </div>
                            <span class="text-xs md:text-sm text-gray-600">Présent</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-yellow-100 rounded-full flex items-center justify-center">
                                <span class="text-yellow-600 text-xs">⏰</span>
                            </div>
                            <span class="text-xs md:text-sm text-gray-600">Retard</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-red-100 rounded-full flex items-center justify-center">
                                <span class="text-red-600 text-xs">❌</span>
                            </div>
                            <span class="text-xs md:text-sm text-gray-600">Absent</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('enseignant.presences') }}"
                       class="px-4 py-2 border border-gray-300 rounded-md text-xs md:text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </a>
                    <button type="submit" id="submitBtn"
                            class="px-6 py-2 bg-blue-600 text-white rounded-md text-xs md:text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center justify-center">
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
    <div class="bg-red-50 border border-red-200 rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-medium text-red-800">Séance annulée</h3>
                <p class="text-red-700 mt-1">
                    La saisie des présences est impossible car cette séance a été annulée.
                </p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('enseignant.presences') }}"
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour aux séances
            </a>
        </div>
    </div>
@elseif($seance->etat === 'reportee')
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-8 w-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-medium text-yellow-800">Séance reportée</h3>
                <p class="text-yellow-700 mt-1">
                    La saisie des présences est impossible car cette séance a été reportée.
                </p>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('enseignant.presences') }}"
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-yellow-700 bg-yellow-100 hover:bg-yellow-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour aux séances
            </a>
        </div>
    </div>
@else
    <!-- Lecture seule pour admin/coordinateur -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-medium text-blue-800">Consultation des présences</h3>
                <p class="text-blue-700 mt-1">
                    Vous ne pouvez pas saisir les présences pour ce cours.<br>
                    Voici la liste des présences enregistrées :
                </p>
            </div>
        </div>
    </div>
    @if(!empty($message))
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 rounded-lg p-4 mb-6">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ $message }}
        </div>
    @endif
    @if($etudiants->isEmpty())
        <div class="flex flex-col items-center justify-center bg-orange-50 border border-orange-200 rounded-lg p-8 my-8 shadow">
            <svg class="w-16 h-16 text-orange-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h2 class="text-2xl font-bold text-orange-700 mb-2">Aucun étudiant trouvé pour cette classe</h2>
            <p class="text-orange-600 mb-4">Aucun étudiant n'est actuellement associé à la classe <span class="font-semibold">{{ $seance->classe->nom ?? 'N/A' }}</span>.<br>
            Pour saisir les présences, vous devez d'abord ajouter des étudiants à cette classe.</p>
            <a href="{{ route('admin.classes.edit', $seance->classe->id ?? 0) }}" class="inline-flex items-center px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajouter des étudiants à la classe
            </a>
        </div>
    @else
        <div class="overflow-x-auto my-8">
            <table class="min-w-full bg-white rounded-lg shadow">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avatar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $etudiant->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($etudiant->nom.' '.$etudiant->prenom).'&background=random&color=fff&rounded=true&size=64' }}" alt="Avatar" class="w-10 h-10 rounded-full shadow">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $etudiant->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Étudiant</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endif

    <!-- Informations supplémentaires -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-sm font-medium text-blue-800">Conseils de saisie</h3>
                <ul class="text-sm text-blue-700 mt-1 space-y-1">
                    <li>• Utilisez les boutons d'action rapide pour une saisie plus efficace</li>
                    <li>• Vous pouvez sélectionner plusieurs étudiants et modifier leur statut en masse</li>
                    <li>• Les présences sont automatiquement sauvegardées lors de la soumission</li>
                    <li>• Vous pouvez revenir modifier les présences dans un délai de 2 semaines</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la case à cocher maître
    const masterCheckbox = document.getElementById('masterCheckbox');
    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    const presenceSelects = document.querySelectorAll('.presence-select');
    const studentRows = document.querySelectorAll('.student-row');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const spinner = document.getElementById('spinner');

    masterCheckbox.addEventListener('change', function() {
        studentCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
            // Si on sélectionne tout, on met tout le monde présent
            if(this.checked) {
                const id = checkbox.getAttribute('data-student-id');
                const select = document.querySelector(`select[name="presences[${id}]"]`);
                if(select) select.value = 'present';
            }
        });
    });

    // Gestion des boutons "Tout sélectionner" et "Tout désélectionner"
    document.getElementById('selectAll').addEventListener('click', function() {
        studentCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
            const id = checkbox.getAttribute('data-student-id');
            const select = document.querySelector(`select[name="presences[${id}]"]`);
            if(select) select.value = 'present';
        });
        masterCheckbox.checked = true;
    });

    document.getElementById('deselectAll').addEventListener('click', function() {
        studentCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        masterCheckbox.checked = false;
    });

    // Gestion des actions rapides
    document.querySelectorAll('.quick-present').forEach(button => {
        button.addEventListener('click', function() {
            const studentId = this.getAttribute('data-student-id');
            const select = document.querySelector(`select[name="presences[${studentId}]"]`);
            select.value = 'present';
            // Feedback visuel
            select.classList.add('ring-2', 'ring-green-400');
            setTimeout(() => select.classList.remove('ring-2', 'ring-green-400'), 500);
        });
    });
    document.querySelectorAll('.quick-retard').forEach(button => {
        button.addEventListener('click', function() {
            const studentId = this.getAttribute('data-student-id');
            const select = document.querySelector(`select[name="presences[${studentId}]"]`);
            select.value = 'retard';
            select.classList.add('ring-2', 'ring-yellow-400');
            setTimeout(() => select.classList.remove('ring-2', 'ring-yellow-400'), 500);
        });
    });
    document.querySelectorAll('.quick-absent').forEach(button => {
        button.addEventListener('click', function() {
            const studentId = this.getAttribute('data-student-id');
            const select = document.querySelector(`select[name="presences[${studentId}]"]`);
            select.value = 'absent';
            select.classList.add('ring-2', 'ring-red-400');
            setTimeout(() => select.classList.remove('ring-2', 'ring-red-400'), 500);
        });
    });

    // Mise à jour de la case à cocher maître quand les cases individuelles changent
    studentCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(studentCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(studentCheckboxes).some(cb => cb.checked);
            masterCheckbox.checked = allChecked;
            masterCheckbox.indeterminate = someChecked && !allChecked;
        });
    });

    // Surbrillance de la ligne sélectionnée
    studentCheckboxes.forEach((checkbox, idx) => {
        checkbox.addEventListener('change', function() {
            if(this.checked) {
                studentRows[idx].classList.add('bg-blue-100');
            } else {
                studentRows[idx].classList.remove('bg-blue-100');
            }
        });
    });

    // Désactive le bouton submit lors de la soumission
    document.getElementById('presenceForm').addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitText.textContent = 'Enregistrement...';
        spinner.classList.remove('hidden');
    });
});
</script>

<style>
.presence-select {
    transition: all 0.2s ease;
}
.presence-select:focus {
    transform: scale(1.02);
}
.quick-present:hover,
.quick-retard:hover,
.quick-absent:hover {
    transform: translateY(-1px);
}
.student-row.bg-blue-100 {
    background-color: #ebf8ff !important;
}
@media (max-width: 768px) {
    .container {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    table {
        font-size: 0.85rem;
    }
    th, td {
        padding-left: 0.25rem !important;
        padding-right: 0.25rem !important;
    }
    .presence-select {
        min-width: 90px;
    }
    .student-row {
        min-height: 48px;
    }
    .flex.items-center.space-x-2 > * {
        font-size: 0.85rem;
    }
}
</style>
@endsection
