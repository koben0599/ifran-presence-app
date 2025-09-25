<?php $__env->startSection('title', 'Gestion des absences - IFRAN Presence'); ?>

<?php $__env->startSection('page-header'); ?>
<div class="bg-gradient-to-r from-red-600 to-orange-600 rounded-xl shadow-xl p-4 sm:p-6 lg:p-8 text-white">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2">Gestion des absences</h1>
            <p class="text-red-100 text-base sm:text-lg">Suivi et justification des absences des étudiants</p>
            <div class="flex flex-col sm:flex-row sm:items-center mt-4 space-y-2 sm:space-y-0 sm:space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm">En ligne</span>
                </div>
                <span class="hidden sm:inline text-sm text-red-200">•</span>
                <span class="text-sm text-red-200">Coordinateur</span>
            </div>
        </div>
        <div class="hidden sm:block">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/20 flex items-center justify-center">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Messages de statut -->
<?php if(session('success')): ?>
    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg animate-fade-in-up">
        <div class="flex items-center">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm sm:text-base"><?php echo e(session('success')); ?></span>
        </div>
    </div>
<?php endif; ?>



<!-- Statistiques des absences -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
    <div class="hover-card bg-white rounded-xl shadow-lg p-3 sm:p-6 border-l-4 border-red-500 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs sm:text-sm font-medium text-gray-600">Étudiants absents</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900"><?php echo e($absences->unique('etudiant_id')->count()); ?></p>
            </div>
            <div class="w-8 h-8 sm:w-12 sm:h-12 bg-red-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="hover-card bg-white rounded-xl shadow-lg p-3 sm:p-6 border-l-4 border-yellow-500 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs sm:text-sm font-medium text-gray-600">Non justifiées</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900"><?php echo e($absences->where('justifie', false)->count()); ?></p>
            </div>
            <div class="w-8 h-8 sm:w-12 sm:h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="hover-card bg-white rounded-xl shadow-lg p-3 sm:p-6 border-l-4 border-green-500 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs sm:text-sm font-medium text-gray-600">Justifiées</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900"><?php echo e($absences->where('justifie', true)->count()); ?></p>
            </div>
            <div class="w-8 h-8 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="hover-card bg-white rounded-xl shadow-lg p-3 sm:p-6 border-l-4 border-blue-500 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs sm:text-sm font-medium text-gray-600">Cette semaine</p>
                <p class="text-lg sm:text-2xl font-bold text-gray-900"><?php echo e($absences->where('created_at', '>=', now()->startOfWeek())->count()); ?></p>
            </div>
            <div class="w-8 h-8 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Filtres et recherche -->
<div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-6 sm:mb-8">
    <div class="flex flex-col space-y-4 sm:space-y-0 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-lg sm:text-xl font-bold text-gray-800">Liste des étudiants absents</h2>
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
            <form id="filterForm" class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 items-center">
                <select id="classeFilter" name="classe" onchange="filterAbsences()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Toutes les classes</option>
                    <?php $__currentLoopData = $absences->pluck('seance.classe')->unique('id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($classe): ?>
                        <option value="<?php echo e($classe->id); ?>"><?php echo e($classe->nom); ?></option>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select id="statusFilter" onchange="filterAbsences()" class="border border-gray-300 rounded-lg px-3 sm:px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="non_justifie">Non justifiées</option>
                    <option value="justifie">Justifiées</option>
                </select>
                <input type="text" id="searchInput" onkeyup="filterAbsences()" placeholder="Rechercher un étudiant..." class="border border-gray-300 rounded-lg px-3 sm:px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </form>
        </div>
    </div>
</div>

<?php
    $types = ['all' => 'Tous', 'elearning' => 'E-learning', 'workshop' => 'Workshop'];
    $selectedType = request('type', 'all');
?>

<div class="mb-6 flex flex-wrap gap-2 items-center">
    <form method="GET" action="" class="flex items-center gap-2">
        <label for="type" class="text-sm font-medium text-gray-700">Type de séance :</label>
        <select name="type" id="type" class="border rounded px-2 py-1" onchange="this.form.submit()">
            <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if($selectedType == $key): ?> selected <?php endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
</div>

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
            <th class="px-4 py-2">Étudiant</th>
            <th class="px-4 py-2">Classe</th>
            <th class="px-4 py-2">Séance</th>
            <th class="px-4 py-2">Type</th>
            <th class="px-4 py-2">Statut</th>
            <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
        <?php $__currentLoopData = $absences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absence): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $type = $absence->seance->type ?? '';
                if($selectedType !== 'all' && $type !== $selectedType) continue;
                $justification = $absence->justification;
                $classeNom = $absence->seance->classe->nom ?? '';
            ?>
            <tr class="hover:bg-blue-50 transition-all duration-200 absence-row" data-justifie="<?php echo e($absence->justifie ? 'justifie' : 'non_justifie'); ?>" data-student="<?php echo e(strtolower($absence->etudiant->prenom . ' ' . $absence->etudiant->nom)); ?>" data-classe="<?php echo e($absence->seance->classe->id ?? ''); ?>">
                <td class="px-4 py-2 font-semibold text-gray-800"><?php echo e($absence->etudiant->prenom); ?> <?php echo e($absence->etudiant->nom); ?></td>
                <td class="px-4 py-2 text-gray-700"><?php echo e($classeNom); ?></td>
                <td class="px-4 py-2"><?php echo e($absence->seance->module->nom ?? ''); ?><br><span class="text-xs text-gray-500"><?php echo e($absence->seance->date_debut ?? ''); ?></span></td>
                <td class="px-4 py-2">
                    <?php if($type === 'elearning'): ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold animate-pulse">
                            <svg class="w-4 h-4 mr-1 text-blue-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 0V4m0 16v-4"/></svg>
                            E-learning
                        </span>
                    <?php elseif($type === 'workshop'): ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold animate-pulse">
                            <svg class="w-4 h-4 mr-1 text-orange-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21l3-1.5L15 21l-.75-4M12 3v8"/></svg>
                            Workshop
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold animate-fade-in-up">
                            <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Présentiel
                        </span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-2">
                    <?php if($absence->justifie && $justification): ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold animate-fade-in-up">
                            <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Justifiée
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold animate-fade-in-up">
                            <svg class="w-4 h-4 mr-1 text-red-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Non justifiée
                        </span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-2">
                    <?php if($absence->justifie && $justification): ?>
                        <div class="mb-1 text-xs text-gray-700"><span class="font-semibold">Motif :</span> <?php echo e($justification->raison); ?></div>
                        <?php if($justification->piece_jointe): ?>
                            <a href="<?php echo e(asset('storage/' . $justification->piece_jointe)); ?>" target="_blank" class="inline-block text-blue-600 hover:underline text-xs">Voir la pièce jointe</a>
                        <?php endif; ?>
                    <?php elseif(!$absence->justifie): ?>
                        <button type="button" onclick="openJustificationModal(<?php echo e($absence->id); ?>)" class="text-blue-600 hover:underline text-xs">Justifier</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

