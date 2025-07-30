@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Créer un utilisateur</h1>
    <div class="bg-white shadow-xl rounded-2xl p-8 max-w-lg mx-auto">
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="flex flex-col items-center mb-6">
                <div class="relative w-24 h-24 mb-2">
                    <img id="avatarPreview" src="https://ui-avatars.com/api/?name=User&background=4f46e5&color=fff&size=128" alt="Avatar" class="w-24 h-24 rounded-full border-4 border-blue-200 object-cover shadow">
                    <label for="photo" class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full p-2 cursor-pointer shadow-lg hover:bg-blue-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h6m2 2a2 2 0 11-4 0 2 2 0 014 0zm-6 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <input type="file" name="photo" id="photo" accept="image/*" class="hidden" onchange="previewPhoto(event)">
                    </label>
                </div>
                <span class="text-gray-500 text-xs">Photo de profil (optionnelle)</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="prenom" class="block text-gray-700 font-medium mb-2">Prénom</label>
                    <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="nom" class="block text-gray-700 font-medium mb-2">Nom</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="role" class="block text-gray-700 font-medium mb-2">Rôle</label>
                <select name="role" id="role" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="toggleRoleFields()">
                    <option value="">Sélectionner un rôle</option>
                    <option value="admin" @if(old('role')=='admin') selected @endif>Administrateur</option>
                    <option value="coordinateur" @if(old('role')=='coordinateur') selected @endif>Coordinateur</option>
                    <option value="enseignant" @if(old('role')=='enseignant') selected @endif>Enseignant</option>
                    <option value="etudiant" @if(old('role')=='etudiant') selected @endif>Étudiant</option>
                    <option value="parent" @if(old('role')=='parent') selected @endif>Parent</option>
                </select>
            </div>
            <!-- Champs spécifiques selon le rôle -->
            <div id="etudiant-fields" style="display:none;">
                <div class="mb-4">
                    <label for="classe_id" class="block text-gray-700 font-medium mb-2">Classe</label>
                    <select name="classe_id" id="classe_id" class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="">Sélectionner une classe</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" @if(old('classe_id')==$classe->id) selected @endif>{{ $classe->nom }}</option>
                        @endforeach
                    </select>
                </div>
                {{--
                <div class="mb-4">
                    <label for="filiere_id" class="block text-gray-700 font-medium mb-2">Filière</label>
                    <select name="filiere_id" id="filiere_id" class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="">Sélectionner une filière</option>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}" @if(old('filiere_id')==$filiere->id) selected @endif>{{ $filiere->nom }}</option>
                        @endforeach
                    </select>
                </div>
                --}}
            </div>
            <div id="coordinateur-fields" style="display:none;">
                <div class="mb-4">
                    <label for="classes" class="block text-gray-700 font-medium mb-2">Classes à coordonner</label>
                    <select name="classes[]" id="classes" multiple class="w-full border border-gray-300 rounded px-3 py-2">
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" @if(old('classes') && in_array($classe->id, old('classes', []))) selected @endif>{{ $classe->nom }}</option>
                        @endforeach
                    </select>
                    <span class="text-xs text-gray-500">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs classes.</span>
                </div>
            </div>

            <!-- Section pour les parents - Sélection des enfants -->
            <div id="parent-fields" style="display:none;">
                <div class="mb-4">
                    <label for="enfants" class="block text-gray-700 font-medium mb-2">Enfants (Étudiants)</label>
                    <select name="enfants[]" id="enfants" multiple class="w-full border border-gray-300 rounded px-3 py-2">
                        @foreach(\App\Models\User::where('role', 'etudiant')->get() as $etudiant)
                            <option value="{{ $etudiant->id }}"
                                @if(old('enfants') && in_array($etudiant->id, old('enfants', []))) selected @endif>
                                {{ $etudiant->prenom }} {{ $etudiant->nom }} ({{ $etudiant->classes->first()?->nom ?? 'Aucune classe' }})
                            </option>
                        @endforeach
                    </select>
                    <span class="text-xs text-gray-500">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs enfants</span>
                </div>
            </div>
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-2">Mot de passe</label>
                <input type="password" name="password" id="password" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex justify-end mt-6">
                <a href="{{ route('admin.users.index') }}" class="mr-4 px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Annuler</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 shadow">Créer</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhoto(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function toggleRoleFields() {
    var role = document.getElementById('role').value;
    document.getElementById('etudiant-fields').style.display = (role === 'etudiant') ? 'block' : 'none';
    document.getElementById('coordinateur-fields').style.display = (role === 'coordinateur') ? 'block' : 'none';
    document.getElementById('parent-fields').style.display = (role === 'parent') ? 'block' : 'none';
}
// Appel initial au chargement (pour old input)
document.addEventListener('DOMContentLoaded', function() {
    toggleRoleFields();
});
</script>
@endsection
