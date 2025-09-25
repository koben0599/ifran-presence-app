@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-8">
    <div class="w-full max-w-lg mx-auto bg-white rounded-2xl shadow-lg p-10 border border-gray-200">
        <div class="flex flex-col items-center mb-8">
            @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo actuelle" class="h-24 w-24 rounded-full object-cover border-4 border-indigo-200 shadow">
            @else
                <div class="h-24 w-24 rounded-full bg-indigo-100 flex items-center justify-center text-3xl font-bold text-indigo-500 border-4 border-indigo-200 shadow">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            @endif
            <span class="mt-3 inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{ ucfirst($user->role) }}</span>
        </div>
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">Modifier l'utilisateur</h1>
        <p class="text-center text-gray-500 mb-8">Mettez à jour les informations de l'utilisateur.</p>
        <h2 class="text-center text-sm text-gray-600 mb-4">ID utilisateur : {{ $user->id }} | Nom complet : {{ $user->prenom }} {{ $user->nom }}</h2>
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="w-full max-w-lg mx-auto" novalidate>
            @csrf
            @method('PUT')
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="nom">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        Nom
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('nom') border-red-500 @else border-gray-200 @enderror"
                           id="nom" name="nom" type="text" value="{{ old('nom', $user->nom) }}"
                           placeholder="Nom" required minlength="2" maxlength="255">
                    @error('nom')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="prenom">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        Prénom
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('prenom') border-red-500 @else border-gray-200 @enderror"
                           id="prenom" name="prenom" type="text" value="{{ old('prenom', $user->prenom) }}"
                           placeholder="Prénom" required minlength="2" maxlength="255">
                    @error('prenom')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="email">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                        Email
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('email') border-red-500 @else border-gray-200 @enderror"
                           id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                           placeholder="adresse@email.com" required>
                    @error('email')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="role">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Rôle
                    </label>
                    <div class="relative">
                        <select class="block appearance-none w-full bg-gray-200 border rounded py-3 px-4 pr-8 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('role') border-red-500 @else border-gray-200 @enderror"
                                id="role" name="role" required>
                            @foreach($roles as $role)
                                <option value="{{ $role }}" @if(old('role', $user->role) == $role) selected @endif>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                    @error('role')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full md:w-1/2 px-3" id="classe-section" style="display: none;">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="classe_id">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Classe
                    </label>
                    <div class="relative">
                        <select class="block appearance-none w-full bg-gray-200 border rounded py-3 px-4 pr-8 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('classe_id') border-red-500 @else border-gray-200 @enderror"
                                id="classe_id" name="classe_id">
                            <option value="">Sélectionner une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" @if(old('classe_id', $user->classes->first()?->id) == $classe->id) selected @endif>{{ $classe->nom }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                    @error('classe_id')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section pour les coordinateurs - Sélection de plusieurs classes -->
                <div class="w-full px-3" id="coordinateur-classes-section" style="display: none;">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="classes">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Classes à coordonner
                    </label>

                    @if($user->role === 'coordinateur' && $user->classes->count() > 0)
                        <div class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-sm font-medium text-blue-800">Classes actuellement assignées :</span>
                            </div>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach($user->classes as $classe)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $classe->nom }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="relative">
                        <select class="block appearance-none w-full bg-gray-200 border rounded py-3 px-4 pr-8 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500" id="classes" name="classes[]" multiple>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}"
                                    @if($user->role === 'coordinateur' && $user->classes->contains($classe->id)) selected @endif>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                    <p class="text-gray-500 text-xs italic mt-1">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs classes</p>
                </div>

                <!-- Section pour les parents - Sélection des enfants -->
                <div class="w-full px-3" id="enfants-section" style="display: none;">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="enfants">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                        </svg>
                        Enfants (Étudiants)
                    </label>
                    <div class="relative">
                        <select class="block appearance-none w-full bg-gray-200 border rounded py-3 px-4 pr-8 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500" id="enfants" name="enfants[]" multiple>
                            @php
                                $etudiantsParClasse = $etudiants->groupBy(function($etudiant) {
                                    return $etudiant->classes->first()?->nom ?? 'Aucune classe';
                                });
                            @endphp
                            @foreach($etudiantsParClasse as $classe => $etudiantsClasse)
                                <optgroup label="{{ $classe }}">
                                    @foreach($etudiantsClasse as $etudiant)
                                        <option value="{{ $etudiant->id }}"
                                            @if($user->enfants->contains($etudiant->id)) selected @endif>
                                            {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                        </div>
                    </div>
                    <p class="text-gray-500 text-xs italic mt-1">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs enfants</p>
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="password">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>
                        Nouveau mot de passe
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('password') border-red-500 @else border-gray-200 @enderror"
                           id="password" name="password" type="password"
                           placeholder="Laissez vide pour ne pas changer" minlength="8">
                    <p class="text-gray-500 text-xs italic mt-1">Minimum 8 caractères. Laissez vide pour conserver le mot de passe actuel.</p>
                    @error('password')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="photo">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                        </svg>
                        Photo de profil
                    </label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 @error('photo') border-red-500 @else border-gray-200 @enderror"
                           id="photo" name="photo" type="file" accept="image/*">
                    <p class="text-gray-500 text-xs italic mt-1">Formats acceptés : JPG, PNG, GIF (max 2MB)</p>
                    @error('photo')
                        <p class="text-red-500 text-xs italic">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2 flex gap-4">
                <a href="{{ route('admin.users.index') }}"
                   class="flex-1 py-3 bg-gray-500 text-white rounded-lg font-semibold text-lg shadow hover:bg-gray-600 transition text-center">
                    <svg class="inline w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                    </svg>
                    Annuler
                </a>
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white rounded-lg font-semibold text-lg shadow hover:bg-indigo-700 transition">
                    <svg class="inline w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const classeSection = document.getElementById('classe-section');
    const coordinateurClassesSection = document.getElementById('coordinateur-classes-section');
    const enfantsSection = document.getElementById('enfants-section');
    const classeSelect = document.getElementById('classe_id');

    function toggleSections() {
        const selectedRole = roleSelect.value;

        // Masquer toutes les sections d'abord
        classeSection.style.display = 'none';
        coordinateurClassesSection.style.display = 'none';
        enfantsSection.style.display = 'none';

        // Afficher les sections appropriées selon le rôle
        if (selectedRole === 'etudiant') {
            classeSection.style.display = 'block';
            classeSelect.required = true;
        } else if (selectedRole === 'coordinateur') {
            coordinateurClassesSection.style.display = 'block';
            classeSelect.required = false;
        } else if (selectedRole === 'parent') {
            enfantsSection.style.display = 'block';
        } else {
            // Pour admin et enseignant, aucune section spéciale
            classeSelect.required = false;
        }
    }

    // Initialiser l'affichage au chargement
    toggleSections();

    // Écouter les changements de rôle
    roleSelect.addEventListener('change', toggleSections);
});
</script>
