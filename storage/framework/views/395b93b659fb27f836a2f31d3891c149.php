
<div class="mb-6">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Saisie des Présences</h1>
                <div class="space-y-1">
                    <p class="text-blue-100"><span class="font-semibold">Module :</span> <?php echo e($seance->module->nom ?? 'Module non défini'); ?></p>
                    <p class="text-blue-100"><span class="font-semibold">Classe :</span> <?php echo e($seance->classe->nom ?? 'Classe non définie'); ?></p>
                    <p class="text-blue-100"><span class="font-semibold">Date :</span> <?php echo e($seance->formatted_date_debut); ?></p>
                    <p class="text-blue-100"><span class="font-semibold">Horaire :</span> <?php echo e($seance->formatted_horaire); ?></p>
                    <?php if($seance->salle): ?>
                        <p class="text-blue-100"><span class="font-semibold">Salle :</span> <?php echo e($seance->salle); ?></p>
                    <?php endif; ?>
                    <p><?php echo $seance->formatted_etat; ?></p>
                </div>
            </div>
            <div class="text-right">
                <div class="bg-blue-400 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <p class="text-blue-100 text-sm mt-2">Cours Présentiel</p>
            </div>
        </div>
    </div>
</div>

<?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/enseignant/components/seance-header.blade.php ENDPATH**/ ?>