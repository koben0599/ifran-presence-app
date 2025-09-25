<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Emploi du Temps Enseignant</h1>
                    <p class="mt-2 text-gray-600">
                        Consultez l'emploi du temps de n'importe quel enseignant
                    </p>
                </div>
                <div class="flex space-x-3">
                    <a href="<?php echo e(route('emplois.index')); ?>" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Gestion emplois
                    </a>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Sélecteur d'enseignant - Fixe pendant le scroll -->
        <div class="sticky top-20 z-10 bg-white shadow rounded-lg p-6 mb-8">
            <div class="flex items-center space-x-4">
                <label for="enseignant-select" class="text-sm font-medium text-gray-700">
                    Sélectionner un enseignant :
                </label>
                <select id="enseignant-select" onchange="window.location.href=this.value" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <?php $__currentLoopData = $enseignants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enseignant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(route('admin.emploi-du-temps-enseignant', $enseignant->id)); ?>" 
                                <?php echo e($enseignantSelectionne && $enseignantSelectionne->id == $enseignant->id ? 'selected' : ''); ?>>
                            <?php echo e($enseignant->nom); ?> <?php echo e($enseignant->prenom); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <?php if($enseignantSelectionne): ?>
            <!-- Informations de l'enseignant -->
            <div class="bg-white shadow rounded-lg p-6 mb-8">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-blue-600">
                                <?php echo e(strtoupper(substr($enseignantSelectionne->nom, 0, 1) . substr($enseignantSelectionne->prenom, 0, 1))); ?>

                            </span>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            <?php echo e($enseignantSelectionne->nom); ?> <?php echo e($enseignantSelectionne->prenom); ?>

                        </h2>
                        <p class="text-gray-600"><?php echo e($enseignantSelectionne->email); ?></p>
                        <p class="text-sm text-gray-500">Enseignant</p>
                    </div>
                </div>
            </div>

            <?php if(empty($emploiParClasse)): ?>
                <!-- Aucun emploi du temps -->
                <div class="bg-white shadow rounded-lg p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun emploi du temps</h3>
                    <p class="mt-2 text-gray-500">
                        <?php echo e($enseignantSelectionne->nom); ?> <?php echo e($enseignantSelectionne->prenom); ?> n'a pas encore d'emploi du temps assigné.
                    </p>
                    <div class="mt-6">
                        <a href="<?php echo e(route('emplois.create')); ?>" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Créer un emploi du temps
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Emploi du temps par classe -->
                <div class="space-y-8">
                    <?php $__currentLoopData = $emploiParClasse; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classeId => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $classe = $data['classe'];
                            $emplois = $data['emplois'];
                        ?>
                        
                        <div class="bg-white shadow rounded-lg overflow-hidden">
                            <!-- En-tête de la classe -->
                            <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h2 class="text-xl font-bold text-white"><?php echo e($classe->nom); ?></h2>
                                        <p class="text-green-100 text-sm">
                                            <?php echo e(count($emplois->flatten())); ?> cours cette semaine
                                        </p>
                                        <p class="text-green-100 text-xs">
                                            <?php
                                                $lundi = \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::MONDAY);
                                                $vendredi = $lundi->copy()->addDays(4);
                                            ?>
                                            Du <?php echo e($lundi->format('d/m')); ?> au <?php echo e($vendredi->format('d/m')); ?>

                                        </p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <?php echo e($classe->nom); ?>

                                        </span>
                                        <a href="<?php echo e(route('emplois.create')); ?>?classe_id=<?php echo e($classe->id); ?>&enseignant_id=<?php echo e($enseignantSelectionne->id); ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white text-green-700 hover:bg-green-50">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Ajouter cours
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Contenu de l'emploi du temps -->
                            <div class="p-6">
                                <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                                    <?php $__currentLoopData = $joursSemaine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="space-y-3">
                                            <!-- En-tête du jour -->
                                            <div class="text-center">
                                                <h3 class="text-lg font-semibold text-gray-900 capitalize">
                                                    <?php echo e(ucfirst($jour)); ?>

                                                </h3>
                                                <p class="text-sm text-gray-500">
                                                    <?php
                                                        $lundi = \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::MONDAY);
                                                        $date = null;
                                                        switch(strtolower($jour)) {
                                                            case 'lundi':
                                                                $date = $lundi->copy();
                                                                break;
                                                            case 'mardi':
                                                                $date = $lundi->copy()->addDay();
                                                                break;
                                                            case 'mercredi':
                                                                $date = $lundi->copy()->addDays(2);
                                                                break;
                                                            case 'jeudi':
                                                                $date = $lundi->copy()->addDays(3);
                                                                break;
                                                            case 'vendredi':
                                                                $date = $lundi->copy()->addDays(4);
                                                                break;
                                                            case 'samedi':
                                                                $date = $lundi->copy()->addDays(5);
                                                                break;
                                                            case 'dimanche':
                                                                $date = $lundi->copy()->addDays(6);
                                                                break;
                                                            default:
                                                                $date = \Carbon\Carbon::now();
                                                        }
                                                    ?>
                                                    <?php echo e($date->format('d/m')); ?>

                                                </p>
                                            </div>

                                            <!-- Cours du jour -->
                                            <div class="space-y-3">
                                                <?php if(isset($emplois[$jour])): ?>
                                                    <?php $__currentLoopData = $emplois[$jour]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emploi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-green-500 hover:bg-gray-100 transition-colors duration-200">
                                                            <div class="space-y-2">
                                                                <!-- Heures -->
                                                                <div class="flex items-center justify-between">
                                                                    <span class="text-sm font-medium text-gray-900">
                                                                        <?php echo e(\Carbon\Carbon::parse($emploi->heure_debut)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($emploi->heure_fin)->format('H:i')); ?>

                                                                    </span>
                                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?php echo e($emploi->couleur_type); ?>">
                                                                        <?php echo e($emploi->type_francais); ?>

                                                                    </span>
                                                                </div>

                                                                <!-- Module -->
                                                                <div>
                                                                    <h4 class="font-medium text-gray-900 text-sm">
                                                                        <?php echo e($emploi->module->nom); ?>

                                                                    </h4>
                                                                    <p class="text-xs text-gray-500">
                                                                        <?php echo e($emploi->module->code); ?>

                                                                    </p>
                                                                </div>

                                                                <!-- Salle -->
                                                                <div class="flex items-center text-xs text-gray-600">
                                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                                    </svg>
                                                                    <?php echo e($emploi->salle); ?>

                                                                </div>

                                                                <!-- Durée -->
                                                                <div class="flex items-center text-xs text-gray-600">
                                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                    </svg>
                                                                    <?php echo e($emploi->duree); ?>h
                                                                </div>

                                                                <!-- Actions -->
                                                                <div class="flex items-center space-x-2 pt-2 border-t border-gray-200">
                                                                    <a href="<?php echo e(route('emplois.edit', $emploi->id)); ?>" 
                                                                       class="text-xs text-blue-600 hover:text-blue-800">
                                                                        Modifier
                                                                    </a>
                                                                    <form action="<?php echo e(route('emplois.destroy', $emploi->id)); ?>" method="POST" class="inline" 
                                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
                                                                        <?php echo csrf_field(); ?>
                                                                        <?php echo method_field('DELETE'); ?>
                                                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">
                                                                            Supprimer
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php else: ?>
                                                    <div class="text-center py-8">
                                                        <svg class="mx-auto h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        <p class="mt-2 text-sm text-gray-500">Aucun cours</p>
                                                        <a href="<?php echo e(route('emplois.create')); ?>?classe_id=<?php echo e($classe->id); ?>&enseignant_id=<?php echo e($enseignantSelectionne->id); ?>&jour_semaine=<?php echo e($jour); ?>" 
                                                           class="mt-2 inline-flex items-center text-xs text-blue-600 hover:text-blue-800">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                            </svg>
                                                            Ajouter
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Résumé -->
                <div class="mt-8 bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Résumé pour <?php echo e($enseignantSelectionne->nom); ?> <?php echo e($enseignantSelectionne->prenom); ?></h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <?php
                            $totalCours = 0;
                            $totalHeures = 0;
                            $typesCours = [];
                            
                            foreach($emploiParClasse as $data) {
                                foreach($data['emplois'] as $emploisJour) {
                                    foreach($emploisJour as $emploi) {
                                        $totalCours++;
                                        $totalHeures += $emploi->duree;
                                        $typesCours[$emploi->type] = ($typesCours[$emploi->type] ?? 0) + 1;
                                    }
                                }
                            }
                        ?>
                        
                        <div class="bg-blue-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-blue-600">Total cours</p>
                                    <p class="text-2xl font-bold text-blue-900"><?php echo e($totalCours); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-green-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-green-600">Heures totales</p>
                                    <p class="text-2xl font-bold text-green-900"><?php echo e($totalHeures); ?>h</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-purple-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-purple-600">Classes</p>
                                    <p class="text-2xl font-bold text-purple-900"><?php echo e(count($emploiParClasse)); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-yellow-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-yellow-600">Types de cours</p>
                                    <p class="text-2xl font-bold text-yellow-900"><?php echo e(count($typesCours)); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Aucun enseignant sélectionné -->
            <div class="bg-white shadow rounded-lg p-8 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Sélectionnez un enseignant</h3>
                <p class="mt-2 text-gray-500">Choisissez un enseignant dans la liste ci-dessus pour voir son emploi du temps.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/admin/emploi-du-temps-enseignant.blade.php ENDPATH**/ ?>