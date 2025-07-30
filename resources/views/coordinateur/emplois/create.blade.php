@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Planifier un cours</h1>
            <p class="text-gray-600">Ajouter un nouveau cours pour vos classes</p>
        </div>

        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Erreurs de validation</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('coordinateur.emplois.store') }}" method="POST" class="bg-white shadow-lg rounded-lg p-6">
            @csrf

            <!-- Champ caché pour transmettre la semaine affichée -->
            @if(request('semaine_affichee'))
                <input type="hidden" name="semaine_affichee" value="{{ request('semaine_affichee') }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Classe -->
                <div>
                    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Classe <span class="text-red-500">*</span>
                    </label>
                    <select name="classe_id" id="classe_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner une classe</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ (old('classe_id') == $classe->id || request('classe_id') == $classe->id) ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Module -->
                <div>
                    <label for="module_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Module <span class="text-red-500">*</span>
                    </label>
                    <select name="module_id" id="module_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner un module</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->id }}" {{ old('module_id') == $module->id ? 'selected' : '' }}>
                                {{ $module->nom }} ({{ $module->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Enseignant -->
                <div>
                    <label for="enseignant_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Enseignant <span class="text-red-500">*</span>
                    </label>
                    <select name="enseignant_id" id="enseignant_id" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner un enseignant</option>
                        @foreach($enseignants as $enseignant)
                            <option value="{{ $enseignant->id }}" {{ old('enseignant_id') == $enseignant->id ? 'selected' : '' }}>
                                {{ $enseignant->prenom }} {{ $enseignant->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Jour de la semaine -->
                <div>
                    <label for="jour_semaine" class="block text-sm font-medium text-gray-700 mb-2">
                        Jour <span class="text-red-500">*</span>
                    </label>
                    <select name="jour_semaine" id="jour_semaine" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner un jour</option>
                        @foreach($joursSemaine as $jour)
                            <option value="{{ $jour }}" {{ (old('jour_semaine') == $jour || request('jour_semaine') == $jour) ? 'selected' : '' }}>
                                {{ ucfirst($jour) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Heure de début -->
                <div>
                    <label for="heure_debut" class="block text-sm font-medium text-gray-700 mb-2">
                        Heure de début <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="heure_debut" id="heure_debut" value="{{ old('heure_debut', request('heure_debut', '09:00')) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Heure de fin -->
                <div>
                    <label for="heure_fin" class="block text-sm font-medium text-gray-700 mb-2">
                        Heure de fin <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="heure_fin" id="heure_fin" value="{{ old('heure_fin', request('heure_fin', '12:00')) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Type de cours -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                        Type de cours <span class="text-red-500">*</span>
                    </label>
                    <select name="type" id="type" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner un type</option>
                        <option value="presentiel" {{ old('type') == 'presentiel' ? 'selected' : '' }}>Présentiel</option>
                        <option value="elearning" {{ old('type') == 'elearning' ? 'selected' : '' }}>E-learning</option>
                        <option value="workshop" {{ old('type') == 'workshop' ? 'selected' : '' }}>Workshop</option>
                    </select>
                </div>

                <!-- Salle -->
                <div>
                    <label for="salle" class="block text-sm font-medium text-gray-700 mb-2">
                        Salle <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="salle" id="salle" value="{{ old('salle') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Salle A101, Labo Info 2">
                </div>

                <!-- Date de début de semaine -->
                <div>
                    <label for="date_debut_semaine" class="block text-sm font-medium text-gray-700 mb-2">
                        Date de début de semaine <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_debut_semaine" id="date_debut_semaine" value="{{ old('date_debut_semaine', request('date_debut_semaine', $date_debut_semaine)) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Date de fin de semaine -->
                <div>
                    <label for="date_fin_semaine" class="block text-sm font-medium text-gray-700 mb-2">
                        Date de fin de semaine <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_fin_semaine" id="date_fin_semaine" value="{{ old('date_fin_semaine', request('date_fin_semaine', $date_fin_semaine)) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Statut -->
                <div>
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">
                        Statut <span class="text-red-500">*</span>
                    </label>
                    <select name="statut" id="statut" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner un statut</option>
                        <option value="brouillon" {{ old('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                        <option value="planifie" {{ old('statut') == 'planifie' ? 'selected' : '' }}>Planifié</option>
                        <option value="publie" {{ old('statut') == 'publie' ? 'selected' : '' }}>Publié</option>
                    </select>
                </div>

                <!-- Commentaires -->
                <div class="md:col-span-2">
                    <label for="commentaires" class="block text-sm font-medium text-gray-700 mb-2">
                        Commentaires
                    </label>
                    <textarea name="commentaires" id="commentaires" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Commentaires optionnels...">{{ old('commentaires') }}</textarea>
                </div>

                <!-- Notification enseignant -->
                <div class="md:col-span-2">
                    <div class="flex items-center">
                        <input type="checkbox" name="notifier_enseignant" id="notifier_enseignant" value="1" {{ old('notifier_enseignant') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="notifier_enseignant" class="ml-2 block text-sm text-gray-700">
                            Notifier l'enseignant par email
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('coordinateur.emplois.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Créer l'emploi du temps
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Validation des heures
document.getElementById('heure_fin').addEventListener('change', function() {
    const heureDebut = document.getElementById('heure_debut').value;
    const heureFin = this.value;

    if (heureDebut && heureFin && heureFin <= heureDebut) {
        alert('L\'heure de fin doit être après l\'heure de début.');
        this.value = '';
    }
});

// Validation des dates
document.getElementById('date_fin_semaine').addEventListener('change', function() {
    const dateDebut = document.getElementById('date_debut_semaine').value;
    const dateFin = this.value;

    if (dateDebut && dateFin && dateFin < dateDebut) {
        alert('La date de fin doit être après la date de début.');
        this.value = '';
    }
});
</script>
@endsection
