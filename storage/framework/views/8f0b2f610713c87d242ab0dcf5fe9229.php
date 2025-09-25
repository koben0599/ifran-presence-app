<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <!-- En-tête avec informations personnelles -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Tableau de Bord</h1>
                <p class="text-gray-600 mt-2">Bienvenue, <?php echo e($user->nom); ?> <?php echo e($user->prenom); ?></p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm text-gray-600">Aujourd'hui</p>
                    <p class="text-lg font-semibold text-gray-900"><?php echo e($aujourdhui); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartes de statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Séances aujourd'hui -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Séances aujourd'hui</p>
                    <p class="text-3xl font-bold"><?php echo e($seancesAujourdhui); ?></p>
                </div>
                <div class="bg-blue-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Séances cette semaine -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Cette semaine</p>
                    <p class="text-3xl font-bold"><?php echo e($seancesCetteSemaine); ?></p>
                </div>
                <div class="bg-green-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Taux de présence moyen -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Taux de présence</p>
                    <p class="text-3xl font-bold"><?php echo e($tauxMoyen); ?>%</p>
                </div>
                <div class="bg-purple-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm">Actions rapides</p>
                    <p class="text-lg font-semibold">Saisir présences</p>
                </div>
                <div class="bg-orange-400 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <a href="<?php echo e(route('enseignant.seances')); ?>" class="block mt-3 text-orange-100 hover:text-white text-sm font-medium">
                Voir mes séances →
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Séances à venir (simplifié) -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Mes prochaines séances</h2>
                <a href="<?php echo e(route('enseignant.seances')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Voir toutes →
                </a>
            </div>

            <?php if($seancesFutures->isEmpty()): ?>
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500 mt-2">Aucune séance prévue dans les 2 prochaines semaines</p>
            </div>
            <?php else: ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $seancesFutures->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full <?php echo e($seance->type_class); ?> flex items-center justify-center">
                            <svg class="w-5 h-5 <?php echo e($seance->type_icon_color); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($seance->type_icon_path); ?>"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900"><?php echo e($seance->module_nom); ?></p>
                            <p class="text-sm text-gray-600"><?php echo e($seance->classe_nom); ?> • <?php echo e($seance->date_formattee); ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <?php if($seance->can_saisir): ?>
                            <a href="<?php echo e(route('enseignant.saisir-presence', $seance->id)); ?>"
                               class="bg-blue-600 text-white text-xs px-3 py-1 rounded-lg hover:bg-blue-700 transition-colors">
                                Saisir
                            </a>
                        <?php endif; ?>
                        <?php if($seance->has_begun): ?>
                            <a href="<?php echo e(route('enseignant.saisir-presence', $seance->id)); ?>"
                               class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Statistiques rapides -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Taux de présence par classe</h2>
            <div class="space-y-4">
                <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe => $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <p class="font-medium text-sm"><?php echo e($classe); ?></p>
                        <p class="text-sm text-gray-600"><?php echo e($stat['taux']); ?>%</p>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                             style="width: <?php echo e($stat['taux']); ?>%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        <?php echo e($stat['present']); ?> présents / <?php echo e($stat['total']); ?>

                    </p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <!-- Graphique -->
    <?php if(!empty($chartClasses) && !empty($chartData)): ?>
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Évolution des présences</h2>
        <div class="h-64">
            <canvas id="presenceChart"></canvas>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('presenceChart').getContext('2d');
            try {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($chartClasses, JSON_HEX_QUOT | JSON_HEX_TAG, 512) ?>,
                        datasets: [{
                            label: 'Taux de présence (%)',
                            data: <?php echo json_encode($chartData, JSON_HEX_QUOT | JSON_HEX_TAG, 512) ?>,
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            } catch (e) {
                console.error('Erreur lors de l\'initialisation du graphique:', e);
            }
        });
    </script>
    <?php endif; ?>

    <!-- Alertes étudiants à risque -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Étudiants à risque</h2>
        <?php if(!empty($etudiantsRisque)): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classe</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taux de présence</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__currentLoopData = $etudiantsRisque; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                                        <span class="text-sm font-medium text-red-800">
                                            <?php echo e(substr($item['etudiant']->prenom, 0, 1)); ?><?php echo e(substr($item['etudiant']->nom, 0, 1)); ?>

                                        </span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo e($item['etudiant']->prenom); ?> <?php echo e($item['etudiant']->nom); ?>

                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                            <?php echo e($item['classe']); ?>

                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-red-500 h-2 rounded-full" style="width: <?php echo e($item['taux']); ?>%"></div>
                                </div>
                                <span class="text-sm text-gray-900"><?php echo e($item['taux']); ?>%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                À risque
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500 mt-2">Aucun étudiant à risque détecté</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Emploi du temps hebdomadaire -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-semibold">Mon Emploi du Temps - Semaine <?php echo e($semaineNumero); ?></h2>
                <p class="text-gray-600 text-sm">
                    Du <?php echo e($debutSemaine); ?> au <?php echo e($finSemaine); ?>

                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="<?php echo e(route('enseignant.emploi-du-temps')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Voir détail complet →
                </a>
            </div>
        </div>

        <?php if($emploisDuTemps->isEmpty()): ?>
        <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="text-gray-500 mt-2">Aucun emploi du temps publié pour cette semaine</p>
            <p class="text-gray-400 text-sm">Votre emploi du temps sera visible ici une fois publié par l'administration</p>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <?php $__currentLoopData = $joursSemaine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border border-gray-200 rounded-lg">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900 capitalize"><?php echo e($jour['nom']); ?></h3>
                    <p class="text-sm text-gray-600"><?php echo e($jour['date']); ?></p>
                </div>
                <div class="p-4 space-y-3">
                    <?php if(isset($emploisDuTemps[$jour['nom']])): ?>
                        <?php $__currentLoopData = $emploisDuTemps[$jour['nom']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emploi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white border border-gray-200 rounded-lg p-3 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900 text-sm"><?php echo e($emploi->module->nom); ?></h4>
                                    <p class="text-xs text-gray-600"><?php echo e($emploi->classe->nom); ?></p>
                                </div>
                                <div class="ml-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?php echo e($emploi->type_class); ?>">
                                        <?php echo e($emploi->type_label); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center text-xs text-gray-600">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <?php echo e($emploi->heure_debut); ?> - <?php echo e($emploi->heure_fin); ?>

                                </div>
                                <div class="flex items-center text-xs text-gray-600">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <?php echo e($emploi->salle); ?>

                                </div>
                                <?php if($emploi->commentaires): ?>
                                <div class="text-xs text-gray-500 bg-gray-50 p-2 rounded">
                                    <strong>Note :</strong> <?php echo e(\Illuminate\Support\Str::limit($emploi->commentaires, 50)); ?>

                                </div>
                                <?php endif; ?>
                            </div>
                            <?php if($emploi->peut_saisir): ?>
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <a href="<?php echo e(route('enseignant.saisir-presence', $emploi->id)); ?>"
                                   class="w-full bg-blue-600 text-white text-xs px-3 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Saisir présences
                                </a>
                            <?php elseif($emploi->jour_is_past): ?>
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <span class="text-xs text-gray-500 flex items-center justify-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Terminé
                                </span>
                            <?php else: ?>
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <span class="text-xs text-gray-500 flex items-center justify-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    À venir
                                </span>
                            <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <p class="text-gray-400 text-sm">Aucun cours</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/enseignant/dashboard.blade.php ENDPATH**/ ?>