<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
            'tableData' => null,
            'emplois' => null,
            'joursSemaine' => ['lundi','mardi','mercredi','jeudi','vendredi'],
            'periodes' => [
                'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
                'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
            ],
            'classeId' => null,
            'actions' => true
        ]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
            'tableData' => null,
            'emplois' => null,
            'joursSemaine' => ['lundi','mardi','mercredi','jeudi','vendredi'],
            'periodes' => [
                'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
                'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
            ],
            'classeId' => null,
            'actions' => true
        ]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider bg-gray-50">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Jour/Période</span>
                    </div>
                </th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Module</span>
                    </div>
                </th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Enseignant</span>
                    </div>
                </th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Statut</span>
                    </div>
                </th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Salle</span>
                    </div>
                </th>
                <?php if($actions): ?>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php $__currentLoopData = $tableData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-blue-50 transition-colors duration-200 <?php echo e($row['is_new_emploi'] ? 'bg-green-50 animate-pulse' : ''); ?>"
                    <?php echo e($row['is_new_emploi'] ? 'id=new-emploi-row' : ''); ?>>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <span class="font-medium text-gray-900 capitalize"><?php echo e($row['jour']); ?></span>
                            <span class="ml-2 px-2 py-1 text-xs rounded-full <?php echo e($row['periode'] === 'matin' ? 'bg-yellow-100 text-yellow-800' : 'bg-orange-100 text-orange-800'); ?>">
                                <?php echo e($row['heure_debut']); ?> - <?php echo e($row['heure_fin']); ?>

                            </span>
                        </div>
                    </td>

                    <?php if($row['emploi']): ?>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <span class="text-sm font-medium text-indigo-800"><?php echo e(substr($row['emploi']->module->nom, 0, 2)); ?></span>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($row['emploi']->module->nom); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo e($row['emploi']->module->code); ?></div>
                                    <?php if($row['emploi']->type === 'presentiel'): ?>
                                        <span class="inline-block mt-1 px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Présentiel</span>
                                    <?php elseif($row['emploi']->type === 'elearning'): ?>
                                        <span class="inline-block mt-1 px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">E-learning</span>
                                    <?php elseif($row['emploi']->type === 'workshop'): ?>
                                        <span class="inline-block mt-1 px-2 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold">Workshop</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <?php if($row['emploi']->enseignant->photo): ?>
                                        <img class="h-10 w-10 rounded-full object-cover"
                                             src="<?php echo e(asset('storage/' . $row['emploi']->enseignant->photo)); ?>"
                                             alt="<?php echo e($row['emploi']->enseignant->nom); ?>">
                                    <?php else: ?>
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-sm font-medium text-blue-800">
                                                <?php echo e(substr($row['emploi']->enseignant->prenom, 0, 1)); ?><?php echo e(substr($row['emploi']->enseignant->nom, 0, 1)); ?>

                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo e($row['emploi']->enseignant->prenom); ?> <?php echo e($row['emploi']->enseignant->nom); ?>

                                    </div>
                                    <div class="text-xs text-gray-500"><?php echo e($row['emploi']->enseignant->email); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full
                                <?php echo e($row['emploi']->statut === 'publie' ? 'bg-green-100 text-green-800' :
                                  ($row['emploi']->statut === 'planifie' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')); ?>">
                                <?php echo e(ucfirst($row['emploi']->statut)); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span class="text-sm text-gray-900"><?php echo e($row['emploi']->salle); ?></span>
                            </div>
                        </td>
                        <?php if($actions): ?>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end items-center space-x-3">
                                    <?php if(auth()->user()->isCoordinateur() && in_array($row['emploi']->classe_id, auth()->user()->classes()->pluck('id')->toArray())): ?>
                                        <a href="<?php echo e(route('coordinateur.emplois.edit', $row['emploi']->id)); ?>"
                                           class="inline-flex items-center px-3 py-1 border border-indigo-600 rounded-md hover:bg-indigo-600 hover:text-white text-indigo-600 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Modifier</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('admin.emplois.edit', $row['emploi']->id)); ?>"
                                           class="inline-flex items-center px-3 py-1 border border-indigo-600 rounded-md hover:bg-indigo-600 hover:text-white text-indigo-600 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Modifier</span>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo e(route('emplois.show', $row['emploi']->id)); ?>"
                                       class="inline-flex items-center px-3 py-1 border border-blue-600 rounded-md hover:bg-blue-600 hover:text-white text-blue-600 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Voir</span>
                                    </a>
                                    <?php if(auth()->user()->isCoordinateur() && in_array($row['emploi']->type, ['elearning', 'workshop'])): ?>
                                        <?php if($row['seance']): ?>
                                            <a href="<?php echo e(route('coordinateur.seances.presences', $row['seance'])); ?>"
                                               class="inline-flex items-center px-3 py-1 border border-green-600 rounded-md hover:bg-green-600 hover:text-white text-green-600 transition-colors duration-200">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span>Relever les présences</span>
                                            </a>
                                        <?php else: ?>
                                            <div class="flex space-x-1">
                                                <a href="<?php echo e(route('coordinateur.presences.classe', ['classe_id' => $row['emploi']->classe_id])); ?>"
                                                   class="inline-flex items-center px-2 py-1 border border-blue-600 rounded-md hover:bg-blue-600 hover:text-white text-blue-600 transition-colors duration-200 text-xs">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>Gérer</span>
                                                </a>
                                                <form action="<?php echo e(route('coordinateur.emplois.creer-seance', $row['emploi'])); ?>" method="POST" class="inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 border border-green-600 rounded-md hover:bg-green-600 hover:text-white text-green-600 transition-colors duration-200 text-xs"
                                                            onclick="return confirm('Créer une séance pour cet emploi du temps ?')">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                        </svg>
                                                        <span>Créer</span>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('admin.emplois.destroy', $row['emploi']->id)); ?>"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1 border border-red-600 rounded-md hover:bg-red-600 hover:text-white text-red-600 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Supprimer</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        <?php endif; ?>
                    <?php else: ?>
                        <td colspan="4" class="px-6 py-4 text-sm text-gray-500 italic">
                            <div class="flex items-center justify-center text-gray-400">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Aucun cours planifié
                            </div>
                        </td>
                        <?php if($actions): ?>
                            <td colspan="2" class="px-6 py-4 text-right text-sm font-medium">
                                <?php if(auth()->user()->isCoordinateur() && in_array($row['classe_id'], auth()->user()->classes()->pluck('id')->toArray())): ?>
                                    <a href="<?php echo e(route('coordinateur.emplois.create', [
                                        'classe_id' => $row['classe_id'],
                                        'jour_semaine' => $row['jour'],
                                        'periode' => $row['periode'],
                                        'heure_debut' => $row['heure_debut'],
                                        'heure_fin' => $row['heure_fin']
                                    ])); ?>" class="text-indigo-600 hover:text-indigo-900">
                                        Ajouter un cours
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('admin.emplois.create', [
                                        'classe_id' => $row['classe_id'],
                                        'jour_semaine' => $row['jour'],
                                        'periode' => $row['periode'],
                                        'heure_debut' => $row['heure_debut'],
                                        'heure_fin' => $row['heure_fin']
                                    ])); ?>" class="text-indigo-600 hover:text-indigo-900">
                                        Ajouter un cours
                                    </a>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    <?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<?php if(session('new_emploi_id')): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const newRow = document.getElementById('new-emploi-row');
        if (newRow) {
            newRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => {
                newRow.classList.remove('animate-pulse', 'bg-green-50');
            }, 3000);
        }
    });
</script>
<?php endif; ?>
<?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/partials/table-creneaux.blade.php ENDPATH**/ ?>