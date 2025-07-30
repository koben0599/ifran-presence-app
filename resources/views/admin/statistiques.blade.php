@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Statistiques de Présence</h1>
                    <p class="text-gray-600">Tableau de bord pour l'équipe pédagogique</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="text-sm text-gray-500">Période</div>
                        <div class="text-lg font-bold text-gray-900">{{ now()->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total étudiants</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::where('role', 'etudiant')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total classes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Classe::count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total séances</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Seance::count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total présences</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Presence::count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique 1: Taux de présence par étudiant -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Taux de Présence par Étudiant</h2>
            <div class="h-96">
                <canvas id="presenceEtudiants"></canvas>
            </div>
        </div>

        <!-- Graphique 2: Taux de présence par classe -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Taux de Présence par Classe</h2>
            <div class="h-80">
                <canvas id="presenceClasses"></canvas>
            </div>
        </div>

        <!-- Graphique 3: Volume de cours par type -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Volume de Cours par Type</h2>
            <div class="h-80">
                <canvas id="volumeCours"></canvas>
            </div>
        </div>

        <!-- Légende des couleurs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Légende des Couleurs</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-700">≥ 85% (Excellent)</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-blue-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-700">70-84% (Bon)</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-700">50-69% (Moyen)</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-700">&lt; 50% (Faible)</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique 1: Taux de présence par étudiant
const ctxEtudiants = document.getElementById('presenceEtudiants').getContext('2d');
new Chart(ctxEtudiants, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_column($presenceParEtudiant, 'nom')) !!},
        datasets: [{
            label: 'Taux de présence (%)',
            data: {!! json_encode(array_column($presenceParEtudiant, 'taux')) !!},
            backgroundColor: {!! json_encode(array_map(function($item) {
                if ($item['taux'] >= 85) return 'rgba(34, 197, 94, 0.8)';
                if ($item['taux'] >= 70) return 'rgba(59, 130, 246, 0.8)';
                if ($item['taux'] >= 50) return 'rgba(245, 158, 11, 0.8)';
                return 'rgba(239, 68, 68, 0.8)';
            }, $presenceParEtudiant)) !!},
            borderColor: {!! json_encode(array_map(function($item) {
                if ($item['taux'] >= 85) return 'rgb(34, 197, 94)';
                if ($item['taux'] >= 70) return 'rgb(59, 130, 246)';
                if ($item['taux'] >= 50) return 'rgb(245, 158, 11)';
                return 'rgb(239, 68, 68)';
            }, $presenceParEtudiant)) !!},
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Graphique 2: Taux de présence par classe
const ctxClasses = document.getElementById('presenceClasses').getContext('2d');
new Chart(ctxClasses, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_column($presenceParClasse, 'classe')) !!},
        datasets: [{
            data: {!! json_encode(array_column($presenceParClasse, 'taux')) !!},
            backgroundColor: [
                'rgba(34, 197, 94, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(245, 158, 11, 0.8)',
                'rgba(239, 68, 68, 0.8)',
                'rgba(168, 85, 247, 0.8)',
                'rgba(236, 72, 153, 0.8)'
            ],
            borderColor: [
                'rgb(34, 197, 94)',
                'rgb(59, 130, 246)',
                'rgb(245, 158, 11)',
                'rgb(239, 68, 68)',
                'rgb(168, 85, 247)',
                'rgb(236, 72, 153)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.parsed + '%';
                    }
                }
            }
        }
    }
});

// Graphique 3: Volume de cours par type
const ctxVolume = document.getElementById('volumeCours').getContext('2d');
new Chart(ctxVolume, {
    type: 'pie',
    data: {
        labels: ['Présentiel', 'E-learning', 'Workshop'],
        datasets: [{
            data: [
                {{ $volumeCours['presentiel'] ?? 0 }},
                {{ $volumeCours['e-learning'] ?? 0 }},
                {{ $volumeCours['workshop'] ?? 0 }}
            ],
            backgroundColor: [
                'rgba(34, 197, 94, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(245, 158, 11, 0.8)'
            ],
            borderColor: [
                'rgb(34, 197, 94)',
                'rgb(59, 130, 246)',
                'rgb(245, 158, 11)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush
@endsection
