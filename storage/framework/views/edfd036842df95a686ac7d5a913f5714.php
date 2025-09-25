<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Planification d'emploi du temps - Semaine complète</h1>
                    <p class="mt-2 text-gray-600">Planifiez l'emploi du temps complet d'une classe pour une semaine entière</p>
                </div>
                <a href="<?php echo e(route('emplois.index')); ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour à la liste
                </a>
            </div>
        </div>

        <!-- Messages d'erreur -->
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

        <!-- Formulaire de planification -->
        <?php
            // Détecter si on crée un seul créneau ou une semaine complète
            $creerSeulCreneau = request('jour_semaine') && request('heure_debut') && request('heure_fin');
            $actionRoute = $creerSeulCreneau ? route('admin.emplois.store') : route('admin.emplois.store-semaine');
        ?>
        <form action="<?php echo e($actionRoute); ?>" method="POST" id="planification-form">
            <?php echo csrf_field(); ?>
            
            <!-- Champ caché pour transmettre la semaine affichée -->
            <?php if(request('semaine_affichee')): ?>
                <input type="hidden" name="semaine_affichee" value="<?php echo e(request('semaine_affichee')); ?>">
            <?php endif; ?>
            
            <?php if($creerSeulCreneau): ?>
                <!-- Formulaire pour un seul créneau -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Ajouter un cours</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            <?php echo e(ucfirst(request('jour_semaine'))); ?> - <?php echo e(request('heure_debut')); ?> à <?php echo e(request('heure_fin')); ?>

                        </p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Classe -->
                            <div>
                                <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Classe <span class="text-red-500">*</span>
                                </label>
                                <?php
                                    $classePreselection = null;
                                    if(isset($classe_id)) {
                                        $classePreselection = $classes->firstWhere('id', $classe_id);
                                    } elseif(request('classe_id')) {
                                        $classePreselection = $classes->firstWhere('id', request('classe_id'));
                                    }
                                ?>
                                <?php if(isset($classe_id) && $classePreselection): ?>
                                    <input type="hidden" name="classe_id" value="<?php echo e($classe_id); ?>">
                                    <div class="px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold">
                                        <?php echo e($classePreselection ? $classePreselection->nom : 'Classe inconnue'); ?>

                                    </div>
                                <?php elseif(request('classe_id')): ?>
                                    <input type="hidden" name="classe_id" value="<?php echo e(request('classe_id')); ?>">
                                    <div class="px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold">
                                        <?php echo e($classePreselection ? $classePreselection->nom : 'Classe inconnue'); ?>

                                    </div>
                                <?php else: ?>
                                    <select id="classe_id" name="classe_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Sélectionnez une classe</option>
                                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($classe->id); ?>" <?php echo e(old('classe_id') == $classe->id ? 'selected' : ''); ?>>
                                                <?php echo e($classe->nom); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                <?php endif; ?>
                            </div>

                            <!-- Module -->
                            <div>
                                <label for="module_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Module <span class="text-red-500">*</span>
                                </label>
                                <select id="module_id" name="module_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Sélectionnez un module</option>
                                    <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($module->id); ?>" <?php echo e(old('module_id') == $module->id ? 'selected' : ''); ?>>
                                            <?php echo e($module->code); ?> - <?php echo e($module->nom); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Enseignant -->
                            <div>
                                <label for="enseignant_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Enseignant <span class="text-red-500">*</span>
                                </label>
                                <select id="enseignant_id" name="enseignant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Sélectionner un enseignant</option>
                                    <?php $__currentLoopData = $enseignants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enseignant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($enseignant->id); ?>" <?php echo e(old('enseignant_id') == $enseignant->id ? 'selected' : ''); ?>>
                                            <?php echo e($enseignant->nom); ?> <?php echo e($enseignant->prenom); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Type -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                                    Type <span class="text-red-500">*</span>
                                </label>
                                <select id="type" name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Sélectionner</option>
                                    <option value="presentiel" <?php echo e(old('type') == 'presentiel' ? 'selected' : ''); ?>>Présentiel</option>
                                    <option value="elearning" <?php echo e(old('type') == 'elearning' ? 'selected' : ''); ?>>E-learning</option>
                                    <option value="workshop" <?php echo e(old('type') == 'workshop' ? 'selected' : ''); ?>>Workshop</option>
                                </select>
                            </div>

                            <!-- Salle -->
                            <div>
                                <label for="salle" class="block text-sm font-medium text-gray-700 mb-2">
                                    Salle <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="salle" name="salle" 
                                       placeholder="Ex: Salle A101"
                                       value="<?php echo e(old('salle')); ?>"
                                       required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <!-- Statut -->
                            <div>
                                <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">
                                    Statut <span class="text-red-500">*</span>
                                </label>
                                <select id="statut" name="statut" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="brouillon" <?php echo e(old('statut') == 'brouillon' ? 'selected' : ''); ?>>Brouillon</option>
                                    <option value="planifie" <?php echo e(old('statut') == 'planifie' ? 'selected' : ''); ?>>Planifié</option>
                                    <option value="publie" <?php echo e(old('statut') == 'publie' ? 'selected' : ''); ?>>Publié</option>
                                </select>
                            </div>
                        </div>

                        <!-- Champs cachés pour les informations du créneau -->
                        <?php
                            // Calculer les dates de la semaine si elles ne sont pas fournies
                            $dateDebutSemaine = request('date_debut_semaine') ?? \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d');
                            $dateFinSemaine = request('date_fin_semaine') ?? \Carbon\Carbon::now()->endOfWeek()->format('Y-m-d');
                        ?>
                        <input type="hidden" name="jour_semaine" value="<?php echo e(request('jour_semaine')); ?>">
                        <input type="hidden" name="heure_debut" value="<?php echo e(request('heure_debut')); ?>">
                        <input type="hidden" name="heure_fin" value="<?php echo e(request('heure_fin')); ?>">
                        <input type="hidden" name="date_debut_semaine" value="<?php echo e($dateDebutSemaine); ?>">
                        <input type="hidden" name="date_fin_semaine" value="<?php echo e($dateFinSemaine); ?>">

                        <!-- Commentaires -->
                        <div class="mt-6">
                            <label for="commentaires" class="block text-sm font-medium text-gray-700 mb-2">
                                Commentaires (optionnel)
                            </label>
                            <textarea id="commentaires" name="commentaires" rows="3" 
                                      placeholder="Commentaires spécifiques pour ce cours..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo e(old('commentaires')); ?></textarea>
                        </div>
                        
                        <!-- Bouton de soumission -->
                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Créer le cours
                            </button>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Formulaire pour une semaine complète -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Informations générales</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Classe -->
                        <div>
                            <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Classe <span class="text-red-500">*</span>
                            </label>
                                <?php
                                    $classePreselection = null;
                                    if(isset($classe_id)) {
                                        $classePreselection = $classes->firstWhere('id', $classe_id);
                                    } elseif(request('classe_id')) {
                                        $classePreselection = $classes->firstWhere('id', request('classe_id'));
                                    }
                                ?>
                                <?php if(isset($classe_id) && $classePreselection): ?>
                                    <input type="hidden" name="classe_id" value="<?php echo e($classe_id); ?>">
                                    <div class="px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold">
                                        <?php echo e($classePreselection ? $classePreselection->nom : 'Classe inconnue'); ?>

                                    </div>
                                <?php elseif(request('classe_id')): ?>
                                    <input type="hidden" name="classe_id" value="<?php echo e(request('classe_id')); ?>">
                                    <div class="px-3 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-700 font-semibold">
                                        <?php echo e($classePreselection ? $classePreselection->nom : 'Classe inconnue'); ?>

                                    </div>
                                <?php else: ?>
                            <select id="classe_id" name="classe_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionnez une classe</option>
                                <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($classe->id); ?>" <?php echo e(old('classe_id') == $classe->id ? 'selected' : ''); ?>>
                                        <?php echo e($classe->nom); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                                <?php endif; ?>
                        </div>

                        <!-- Date de début de semaine -->
                        <div>
                            <label for="date_debut_semaine" class="block text-sm font-medium text-gray-700 mb-2">
                                Date de début de semaine <span class="text-red-500">*</span>
                            </label>
                                <?php
                                    $dateDebutSemaine = isset($date_debut_semaine) ? $date_debut_semaine : (request('date_debut_semaine') ?? old('date_debut_semaine', \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d')));
                                ?>
                            <input type="date" id="date_debut_semaine" name="date_debut_semaine" 
                                       value="<?php echo e($dateDebutSemaine); ?>" 
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="mt-1 text-sm text-gray-500">Date du lundi de la semaine</p>
                        </div>

                        <!-- Date de fin de semaine -->
                        <div>
                            <label for="date_fin_semaine" class="block text-sm font-medium text-gray-700 mb-2">
                                Date de fin de semaine <span class="text-red-500">*</span>
                            </label>
                                <?php
                                    $dateFinSemaine = isset($date_fin_semaine) ? $date_fin_semaine : (request('date_fin_semaine') ?? old('date_fin_semaine', \Carbon\Carbon::now()->endOfWeek()->format('Y-m-d')));
                                ?>
                            <input type="date" id="date_fin_semaine" name="date_fin_semaine" 
                                       value="<?php echo e($dateFinSemaine); ?>" 
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <p class="mt-1 text-sm text-gray-500">Date du vendredi de la semaine</p>
                        </div>

                        <!-- Statut (toujours visible) -->
                        <div>
                            <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">
                                Statut <span class="text-red-500">*</span>
                            </label>
                            <select id="statut" name="statut" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionner</option>
                                <option value="brouillon" <?php echo e(old('statut') == 'brouillon' ? 'selected' : ''); ?>>Brouillon</option>
                                <option value="planifie" <?php echo e(old('statut') == 'planifie' ? 'selected' : ''); ?>>Planifié</option>
                                <option value="publie" <?php echo e(old('statut') == 'publie' ? 'selected' : ''); ?>>Publié</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if(!$creerSeulCreneau): ?>
            <!-- Planification par jour -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Planification par jour</h3>
                    <p class="mt-1 text-sm text-gray-600">Planifiez les cours pour chaque jour de la semaine</p>
                </div>
                <div class="p-6">
                    <?php
                        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
                        $periodes = ['matin', 'apres_midi'];
                        $jourPreselection = request('jour_semaine');
                        $heureDebutPreselection = request('heure_debut');
                        $heureFinPreselection = request('heure_fin');
                    ?>

                    <?php $__currentLoopData = $joursSemaine; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $jour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-8 border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-lg font-medium text-gray-900 capitalize"><?php echo e($jour); ?></h4>
                            <div class="flex items-center space-x-4">
                                <!-- Jour férié -->
                                <label class="flex items-center">
                                    <input type="checkbox" name="jours_feries[]" value="<?php echo e($jour); ?>" 
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-red-600 font-medium">Jour férié</span>
                                </label>
                                <!-- Malentendu -->
                                <label class="flex items-center">
                                    <input type="checkbox" name="jours_malentendu[]" value="<?php echo e($jour); ?>" 
                                           class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-orange-600 font-medium">Malentendu</span>
                                </label>
                            </div>
                        </div>

                        <?php $__currentLoopData = $periodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $periode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                            <h5 class="text-md font-medium text-gray-700 mb-3 capitalize">
                                <?php echo e($periode === 'matin' ? 'Matin' : 'Après-midi'); ?>

                            </h5>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                                <!-- Module -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Module
                                    </label>
                                    <select name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][module_id]" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Aucun cours</option>
                                        <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($module->id); ?>">
                                                <?php echo e($module->code); ?> - <?php echo e($module->nom); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Enseignant -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Enseignant
                                    </label>
                                    <select name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][enseignant_id]" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Sélectionner</option>
                                        <?php $__currentLoopData = $enseignants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enseignant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($enseignant->id); ?>">
                                                <?php echo e($enseignant->nom); ?> <?php echo e($enseignant->prenom); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Type de cours -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Type
                                    </label>
                                    <select name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][type]" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Sélectionner</option>
                                        <option value="presentiel">Présentiel</option>
                                        <option value="elearning">E-learning</option>
                                        <option value="workshop">Workshop</option>
                                    </select>
                                </div>

                                <!-- Salle -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Salle
                                    </label>
                                    <input type="text" name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][salle]" 
                                           placeholder="Ex: Salle A101"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <!-- Horaires -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Heure de début
                                    </label>
                                    <input type="time" name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][heure_debut]" 
                                           value="<?php echo e(($jourPreselection == $jour && $heureDebutPreselection && (($periode == 'matin' && $heureDebutPreselection == '09:00') || ($periode == 'apres_midi' && $heureDebutPreselection == '14:00')))
                                                    ? $heureDebutPreselection
                                                    : ($periode == 'matin' ? '09:00' : '14:00')); ?>"
                                           <?php if($jourPreselection == $jour && $heureDebutPreselection && (($periode == 'matin' && $heureDebutPreselection == '09:00') || ($periode == 'apres_midi' && $heureDebutPreselection == '14:00'))): ?>
                                               readonly
                                           <?php endif; ?>
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Heure de fin
                                    </label>
                                    <input type="time" name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][heure_fin]" 
                                           value="<?php echo e(($jourPreselection == $jour && $heureFinPreselection && (($periode == 'matin' && $heureFinPreselection == '12:00') || ($periode == 'apres_midi' && $heureFinPreselection == '17:00')))
                                                    ? $heureFinPreselection
                                                    : ($periode == 'matin' ? '12:00' : '17:00')); ?>"
                                           <?php if($jourPreselection == $jour && $heureFinPreselection && (($periode == 'matin' && $heureFinPreselection == '12:00') || ($periode == 'apres_midi' && $heureFinPreselection == '17:00'))): ?>
                                               readonly
                                           <?php endif; ?>
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <!-- Commentaires -->
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Commentaires (optionnel)
                                </label>
                                <textarea name="planification[<?php echo e($jour); ?>][<?php echo e($periode); ?>][commentaires]" rows="2" 
                                          placeholder="Commentaires spécifiques pour ce cours..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <?php endif; ?>

            <?php if(!$creerSeulCreneau): ?>
            <!-- Publication et notification -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Publication et notification</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Notifier les enseignants -->
                        <div class="flex items-center">
                            <input type="checkbox" id="notifier_enseignants" name="notifier_enseignants" value="1" 
                                   <?php echo e(old('notifier_enseignants') ? 'checked' : ''); ?>

                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="notifier_enseignants" class="ml-2 block text-sm text-gray-900">
                                Notifier tous les enseignants par email
                            </label>
                        </div>
                    </div>

                    <!-- Commentaires généraux -->
                    <div class="mt-6">
                        <label for="commentaires_generaux" class="block text-sm font-medium text-gray-700 mb-2">
                            Commentaires généraux (optionnel)
                        </label>
                        <textarea id="commentaires_generaux" name="commentaires_generaux" rows="3" 
                                  placeholder="Commentaires ou instructions générales pour cette semaine..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo e(old('commentaires_generaux')); ?></textarea>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Boutons d'action -->
            <div class="flex items-center justify-end space-x-4">
                <a href="<?php echo e(route('emplois.index')); ?>" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <?php echo e($creerSeulCreneau ? 'Créer le cours' : 'Créer l\'emploi du temps de la semaine'); ?>

                </button>
            </div>
        </form>

        <!-- Informations supplémentaires -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">
                        Instructions de planification
                    </h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li><strong>Jour férié :</strong> Cochez cette case si le jour est férié (aucun cours ne sera programmé)</li>
                            <li><strong>Malentendu :</strong> Cochez cette case en cas de malentendu ou de problème (les cours seront marqués comme suspendus)</li>
                            <li><strong>Matin :</strong> Cours de 8h00 à 12h00 (modifiable)</li>
                            <li><strong>Après-midi :</strong> Cours de 14h00 à 18h00 (modifiable)</li>
                            <li>Laissez les champs vides si aucun cours n'est prévu pour cette période</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mise à jour automatique de la date de fin de semaine
    const dateDebut = document.getElementById('date_debut_semaine');
    const dateFin = document.getElementById('date_fin_semaine');
    
    dateDebut.addEventListener('change', function() {
        const date = new Date(this.value);
        const vendredi = new Date(date);
        vendredi.setDate(date.getDate() + (5 - date.getDay() + 7) % 7);
        dateFin.value = vendredi.toISOString().split('T')[0];
    });

    // Validation des horaires
    const form = document.getElementById('planification-form');
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Vérifier que chaque cours a tous les champs requis
        const cours = document.querySelectorAll('select[name*="[module_id]"]');
        cours.forEach(function(select) {
            if (select.value) {
                const row = select.closest('.bg-gray-50');
                const enseignant = row.querySelector('select[name*="[enseignant_id]"]');
                const type = row.querySelector('select[name*="[type]"]');
                const salle = row.querySelector('input[name*="[salle]"]');
                const heureDebut = row.querySelector('input[name*="[heure_debut]"]');
                const heureFin = row.querySelector('input[name*="[heure_fin]"]');
                
                if (!enseignant.value || !type.value || !salle.value || !heureDebut.value || !heureFin.value) {
                    isValid = false;
                    row.style.borderColor = 'red';
                } else {
                    row.style.borderColor = '';
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs pour les cours programmés.');
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel-site\Proget-final2025\Kobenan_Kouame_anani\Kobenan_Kouame_Anani_B3DEV\ifran-presence-app\resources\views/admin/emplois/create.blade.php ENDPATH**/ ?>