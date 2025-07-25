@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-8">
    <div class="w-full max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-10 border border-gray-200">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Modifier un emploi du temps</h1>
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        Erreurs de validation
                    </h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>
                                    @if(str_contains($error, 'date debut semaine'))
                                        Le champ "Date de début de semaine" est obligatoire.
                                    @elseif(str_contains($error, 'date fin semaine'))
                                        Le champ "Date de fin de semaine" est obligatoire.
                                    @elseif(str_contains($error, 'statut field is required'))
                                        Le champ "Statut" est obligatoire.
                                    @elseif(str_contains($error, 'heure debut field must match the format H:i'))
                                        Le champ "Heure de début" doit être au format HH:MM (ex : 14:00).
                                    @elseif(str_contains($error, 'heure fin field must match the format H:i'))
                                        Le champ "Heure de fin" doit être au format HH:MM (ex : 17:00).
                                    @else
                                        {{ $error }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <form action="{{ route('emplois.update', $emploi->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Classe (lecture seule) -->
                <div>
                    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                    <input type="hidden" name="classe_id" value="{{ $emploi->classe_id }}">
                    <input type="text" value="{{ $emploi->classe->nom }}" class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold" disabled>
                </div>
                <!-- Module -->
                <div>
                    <label for="module_id" class="block text-sm font-medium text-gray-700 mb-2">Module <span class="text-red-500">*</span></label>
                    <select name="module_id" id="module_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner un module</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->id }}" @if(old('module_id', $emploi->module_id) == $module->id) selected @endif>{{ $module->code }} - {{ $module->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Enseignant -->
                <div>
                    <label for="enseignant_id" class="block text-sm font-medium text-gray-700 mb-2">Enseignant <span class="text-red-500">*</span></label>
                    <select name="enseignant_id" id="enseignant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner un enseignant</option>
                        @foreach($enseignants as $enseignant)
                            <option value="{{ $enseignant->id }}" @if(old('enseignant_id', $emploi->enseignant_id) == $enseignant->id) selected @endif>{{ $enseignant->nom }} {{ $enseignant->prenom }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Jour de la semaine -->
                <div>
                    <label for="jour_semaine" class="block text-sm font-medium text-gray-700 mb-2">Jour <span class="text-red-500">*</span></label>
                    <select name="jour_semaine" id="jour_semaine" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        @foreach(['lundi','mardi','mercredi','jeudi','vendredi'] as $jour)
                            <option value="{{ $jour }}" @if(old('jour_semaine', $emploi->jour_semaine) == $jour) selected @endif>{{ ucfirst($jour) }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Heure de début -->
                <div>
                    <label for="heure_debut" class="block text-sm font-medium text-gray-700 mb-2">Heure de début <span class="text-red-500">*</span></label>
                    <input type="time" name="heure_debut" id="heure_debut" value="{{ old('heure_debut', substr($emploi->heure_debut, 0, 5)) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Heure de fin -->
                <div>
                    <label for="heure_fin" class="block text-sm font-medium text-gray-700 mb-2">Heure de fin <span class="text-red-500">*</span></label>
                    <input type="time" name="heure_fin" id="heure_fin" value="{{ old('heure_fin', substr($emploi->heure_fin, 0, 5)) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type <span class="text-red-500">*</span></label>
                    <select name="type" id="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="presentiel" @if(old('type', $emploi->type) == 'presentiel') selected @endif>Présentiel</option>
                        <option value="elearning" @if(old('type', $emploi->type) == 'elearning') selected @endif>E-learning</option>
                        <option value="workshop" @if(old('type', $emploi->type) == 'workshop') selected @endif>Workshop</option>
                    </select>
                </div>
                <!-- Salle -->
                <div>
                    <label for="salle" class="block text-sm font-medium text-gray-700 mb-2">Salle <span class="text-red-500">*</span></label>
                    <input type="text" name="salle" id="salle" value="{{ old('salle', $emploi->salle) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Statut -->
                <div>
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">Statut <span class="text-red-500">*</span></label>
                    <select name="statut" id="statut" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="brouillon" @if(old('statut', $emploi->statut) == 'brouillon') selected @endif>Brouillon</option>
                        <option value="planifie" @if(old('statut', $emploi->statut) == 'planifie') selected @endif>Planifié</option>
                        <option value="publie" @if(old('statut', $emploi->statut) == 'publie') selected @endif>Publié</option>
                    </select>
                </div>
            </div>
            <!-- Commentaires -->
            <div>
                <label for="commentaires" class="block text-sm font-medium text-gray-700 mb-2">Commentaires (optionnel)</label>
                <textarea name="commentaires" id="commentaires" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('commentaires', $emploi->commentaires) }}</textarea>
            </div>
            <!-- Dates de semaine (lecture seule) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de début de semaine</label>
                    <input type="text" value="{{ $emploi->date_debut_semaine }}" class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de fin de semaine</label>
                    <input type="text" value="{{ $emploi->date_fin_semaine }}" class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold" disabled>
                </div>
            </div>
            <div class="pt-2">
                <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-lg font-semibold text-lg shadow hover:bg-indigo-700 transition">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection 