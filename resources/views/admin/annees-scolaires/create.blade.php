@extends('layouts.app')

@section('title', 'Créer une année scolaire - IFRAN Presence')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <div class="flex items-center">
            <a href="{{ route('admin.annees-scolaires.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Créer une année scolaire</h1>
                <p class="text-gray-600">Ajoutez une nouvelle année scolaire au système</p>
            </div>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="max-w-2xl">
        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('admin.annees-scolaires.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom de l'année scolaire -->
                    <div class="md:col-span-2">
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom de l'année scolaire *
                        </label>
                        <input type="text"
                               name="nom"
                               id="nom"
                               value="{{ old('nom') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nom') border-red-500 @enderror"
                               placeholder="Ex: 2024-2025"
                               required>
                        @error('nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de début -->
                    <div>
                        <label for="date_debut" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de début *
                        </label>
                        <input type="date"
                               name="date_debut"
                               id="date_debut"
                               value="{{ old('date_debut') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('date_debut') border-red-500 @enderror"
                               required>
                        @error('date_debut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de fin -->
                    <div>
                        <label for="date_fin" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de fin *
                        </label>
                        <input type="date"
                               name="date_fin"
                               id="date_fin"
                               value="{{ old('date_fin') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('date_fin') border-red-500 @enderror"
                               required>
                        @error('date_fin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                                  placeholder="Description optionnelle de l'année scolaire">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Statut actif -->
                    <div class="md:col-span-2">
                        <div class="flex items-center">
                            <input type="checkbox"
                                   name="est_actif"
                                   id="est_actif"
                                   value="1"
                                   {{ old('est_actif') ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="est_actif" class="ml-2 block text-sm text-gray-900">
                                Activer cette année scolaire (désactivera automatiquement les autres)
                            </label>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            Une seule année scolaire peut être active à la fois.
                        </p>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('admin.annees-scolaires.index') }}"
                       class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Créer l'année scolaire
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Validation côté client pour s'assurer que la date de fin est après la date de début
document.getElementById('date_debut').addEventListener('change', function() {
    const dateDebut = this.value;
    const dateFin = document.getElementById('date_fin').value;

    if (dateFin && dateFin <= dateDebut) {
        document.getElementById('date_fin').value = '';
        alert('La date de fin doit être postérieure à la date de début.');
    }
});

document.getElementById('date_fin').addEventListener('change', function() {
    const dateDebut = document.getElementById('date_debut').value;
    const dateFin = this.value;

    if (dateDebut && dateFin <= dateDebut) {
        alert('La date de fin doit être postérieure à la date de début.');
        this.value = '';
    }
});
</script>
@endsection
