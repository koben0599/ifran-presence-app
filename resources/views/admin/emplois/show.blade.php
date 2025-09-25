@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- En-tête avec navigation -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
                    <a href="{{ route('admin.emplois.index') }}" class="hover:text-indigo-600">Emplois du Temps</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-900 font-medium">Détails du cours</span>
                </nav>
                <h1 class="text-3xl font-bold text-indigo-900">Détails du cours</h1>
                <p class="text-gray-600 mt-2">Informations complètes sur ce créneau de cours</p>
            </div>
            <div class="flex items-center space-x-4">
                @if($emploiPrecedent)
                    <a href="{{ route('admin.emplois.show', $emploiPrecedent) }}"
                       class="inline-flex items-center px-3 py-2 text-sm bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Précédent
                    </a>
                @endif
                @if($emploiSuivant)
                    <a href="{{ route('admin.emplois.show', $emploiSuivant) }}"
                       class="inline-flex items-center px-3 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                        Suivant
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @endif
                <a href="{{ route('admin.emplois.edit', $emploi) }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
            </div>
        </div>
    </div>

    <!-- Informations principales du cours -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Carte principale -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-blue-600 px-6 py-4 text-white">
                    <h2 class="text-2xl font-bold">{{ $emploi->module->nom ?? 'Module non défini' }}</h2>
                    <p class="text-indigo-100 mt-1">{{ $emploi->classe->nom ?? 'Classe non définie' }}</p>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Informations de base -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations générales</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Jour et horaire</dt>
                                    <dd class="text-sm text-gray-900 font-medium">
                                        {{ ucfirst($emploi->jour_semaine) }} de {{ $emploi->heure_debut }} à {{ $emploi->heure_fin }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Type de cours</dt>
                                    <dd class="text-sm text-gray-900">
                                        @if($emploi->type === 'presentiel')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Présentiel
                                            </span>
                                        @elseif($emploi->type === 'elearning')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                E-learning
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                Workshop
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Salle</dt>
                                    <dd class="text-sm text-gray-900 font-medium">{{ $emploi->salle }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Statut</dt>
                                    <dd class="text-sm text-gray-900">
                                        @if($emploi->est_publie)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Publié
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Brouillon
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Enseignant et classe -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Enseignant et classe</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Enseignant</dt>
                                    <dd class="text-sm text-gray-900 font-medium">
                                        {{ $emploi->enseignant->prenom ?? '' }} {{ $emploi->enseignant->nom ?? '' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Email enseignant</dt>
                                    <dd class="text-sm text-gray-900">{{ $emploi->enseignant->email ?? '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Classe</dt>
                                    <dd class="text-sm text-gray-900 font-medium">{{ $emploi->classe->nom ?? '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Période</dt>
                                    <dd class="text-sm text-gray-900">
                                        Du {{ \Carbon\Carbon::parse($emploi->date_debut_semaine)->format('d/m/Y') }}
                                        au {{ \Carbon\Carbon::parse($emploi->date_fin_semaine)->format('d/m/Y') }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Commentaires -->
                    @if($emploi->commentaires)
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Commentaires</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $emploi->commentaires }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div>
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistiques des séances</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Total des séances</span>
                        <span class="text-2xl font-bold text-indigo-600">{{ $statistiques['total_seances'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Terminées</span>
                        <span class="text-lg font-semibold text-green-600">{{ $statistiques['seances_terminees'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">En cours</span>
                        <span class="text-lg font-semibold text-blue-600">{{ $statistiques['seances_en_cours'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Annulées</span>
                        <span class="text-lg font-semibold text-red-600">{{ $statistiques['seances_annulees'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Reportées</span>
                        <span class="text-lg font-semibold text-orange-600">{{ $statistiques['seances_reportees'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.emplois.edit', $emploi) }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Modifier le cours
                    </a>
                    <form action="{{ route('admin.emplois.destroy', $emploi) }}" method="POST" class="inline-block w-full"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Supprimer le cours
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des séances -->
    @if($seances->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4 text-white">
            <h2 class="text-2xl font-bold">Séances programmées</h2>
            <p class="text-green-100 mt-1">{{ $seances->count() }} séance{{ $seances->count() > 1 ? 's' : '' }} trouvée{{ $seances->count() > 1 ? 's' : '' }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">État</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($seances as $seance)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($seance->date_debut)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($seance->date_debut)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($seance->date_fin)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($seance->date_debut)->diffInMinutes($seance->date_fin) }} min
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($seance->etat === 'terminee')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Terminée
                                    </span>
                                @elseif($seance->etat === 'en_cours')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        En cours
                                    </span>
                                @elseif($seance->etat === 'annulee')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Annulée
                                    </span>
                                @elseif($seance->etat === 'reportee')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        Reportée
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Programmée
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('seances.show', $seance) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    Voir
                                </a>
                                @if($seance->etat === 'programmee' || $seance->etat === 'en_cours')
                                    <a href="{{ route('seances.edit', $seance) }}" class="text-blue-600 hover:text-blue-900">
                                        Modifier
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune séance programmée</h3>
        <p class="text-gray-600 mb-4">Aucune séance n'a encore été générée pour ce cours.</p>
        <a href="{{ route('admin.emplois.generer-seances') }}"
           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Générer les séances
        </a>
    </div>
    @endif
</div>
@endsection