<!-- Modal de justification -->
<div id="justificationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 sm:top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base sm:text-lg font-medium text-gray-900">Justifier l'absence</h3>
                <button onclick="closeJustificationModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="justificationForm" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label for="motif" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Motif de l'absence</label>
                    <textarea id="motif" name="motif" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Décrivez le motif de l'absence..." required></textarea>
                </div>

                <div class="mb-4">
                    <label for="piece_jointe" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Pièce jointe (optionnel)</label>
                    <input type="file" id="piece_jointe" name="piece_jointe" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <p class="text-xs text-gray-500 mt-1">Formats acceptés: PDF, DOC, DOCX, JPG, PNG (max 2MB)</p>
                </div>

                <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                    <button type="button" onclick="closeJustificationModal()" class="px-3 sm:px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors text-sm">
                        Annuler
                    </button>
                    <button type="submit" class="px-3 sm:px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        Justifier
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de visualisation de justification -->
<div id="justificationViewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 sm:top-20 mx-auto p-4 sm:p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base sm:text-lg font-medium text-gray-900">Justification de l'absence</h3>
                <button onclick="closeJustificationViewModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="justificationViewContent" class="text-gray-700 text-sm">
                <!-- Contenu dynamique -->
            </div>
        </div>
    </div>
</div>
<script>
function openJustificationModal(absenceId) {
    const modal = document.getElementById('justificationModal');
    const form = document.getElementById('justificationForm');

    // Mettre à jour l'action du formulaire
    form.action = `/coordinateur/absences/${absenceId}/justifier`;

    // Afficher le modal
    modal.classList.remove('hidden');
}

function closeJustificationModal() {
    const modal = document.getElementById('justificationModal');
    modal.classList.add('hidden');

    // Réinitialiser le formulaire
    document.getElementById('justificationForm').reset();
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('justificationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeJustificationModal();
    }
});

// Fermer le modal avec la touche Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeJustificationModal();
    }
});

function filterAbsences() {
    const statusFilter = document.getElementById('statusFilter').value;
    const searchFilter = document.getElementById('searchInput').value.toLowerCase();
    const classeFilter = document.getElementById('classeFilter').value;
    const rows = document.getElementsByClassName('absence-row');

    Array.from(rows).forEach(row => {
        const status = row.dataset.justifie;
        const student = row.dataset.student;
        const classe = row.dataset.classe;
        const statusMatch = !statusFilter || status === statusFilter;
        const searchMatch = !searchFilter || student.includes(searchFilter);
        const classeMatch = !classeFilter || classe === classeFilter;
        row.style.display = statusMatch && searchMatch && classeMatch ? '' : 'none';
    });
}

function openJustificationViewModal(justificationId) {
    // Appel AJAX pour récupérer le motif et la pièce jointe
    fetch('/api/justification/' + justificationId)
        .then(response => response.json())
        .then(data => {
            let html = '<div class="mb-2"><span class="font-semibold">Motif :</span> ' + data.motif + '</div>';
            if(data.piece_jointe) {
                html += '<div><a href="' + data.piece_jointe + '" target="_blank" class="text-blue-600 hover:underline">Voir la pièce jointe</a></div>';
            }
            document.getElementById('justificationViewContent').innerHTML = html;
            document.getElementById('justificationViewModal').classList.remove('hidden');
        });
}
function closeJustificationViewModal() {
    document.getElementById('justificationViewModal').classList.add('hidden');
    document.getElementById('justificationViewContent').innerHTML = '';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/coordinateur/absences.blade.php ENDPATH**/ ?>