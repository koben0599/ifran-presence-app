@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-4">
        Taux de présence par étudiant – {{ $classe->nom }}<br>
        Semaine du {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}
    </h2>
    <div class="bg-white rounded shadow p-6">
        <canvas id="presenceBarChart" height="100"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('presenceBarChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Taux de présence (%)',
                data: @json($data),
                backgroundColor: @json($colors),
                borderWidth: 1,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y', // Horizontal bar
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    title: { display: true, text: 'Taux de présence (%)' }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.x + '%';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection 