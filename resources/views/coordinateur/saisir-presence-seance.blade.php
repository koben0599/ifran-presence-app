@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg animate-fade-in-up">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Bouton de retour -->
        <div class="mb-4">
            <a href="{{ route('coordinateur.index') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded shadow text-xs md:text-sm">
                &larr; Retour au tableau de bord
            </a>
        </div>
        <h2 class="text-2xl font-bold mb-6 text-blue-800">Saisir les présences - {{ $seance->module->nom }} ({{ $seance->classe->nom }})</h2>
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
                <form action="{{ route('coordinateur.presences.enregistrer') }}" method="POST">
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
                                    @php
                                        $presence = $seance->presences->where('etudiant_id', $etudiant->id)->first();
                                        $statut = $presence ? $presence->statut : 'present';
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-2">
                                            <img src="{{ $etudiant->profile_photo_url ?? asset('images/default.png') }}" alt="Photo" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                                        </td>
                                        <td class="px-4 py-2 font-semibold text-gray-700">{{ $etudiant->nom }}</td>
                                        <td class="px-4 py-2 text-gray-700">{{ $etudiant->prenom }}</td>
                                        <td class="px-4 py-2 flex items-center gap-2">
                                            <select name="presences[{{ $loop->index }}][statut]" class="form-select rounded border-gray-300">
                                                <option value="present" {{ $statut == 'present' ? 'selected' : '' }}>Présent</option>
                                                <option value="retard" {{ $statut == 'retard' ? 'selected' : '' }}>Retard</option>
                                                <option value="absent" {{ $statut == 'absent' ? 'selected' : '' }}>Absent</option>
                                            </select>
                                            <input type="hidden" name="presences[{{ $loop->index }}][etudiant_id]" value="{{ $etudiant->id }}">
                                            @if($presence)
                                                @if($statut == 'present')
                                                    <span class="inline-block px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Présent</span>
                                                @elseif($statut == 'retard')
                                                    <span class="inline-block px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">Retard</span>
                                                @elseif($statut == 'absent')
                                                    <span class="inline-block px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">Absent</span>
                                                @endif
                                            @endif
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
    </div>
</div>
@endsection
