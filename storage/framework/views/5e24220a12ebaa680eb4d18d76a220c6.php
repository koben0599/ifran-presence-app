

<?php $__env->startSection('title', 'Accès non autorisé'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
    <div class="bg-white rounded-xl shadow-lg p-10 flex flex-col items-center">
        <svg class="w-20 h-20 text-red-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-1.414-1.414A9 9 0 105.636 18.364l1.414 1.414A9 9 0 1018.364 5.636z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9l6 6m0-6l-6 6" />
        </svg>
        <h1 class="text-4xl font-bold text-red-600 mb-2">403 - Action non autorisée</h1>
        <p class="text-lg text-gray-700 mb-4">Vous n'avez pas les droits nécessaires pour accéder à cette page ou effectuer cette action.</p>
        <p class="text-gray-500 mb-6">Si vous pensez qu'il s'agit d'une erreur, contactez l'administrateur ou vérifiez que vous êtes bien connecté avec le bon compte.</p>
        <a href="<?php echo e(url()->previous()); ?>" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Retour à la page précédente
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/errors/403.blade.php ENDPATH**/ ?>