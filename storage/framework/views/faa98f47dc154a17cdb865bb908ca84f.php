

<?php $__env->startSection('content'); ?>
<div class="max-w-xl mx-auto mt-10 bg-white rounded-lg shadow p-8">
    <h1 class="text-2xl font-bold mb-6 text-center">Créer une nouvelle classe</h1>
    <?php if($errors->any()): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="<?php echo e(route('admin.classes.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-4">
            <label for="nom" class="block text-gray-700 font-semibold mb-2">Nom de la classe</label>
            <input type="text" name="nom" id="nom" value="<?php echo e(old('nom')); ?>" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="mb-4">
            <label for="niveau" class="block text-gray-700 font-semibold mb-2">Niveau</label>
            <input type="text" name="niveau" id="niveau" value="<?php echo e(old('niveau')); ?>" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="mb-4">
            <label for="capacite" class="block text-gray-700 font-semibold mb-2">Capacité</label>
            <input type="number" name="capacite" id="capacite" value="<?php echo e(old('capacite')); ?>" min="1" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="mb-6">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description (optionnel)</label>
            <textarea name="description" id="description" rows="3" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"><?php echo e(old('description')); ?></textarea>
        </div>
        <div class="flex justify-between">
            <a href="<?php echo e(route('admin.classes.index')); ?>" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Annuler</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">Enregistrer</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/admin/classes/create.blade.php ENDPATH**/ ?>