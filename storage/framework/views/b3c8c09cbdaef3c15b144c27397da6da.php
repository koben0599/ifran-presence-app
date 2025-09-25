<?php $__env->startSection('title', 'Mon Emploi du Temps - IFRAN Presence'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-xl p-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold mb-2">Mon Emploi du Temps</h1>
                        <p class="text-blue-100 text-lg">Planning hebdomadaire de mes cours</p>
                        <div class="flex items-center mt-4 space-x-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-sm"><?php echo e(auth()->user()->name); ?></span>
                            </div>
                            <span class="text-sm text-blue-200">•</span>
                            <span class="text-sm text-blue-200"><?php echo e(auth()->user()->classes->first()->nom ?? 'Classe non assignée'); ?></span>
                        </div>
                    </div>
                                        <div class="hidden md:block">
                        <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if(isset($error)): ?>
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-red-800">Attention</h3>
                        <p class="text-sm text-red-700 mt-1"><?php echo e($error); ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Sélecteur de semaine -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-800">📅 Sélection de la semaine</h2>
                <div class="flex space-x-2">
                    <button id="prevWeek" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <span id="currentWeek" class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-medium">
                        Semaine du <?php echo e(\Carbon\Carbon::now()->startOfWeek()->format('d/m/Y')); ?> au <?php echo e(\Carbon\Carbon::now()->startOfWeek()->addDays(4)->format('d/m/Y')); ?>

                    </span>
                    <button id="nextWeek" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Emploi du temps -->
        <?php if(!empty($emploisOrganises)): ?>
            <?php $__currentLoopData = $emploisOrganises; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classeId => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                    <!-- En-tête de la classe -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-blue-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <div>
                                    <h3 class="text-lg font-semibold text-blue-900"><?php echo e($data['classe']->nom); ?></h3>
                                    <p class="text-blue-700">Planning hebdomadaire des cours</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Publié
                                </span>
                                <a href="<?php echo e(route('etudiant.emploi-du-temps.pdf')); ?>"
                                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Télécharger PDF
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau de l'emploi du temps -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lundi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mardi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mercredi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jeudi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendredi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <!-- Créneaux horaires -->
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50">
                                        09:00 - 12:00
                                    </td>
                                    <?php $__currentLoopData = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php $emploi = $data['emplois_par_creneau'][$jour]['09:00:00'] ?? null; ?>
                                            <?php if($emploi): ?>
                                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                                    <div class="font-medium text-blue-900"><?php echo e($emploi->module->nom ?? 'Module non défini'); ?></div>
                                                    <div class="text-sm text-blue-700"><?php echo e($emploi->enseignant->nom ?? 'Enseignant non défini'); ?></div>
                                                    <div class="text-xs text-blue-600"><?php echo e($emploi->salle ?? 'Salle non définie'); ?></div>
                                                    <div class="mt-1">
                                                        <?php if($emploi->type === 'presentiel'): ?>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Présentiel</span>
                                                        <?php elseif($emploi->type === 'elearning'): ?>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">E-Learning</span>
                                                        <?php elseif($emploi->type === 'workshop'): ?>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Workshop</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-gray-400 text-center py-4">-</div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50">
                                        14:00 - 17:00
                                    </td>
                                    <?php $__currentLoopData = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                           
                                            <?php $emploi = $data['emplois_par_creneau'][$jour]['14:00:00'] ?? null; ?>
                                            <?php if($emploi): ?>
                                                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                                    <div class="font-medium text-green-900"><?php echo e($emploi->module->nom ?? 'Module non défini'); ?></div>
                                                    <div class="text-sm text-green-700"><?php echo e($emploi->enseignant->nom ?? 'Enseignant non défini'); ?></div>
                                                    <div class="text-xs text-green-600"><?php echo e($emploi->salle ?? 'Salle non définie'); ?></div>
                                                    <div class="mt-1">
                                                        <?php if($emploi->type === 'presentiel'): ?>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Présentiel</span>
                                                        <?php elseif($emploi->type === 'elearning'): ?>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">E-Learning</span>
                                                        <?php elseif($emploi->type === 'workshop'): ?>
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Workshop</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-gray-400 text-center py-4">-</div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun emploi du temps disponible</h3>
                <p class="text-gray-500">Votre emploi du temps n'a pas encore été publié ou vous n'êtes pas assigné à une classe.</p>
            </div>
        <?php endif; ?>

        <!-- Historique des emplois du temps publiés -->
        <?php if($emploisPublies->isNotEmpty()): ?>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">📚 Historique des emplois du temps publiés</h2>
            <div class="space-y-4">
                <?php $__currentLoopData = $emploisPublies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emploi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg overflow-hidden">
                    <!-- En-tête cliquable -->
                    <button class="w-full p-4 text-left focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-inset"
                            onclick="toggleEmploiDetails('emploi-<?php echo e($emploi->id); ?>')">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="font-semibold text-blue-900 text-lg"><?php echo e($emploi->module->nom ?? 'Module non défini'); ?></h3>
                                    <span class="text-sm text-blue-600 bg-blue-100 px-2 py-1 rounded-full"><?php echo e(ucfirst($emploi->jour_semaine)); ?></span>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm text-blue-700">
                                    <div>🕐 <?php echo e(\Carbon\Carbon::parse($emploi->heure_debut)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($emploi->heure_fin)->format('H:i')); ?></div>
                                    <div>👨‍🏫 <?php echo e($emploi->enseignant->nom ?? 'Enseignant non défini'); ?></div>
                                    <div>📍 <?php echo e($emploi->salle ?? 'Salle non définie'); ?></div>
                                    <div>📅 Semaine du <?php echo e(\Carbon\Carbon::parse($emploi->date_debut_semaine)->format('d/m/Y')); ?></div>
                                </div>
                                <div class="mt-2">
                                    <?php if($emploi->type === 'presentiel'): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Présentiel</span>
                                    <?php elseif($emploi->type === 'elearning'): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">E-Learning</span>
                                    <?php elseif($emploi->type === 'workshop'): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Workshop</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="ml-4">
                                <svg id="icon-emploi-<?php echo e($emploi->id); ?>" class="w-5 h-5 text-blue-600 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </button>

                    <!-- Contenu déroulable -->
                    <div id="emploi-<?php echo e($emploi->id); ?>" class="hidden bg-white border-t border-blue-200">
                        <div class="p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Informations détaillées -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 mb-3">📋 Informations détaillées</h4>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <div><strong>Module :</strong> <?php echo e($emploi->module->nom ?? 'Non défini'); ?></div>
                                        <div><strong>Enseignant :</strong> <?php echo e($emploi->enseignant->nom ?? 'Non défini'); ?></div>
                                        <div><strong>Email :</strong> <?php echo e($emploi->enseignant->email ?? 'Non défini'); ?></div>
                                        <div><strong>Salle :</strong> <?php echo e($emploi->salle ?? 'Non définie'); ?></div>
                                        <div><strong>Type de cours :</strong>
                                            <?php if($emploi->type === 'presentiel'): ?>
                                                <span class="text-blue-600">Présentiel</span>
                                            <?php elseif($emploi->type === 'elearning'): ?>
                                                <span class="text-green-600">E-Learning</span>
                                            <?php elseif($emploi->type === 'workshop'): ?>
                                                <span class="text-purple-600">Workshop</span>
                                            <?php endif; ?>
                                        </div>
                                        <div><strong>Jour :</strong> <?php echo e(ucfirst($emploi->jour_semaine)); ?></div>
                                        <div><strong>Horaire :</strong> <?php echo e(\Carbon\Carbon::parse($emploi->heure_debut)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($emploi->heure_fin)->format('H:i')); ?></div>
                                        <div><strong>Semaine :</strong> <?php echo e(\Carbon\Carbon::parse($emploi->date_debut_semaine)->format('d/m/Y')); ?></div>
                                        <div><strong>Statut :</strong>
                                            <?php if($emploi->est_publie): ?>
                                                <span class="text-green-600">Publié</span>
                                            <?php else: ?>
                                                <span class="text-red-600">Non publié</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions et liens -->
                                <div>
                                    <h4 class="font-semibold text-gray-800 mb-3">🔗 Actions</h4>
                                    <div class="space-y-2">
                                        <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                                            📅 Ajouter au calendrier
                                        </button>
                                        <button class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm">
                                            📧 Contacter l'enseignant
                                        </button>
                                        <button class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors text-sm">
                                            📚 Voir le module
                                        </button>
                                        <button class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors text-sm">
                                            📍 Voir la salle
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>


    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentWeek = 0; // 0 = semaine actuelle, -1 = précédente, 1 = suivante

    function updateWeekDisplay() {
        const now = new Date();
        const startOfWeek = new Date(now);
        startOfWeek.setDate(now.getDate() - now.getDay() + 1 + (currentWeek * 7));

        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 4);

        const weekDisplay = document.getElementById('currentWeek');
        weekDisplay.textContent = `Semaine du ${startOfWeek.toLocaleDateString('fr-FR')} au ${endOfWeek.toLocaleDateString('fr-FR')}`;
    }

    document.getElementById('prevWeek').addEventListener('click', function() {
        currentWeek--;
        updateWeekDisplay();
    });

    document.getElementById('nextWeek').addEventListener('click', function() {
        currentWeek++;
        updateWeekDisplay();
    });

    updateWeekDisplay();
});

// Fonction pour basculer l'affichage des détails d'un emploi du temps
function toggleEmploiDetails(emploiId) {
    const detailsElement = document.getElementById(emploiId);
    const iconElement = document.getElementById('icon-' + emploiId.replace('emploi-', ''));

    if (detailsElement.classList.contains('hidden')) {
        // Ouvrir les détails
        detailsElement.classList.remove('hidden');
        iconElement.classList.add('rotate-180');

        // Ajouter une animation de slide
        detailsElement.style.maxHeight = '0';
        detailsElement.style.overflow = 'hidden';
        detailsElement.style.transition = 'max-height 0.3s ease-out';

        setTimeout(() => {
            detailsElement.style.maxHeight = detailsElement.scrollHeight + 'px';
        }, 10);
    } else {
        // Fermer les détails
        detailsElement.style.maxHeight = '0';
        iconElement.classList.remove('rotate-180');

        setTimeout(() => {
            detailsElement.classList.add('hidden');
            detailsElement.style.maxHeight = '';
        }, 300);
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/etudiant/emploi-du-temps.blade.php ENDPATH**/ ?>