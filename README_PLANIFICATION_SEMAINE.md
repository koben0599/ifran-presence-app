# Planification d'Emploi du Temps par Semaine - IFRAN

## Vue d'ensemble

Le système d'emploi du temps a été amélioré pour permettre la planification complète d'une semaine entière par classe, avec gestion des jours fériés et des malentendus.

## Nouvelles fonctionnalités

### 1. Planification par semaine complète
- **Interface intuitive** : Formulaire organisé par jour et période (matin/après-midi)
- **Planification en lot** : Création de tous les cours d'une semaine en une seule fois
- **Validation intelligente** : Vérification automatique des conflits et des champs requis

### 2. Gestion des jours fériés
- **Case à cocher** : Possibilité de marquer un jour comme férié
- **Aucun cours programmé** : Les jours fériés n'ont pas de cours
- **Affichage visuel** : Badge rouge "Jour férié" dans l'interface

### 3. Gestion des malentendus
- **Case à cocher** : Possibilité de marquer un jour comme malentendu
- **Cours suspendus** : Les cours sont marqués comme suspendus
- **Raison de suspension** : Champ pour expliquer le malentendu
- **Affichage visuel** : Badge orange "Malentendu" dans l'interface

### 4. Interface améliorée
- **Navigation par onglets** : Une classe par onglet avec compteurs
- **Filtres avancés** : Par jour, par type de cours
- **Statuts visuels** : Couleurs différentes selon le statut
- **Informations détaillées** : Dates, horaires, enseignants, salles

## Structure technique

### Modèle EmploiDuTemps
Nouveaux champs ajoutés :
```php
'est_jour_ferie' => 'boolean',      // Jour férié
'est_malentendu' => 'boolean',      // Malentendu
'raison_suspension' => 'text',      // Raison de la suspension
```

### Méthodes du modèle
```php
isSuspendu()                    // Vérifie si le cours est suspendu
getStatutCoursAttribute()       // Retourne le statut en français
getCouleurStatutAttribute()     // Retourne la couleur CSS
getRaisonSuspensionAttribute()  // Retourne la raison de suspension
```

### Contrôleur
Nouvelle méthode `storeSemaine()` qui :
- Valide les données de planification
- Traite chaque jour et période
- Gère les jours fériés et malentendus
- Crée tous les emplois du temps en une transaction
- Notifie les enseignants si demandé

### Routes
```php
Route::post('emplois/store-semaine', [EmploiDuTempsController::class, 'storeSemaine'])
    ->name('emplois.store-semaine');
```

## Utilisation

### 1. Accès à la planification
- Aller dans Admin > Emplois du temps
- Cliquer sur "Nouvel emploi du temps"
- L'interface de planification par semaine s'affiche

### 2. Planification d'une semaine
1. **Sélectionner la classe** et les dates de semaine
2. **Pour chaque jour** :
   - Cocher "Jour férié" si applicable
   - Cocher "Malentendu" si applicable
   - Remplir les cours du matin (8h-12h)
   - Remplir les cours de l'après-midi (14h-18h)
3. **Pour chaque cours** :
   - Sélectionner le module
   - Sélectionner l'enseignant
   - Choisir le type (présentiel, e-learning, workshop)
   - Indiquer la salle
   - Ajuster les horaires si nécessaire
   - Ajouter des commentaires optionnels

### 3. Publication et notification
- Choisir le statut (brouillon, planifié, publié)
- Optionnellement notifier tous les enseignants par email
- Ajouter des commentaires généraux pour la semaine

### 4. Validation
Le système vérifie automatiquement :
- Tous les champs requis pour les cours programmés
- Les horaires cohérents (fin après début)
- Les dates de semaine valides

## Affichage des statuts

### Dans la liste des emplois du temps
- **Jour férié** : Badge rouge avec icône
- **Malentendu** : Badge orange avec icône d'avertissement
- **Normal** : Badge vert/jaune selon le statut
- **Raison de suspension** : Affichée en italique

### Couleurs des badges
- 🔴 Rouge : Jour férié
- 🟠 Orange : Malentendu
- 🟡 Jaune : Planifié
- 🟢 Vert : Publié
- ⚫ Gris : Brouillon

## Avantages

### Pour les administrateurs
- **Gain de temps** : Planification d'une semaine complète en une fois
- **Flexibilité** : Gestion des exceptions (fériés, malentendus)
- **Visibilité** : Vue d'ensemble claire de la semaine
- **Traçabilité** : Historique des modifications et raisons

### Pour les enseignants
- **Clarté** : Statuts visuels pour comprendre les suspensions
- **Information** : Raisons détaillées des malentendus
- **Planification** : Vue complète de leur semaine

### Pour les étudiants
- **Transparence** : Compréhension des jours sans cours
- **Fiabilité** : Information mise à jour en temps réel

## Maintenance

### Base de données
La migration `2025_07_13_214127_add_jour_ferie_malentendu_to_emploi_du_temps_table.php` ajoute les nouveaux champs.

### Cache
Après déploiement, vider les caches :
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### Tests
Un fichier de test `test_planification_semaine.php` est disponible pour vérifier le bon fonctionnement.

## Évolutions futures

### Fonctionnalités envisagées
- **Calendrier des jours fériés** : Gestion automatique des fériés
- **Notifications push** : Alertes en temps réel
- **Export PDF** : Génération d'emplois du temps imprimables
- **Synchronisation** : Intégration avec d'autres systèmes
- **Historique** : Suivi des modifications d'emploi du temps

### Améliorations techniques
- **API REST** : Endpoints pour applications mobiles
- **Webhooks** : Notifications vers systèmes externes
- **Audit trail** : Logs détaillés des modifications
- **Performance** : Optimisation des requêtes pour grandes quantités de données 