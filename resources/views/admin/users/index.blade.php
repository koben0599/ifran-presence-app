@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4">
    <div class="mb-8">
        @if($filter === 'faible_taux' && $selectedRole === 'etudiant')
            <h1 class="text-3xl font-bold text-red-800 mb-2">🚨 Étudiants à Risque</h1>
            <p class="text-red-600 mb-4">Liste des étudiants avec un taux de présence inférieur à 60%</p>
            <div class="p-6 bg-gradient-to-r from-red-50 to-orange-50 border-l-4 border-red-500 rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-bold text-red-800">Filtre actif : Étudiants à risque</h3>
                            <p class="text-red-700">Affichage des {{ $usersByRole['etudiant']->count() ?? 0 }} étudiants avec un taux de présence inférieur à 60%</p>
                            <p class="text-sm text-red-600 mt-1">Ces étudiants nécessitent une attention immédiate</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-red-600 border border-red-300 rounded-lg hover:bg-red-50 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Voir tous les étudiants
                    </a>
                </div>
            </div>
        @else
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestion des utilisateurs</h1>
            <p class="text-gray-600">Organisation par rôles et permissions</p>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="" class="mb-6 flex flex-wrap items-center gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, prénom ou email..." class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select name="role" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tous les rôles</option>
            <option value="admin" @if(request('role')=='admin') selected @endif>Administrateur</option>
            <option value="coordinateur" @if(request('role')=='coordinateur') selected @endif>Coordinateur</option>
            <option value="enseignant" @if(request('role')=='enseignant') selected @endif>Enseignant</option>
            <option value="etudiant" @if(request('role')=='etudiant') selected @endif>Étudiant</option>
            <option value="parent" @if(request('role')=='parent') selected @endif>Parent</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Filtrer</button>
    </form>

    <!-- Statistiques par rôle - Cliquables pour navigation interne -->
    <div class="sticky top-20 z-10 mb-8 bg-gray-50 py-4 px-4 rounded-lg shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            @foreach(['admin', 'coordinateur', 'enseignant', 'etudiant', 'parent'] as $role)
                <a href="#section-{{ $role }}" class="group">
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer {{ $role === 'admin' ? 'border-red-500 hover:border-red-600' : ($role === 'coordinateur' ? 'border-blue-500 hover:border-blue-600' : ($role === 'enseignant' ? 'border-green-500 hover:border-green-600' : ($role === 'etudiant' ? 'border-purple-500 hover:border-purple-600' : 'border-orange-500 hover:border-orange-600'))) }}">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold group-hover:scale-110 transition-transform duration-300
                                    {{ $role === 'admin' ? 'bg-red-500' : ($role === 'coordinateur' ? 'bg-blue-500' : ($role === 'enseignant' ? 'bg-green-500' : ($role === 'etudiant' ? 'bg-purple-500' : 'bg-orange-500'))) }}">
                                    {{ strtoupper(substr($role, 0, 1)) }}
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900 group-hover:text-gray-700 transition-colors">{{ ucfirst($role) }}s</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $roleStats[$role] ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center text-xs text-gray-500 group-hover:text-gray-700 transition-colors">
                            <span>Cliquez pour voir la liste</span>
                            <svg class="w-3 h-3 ml-1 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Bouton d'ajout -->
    <div class="mb-8 text-right">
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Ajouter un utilisateur
        </a>
    </div>

    <!-- Sections par rôle avec ancres -->
    @foreach(['admin', 'coordinateur', 'enseignant', 'etudiant', 'parent'] as $role)
        <div id="section-{{ $role }}" class="section-role">
            @if(($usersByRole[$role] ?? collect())->count() > 0)
                <div class="bg-white rounded-lg shadow-lg mb-8 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 {{ $role === 'etudiant' && $filter === 'faible_taux' ? 'bg-red-50' : 'bg-gray-50' }}">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold mr-3
                                    {{ $role === 'admin' ? 'bg-red-500' : ($role === 'coordinateur' ? 'bg-blue-500' : ($role === 'enseignant' ? 'bg-green-500' : ($role === 'etudiant' ? 'bg-purple-500' : 'bg-orange-500'))) }}">
                                    {{ strtoupper(substr($role, 0, 1)) }}
                                </div>
                                <h2 class="text-xl font-semibold text-gray-900">
                                    @if($role === 'etudiant' && $filter === 'faible_taux')
                                        🚨 Étudiants à Risque ({{ $usersByRole[$role]->count() }})
                                    @else
                                        {{ ucfirst($role) }}s ({{ $usersByRole[$role]->count() }})
                                    @endif
                                </h2>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                {{ $role === 'admin' ? 'bg-red-100 text-red-800' : ($role === 'coordinateur' ? 'bg-blue-100 text-blue-800' : ($role === 'enseignant' ? 'bg-green-100 text-green-800' : ($role === 'etudiant' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800'))) }}">
                                {{ ucfirst($role) }}
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Photo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom complet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                                    @if($role === 'etudiant')
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taux de présence</th>
                                    @endif
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($usersByRole[$role] as $user)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <img src="{{ $user->profile_photo_url }}" alt="Photo de {{ $user->full_name }}"
                                                 class="w-12 h-12 rounded-full object-cover border-2 border-gray-200 shadow">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900">{{ $user->full_name }}</div>
                                            <div class="text-xs text-gray-500">ID: {{ $user->id }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            @if($user->classes->count() > 0)
                                                @foreach($user->classes as $classe)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $classe->nom }}
                                                    </span>
                                                    @if(!$loop->last)
                                                        <br>
                                                    @endif
                                                @endforeach
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        @if($role === 'etudiant')
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            @php
                                                $totalPresences = $user->presences->count();
                                                $tauxPresence = 0;
                                                if ($totalPresences > 0) {
                                                    $presencesPresentes = $user->presences->where('statut', 'present')->count();
                                                    $tauxPresence = round(($presencesPresentes / $totalPresences) * 100, 1);
                                                }
                                            @endphp
                                            @if($totalPresences > 0)
                                                <div class="flex items-center">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        {{ $tauxPresence >= 85 ? 'bg-green-100 text-green-800' :
                                                           ($tauxPresence >= 70 ? 'bg-yellow-100 text-yellow-800' :
                                                           ($tauxPresence >= 60 ? 'bg-orange-100 text-orange-800' : 'bg-red-100 text-red-800')) }}">
                                                        {{ $tauxPresence }}%
                                                    </span>
                                                    @if($tauxPresence < 60)
                                                        <svg class="w-4 h-4 ml-1 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $presencesPresentes }}/{{ $totalPresences }} séances
                                                </div>
                                            @else
                                                <span class="text-gray-400">Aucune donnée</span>
                                            @endif
                                        </td>
                                        @endif
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-3">
                                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                                   class="text-blue-600 hover:text-blue-900 font-medium">
                                                    Éditer
                                                </a>
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-lg mb-8 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold mr-3
                                {{ $role === 'admin' ? 'bg-red-500' : ($role === 'coordinateur' ? 'bg-blue-500' : ($role === 'enseignant' ? 'bg-green-500' : ($role === 'etudiant' ? 'bg-purple-500' : 'bg-orange-500'))) }}">
                                {{ strtoupper(substr($role, 0, 1)) }}
                            </div>
                            <h2 class="text-xl font-semibold text-gray-900">{{ ucfirst($role) }}s (0)</h2>
                        </div>
                    </div>
                    <div class="px-6 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun {{ $role }} trouvé</h3>
                        <p class="mt-1 text-sm text-gray-500">Commencez par ajouter un nouveau {{ $role }}.</p>
                        <div class="mt-6">
                            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Ajouter un {{ $role }}
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</div>

<script>
// Animation smooth scroll pour les ancres
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
@endsection

@push('styles')
<style>
  .section-role {
    scroll-margin-top: 120px; /* adapte à la hauteur de tes cards sticky */
  }
</style>
@endpush
