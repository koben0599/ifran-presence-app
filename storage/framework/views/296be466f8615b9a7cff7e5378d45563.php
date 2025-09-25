

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mes Statistiques Avancées</h1>
                    <p class="text-gray-600">Suivi de votre assiduité par semaine et par trimestre</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?php echo e(route('etudiant.statistiques')); ?>" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Statistiques générales
                    </a>
                </div>
            </div>
        </div>

        <!-- Graphique 1: Présence par séance cette semaine -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Présence par Séance - Semaine Actuelle</h2>
            <div class="h-80">
                <canvas id="presenceSemaine"></canvas>
            </div>
        </div>

        <!-- Graphique 2: Assiduité par trimestre -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Mon Assiduité par Trimestre</h2>
            <div class="h-80">
                <canvas id="assiduiteTrimestre"></canvas>
            </div>
        </div>

        <!-- Graphique 3: Assiduité de la classe par trimestre -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Assiduité de ma Classe par Trimestre</h2>
            <div class="h-80">
                <canvas id="assiduiteClasseTrimestre"></canvas>
            </div>
        </div>

        <!-- Tableau détaillé de la semaine -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Détail des Séances de la Semaine</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = $presenceSemaine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($seance['date']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo e($seance['heure']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo e($seance['module']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($seance['statut'] === 'present'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Présent
                                        </span>
                                    <?php elseif($seance['statut'] === 'absent'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Absent
                                        </span>
                                    <?php elseif($seance['statut'] === 'retard'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Retard
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Non enregistré
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Données PHP converties en JavaScript
const presenceSemaine = <?php echo json_encode($presenceSemaine, 15, 512) ?>;
const assiduiteTrimestre = <?php echo json_encode($assiduiteTrimestre, 15, 512) ?>;
const assiduiteClasseTrimestre = <?php echo json_encode($assiduiteClasseTrimestre, 15, 512) ?>;

// Fonction pour déterminer la couleur selon le statut
function getColorByStatut(statut) {
    switch(statut) {
        case 'present': return '#10b981'; // Vert
        case 'absent': return '#ef4444'; // Rouge
        case 'retard': return '#f59e0b'; // Orange
        default: return '#6b7280'; // Gris
    }
}

// Graphique 1: Présence par séance cette semaine
const ctx1 = document.getElementById('presenceSemaine').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: presenceSemaine.map(item => `${item.date} ${item.heure}`),
        datasets: [{
            label: 'Statut de Présence',
            data: presenceSemaine.map(item => {
                switch(item.statut) {
                    case 'present': return 100;
                    case 'absent': return 0;
                    case 'retard': return 50;
                    default: return 25;
                }
            }),
            backgroundColor: presenceSemaine.map(item => getColorByStatut(item.statut)),
            borderColor: presenceSemaine.map(item => getColorByStatut(item.statut)),
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const index = context.dataIndex;
                        const seance = presenceSemaine[index];
                        return `${seance.module}: ${seance.statut}`;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        if (value === 100) return 'Présent';
                        if (value === 50) return 'Retard';
                        if (value === 25) return 'Non enregistré';
                        return 'Absent';
                    }
                }
            },
            x: {
                ticks: {
                    maxRotation: 45,
                    minRotation: 45
                }
            }
        }
    }
});

// Graphique 2: Assiduité par trimestre
const ctx2 = document.getElementById('assiduiteTrimestre').getContext('2d');
new Chart(ctx2, {
    type: 'line',
    data: {
        labels: assiduiteTrimestre.map(item => item.trimestre),
        datasets: [{
            label: 'Mon Taux d\'Assiduité (%)',
            data: assiduiteTrimestre.map(item => item.taux),
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `Taux: ${context.parsed.y}%`;
                    }
                }
            }
        },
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
        }
    }
});

// Graphique 3: Assiduité de la classe par trimestre
const ctx3 = document.getElementById('assiduiteClasseTrimestre').getContext('2d');
new Chart(ctx3, {
    type: 'line',
    data: {
        labels: assiduiteClasseTrimestre.map(item => item.trimestre),
        datasets: [{
            label: 'Taux d\'Assiduité de la Classe (%)',
            data: assiduiteClasseTrimestre.map(item => item.taux),
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `Taux: ${context.parsed.y}%`;
                    }
                }
            }
        },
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
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/etudiant/statistiques-avancees.blade.php ENDPATH**/ ?>