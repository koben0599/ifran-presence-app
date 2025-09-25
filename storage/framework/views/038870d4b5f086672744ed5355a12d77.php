<div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
    <!-- En-tête -->
    <div class="relative h-32 bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center">
        <div class="text-center text-white">
            <h3 class="text-lg font-semibold">
                <?php echo e($seance->type_francais ?? 'Cours'); ?>

            </h3>
            <p class="text-sm text-blue-100"><?php echo e($seance->salle ?? 'En ligne / Salle non définie'); ?></p>
        </div>

        <!-- Badge (utilise les accessors du modèle) -->
        <div class="absolute top-3 right-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?php echo e($seance->couleur_statut); ?>">
                <?php echo e($seance->statut); ?>

            </span>
        </div>
    </div>

    <!-- Corps -->
    <div class="p-5">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">
            <?php echo e($seance->module->nom ?? 'Module non défini'); ?>

        </h3>
        <p class="text-sm text-gray-600 mb-3">
            <?php echo e($seance->classe->nom ?? 'Classe non définie'); ?>

        </p>

        <!-- Horaires (utilise les accessors du modèle) -->
        <div class="flex items-center text-gray-600 text-sm mb-3">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span><?php echo e($seance->debut_formate); ?> - <?php echo e($seance->fin_formate); ?></span>
        </div>

        <!-- Actions -->
        <div class="flex items-center space-x-3">
            <?php if($seance->canSaisir(auth()->user())): ?>
                <a href="<?php echo e(route('enseignant.saisir-presence', $seance->id)); ?>"
                   class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-md btn-primary text-sm">
                    Saisir présence
                </a>
            <?php else: ?>
                <span class="flex-1 bg-gray-100 text-gray-600 text-center py-2 px-4 rounded-md text-sm">
                    Non disponible
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/enseignant/partials/seance-card.blade.php ENDPATH**/ ?>