<?php $__env->startSection('content'); ?>
<div class="mx-auto xl:ml-64 px-4 py-20 sm:px-6 lg:px-8">
    <!-- En-tête enseignant -->
    <?php if (isset($component)) { $__componentOriginalc5e48c46b4600f9788d111d9c5c4cfde = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc5e48c46b4600f9788d111d9c5c4cfde = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.enseignant-header','data' => ['enseignant' => $seance->enseignant]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enseignant-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['enseignant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seance->enseignant)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc5e48c46b4600f9788d111d9c5c4cfde)): ?>
<?php $attributes = $__attributesOriginalc5e48c46b4600f9788d111d9c5c4cfde; ?>
<?php unset($__attributesOriginalc5e48c46b4600f9788d111d9c5c4cfde); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc5e48c46b4600f9788d111d9c5c4cfde)): ?>
<?php $component = $__componentOriginalc5e48c46b4600f9788d111d9c5c4cfde; ?>
<?php unset($__componentOriginalc5e48c46b4600f9788d111d9c5c4cfde); ?>
<?php endif; ?>

    <!-- En-tête de la séance -->
    <?php if (isset($component)) { $__componentOriginal091c2ed416894b0d78584ad5d3fb6609 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal091c2ed416894b0d78584ad5d3fb6609 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.seance-header','data' => ['seance' => $seance]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seance-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seance' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seance)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal091c2ed416894b0d78584ad5d3fb6609)): ?>
