# Diagramme de la Base de Données - Système de Présence IFran

## Vue d'ensemble des Tables et Relations

```
┌─────────────────┐         ┌─────────────────┐         ┌─────────────────┐
│     USERS       │         │     CLASSES     │         │    MODULES      │
├─────────────────┤         ├─────────────────┤         ├─────────────────┤
│ id (PK)         │         │ id (PK)         │         │ id (PK)         │
│ nom             │         │ nom             │         │ nom             │
│ prenom          │         │ timestamps      │         │ code (unique)   │
│ email (unique)  │         └─────────────────┘         │ description     │
│ password        │                  │                  │ timestamps      │
│ role            │                  │                  └─────────────────┘
│ photo           │                  │                           │
│ classe_id (FK)  │                  │                           │
│ timestamps      │                  │                           │
└─────────────────┘                  │                           │
         │                           │                           │
         │                           │                           │
         │                   ┌───────┴───────┐                   │
         │                   │ CLASSE_USER   │                   │
         │                   ├───────────────┤                   │
         └───────────────────┤ user_id (FK)  │                   │
                             │ classe_id (FK)│                   │
                             │ timestamps    │                   │
                             └───────────────┘                   │
                                                                 │
                                                                 │
┌─────────────────┐         ┌─────────────────┐                  │
│   PRESENCES     │         │    SEANCES      │                  │
├─────────────────┤         ├─────────────────┤                  │
│ id (PK)         │         │ id (PK)         │                  │
│ etudiant_id(FK) │◄────────┤ module_id (FK)  │◄─────────────────┘
│ seance_id (FK)  │         │ classe_id (FK)  │
│ statut          │         │ date_debut      │
│ justifie        │         │ date_fin        │
│ timestamps      │         │ type            │
└─────────────────┘         │ salle           │
                            │ enseignant_id   │
                            │ etat            │
                            │ timestamps      │
                            └─────────────────┘
                                     │
                                     │
                            ┌─────────────────┐
                            │ EMPLOI_DU_TEMPS │
                            ├─────────────────┤
                            │ id (PK)         │
                            │ jour_semaine    │
                            │ heure_debut     │
                            │ heure_fin       │
                            │ module_id (FK)  │
                            │ classe_id (FK)  │
                            │ enseignant_id   │
                            │ type            │
                            │ salle           │
                            │ date_debut_sem  │
                            │ date_fin_sem    │
                            │ est_publie      │
                            │ est_actif       │
                            │ commentaires    │
                            │ timestamps      │
                            └─────────────────┘

┌─────────────────┐
│ NOTIFICATIONS   │
├─────────────────┤
│ id (PK)         │
│ user_id (FK)    │
│ titre           │
│ message         │
│ type            │
│ action_url      │
│ action_text     │
│ lu              │
│ lu_at           │
│ timestamps      │
└─────────────────┘
```

## Relations Détaillées

### 1. **USERS** (Utilisateurs)
- **Rôles** : admin, enseignant, coordinateur, étudiant, parent
- **Relations** :
  - `belongsTo(Classe)` via `classe_id` (pour étudiants)
  - `belongsToMany(Classe)` via `classe_user` (pour tous les rôles)

### 2. **CLASSES** (Classes)
- **Relations** :
  - `belongsToMany(User)` via `classe_user`
  - `hasMany(Seance)`
  - `hasMany(EmploiDuTemps)`

### 3. **MODULES** (Modules d'enseignement)
- **Relations** :
  - `hasMany(Seance)`
  - `hasMany(EmploiDuTemps)`

### 4. **SEANCES** (Séances de cours)
- **Relations** :
  - `belongsTo(Module)`
  - `belongsTo(Classe)`
  - `belongsTo(User)` via `enseignant_id`
  - `hasMany(Presence)`

### 5. **PRESENCES** (Présences des étudiants)
- **Relations** :
  - `belongsTo(User)` via `etudiant_id`
  - `belongsTo(Seance)`

### 6. **EMPLOI_DU_TEMPS** (Emplois du temps)
- **Relations** :
  - `belongsTo(Module)`
  - `belongsTo(Classe)`
  - `belongsTo(User)` via `enseignant_id`

### 7. **NOTIFICATIONS** (Notifications système)
- **Relations** :
  - `belongsTo(User)`

### 8. **CLASSE_USER** (Table pivot)
- **Relations** :
  - `belongsTo(User)`
  - `belongsTo(Classe)`

## Types de Relations

- **One-to-Many** : 
  - Module → Séances
  - Classe → Séances
  - User (enseignant) → Séances
  - Séance → Présences

- **Many-to-Many** :
  - Users ↔ Classes (via classe_user)

- **One-to-One** :
  - User (étudiant) → Classe (via classe_id)

## Contraintes et Index

- **Clés étrangères** : Toutes les relations sont contraintes
- **Index** : 
  - `presences` : (etudiant_id, statut), created_at
  - `notifications` : (user_id, lu), created_at
- **Unique** : 
  - `users.email`
  - `modules.code`

## Flux de Données

1. **Création d'un emploi du temps** → Génération de séances
2. **Séance créée** → Possibilité de saisir les présences
3. **Présence saisie** → Calcul des statistiques
4. **Notifications** → Alertes et informations

## Optimisations Récentes

- ✅ Suppression de `coordinateur_id` de la table `classes`
- ✅ Utilisation exclusive de la table pivot `classe_user` pour les relations many-to-many
- ✅ Relations bien définies dans les modèles Eloquent 