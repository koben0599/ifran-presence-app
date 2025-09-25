<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Planning de la Semaine</h1>
                <p class="text-gray-600 mt-2 text-sm">Du <?php echo e($lundi->format('d/m/Y')); ?> au <?php echo e($vendredi->format('d/m/Y')); ?></p>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                <a href="<?php echo e(route('enseignant.emploi-du-temps')); ?>" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Emploi du temps
                </a>
                <form method="GET" action="" class="inline">
                    <label for="semaine" class="mr-2 text-sm font-medium text-gray-700">Semaine :</label>
                    <select name="semaine" id="semaine" class="border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                        <?php $__currentLoopData = $semainesDisponibles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s['lundi']); ?>" <?php if($lundi->format('Y-m-d') == $s['lundi']): ?> selected <?php endif; ?>>
                                Du <?php echo e(\Carbon\Carbon::parse($s['lundi'])->format('d/m/Y')); ?> au <?php echo e(\Carbon\Carbon::parse($s['vendredi'])->format('d/m/Y')); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </form>
                <?php if($actions): ?>
                <form method="POST" action="<?php echo e(route('enseignant.generer-seances')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="date_semaine" value="<?php echo e($lundi->format('Y-m-d')); ?>">
                    <div class="flex items-center gap-2">
                        <label class="flex items-center text-sm text-gray-700">
                            <input type="checkbox" name="force" value="1" class="mr-1">
                            Forcer
                        </label>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Régénérer
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    <?php if(session('success')): ?>
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-green-800"><?php echo e(session('success')); ?></p>
        </div>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <p class="text-red-800"><?php echo e(session('error')); ?></p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Note explicative sur la régénération -->
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="text-sm text-blue-800 font-medium mb-1">Régénération des séances</p>
                <p class="text-sm text-blue-700">
                    La régénération conserve tous les cours assignés par les coordinateurs ou administrateurs.
                    Cochez "Forcer" pour écraser les séances existantes.
                </p>
            </div>
        </div>
    </div>

    <!-- Grille du planning moderne -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <?php
            $joursFrancais = [
                'lundi' => 'Lundi',
                'mardi' => 'Mardi',
                'mercredi' => 'Mercredi',
                'jeudi' => 'Jeudi',
                'vendredi' => 'Vendredi'
            ];
            $jourCourant = \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd');
        ?>

        <?php $__currentLoopData = $joursSemaine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 flex flex-col min-h-[360px] card-hover">
            <!-- En-tête du jour -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-3 text-white flex justify-between items-center relative">
                <h3 class="text-lg font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke-width="2" />
                    </svg>
                    <?php echo e($joursFrancais[$jour] ?? $jour); ?>

                </h3>
                <?php if(strtolower($jourCourant) == strtolower($jour)): ?>
                    <span class="bg-yellow-300 text-yellow-900 px-3 py-1 rounded-full text-xs font-bold animate-pulse absolute -top-3 right-3">Aujourd'hui</span>
                <?php endif; ?>
            </div>

            <!-- Séances du jour -->
            <div class="p-4 flex-1 flex flex-col gap-4">
                <?php
                    $seancesJour = $planningOrganise[$jour] ?? collect();
                ?>
                <?php if($seancesJour->count() > 0): ?>
                    <?php $__currentLoopData = $seancesJour; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border border-gray-200 rounded-lg p-4 bg-white hover:bg-blue-50 transition-shadow">
                        <div class="space-y-2">
                            <!-- Module et Classe -->
                            <div>
                                <div class="text-base font-bold text-blue-900 truncate" title="<?php echo e($seance->module->nom ?? 'Module non défini'); ?>">
                                    <?php echo e($seance->module->nom ?? 'Module non défini'); ?>

                                </div>
                                <div class="text-sm text-blue-700 font-medium">
                                    <?php echo e($seance->classe->nom ?? 'Classe non définie'); ?>

                                </div>
                            </div>

                            <!-- Type et Créneau -->
                            <div class="flex items-center gap-2">
                                <span class="<?php echo e($seance->couleur_type); ?> px-3 py-1 rounded-full text-xs font-semibold">
                                    <?php echo e($seance->type_francais); ?>

                                </span>
                                <span class="bg-blue-200 text-blue-900 px-3 py-1 rounded-full text-xs font-semibold">
                                    <?php echo e($seance->creneau); ?>

                                </span>
                            </div>

                            <!-- Horaires et Salle -->
                            <div class="flex flex-col sm:flex-row items-start sm:items-center text-sm text-gray-600 gap-2 sm:gap-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <?php echo e($seance->date_debut->format('H:i')); ?> - <?php echo e($seance->date_fin->format('H:i')); ?>

                                </span>
                                <?php if($seance->salle): ?>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <?php echo e($seance->salle); ?>

                                </span>
                                <?php endif; ?>
                            </div>

                            <!-- Commentaires -->
                            <?php if($seance->commentaires): ?>
                            <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded relative group">
                                <strong>Note :</strong>
                                <span class="truncate inline-block max-w-[200px]"><?php echo e(\Illuminate\Support\Str::limit($seance->commentaires, 30)); ?></span>
                                <div class="absolute z-10 hidden group-hover:block bg-gray-800 text-white text-xs rounded p-2 mt-1 w-64">
                                    <?php echo e($seance->commentaires); ?>

                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="flex space-x-2 flex-wrap gap-2">
                                <?php if($seance->canSaisir(auth()->user())): ?>
                                    <a href="<?php echo e(route('enseignant.saisir-presence', $seance->id)); ?>"
                                       class="bg-blue-600 text-white text-sm px-4 py-1 rounded hover:bg-blue-700 transition-colors">
                                        Saisir
                                    </a>
                                    <a href="<?php echo e(route('enseignant.saisir-presence', $seance->id)); ?>"
                                       class="bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300 transition-colors"
                                       title="Voir détails">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                <?php elseif($seance->type === 'workshop' && auth()->user()->isCoordinateur()): ?>
                                    <span class="bg-orange-200 text-orange-900 text-sm px-4 py-1 rounded font-semibold">
                                        Workshop
                                    </span>
                                    <a href="<?php echo e(route('coordinateur.seances.presences', $seance)); ?>"
                                       class="bg-orange-200 text-orange-900 p-2 rounded hover:bg-orange-300 transition-colors"
                                       title="Gérer workshop">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    </a>
                                <?php elseif($seance->type === 'elearning' && auth()->user()->isCoordinateur()): ?>
                                    <span class="bg-purple-200 text-purple-900 text-sm px-4 py-1 rounded font-semibold">
                                        E-learning
                                    </span>
                                    <a href="<?php echo e(route('coordinateur.seances.presences', $seance)); ?>"
                                       class="bg-purple-200 text-purple-900 p-2 rounded hover:bg-purple-300 transition-colors"
                                       title="Gérer e-learning">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="flex flex-col justify-center items-center py-6 text-gray-400">
                        <svg class="mx-auto h-8 w-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-gray-500 text-sm">Aucune séance</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Statistiques de la semaine -->
    <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Statistiques de la Semaine</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total séances</p>
                        <p class="text-2xl font-bold"><?php echo e($statistiques['total']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-100">Présentiel</p>
                        <p class="text-2xl font-bold"><?php echo e($statistiques['presentiel']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-purple-100">E-learning</p>
                        <p class="text-2xl font-bold"><?php echo e($statistiques['elearning']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-lg p-4 text-white">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-orange-100">Workshop</p>
                        <p class="text-2xl font-bold"><?php echo e($statistiques['workshop']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover {
    transition: all 0.3s ease;
}
.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}
@media (max-width: 768px) {
    .grid {
        grid-template-columns: 1fr;
    }
    .sm\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
    .sm\:flex-row {
        flex-direction: column;
    }
    .sm\:items-center {
        align-items: flex-start;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/enseignant/planning-semaine.blade.php ENDPATH**/ ?>