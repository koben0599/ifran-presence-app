@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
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
        <a href="{{ route('coordinateur.index') }}" class="inline-flex items-center mb-6 text-blue-600 hover:text-blue-800 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            ← Retour au tableau de bord
        </a>
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 animate-fade-in-up">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Saisir les présences - {{ $seance->module->nom }} ({{ $seance->classe->nom }})</h1>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 text-sm">{{ $seance->module->nom }} ({{ $seance->classe->nom }})</span>
                        <span class="text-gray-400 text-xs">|</span>
                        <span class="text-gray-600 text-sm">{{ \Carbon\Carbon::parse($seance->date_debut)->format('d/m/Y H:i') }} - {{ \Carbon\Carbon::parse($seance->date_fin)->format('H:i') }}</span>
                    </div>
                </div>
                <div>
                    @if($seance->type === 'elearning')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold animate-pulse">
                            <svg class="w-4 h-4 mr-1 text-blue-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 0V4m0 16v-4"/></svg>
                            E-learning
                        </span>
                    @elseif($seance->type === 'workshop')
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-sm font-semibold animate-pulse">
                            <svg class="w-4 h-4 mr-1 text-orange-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21l3-1.5L15 21l-.75-4M12 3v8"/></svg>
                            Workshop
                        </span>
                    @endif
                </div>
            </div>
            <div class="p-6">
                <form action="{{ route('coordinateur.coordinateur.enregistrerPresences') }}" method="POST">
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
                                @foreach($etudiants as $etudiant)
                                    @php
                                        $presence = $seance->presences->where('etudiant_id', $etudiant->id)->first();
                                        $statut = $presence ? $presence->statut : 'present';
                                    @endphp
                                    <tr class="hover:bg-blue-50 transition-all duration-200">
                                        <td class="px-4 py-2">
                                            <img src="{{ $etudiant->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($etudiant->prenom . ' ' . $etudiant->nom) . '&background=4f46e5&color=fff' }}" alt="Photo" class="w-10 h-10 rounded-full object-cover border-2 border-blue-200 shadow-sm">
                                        </td>
                                        <td class="px-4 py-2 font-semibold text-gray-800">{{ $etudiant->nom }}</td>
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
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold animate-fade-in-up">
                                                        <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        Présent
                                                    </span>
                                                @elseif($statut == 'retard')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold animate-fade-in-up">
                                                        <svg class="w-4 h-4 mr-1 text-yellow-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01"/></svg>
                                                        Retard
                                                    </span>
                                                @elseif($statut == 'absent')
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold animate-fade-in-up">
                                                        <svg class="w-4 h-4 mr-1 text-red-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        Absent
                                                    </span>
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

<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fadeInUp 0.7s cubic-bezier(.39,.575,.565,1) both; }
</style>
