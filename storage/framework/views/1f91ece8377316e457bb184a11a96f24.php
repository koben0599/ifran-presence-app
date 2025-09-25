<?php if(isset($semainesPubliees) && $semainesPubliees->count() > 0): ?>
<form method="GET" action="" class="mt-2">
    <label for="semaine" class="mr-2 text-sm font-medium text-gray-700">Afficher la semaine :</label>
    <select name="semaine" id="semaine" class="border rounded px-2 py-1" onchange="this.form.submit()">
        <?php $__currentLoopData = $semainesPubliees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e(\Carbon\Carbon::parse($s->date_debut_semaine)->format('Y-m-d')); ?>"
                    <?php if($semaineDebut && \Carbon\Carbon::parse($s->date_debut_semaine)->eq($semaineDebut)): ?> selected <?php endif; ?>>
                Semaine du <?php echo e(\Carbon\Carbon::parse($s->date_debut_semaine)->format('d/m/Y')); ?>

                au <?php echo e(\Carbon\Carbon::parse($s->date_fin_semaine)->format('d/m/Y')); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <?php $__currentLoopData = request()->except('semaine'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</form>
<?php endif; ?>
<?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/admin/emplois/_semaine_selector.blade.php ENDPATH**/ ?>