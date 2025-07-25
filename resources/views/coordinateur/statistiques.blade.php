@extends('layouts.app')

@section('title', 'Statistiques - Coordinateur')

@section('page-header')
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-xl p-8 text-white mb-6">
    <h1 class="text-3xl font-bold">Statistiques des présences</h1>
    <p class="text-purple-100 text-lg mt-2">Vue d'ensemble des présences et absences</p>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-blue-700">{{ $stats['total_seances'] ?? 0 }}</span>
        <span class="text-gray-600 mt-2">Total séances</span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-blue-700">{{ $stats['seances_this_week'] ?? 0 }}</span>
        <span class="text-gray-600 mt-2">Séances cette semaine</span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-green-600">{{ $stats['taux_presence'] ?? 0 }}%</span>
        <span class="text-gray-600 mt-2">Taux de présence</span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-red-600">{{ $stats['absences_non_justifiees'] ?? 0 }}</span>
        <span class="text-gray-600 mt-2">Absences non justifiées</span>
    </div>
</div>

<!-- Graphique : Taux de présence par étudiant -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold mb-4">Taux de présence par étudiant</h3>
    <canvas id="chartEtudiants" height="60"></canvas>
</div>

<!-- Graphique : Taux de présence par classe -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold mb-4">Taux de présence par classe</h3>
    <canvas id="chartClasses" height="60"></canvas>
</div>

<!-- Graphique : Volume de cours par type -->
<div class="bg-white rounded-lg shadow p-6 mb-8 flex items-center justify-center h-56">
    <h3 class="sr-only">Volume de cours par type</h3>
    <div class="w-full h-full flex items-center justify-center">
        <canvas id="chartVolume" class="w-full h-full"></canvas>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Taux de présence par étudiant
const dataEtudiants = {
    labels: {!! json_encode(array_map(fn($e) => $e['nom'].' '.$e['prenom'], $presencesParEtudiant)) !!},
    datasets: [{
        label: 'Taux de présence (%)',
        data: {!! json_encode(array_map(fn($e) => $e['taux'], $presencesParEtudiant)) !!},
        backgroundColor: {!! json_encode(array_map(fn($e) =>
            $e['taux'] >= 80 ? '#059669' : ($e['taux'] >= 60 ? '#4ade80' : ($e['taux'] >= 40 ? '#f59e42' : '#ef4444')),
            $presencesParEtudiant)) !!},
    }]
};
new Chart(document.getElementById('chartEtudiants'), {
    type: 'bar',
    data: dataEtudiants,
    options: {
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { min: 0, max: 100, ticks: { callback: v => v + '%' } } }
    }
});

// Taux de présence par classe
const dataClasses = {
    labels: {!! json_encode(array_map(fn($c) => $c['nom'], $presencesParClasse)) !!},
    datasets: [{
        label: 'Taux de présence (%)',
        data: {!! json_encode(array_map(fn($c) => $c['taux'], $presencesParClasse)) !!},
        backgroundColor: '#6366f1',
    }]
};
new Chart(document.getElementById('chartClasses'), {
    type: 'bar',
    data: dataClasses,
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { min: 0, max: 100, ticks: { callback: v => v + '%' } } }
    }
});

// Volume de cours par type
const dataVolume = {
    labels: {!! json_encode(array_map('ucfirst', array_keys($volumeCours))) !!},
    datasets: [{
        label: 'Volume',
        data: {!! json_encode(array_values($volumeCours)) !!},
        backgroundColor: ['#6366f1', '#0ea5e9', '#f59e42'],
    }]
};
new Chart(document.getElementById('chartVolume'), {
    type: 'doughnut',
    data: dataVolume,
    options: {
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endsection
