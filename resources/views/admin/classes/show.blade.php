@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex flex-col items-center py-10">
    <div class="w-full max-w-6xl mx-auto bg-white rounded-3xl shadow-2xl p-10 border border-gray-100">
        <!-- Header modernisé -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-10 border-b pb-6 border-gray-200">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-indigo-900 mb-2 flex items-center gap-3">
                    <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7v-7"/></svg>
                    {{ $classe->nom }}
                </h1>
                <div class="flex flex-wrap gap-2 text-sm text-gray-500 font-medium">
                    <span>Niveau : <span class="text-indigo-700 font-bold">{{ $classe->niveau }}</span></span>
                    <span>Spécialité : <span class="text-indigo-700 font-bold">{{ $classe->specialite }}</span></span>
                </div>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.classes.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg font-semibold shadow hover:bg-gray-700 transition flex items-center gap-2">← Retour</a>
                <a href="{{ route('admin.classes.exportEtudiants', $classe->id) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg font-semibold shadow hover:bg-green-700 transition flex items-center gap-2">
                    <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 4v16m8-8H4'/></svg>
                    Exporter la liste
                </a>
                <a href="{{ route('admin.classes.edit', $classe->id) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold shadow hover:bg-indigo-700 transition flex items-center gap-2">Modifier la classe</a>
                <form action="{{ route('admin.classes.destroy', $classe->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold shadow hover:bg-red-700 transition flex items-center gap-2" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette classe ?')">Supprimer la classe</button>
                </form>
            </div>
        </div>

        <!-- Cartes infos clés -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-blue-50 rounded-2xl p-6 flex flex-col items-center shadow">
                <h3 class="text-lg font-semibold text-blue-800 mb-2">Coordinateur</h3>
                @if($classe->coordinateurs->count())
                    <img src="{{ $classe->coordinateurs->first()->profile_photo_url }}" alt="Photo" class="w-16 h-16 rounded-full border-4 border-blue-200 mb-2 object-cover shadow">
                    <p class="text-blue-800 font-bold">{{ $classe->coordinateurs->first()->prenom }} {{ $classe->coordinateurs->first()->nom }}</p>
                    <p class="text-xs text-gray-500">{{ $classe->coordinateurs->first()->email }}</p>
                @else
                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-2xl text-blue-400 mb-2">?</div>
                    <p class="text-blue-400 italic">Non assigné</p>
                @endif
            </div>
            <div class="bg-green-50 rounded-2xl p-6 flex flex-col items-center shadow">
                <h3 class="text-lg font-semibold text-green-800 mb-2">Étudiants</h3>
                <p class="text-green-600 text-3xl font-extrabold">{{ $classe->etudiants->count() }}</p>
                <span class="text-xs text-gray-500">étudiants inscrits</span>
            </div>
            <div class="bg-purple-50 rounded-2xl p-6 flex flex-col items-center shadow">
                <h3 class="text-lg font-semibold text-purple-800 mb-2">Taux de présence</h3>
                <p class="text-purple-600 text-3xl font-extrabold">{{ $classe->taux_presence }}%</p>
                <span class="text-xs text-gray-500">moyenne de la classe</span>
            </div>
        </div>

        <!-- Liste des étudiants -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Étudiants de la classe
            </h2>
            <input type="text" id="searchEtudiant" placeholder="Rechercher un étudiant..." class="mb-4 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-64 shadow">
            <div class="overflow-x-auto rounded-2xl shadow-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-green-100 to-green-300">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-900 uppercase tracking-wider">Photo</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-900 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-900 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-900 uppercase tracking-wider">Présence</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-900 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($classe->etudiants as $etudiant)
                            <tr class="hover:bg-green-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img src="{{ $etudiant->profile_photo_url }}" alt="Photo" class="w-10 h-10 rounded-full border-2 border-green-200 object-cover shadow">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $etudiant->prenom }} {{ $etudiant->nom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $etudiant->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    @php $taux = $etudiant->tauxPresence(); @endphp
                                    @if($taux !== null)
                                        <span class="font-semibold">{{ $taux }}%</span>
                                        @if($taux >= 90)
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-200 text-yellow-800" title="Assidu !">
                                                <svg class="w-4 h-4 mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.385 2.46a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.385-2.46a1 1 0 00-1.175 0l-3.385 2.46c-.784.57-1.838-.196-1.54-1.118l1.287-3.966a1 1 0 00-.364-1.118l-3.385-2.46c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                                Assidu
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-gray-400 italic">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.users.edit', $etudiant->id) }}" class="text-indigo-600 hover:underline text-sm">Modifier</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucun étudiant dans cette classe.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <script>
        document.getElementById('searchEtudiant').addEventListener('input', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#tableEtudiants tbody tr');
            rows.forEach(row => {
                let nom = row.cells[1]?.textContent.toLowerCase() || '';
                let email = row.cells[2]?.textContent.toLowerCase() || '';
                if (nom.includes(filter) || email.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        </script>

        <!-- Emplois du temps -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 4h6a2 2 0 002-2v-2a2 2 0 00-2-2H7a2 2 0 00-2 2v2a2 2 0 002 2z"/></svg>
                Emplois du temps détaillé
            </h2>
            <div class="overflow-x-auto rounded-2xl shadow-lg">
                <table class="min-w-full divide-y divide-gray-200 shadow rounded-lg">
                    <thead class="bg-gradient-to-r from-blue-100 to-blue-300">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Jour</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Heure</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Module</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Enseignant</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Salle</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $now = \Carbon\Carbon::now();
                            $lundi = $now->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
                            $vendredi = $lundi->copy()->endOfWeek(\Carbon\Carbon::FRIDAY);
                            $emplois = $classe->emploisDuTemps
                                ->filter(function($emploi) use ($lundi, $vendredi) {
                                    return $emploi->date_debut_semaine >= $lundi && $emploi->date_debut_semaine <= $vendredi;
                                })
                                ->sortBy(function($emploi) {
                                    return $emploi->date_debut_semaine . $emploi->jour_semaine . $emploi->heure_debut;
                                });
                        @endphp
                        @forelse($emplois as $emploi)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-4 py-4 whitespace-nowrap text-gray-900">{{ $emploi->date_publication ? $emploi->date_publication->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-blue-900 font-semibold">{{ $emploi->jour_francais ?? ucfirst($emploi->jour_semaine ?? $emploi->jour) }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-gray-700">{{ $emploi->heure_debut ?? $emploi->heure }} - {{ $emploi->heure_fin ?? '' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-indigo-700 font-bold">
                                    {{ $emploi->module->nom ?? '-' }}
                                    @if($emploi->module && $emploi->module->code)
                                        <span class="text-xs text-gray-400 ml-1">({{ $emploi->module->code }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-gray-700">{{ $emploi->enseignant->prenom ?? '-' }} {{ $emploi->enseignant->nom ?? '' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 rounded {{ $emploi->couleur_type ?? 'bg-gray-100 text-gray-800' }} text-xs font-semibold">
                                        {{ $emploi->type_francais ?? ucfirst($emploi->type) ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-gray-700">{{ $emploi->salle ?? '-' }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 rounded {{ $emploi->couleur_statut ?? 'bg-gray-100 text-gray-800' }} text-xs font-semibold">
                                        {{ $emploi->statut_cours ?? 'Normal' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <a href="{{ route('emplois.edit', $emploi->id) }}" class="text-indigo-600 hover:underline text-sm">Modifier</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-4 text-center text-gray-500">Aucun emploi du temps pour cette classe cette semaine.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


    </div>
</div>
@endsection
