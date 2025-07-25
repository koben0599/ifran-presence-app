@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex flex-col items-center py-8">
    <div class="sticky top-0 z-10 bg-white py-4 mb-4 shadow-sm border-b border-gray-200">
        <form method="GET" action="" class="flex flex-wrap items-center gap-4 justify-between max-w-5xl mx-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une classe..." class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-64">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Rechercher</button>
        </form>
    </div>
    <div class="w-full max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Liste des classes</h1>
            <a href="{{ route('admin.classes.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold shadow hover:bg-indigo-700 transition">+ Nouvelle classe</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'nom', 'direction' => (request('sort') === 'nom' && request('direction') === 'asc') ? 'desc' : 'asc'])) }}">
                                Nom
                                @if(request('sort') === 'nom')
                                    @if(request('direction') === 'asc') ▲ @else ▼ @endif
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'coordinateur_id', 'direction' => (request('sort') === 'coordinateur_id' && request('direction') === 'asc') ? 'desc' : 'asc'])) }}">
                                Coordinateur
                                @if(request('sort') === 'coordinateur_id')
                                    @if(request('direction') === 'asc') ▲ @else ▼ @endif
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Étudiants
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'taux_presence', 'direction' => (request('sort') === 'taux_presence' && request('direction') === 'asc') ? 'desc' : 'asc'])) }}">
                                Présence moyenne
                                @if(request('sort') === 'taux_presence')
                                    @if(request('direction') === 'asc') ▲ @else ▼ @endif
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($classes as $classe)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-800">
                                <div class="flex items-center gap-2">
                                    <span class="inline-block w-2 h-2 rounded-full bg-indigo-400"></span>
                                    {{ $classe->nom }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($classe->coordinateurs->count())
                                    @php $coord = $classe->coordinateurs->first(); @endphp
                                    <div class="flex items-center gap-2">
                                        <span class="inline-block w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                                            {{ strtoupper(substr($coord->prenom,0,1)) }}{{ strtoupper(substr($coord->nom,0,1)) }}
                                        </span>
                                        <span class="font-medium text-blue-800">{{ $coord->prenom }} {{ $coord->nom }}</span>
                                    </div>
                                @else
                                    <span class="italic text-gray-400">Non assigné</span>
                                @endif
                                <button type="button" onclick="toggleCoordForm('coord-form-{{ $classe->id }}')" class="ml-2 px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs hover:bg-indigo-200">Assigner coordinateur</button>
                                <form id="coord-form-{{ $classe->id }}" action="{{ route('admin.classes.assignCoordinateur', $classe->id) }}" method="POST" class="mt-2 hidden flex gap-2 items-center">
                                    @csrf
                                    <select name="coordinateur_id" class="border border-gray-300 rounded px-2 py-1">
                                        <option value="">Choisir...</option>
                                        @foreach($coordinateurs as $coord)
                                            <option value="{{ $coord->id }}">{{ $coord->prenom }} {{ $coord->nom }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2 py-1 bg-indigo-600 text-white rounded text-xs hover:bg-indigo-700">Valider</button>
                                    <button type="button" onclick="toggleCoordForm('coord-form-{{ $classe->id }}')" class="px-2 py-1 text-gray-500 hover:text-red-500 text-xs">Annuler</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button type="button" onclick="toggleEtudiants('etudiants-{{ $classe->id }}')" class="px-3 py-1 bg-green-100 text-green-800 rounded hover:bg-green-200 transition text-xs font-semibold">
                                    {{ $classe->etudiants->count() }} étudiants
                                </button>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $classe->taux_presence }}%</td>
                            <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                                <a href="{{ route('admin.classes.show', $classe->id) }}" class="text-blue-600 hover:underline text-sm">Voir</a>
                                <a href="{{ route('admin.classes.edit', $classe->id) }}" class="text-indigo-600 hover:underline text-sm">Modifier</a>
                                <form action="{{ route('admin.classes.destroy', $classe->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('Supprimer cette classe ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <tr id="etudiants-{{ $classe->id }}" style="display:none;">
                            <td colspan="5" class="bg-gray-50 px-8 py-4">
                                <div class="mb-2 text-sm text-gray-600 font-semibold">Étudiants de la classe {{ $classe->nom }} :</div>
                                <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                    @forelse($classe->etudiants as $etudiant)
                                        <li class="flex items-center gap-2 bg-white rounded shadow px-3 py-2 border border-gray-100">
                                            <span class="inline-block w-7 h-7 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold">
                                                {{ strtoupper(substr($etudiant->prenom,0,1)) }}{{ strtoupper(substr($etudiant->nom,0,1)) }}
                                            </span>
                                            <span>{{ $etudiant->prenom }} {{ $etudiant->nom }}</span>
                                            <span class="ml-auto text-xs text-gray-400">{{ $etudiant->email }}</span>
                                        </li>
                                    @empty
                                        <li class="italic text-gray-400">Aucun étudiant dans cette classe.</li>
                                    @endforelse
                                </ul>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucune classe trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $classes->links() }}
        </div>
    </div>
</div>
@endsection
<script>
function toggleEtudiants(id) {
    var row = document.getElementById(id);
    if (row.style.display === 'none') {
        row.style.display = '';
    } else {
        row.style.display = 'none';
    }
}
function toggleCoordForm(id) {
    var form = document.getElementById(id);
    if (form.classList.contains('hidden')) {
        form.classList.remove('hidden');
    } else {
        form.classList.add('hidden');
    }
}
</script>
<!--
Questions d'amélioration possibles :
- Ajouter la possibilité d'exporter la liste des étudiants d'une classe ?
- Permettre l'affectation rapide d'un coordinateur ?
- Afficher le taux de présence par étudiant ?
- Ajouter un bouton pour envoyer un email à tous les étudiants d'une classe ?
- Ajouter la pagination si beaucoup de classes ?
--> 