<?php $attributes = $__attributesOriginal091c2ed416894b0d78584ad5d3fb6609; ?>
<?php unset($__attributesOriginal091c2ed416894b0d78584ad5d3fb6609); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal091c2ed416894b0d78584ad5d3fb6609)): ?>
<?php $component = $__componentOriginal091c2ed416894b0d78584ad5d3fb6609; ?>
<?php unset($__componentOriginal091c2ed416894b0d78584ad5d3fb6609); ?>
<?php endif; ?>

    <?php if($canSaisir): ?>
        <!-- Formulaire de saisie -->
        <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.alert','data' => ['color' => ''.e($alert['color']).'','title' => ''.e($alert['title']).'','message' => $alert['message']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => ''.e($alert['color']).'','title' => ''.e($alert['title']).'','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($alert['message'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <form method="POST" action="<?php echo e(route('enseignant.enregistrer-presence', $seance->id)); ?>" class="bg-white rounded-lg shadow-lg" id="presenceForm">
            <?php echo csrf_field(); ?>
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">Liste des étudiants</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600"><?php echo e($etudiants->count()); ?> étudiants</span>
                        <div class="flex items-center space-x-2">
                            <button type="button" id="selectAll" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Tout sélectionner</button>
                            <span class="text-gray-400">|</span>
                            <button type="button" id="deselectAll" class="text-sm text-gray-600 hover:text-gray-800 font-medium">Tout désélectionner</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" id="masterCheckbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut de présence</th>
                            <th class="px-2 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions rapides</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = $etudiants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $etudiant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-blue-50 transition-colors student-row">
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" class="student-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" data-student-id="<?php echo e($etudiant->id); ?>">
                                </td>
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img src="<?php echo e($etudiant->avatar_url); ?>" alt="Avatar" class="h-10 w-10 rounded-full shadow object-cover">
                                        </div>
                                        <div class="ml-2 md:ml-4">
                                            <div class="text-sm font-medium text-gray-900"><?php echo e($etudiant->full_name); ?></div>
                                            <div class="text-xs md:text-sm text-gray-500"><?php echo e($etudiant->email); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                                    <select name="presences[<?php echo e($etudiant->id); ?>]" class="presence-select rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm <?php echo e($etudiant->has_error ? 'border-red-500' : ''); ?>">
                                        <option value="present" class="text-green-600" <?php echo e($etudiant->selected_status == 'present' ? 'selected' : ''); ?>>✅ Présent</option>
                                        <option value="retard" class="text-yellow-600" <?php echo e($etudiant->selected_status == 'retard' ? 'selected' : ''); ?>>⏰ Retard</option>
                                        <option value="absent" class="text-red-600" <?php echo e($etudiant->selected_status == 'absent' ? 'selected' : ''); ?>>❌ Absent</option>
                                    </select>
                                </td>
                                <td class="px-2 md:px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button type="button" class="quick-present text-green-600 hover:text-green-900 font-medium" data-student-id="<?php echo e($etudiant->id); ?>">Présent</button>
                                        <button type="button" class="quick-retard text-yellow-600 hover:text-yellow-900 font-medium" data-student-id="<?php echo e($etudiant->id); ?>">Retard</button>
                                        <button type="button" class="quick-absent text-red-600 hover:text-red-900 font-medium" data-student-id="<?php echo e($etudiant->id); ?>">Absent</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 px-4 md:px-6 py-4 border-t border-gray-200">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center space-x-4 mb-2 md:mb-0">
                        <?php if (isset($component)) { $__componentOriginala65341c48ed51726228db64ddc16d78f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala65341c48ed51726228db64ddc16d78f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.presence-legend','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('presence-legend'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala65341c48ed51726228db64ddc16d78f)): ?>
<?php $attributes = $__attributesOriginala65341c48ed51726228db64ddc16d78f; ?>
<?php unset($__attributesOriginala65341c48ed51726228db64ddc16d78f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala65341c48ed51726228db64ddc16d78f)): ?>
<?php $component = $__componentOriginala65341c48ed51726228db64ddc16d78f; ?>
<?php unset($__componentOriginala65341c48ed51726228db64ddc16d78f); ?>
<?php endif; ?>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="<?php echo e(route('enseignant.dashboard')); ?>" class="px-4 py-2 border border-gray-300 rounded-md text-xs md:text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Annuler</a>
                        <button type="submit" id="submitBtn" class="px-6 py-2 bg-blue-600 text-white rounded-md text-xs md:text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center justify-center">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span id="submitText">Enregistrer les présences</span>
                            <svg id="spinner" class="w-4 h-4 ml-2 hidden animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php elseif($seance->etat === 'annulee'): ?>
        <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.alert','data' => ['color' => 'red','title' => 'Séance annulée','message' => 'La saisie des présences est impossible car cette séance a été annulée.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'red','title' => 'Séance annulée','message' => 'La saisie des présences est impossible car cette séance a été annulée.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
    <?php elseif($seance->etat === 'reportee'): ?>
        <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.alert','data' => ['color' => 'yellow','title' => 'Séance reportée','message' => 'La saisie des présences est impossible car cette séance a été reportée.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'yellow','title' => 'Séance reportée','message' => 'La saisie des présences est impossible car cette séance a été reportée.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
    <?php elseif($etudiants->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginalc0ec6e376c864e39633cf3c846bbcdb4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc0ec6e376c864e39633cf3c846bbcdb4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.empty-class-alert','data' => ['classe' => $seance->classe]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-class-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['classe' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seance->classe)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc0ec6e376c864e39633cf3c846bbcdb4)): ?>
<?php $attributes = $__attributesOriginalc0ec6e376c864e39633cf3c846bbcdb4; ?>
<?php unset($__attributesOriginalc0ec6e376c864e39633cf3c846bbcdb4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc0ec6e376c864e39633cf3c846bbcdb4)): ?>
<?php $component = $__componentOriginalc0ec6e376c864e39633cf3c846bbcdb4; ?>
<?php unset($__componentOriginalc0ec6e376c864e39633cf3c846bbcdb4); ?>
<?php endif; ?>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal819741ce0a8e0cd0c83b60c7c02c909c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal819741ce0a8e0cd0c83b60c7c02c909c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.read-only-presences','data' => ['etudiants' => $etudiants,'message' => $message]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('read-only-presences'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['etudiants' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($etudiants),'message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($message)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal819741ce0a8e0cd0c83b60c7c02c909c)): ?>
<?php $attributes = $__attributesOriginal819741ce0a8e0cd0c83b60c7c02c909c; ?>
<?php unset($__attributesOriginal819741ce0a8e0cd0c83b60c7c02c909c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal819741ce0a8e0cd0c83b60c7c02c909c)): ?>
<?php $component = $__componentOriginal819741ce0a8e0cd0c83b60c7c02c909c; ?>
<?php unset($__componentOriginal819741ce0a8e0cd0c83b60c7c02c909c); ?>
<?php endif; ?>
    <?php endif; ?>

    <!-- Conseils de saisie -->
    <?php if (isset($component)) { $__componentOriginal3bd444c0cdc28b5aee6396af8c31da00 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3bd444c0cdc28b5aee6396af8c31da00 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'enseignant.components.tips-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tips-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3bd444c0cdc28b5aee6396af8c31da00)): ?>
<?php $attributes = $__attributesOriginal3bd444c0cdc28b5aee6396af8c31da00; ?>
<?php unset($__attributesOriginal3bd444c0cdc28b5aee6396af8c31da00); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3bd444c0cdc28b5aee6396af8c31da00)): ?>
<?php $component = $__componentOriginal3bd444c0cdc28b5aee6396af8c31da00; ?>
<?php unset($__componentOriginal3bd444c0cdc28b5aee6396af8c31da00); ?>
<?php endif; ?>
</div>


    <link rel="stylesheet" href="<?php echo e(asset('css/presence.css')); ?>">



    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/presence.js']); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/enseignant/saisie-presences.blade.php ENDPATH**/ ?>