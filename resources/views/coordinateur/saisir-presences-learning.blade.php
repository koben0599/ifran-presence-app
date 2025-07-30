@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h2 class="text-2xl font-bold mb-6 text-blue-800">Saisir les présences (E-learning)</h2>
    @forelse($seances as $seance)
        <div class="bg-white shadow rounded-lg mb-8">
            <div class="px-6 py-4 border-b flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <span class="font-semibold text-lg text-gray-700">{{ $seance->module->nom }}</span>
                    <span class="ml-2 text-sm text-gray-500">({{ $seance->classe->nom }})</span>
                </div>
                <div class="text-sm text-gray-500 mt-2 md:mt-0">
                    {{ \Carbon\Carbon::parse($seance->date_debut)->format('d/m/Y H:i') }} - {{ \Carbon\Carbon::parse($seance->date_fin)->format('H:i') }}
                </div>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('coordinateur.enregistrerPresences') }}">
                    @csrf
                    <input type="hidden" name="seance_id" value="{{ $seance->id }}">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Prénom</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($seance->classe->etudiants as $etudiant)
                                    <tr>
                                        <td class="px-4 py-2">
                                            <img src="{{ $etudiant->profile_photo_url ?? asset('images/default.png') }}" alt="Photo" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                                        </td>
                                        <td class="px-4 py-2 font-semibold text-gray-700">{{ $etudiant->nom }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $etudiant->prenom }}</td>
                                        <td class="px-4 py-2">
                                            <select name="presences[{{ $loop->index }}][statut]" class="form-select rounded border-gray-300">
                                                <option value="present">Présent</option>
                                                <option value="retard">Retard</option>
                                                <option value="absent">Absent</option>
                                            </select>
                                            <input type="hidden" name="presences[{{ $loop->index }}][etudiant_id]" value="{{ $etudiant->id }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-right">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-yellow-100 text-yellow-800 p-4 rounded shadow text-center">
            Aucune séance e-learning à saisir cette semaine.
        </div>
    @endforelse
</div>
@endsection
