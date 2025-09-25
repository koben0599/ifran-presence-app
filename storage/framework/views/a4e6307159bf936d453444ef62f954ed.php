<?php $__env->startSection('title', 'Statistiques - Coordinateur'); ?>

<?php $__env->startSection('page-header'); ?>
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-xl p-8 text-white mb-6">
    <h1 class="text-3xl font-bold">Statistiques des présences</h1>
    <p class="text-purple-100 text-lg mt-2">Vue d'ensemble des présences et absences</p>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-blue-700"><?php echo e($stats['total_seances'] ?? 0); ?></span>
        <span class="text-gray-600 mt-2">Total séances</span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-blue-700"><?php echo e($stats['seances_this_week'] ?? 0); ?></span>
        <span class="text-gray-600 mt-2">Séances cette semaine</span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-green-600"><?php echo e($stats['taux_presence'] ?? 0); ?>%</span>
        <span class="text-gray-600 mt-2">Taux de présence</span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
        <span class="text-2xl font-bold text-red-600"><?php echo e($stats['absences_non_justifiees'] ?? 0); ?></span>
        <span class="text-gray-600 mt-2">Absences non justifiées</span>
    </div>
</div>

<!-- Graphique : Taux de présence par étudiant -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold mb-4">Taux de présence par étudiant</h3>
    <div class="h-96">
        <canvas id="chartEtudiants"></canvas>
    </div>
</div>

<!-- Graphique : Taux de présence par classe -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold mb-4">Taux de présence par classe</h3>
    <div class="h-80">
        <canvas id="chartClasses"></canvas>
    </div>
</div>

<!-- Graphique : Volume de cours par type -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold mb-4">Volume de cours par type</h3>
    <div class="h-80">
        <canvas id="chartVolume"></canvas>
    </div>
</div>

<!-- Légende des couleurs -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-4">Légende des couleurs</h3>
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

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique : Taux de présence par étudiant
const ctxEtudiants = document.getElementById('chartEtudiants').getContext('2d');
new Chart(ctxEtudiants, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labelsEtudiants, 15, 512) ?>,
        datasets: [{
            label: 'Taux de présence (%)',
            data: <?php echo json_encode($dataEtudiants, 15, 512) ?>,
            backgroundColor: <?php echo json_encode($bgColorsEtudiants, 15, 512) ?>,
            borderColor: <?php echo json_encode($borderColorsEtudiants, 15, 512) ?>,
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

// Graphique : Taux de présence par classe
const ctxClasses = document.getElementById('chartClasses').getContext('2d');
new Chart(ctxClasses, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($labelsClasses, 15, 512) ?>,
        datasets: [{
            data: <?php echo json_encode($dataClasses, 15, 512) ?>,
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

// Graphique : Volume de cours par type
const ctxVolume = document.getElementById('chartVolume').getContext('2d');
new Chart(ctxVolume, {
    type: 'pie',
    data: {
        labels: ['Présentiel', 'E-learning', 'Workshop'],
        datasets: [{
            data: <?php echo json_encode([$volume['presentiel'] ?? 0, $volume['e-learning'] ?? 0, $volume['workshop'] ?? 0]) ?>,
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/coordinateur/statistiques.blade.php ENDPATH**/ ?>