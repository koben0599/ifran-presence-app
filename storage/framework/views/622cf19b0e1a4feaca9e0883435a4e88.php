

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-8">
    <div class="w-full max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-10 border border-gray-200">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Modifier un emploi du temps</h1>
        <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        Erreurs de validation
                    </h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <?php if(str_contains($error, 'date debut semaine')): ?>
                                        Le champ "Date de début de semaine" est obligatoire.
                                    <?php elseif(str_contains($error, 'date fin semaine')): ?>
                                        Le champ "Date de fin de semaine" est obligatoire.
                                    <?php elseif(str_contains($error, 'statut field is required')): ?>
                                        Le champ "Statut" est obligatoire.
                                    <?php elseif(str_contains($error, 'heure debut field must match the format H:i')): ?>
                                        Le champ "Heure de début" doit être au format HH:MM (ex : 14:00).
                                    <?php elseif(str_contains($error, 'heure fin field must match the format H:i')): ?>
                                        Le champ "Heure de fin" doit être au format HH:MM (ex : 17:00).
                                    <?php else: ?>
                                        <?php echo e($error); ?>

                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <form action="<?php echo e(route('emplois.update', $emploi->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Classe (lecture seule) -->
                <div>
                    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">Classe</label>
                    <input type="hidden" name="classe_id" value="<?php echo e($emploi->classe_id); ?>">
                    <input type="text" value="<?php echo e($emploi->classe->nom); ?>" class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold" disabled>
                </div>
                <!-- Module -->
                <div>
                    <label for="module_id" class="block text-sm font-medium text-gray-700 mb-2">Module <span class="text-red-500">*</span></label>
                    <select name="module_id" id="module_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner un module</option>
                        <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($module->id); ?>" <?php if(old('module_id', $emploi->module_id) == $module->id): ?> selected <?php endif; ?>><?php echo e($module->code); ?> - <?php echo e($module->nom); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <!-- Enseignant -->
                <div>
                    <label for="enseignant_id" class="block text-sm font-medium text-gray-700 mb-2">Enseignant <span class="text-red-500">*</span></label>
                    <select name="enseignant_id" id="enseignant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner un enseignant</option>
                        <?php $__currentLoopData = $enseignants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enseignant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($enseignant->id); ?>" <?php if(old('enseignant_id', $emploi->enseignant_id) == $enseignant->id): ?> selected <?php endif; ?>><?php echo e($enseignant->nom); ?> <?php echo e($enseignant->prenom); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <!-- Jour de la semaine -->
                <div>
                    <label for="jour_semaine" class="block text-sm font-medium text-gray-700 mb-2">Jour <span class="text-red-500">*</span></label>
                    <select name="jour_semaine" id="jour_semaine" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <?php $__currentLoopData = ['lundi','mardi','mercredi','jeudi','vendredi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($jour); ?>" <?php if(old('jour_semaine', $emploi->jour_semaine) == $jour): ?> selected <?php endif; ?>><?php echo e(ucfirst($jour)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <!-- Heure de début -->
                <div>
                    <label for="heure_debut" class="block text-sm font-medium text-gray-700 mb-2">Heure de début <span class="text-red-500">*</span></label>
                    <input type="time" name="heure_debut" id="heure_debut" value="<?php echo e(old('heure_debut', substr($emploi->heure_debut, 0, 5))); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Heure de fin -->
                <div>
                    <label for="heure_fin" class="block text-sm font-medium text-gray-700 mb-2">Heure de fin <span class="text-red-500">*</span></label>
                    <input type="time" name="heure_fin" id="heure_fin" value="<?php echo e(old('heure_fin', substr($emploi->heure_fin, 0, 5))); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type <span class="text-red-500">*</span></label>
                    <select name="type" id="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="presentiel" <?php if(old('type', $emploi->type) == 'presentiel'): ?> selected <?php endif; ?>>Présentiel</option>
                        <option value="elearning" <?php if(old('type', $emploi->type) == 'elearning'): ?> selected <?php endif; ?>>E-learning</option>
                        <option value="workshop" <?php if(old('type', $emploi->type) == 'workshop'): ?> selected <?php endif; ?>>Workshop</option>
                    </select>
                </div>
                <!-- Salle -->
                <div>
                    <label for="salle" class="block text-sm font-medium text-gray-700 mb-2">Salle <span class="text-red-500">*</span></label>
                    <input type="text" name="salle" id="salle" value="<?php echo e(old('salle', $emploi->salle)); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Statut -->
                <div>
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">Statut <span class="text-red-500">*</span></label>
                    <select name="statut" id="statut" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="brouillon" <?php if(old('statut', $emploi->statut) == 'brouillon'): ?> selected <?php endif; ?>>Brouillon</option>
                        <option value="planifie" <?php if(old('statut', $emploi->statut) == 'planifie'): ?> selected <?php endif; ?>>Planifié</option>
                        <option value="publie" <?php if(old('statut', $emploi->statut) == 'publie'): ?> selected <?php endif; ?>>Publié</option>
                    </select>
                </div>
            </div>
            <!-- Commentaires -->
            <div>
                <label for="commentaires" class="block text-sm font-medium text-gray-700 mb-2">Commentaires (optionnel)</label>
                <textarea name="commentaires" id="commentaires" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo e(old('commentaires', $emploi->commentaires)); ?></textarea>
            </div>
            <!-- Dates de semaine (lecture seule) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de début de semaine</label>
                    <input type="text" value="<?php echo e($emploi->date_debut_semaine); ?>" class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de fin de semaine</label>
                    <input type="text" value="<?php echo e($emploi->date_fin_semaine); ?>" class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold" disabled>
                </div>
            </div>
            <div class="pt-2">
                <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-lg font-semibold text-lg shadow hover:bg-indigo-700 transition">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/admin/emplois/edit.blade.php ENDPATH**/ ?>