@extends('layouts.app')

@section('title', 'Gestion des Promotions - IFRAN Presence')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-xl p-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold mb-2">Gestion des Promotions</h1>
                        <p class="text-blue-100 text-lg">Promouvoir les étudiants vers l'année supérieure</p>
                        <div class="flex items-center mt-4 space-x-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-sm">Administration</span>
                            </div>
                            <span class="text-sm text-blue-200">•</span>
                            <span class="text-sm text-blue-200">Promotion Annuelle</span>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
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

        <!-- Informations générales -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">📋 Informations sur la Promotion</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-blue-800">Promotions</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ count($promotions) }}</p>
                    <p class="text-sm text-blue-600">Classes à promouvoir</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-green-800">Diplômés</h3>
                    <p class="text-2xl font-bold text-green-600">{{ count($diplomes) }}</p>
                    <p class="text-sm text-green-600">Étudiants en fin de cursus</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-purple-800">Année</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ date('Y') }}</p>
                    <p class="text-sm text-purple-600">Année de promotion</p>
                </div>
            </div>
        </div>

        <!-- Formulaire de promotion -->
        <form action="{{ route('admin.promotions.effectuer') }}" method="POST" id="promotionForm">
            @csrf
            <input type="hidden" name="annee" value="{{ date('Y') }}">

            <!-- Promotions vers l'année supérieure -->
            @if(count($promotions) > 0)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">🔄 Promotions vers l'année supérieure</h3>
                    <p class="text-sm text-gray-600">Étudiants qui passent en année supérieure</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" id="selectAllPromotions" class="rounded border-gray-300">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe Actuelle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nouvelle Classe</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($promotions as $promotion)
                                @foreach($promotion['etudiants'] as $etudiant)
                                <tr class="hover:bg-blue-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" name="promotions[]" value="{{ $etudiant->id }},{{ $promotion['classe_destination']->id }}" class="promotion-checkbox rounded border-gray-300">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                    <span class="text-sm font-medium text-blue-600">{{ substr($etudiant->prenom, 0, 1) }}{{ substr($etudiant->nom, 0, 1) }}</span>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $etudiant->nom }} {{ $etudiant->prenom }}</div>
                                                <div class="text-sm text-gray-500">{{ $etudiant->email }}</div>
                                            </div>
                                        </div>
                                    </td>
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
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            {{ $promotion['niveau_actuel'] }} → {{ $promotion['niveau_destination'] }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Diplômés -->
            @if(count($diplomes) > 0)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">🎓 Diplômés</h3>
                    <p class="text-sm text-gray-600">Étudiants en fin de cursus</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" id="selectAllDiplomes" class="rounded border-gray-300">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe Actuelle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($diplomes as $diplome)
                                @foreach($diplome['etudiants'] as $etudiant)
                                <tr class="hover:bg-green-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" name="promotions[]" value="{{ $etudiant->id }},DIPLOME" class="diplome-checkbox rounded border-gray-300">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                                    <span class="text-sm font-medium text-green-600">{{ substr($etudiant->prenom, 0, 1) }}{{ substr($etudiant->nom, 0, 1) }}</span>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $etudiant->nom }} {{ $etudiant->prenom }}</div>
                                                <div class="text-sm text-gray-500">{{ $etudiant->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $diplome['classe']->nom }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Diplômé
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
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
                            <span id="selectedCount">0</span> étudiants sélectionnés
                        </span>
                        <button type="submit" id="promoteBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            Effectuer les promotions
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllPromotions = document.getElementById('selectAllPromotions');
    const selectAllDiplomes = document.getElementById('selectAllDiplomes');
    const selectAllBtn = document.getElementById('selectAllBtn');
    const deselectAllBtn = document.getElementById('deselectAllBtn');
    const promotionCheckboxes = document.querySelectorAll('.promotion-checkbox');
    const diplomeCheckboxes = document.querySelectorAll('.diplome-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    const promoteBtn = document.getElementById('promoteBtn');

    // Sélectionner tous les promotions
    selectAllPromotions.addEventListener('change', function() {
        promotionCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Sélectionner tous les diplômés
    selectAllDiplomes.addEventListener('change', function() {
        diplomeCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Sélectionner tout
    selectAllBtn.addEventListener('click', function() {
        promotionCheckboxes.forEach(checkbox => checkbox.checked = true);
        diplomeCheckboxes.forEach(checkbox => checkbox.checked = true);
        selectAllPromotions.checked = true;
        selectAllDiplomes.checked = true;
        updateSelectedCount();
    });

    // Désélectionner tout
    deselectAllBtn.addEventListener('click', function() {
        promotionCheckboxes.forEach(checkbox => checkbox.checked = false);
        diplomeCheckboxes.forEach(checkbox => checkbox.checked = false);
        selectAllPromotions.checked = false;
        selectAllDiplomes.checked = false;
        updateSelectedCount();
    });

    // Mettre à jour le compteur
    function updateSelectedCount() {
        const selected = document.querySelectorAll('input[name="promotions[]"]:checked').length;
        selectedCount.textContent = selected;
        promoteBtn.disabled = selected === 0;
    }

    // Écouter les changements sur les checkboxes
    promotionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    diplomeCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Confirmation avant soumission
    document.getElementById('promotionForm').addEventListener('submit', function(e) {
        const selected = document.querySelectorAll('input[name="promotions[]"]:checked').length;
        if (!confirm(`Êtes-vous sûr de vouloir promouvoir ${selected} étudiant(s) ?`)) {
            e.preventDefault();
        }
    });
});
</script>
@endsection
