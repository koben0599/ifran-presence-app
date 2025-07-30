@extends('layouts.app')

@section('title', 'Passation Annuelle - IFRAN Presence')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-xl p-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold mb-2">Passation Annuelle</h1>
                        <p class="text-purple-100 text-lg">Gérer la transition vers l'année {{ $anneeActuelle }}</p>
                        <div class="flex items-center mt-4 space-x-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-sm">Administration</span>
                            </div>
                            <span class="text-sm text-purple-200">•</span>
                            <span class="text-sm text-purple-200">Transition Annuelle</span>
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
        </div>

        <!-- Messages de statut -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Statistiques de l'année précédente -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">📊 Bilan de l'année {{ $anneePrecedente }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-blue-800">Emplois du temps</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ $statsAnneePrecedente['emplois'] }}</p>
                    <p class="text-sm text-blue-600">Créés</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-green-800">Séances</h3>
                    <p class="text-2xl font-bold text-green-600">{{ $statsAnneePrecedente['seances'] }}</p>
                    <p class="text-sm text-green-600">Effectuées</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-purple-800">Présences</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ $statsAnneePrecedente['presences'] }}</p>
                    <p class="text-sm text-purple-600">Enregistrées</p>
                </div>
                <div class="bg-orange-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-orange-800">Étudiants</h3>
                    <p class="text-2xl font-bold text-orange-600">{{ $statsAnneePrecedente['etudiants'] }}</p>
                    <p class="text-sm text-orange-600">Promus</p>
                </div>
            </div>
        </div>

        <!-- Actions de passation -->
        <form action="{{ route('admin.passation-annuelle.effectuer') }}" method="POST" id="passationForm">
            @csrf
            <input type="hidden" name="annee" value="{{ $anneeActuelle }}">

            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">🔄 Actions de Passation</h2>

                <div class="space-y-4">
                    <!-- Créer nouvelle année scolaire -->
                    <div class="flex items-center p-4 bg-blue-50 rounded-lg">
                        <input type="checkbox" name="actions[promotions]" value="1" class="mr-3 rounded border-gray-300" checked>
                        <div class="flex-1">
                            <h3 class="font-semibold text-blue-800">Promouvoir les étudiants</h3>
                            <p class="text-sm text-blue-600">Faire passer les étudiants vers l'année supérieure</p>
                        </div>
                        <span class="text-sm text-blue-600 font-medium">Obligatoire</span>
                    </div>

                    <!-- Archiver les données -->
                    <div class="flex items-center p-4 bg-green-50 rounded-lg">
                        <input type="checkbox" name="actions[archivage]" value="1" class="mr-3 rounded border-gray-300">
                        <div class="flex-1">
                            <h3 class="font-semibold text-green-800">Archiver les données</h3>
                            <p class="text-sm text-green-600">Conserver les données de l'année précédente en archive</p>
                        </div>
                        <span class="text-sm text-green-600 font-medium">Recommandé</span>
                    </div>

                    <!-- Réinitialiser emplois du temps -->
                    <div class="flex items-center p-4 bg-purple-50 rounded-lg">
                        <input type="checkbox" name="actions[reinitialisation]" value="1" class="mr-3 rounded border-gray-300">
                        <div class="flex-1">
                            <h3 class="font-semibold text-purple-800">Réinitialiser les emplois du temps</h3>
                            <p class="text-sm text-purple-600">Créer de nouveaux emplois du temps vides pour la nouvelle année</p>
                        </div>
                        <span class="text-sm text-purple-600 font-medium">Optionnel</span>
                    </div>
                </div>
            </div>

            <!-- Prévisualisation des promotions -->
            @if(count($promotions) > 0 || count($diplomes) > 0)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">👥 Prévisualisation des Promotions</h3>
                    <p class="text-sm text-gray-600">Étudiants qui seront promus vers l'année {{ $anneeActuelle }}</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe Actuelle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nouvelle Classe</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiants</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($promotions as $promotion)
                            <tr class="hover:bg-blue-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $promotion['classe_actuelle']->nom }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $promotion['classe_destination']->nom }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $promotion['etudiants']->count() }} étudiants
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        {{ $promotion['niveau_actuel'] }} → {{ $promotion['niveau_destination'] }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach

                            @foreach($diplomes as $diplome)
                            <tr class="hover:bg-green-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $diplome['classe']->nom }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        DIPLÔME
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $diplome['etudiants']->count() }} étudiants
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        🎓 Diplômé
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Boutons d'action -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button type="button" id="selectAllBtn" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            Tout sélectionner
                        </button>
                        <button type="button" id="deselectAllBtn" class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition-colors">
                            Tout désélectionner
                        </button>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">
                            Année de passation : <strong>{{ $anneeActuelle }}</strong>
                        </span>
                        <button type="submit" id="passationBtn" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            Effectuer la passation
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('selectAllBtn');
    const deselectAllBtn = document.getElementById('deselectAllBtn');
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    const passationBtn = document.getElementById('passationBtn');

    // Sélectionner tout
    selectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(checkbox => checkbox.checked = true);
    });

    // Désélectionner tout
    deselectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(checkbox => checkbox.checked = false);
    });

    // Confirmation avant soumission
    document.getElementById('passationForm').addEventListener('submit', function(e) {
        const selectedActions = document.querySelectorAll('input[name^="actions"]:checked').length;

        if (!confirm(`Êtes-vous sûr de vouloir effectuer la passation annuelle ${new Date().getFullYear()} ?\n\nCette action est irréversible et affectera ${selectedActions} opération(s).`)) {
            e.preventDefault();
        }
    });
});
</script>
@endsection
