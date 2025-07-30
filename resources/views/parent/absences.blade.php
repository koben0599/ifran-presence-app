@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Absences de mes Enfants</h1>
                    <p class="text-gray-600">Consultez les absences de vos enfants organisées par type de cours et statut de justification</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="text-sm text-gray-500">Total Absences</div>
                        <div class="text-2xl font-bold text-red-600">
                            {{ collect($absencesParEnfant)->sum(function($data) { return $data['stats']['total_absences']; }) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(empty($absencesParEnfant))
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-8 text-center">
                <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-blue-900 mb-2">Aucun enfant enregistré</h3>
                <p class="text-blue-700">Vous n'avez pas encore d'enfants enregistrés dans le système.</p>
            </div>
        @else
            @foreach($absencesParEnfant as $enfantId => $data)
            <div class="mb-12">
                <!-- En-tête de l'enfant -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200 bg-indigo-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-indigo-900">{{ $data['enfant']->name }}</h2>
                                    <p class="text-indigo-700">{{ $data['enfant']->classe->nom ?? 'Classe non définie' }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-4">
                                <div class="text-center">
                                    <div class="text-sm text-gray-500">Total</div>
                                    <div class="text-2xl font-bold text-red-600">{{ $data['stats']['total_absences'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-sm text-gray-500">Non Justifiées</div>
                                    <div class="text-2xl font-bold text-red-600">{{ $data['stats']['absences_non_justifiees'] }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-sm text-gray-500">Justifiées</div>
                                    <div class="text-2xl font-bold text-green-600">{{ $data['stats']['absences_justifiees'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques par type -->
                    <div class="px-6 py-4 bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-100 text-blue-800 rounded-lg p-3">
                                <div class="font-semibold text-sm">Présentiel</div>
                                <div class="text-lg font-bold">{{ $data['stats']['par_type']['presentiel'] }} absences</div>
                            </div>
                            <div class="bg-purple-100 text-purple-800 rounded-lg p-3">
                                <div class="font-semibold text-sm">E-Learning</div>
                                <div class="text-lg font-bold">{{ $data['stats']['par_type']['elearning'] }} absences</div>
                            </div>
                            <div class="bg-orange-100 text-orange-800 rounded-lg p-3">
                                <div class="font-semibold text-sm">Workshop</div>
                                <div class="text-lg font-bold">{{ $data['stats']['par_type']['workshop'] }} absences</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Absences Non Justifiées -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Absences Non Justifiées</h3>

                    <!-- Cours en Présentiel -->
                    @if($data['absencesOrganisees']['non_justifiees']['presentiel']->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-red-50">
                            <h4 class="text-lg font-semibold text-red-900 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Cours en Présentiel - Semestre {{ now()->month >= 9 ? '1' : '2' }} ({{ now()->year }}/{{ now()->year + 1 }})
                            </h4>
                        </div>

                        <div class="overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salle</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absencesOrganisees']['non_justifiees']['presentiel'] as $absence)
                                        <tr class="hover:bg-red-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $absence->seance->date_debut->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $absence->seance->date_debut->format('H:i') }} - {{ $absence->seance->date_fin->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $absence->seance->module->nom ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->enseignant->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->salle ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Cours en E-Learning -->
                    @if($data['absencesOrganisees']['non_justifiees']['elearning']->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-purple-50">
                            <h4 class="text-lg font-semibold text-purple-900 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                </svg>
                                Cours en E-Learning - Semestre {{ now()->month >= 9 ? '1' : '2' }} ({{ now()->year }}/{{ now()->year + 1 }})
                            </h4>
                        </div>

                        <div class="overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plateforme</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absencesOrganisees']['non_justifiees']['elearning'] as $absence)
                                        <tr class="hover:bg-purple-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $absence->seance->date_debut->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $absence->seance->date_debut->format('H:i') }} - {{ $absence->seance->date_fin->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $absence->seance->module->nom ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->enseignant->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->salle ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Workshops -->
                    @if($data['absencesOrganisees']['non_justifiees']['workshop']->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-orange-50">
                            <h4 class="text-lg font-semibold text-orange-900 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                Workshops - Semestre {{ now()->month >= 9 ? '1' : '2' }} ({{ now()->year }}/{{ now()->year + 1 }})
                            </h4>
                        </div>

                        <div class="overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lieu</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absencesOrganisees']['non_justifiees']['workshop'] as $absence)
                                        <tr class="hover:bg-orange-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $absence->seance->date_debut->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $absence->seance->date_debut->format('H:i') }} - {{ $absence->seance->date_fin->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $absence->seance->module->nom ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->enseignant->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->salle ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($data['absencesOrganisees']['non_justifiees']['presentiel']->isEmpty() &&
                        $data['absencesOrganisees']['non_justifiees']['elearning']->isEmpty() &&
                        $data['absencesOrganisees']['non_justifiees']['workshop']->isEmpty())
                    <div class="bg-green-50 border border-green-200 rounded-xl p-8 text-center">
                        <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-green-900 mb-2">Aucune absence non justifiée</h3>
                        <p class="text-green-700">Excellent ! {{ $data['enfant']->name }} n'a aucune absence non justifiée.</p>
                    </div>
                    @endif
                </div>

                <!-- Absences Justifiées -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Absences Justifiées</h3>

                    <!-- Cours en Présentiel -->
                    @if($data['absencesOrganisees']['justifiees']['presentiel']->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
                            <h4 class="text-lg font-semibold text-green-900 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Cours en Présentiel - Semestre {{ now()->month >= 9 ? '1' : '2' }} ({{ now()->year }}/{{ now()->year + 1 }})
                            </h4>
                        </div>

                        <div class="overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Justification</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absencesOrganisees']['justifiees']['presentiel'] as $absence)
                                        <tr class="hover:bg-green-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $absence->seance->date_debut->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $absence->seance->date_debut->format('H:i') }} - {{ $absence->seance->date_fin->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $absence->seance->module->nom ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->enseignant->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->justification->raison ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Cours en E-Learning -->
                    @if($data['absencesOrganisees']['justifiees']['elearning']->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
                            <h4 class="text-lg font-semibold text-green-900 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                </svg>
                                Cours en E-Learning - Semestre {{ now()->month >= 9 ? '1' : '2' }} ({{ now()->year }}/{{ now()->year + 1 }})
                            </h4>
                        </div>

                        <div class="overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Justification</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absencesOrganisees']['justifiees']['elearning'] as $absence)
                                        <tr class="hover:bg-green-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $absence->seance->date_debut->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $absence->seance->date_debut->format('H:i') }} - {{ $absence->seance->date_fin->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $absence->seance->module->nom ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->enseignant->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->justification->raison ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Workshops -->
                    @if($data['absencesOrganisees']['justifiees']['workshop']->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 bg-green-50">
                            <h4 class="text-lg font-semibold text-green-900 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                Workshops - Semestre {{ now()->month >= 9 ? '1' : '2' }} ({{ now()->year }}/{{ now()->year + 1 }})
                            </h4>
                        </div>

                        <div class="overflow-hidden">
                            <div class="max-h-64 overflow-y-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enseignant</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Justification</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($data['absencesOrganisees']['justifiees']['workshop'] as $absence)
                                        <tr class="hover:bg-green-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $absence->seance->date_debut->format('d/m/Y') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $absence->seance->date_debut->format('H:i') }} - {{ $absence->seance->date_fin->format('H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $absence->seance->module->nom ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->seance->enseignant->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $absence->justification->raison ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($data['absencesOrganisees']['justifiees']['presentiel']->isEmpty() &&
                        $data['absencesOrganisees']['justifiees']['elearning']->isEmpty() &&
                        $data['absencesOrganisees']['justifiees']['workshop']->isEmpty())
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-8 text-center">
                        <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-blue-900 mb-2">Aucune absence justifiée</h3>
                        <p class="text-blue-700">{{ $data['enfant']->name }} n'a aucune absence justifiée dans son historique.</p>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        @endif

        <!-- Actions -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4">
            <a href="{{ route('parent.enfants') }}"
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Voir mes enfants
            </a>
        </div>
    </div>
</div>
@endsection
