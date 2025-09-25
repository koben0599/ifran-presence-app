<?php $__env->startSection('title', 'Tableau de bord Coordinateur - IFRAN Presence'); ?>

<?php $__env->startSection('page-header'); ?>
<div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-xl shadow-xl p-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold mb-2">Tableau de bord Coordinateur</h1>
            <p class="text-purple-100 text-lg">Gestion avancée des séances et présences</p>
            <div class="flex items-center mt-4 space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm">En ligne</span>
                </div>
                <span class="text-sm text-purple-200">•</span>
                <span class="text-sm text-purple-200">Coordinateur</span>
            </div>
        </div>
        <div class="hidden md:block">
            <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<!-- Messages de statut -->
<?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="mb-6 p-4 <?php echo e($message['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'); ?> rounded-lg animate-fade-in-up">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <?php echo e($message['content']); ?>

        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<!-- Statistiques rapides -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
    <div class="bg-white rounded-lg shadow p-4 md:p-6 flex flex-col items-center">
        <span class="text-xl md:text-2xl font-bold text-blue-700"><?php echo e($seancesThisWeek); ?></span>
        <span class="text-gray-600 mt-2 text-xs md:text-base">Séances cette semaine</span>
    </div>
    <div class="bg-white rounded-lg shadow p-4 md:p-6 flex flex-col items-center">
        <span class="text-xl md:text-2xl font-bold text-red-600"><?php echo e($absencesNonJustifiees); ?></span>
        <span class="text-gray-600 mt-2 text-xs md:text-base">Absences non justifiées</span>
    </div>
    <div class="bg-white rounded-lg shadow p-4 md:p-6 flex flex-col items-center">
        <span class="text-xl md:text-2xl font-bold text-green-600"><?php echo e(number_format($tauxPresence, 2)); ?>%</span>
        <span class="text-gray-600 mt-2 text-xs md:text-base">Taux de présence global</span>
    </div>
</div>

<!-- Liste des séances à venir -->
<div>
    <!-- Onglets de période -->
    <div class="flex space-x-2 mb-4">
        <?php $__currentLoopData = $periodTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($tab['url']); ?>" class="px-4 py-2 rounded-t-lg font-semibold border-b-2 transition-all duration-200 <?php echo e($tab['active'] ? 'border-blue-600 text-blue-700 bg-blue-50' : 'border-transparent text-gray-600 hover:bg-gray-100'); ?>"><?php echo e($tab['label']); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-3 md:mb-4 gap-2 md:gap-4">
        <h2 class="text-lg md:text-xl font-semibold"><?php echo e($periodTitle); ?></h2>
        <div class="flex flex-wrap gap-2 md:gap-4">
            <form method="GET" class="flex flex-wrap gap-2 md:gap-4 items-center">
                <select name="classe" class="rounded border-gray-300 text-xs md:text-sm">
                    <option value="">Toutes les classes</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($classe->id); ?>" <?php echo e($selectedClasse == $classe->id ? 'selected' : ''); ?>><?php echo e($classe->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="type" class="rounded border-gray-300 text-xs md:text-sm">
                    <option value="">Tous types</option>
                    <option value="presentiel" <?php echo e($selectedType == 'presentiel' ? 'selected' : ''); ?>>Présentiel</option>
                    <option value="elearning" <?php echo e($selectedType == 'elearning' ? 'selected' : ''); ?>>E-learning</option>
                    <option value="workshop" <?php echo e($selectedType == 'workshop' ? 'selected' : ''); ?>>Workshop</option>
                </select>
                <input type="date" name="date" value="<?php echo e($selectedDate); ?>" class="rounded border-gray-300 text-xs md:text-sm" />
                <input type="text" name="search" value="<?php echo e($selectedSearch); ?>" placeholder="Recherche module, enseignant..." class="rounded border-gray-300 text-xs md:text-sm" />
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs md:text-sm flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4-4m0 0A7 7 0 1010 17a7 7 0 007-7z"/></svg>Filtrer</button>
            </form>
        </div>
    </div>
    <div class="overflow-x-auto rounded-lg shadow">
        <table class="table-auto w-full bg-white text-xs md:text-base">
            <thead class="bg-gradient-to-r from-blue-50 to-blue-100">
                <tr>
                    <th class="px-2 md:px-4 py-2 font-semibold text-blue-900"><svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>Module</th>
                    <th class="px-2 md:px-4 py-2 font-semibold text-blue-900"><svg class="w-4 h-4 inline mr-1 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>Classe</th>
                    <th class="px-2 md:px-4 py-2 font-semibold text-blue-900"><svg class="w-4 h-4 inline mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>Date</th>
                    <th class="px-2 md:px-4 py-2 font-semibold text-blue-900"><svg class="w-4 h-4 inline mr-1 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>Type</th>
                    <th class="px-2 md:px-4 py-2 font-semibold text-blue-900"><svg class="w-4 h-4 inline mr-1 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Enseignant</th>
                    <th class="px-2 md:px-4 py-2 text-center font-semibold text-blue-900"><svg class="w-4 h-4 inline mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $seances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-blue-50 transition-all duration-300 animate-fade-in-up group">
                        <td class="px-2 md:px-4 py-2 flex items-center gap-2">
                            <span class="inline-block px-2 py-1 rounded-full <?php echo e($seance->status_class); ?>"><?php echo e($seance->status_label); ?></span>
                            <?php echo e($seance->module_nom); ?>

                        </td>
                        <td class="px-2 md:px-4 py-2"><?php echo e($seance->classe_nom); ?></td>
                        <td class="px-2 md:px-4 py-2 whitespace-nowrap"><?php echo e($seance->date_formatee); ?></td>
                        <td class="px-2 md:px-4 py-2 whitespace-nowrap capitalize">
                            <span class="inline-block px-2 py-1 rounded-full <?php echo e($seance->type_class); ?>"><?php echo e($seance->type_label); ?></span>
                        </td>
                        <td class="px-2 md:px-4 py-2"><?php echo e($seance->enseignant_nom); ?></td>
                        <td class="px-2 md:px-4 py-2 text-center">
                            <?php if($seance->action_type === 'voir'): ?>
                                <a href="<?php echo e(route('coordinateur.seances.presences', $seance)); ?>" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-2 py-1 rounded text-xs md:text-sm mb-1 transition-all duration-200 hover:scale-105">Voir</a>
                            <?php elseif($seance->action_type === 'saisir'): ?>
                                <a href="<?php echo e(route('coordinateur.seances.presences', $seance)); ?>" class="inline-block bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs md:text-sm mr-1 mb-1 shadow-md transform transition-all duration-200 hover:scale-105 focus:scale-105 focus:ring-2 focus:ring-blue-300">Saisir présence</a>
                            <?php else: ?>
                                <span class="inline-block px-2 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-semibold"><?php echo e($seance->action_label); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-2 md:px-4 py-2 text-center text-gray-500">Aucune séance à venir</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- Placeholder pour graphique -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-2">Taux de présence global</h3>
        <canvas id="presenceChart" height="120"></canvas>
    </div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<!-- Animation fade-in -->
<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fadeInUp 0.7s cubic-bezier(.39,.575,.565,1) both; }
</style>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/coordinateur/index.blade.php ENDPATH**/ ?>