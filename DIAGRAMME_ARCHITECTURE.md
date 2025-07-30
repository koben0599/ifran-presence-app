# DIAGRAMME D'ARCHITECTURE - IFRAN PRESENCE

## 🏗️ ARCHITECTURE GÉNÉRALE

```
┌─────────────────────────────────────────────────────────────────┐
│                        FRONTEND                                 │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │   Admin     │  │Coordinateur │  │ Enseignant  │            │
│  │  Dashboard  │  │  Dashboard  │  │  Dashboard  │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │  Étudiant   │  │   Parent    │  │   Auth      │            │
│  │  Dashboard  │  │  Dashboard  │  │   Login     │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        LARAVEL 12                              │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │ Controllers │  │  Middleware │  │   Models    │            │
│  │             │  │             │  │             │            │
│  │ • Admin     │  │ • Admin     │  │ • User      │            │
│  │ • Coordinateur│ │ • Coordinateur│ │ • Classe    │            │
│  │ • Enseignant│  │ • Enseignant│  │ • Module    │            │
│  │ • Etudiant  │  │ • Etudiant  │  │ • Seance    │            │
│  │ • Parent    │  │ • Parent    │  │ • Presence  │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │   Routes    │  │   Services  │  │   Events    │            │
│  │             │  │             │  │             │            │
│  │ • Web       │  │ • Alerte    │  │ • Etudiant  │            │
│  │ • API       │  │ • Statistique│ │   Droppe    │            │
│  │ • Auth      │  │ • Seance    │  │             │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                      BASE DE DONNÉES                           │
├─────────────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │   Tables    │  │   Tables    │  │   Tables    │            │
│  │ Principales │  │   Pivot     │  │   Support   │            │
│  │             │  │             │  │             │            │
│  │ • users     │  │ • classe_user│ │ • cache     │            │
│  │ • classes   │  │ • parent_   │  │ • sessions  │            │
│  │ • modules   │  │   etudiant  │  │ • migrations│            │
│  │ • seances   │  │             │  │             │            │
│  │ • presences │  │             │  │             │            │
│  │ • emploi_   │  │             │  │             │            │
│  │   du_temps  │  │             │  │             │            │
│  │ • justifications│           │  │             │            │
│  │ • annees_   │  │             │  │             │            │
│  │   scolaires │  │             │  │             │            │
│  │ • notifications│           │  │             │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
└─────────────────────────────────────────────────────────────────┘
```

## 🔄 FLUX DE DONNÉES

### 1. Authentification
```
Utilisateur → LoginController → Middleware → Dashboard
```

### 2. Saisie de Présences
```
Enseignant → PresenceController → Seance Model → Presence Model → Database
```

### 3. Gestion des Emplois du Temps
```
Coordinateur → EmploiDuTempsController → EmploiDuTemps Model → Database
```

### 4. Statistiques
```
User → StatistiqueController → StatistiqueService → Database → View
```

## 🎯 ARCHITECTURE DES RÔLES

```
┌─────────────────────────────────────────────────────────────────┐
│                        SYSTÈME DE RÔLES                        │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │  ADMIN      │  │COORDINATEUR │  │ ENSEIGNANT  │            │
│  │             │  │             │  │             │            │
│  │ • Full Access│ │ • Classes   │  │ • Séances   │            │
│  │ • Users     │  │   assignées │  │   assignées │            │
│  │ • System    │  │ • Présences │  │ • Présences │            │
│  │ • Reports   │  │ • Justifications│ • Emploi    │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │  ÉTUDIANT   │  │   PARENT    │  │   GUEST     │            │
│  │             │  │             │  │             │            │
│  │ • Emploi    │  │ • Enfants   │  │ • Login     │            │
│  │ • Présences │  │ • Absences  │  │ • Register  │            │
│  │ • Stats     │  │ • Stats     │  │             │            │
│  │ • Justifications│           │  │             │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
└─────────────────────────────────────────────────────────────────┘
```

## 🔐 SÉCURITÉ ET MIDDLEWARE

```
┌─────────────────────────────────────────────────────────────────┐
│                        SÉCURITÉ                                │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  Request → CSRF → Auth → Role Middleware → Controller          │
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │   CSRF      │  │     Auth    │  │    Role     │            │
│  │ Protection  │  │ Middleware  │  │ Middleware  │            │
│  │             │  │             │  │             │            │
│  │ • Token     │  │ • Session   │  │ • Admin     │            │
│  │ • Validation│  │ • User      │  │ • Coordinateur│          │
│  │             │  │ • Redirect  │  │ • Enseignant│            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │ Validation  │  │   Hashing   │  │   Logs      │            │
│  │             │  │             │  │             │            │
│  │ • Input     │  │ • Password  │  │ • Access    │            │
│  │ • Sanitize  │  │ • Tokens    │  │ • Errors    │            │
│  │ • Rules     │  │ • Security  │  │ • Activity  │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
└─────────────────────────────────────────────────────────────────┘
```

## 📊 RELATIONS DE BASE DE DONNÉES

```
┌─────────────────────────────────────────────────────────────────┐
│                    MODÈLE DE DONNÉES                           │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌─────────────┐    ┌─────────────┐    ┌─────────────┐        │
│  │    USER     │    │   CLASSE    │    │   MODULE    │        │
│  │             │    │             │    │             │        │
│  │ • id        │◄──►│ • id        │    │ • id        │        │
│  │ • nom       │    │ • nom       │    │ • nom       │        │
│  │ • prenom    │    │ • coordinateur_id│ • description│        │
│  │ • email     │    │ • annee_scolaire_id│ • credits  │        │
│  │ • role      │    └─────────────┘    └─────────────┘        │
│  │ • password  │              │                │              │
│  └─────────────┘              │                │              │
│         │                     │                │              │
│         │                     ▼                ▼              │
│         │              ┌─────────────┐  ┌─────────────┐        │
│         │              │   SEANCE    │  │  PRESENCE   │        │
│         │              │             │  │             │        │
│         │              │ • id        │  │ • id        │        │
│         │              │ • module_id │  │ • seance_id │        │
│         │              │ • classe_id │  │ • user_id   │        │
│         │              │ • enseignant_id│ • statut    │        │
│         │              │ • date_debut│  │ • created_at│        │
│         │              │ • type_cours│  └─────────────┘        │
│         │              └─────────────┘                         │
│         │                                                      │
│         ▼                                                      │
│  ┌─────────────┐    ┌─────────────┐    ┌─────────────┐        │
│  │   PARENT    │    │ JUSTIFICATION│   │ EMPLOI_DU_  │        │
│  │             │    │             │    │   TEMPS     │        │
│  │ • id        │    │ • id        │    │             │        │
│  │ • user_id   │    │ • presence_id│   │ • id        │        │
│  │ • etudiant_id│   │ • raison    │    │ • classe_id │        │
│  │             │    │ • fichier   │    │ • module_id │        │
│  └─────────────┘    │ • statut    │    │ • enseignant_id│      │
│                     └─────────────┘    │ • jour       │        │
│                                        │ • heure_debut│        │
│                                        │ • heure_fin  │        │
│                                        │ • type_cours │        │
│                                        │ • salle      │        │
│                                        │ • est_actif  │        │
│                                        └─────────────┘        │
└─────────────────────────────────────────────────────────────────┘
```

## 🚀 DÉPLOIEMENT

```
┌─────────────────────────────────────────────────────────────────┐
│                        ENVIRONNEMENTS                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌─────────────────┐    ┌─────────────────┐                    │
│  │   DÉVELOPPEMENT │    │   PRODUCTION    │                    │
│  │                 │    │                 │                    │
│  │ • Localhost     │    │ • Serveur Web   │                    │
│  │ • XAMPP/WAMP    │    │ • SSL/TLS       │                    │
│  │ • Git           │    │ • Load Balancer │                    │
│  │ • Debug Mode    │    │ • CDN           │                    │
│  │ • Test Data     │    │ • Monitoring    │                    │
│  └─────────────────┘    └─────────────────┘                    │
│                                                                 │
│  ┌─────────────────┐    ┌─────────────────┐                    │
│  │     STAGING     │    │     BACKUP      │                    │
│  │                 │    │                 │                    │
│  │ • Test Server   │    │ • Daily Backup  │                    │
│  │ • Production    │    │ • Point-in-time │                    │
│  │   Data          │    │ • Disaster      │                    │
│  │ • UAT Testing   │    │   Recovery      │                    │
│  │ • Performance   │    │ • Offsite       │                    │
│  │   Testing       │    │   Storage       │                    │
│  └─────────────────┘    └─────────────────┘                    │
└─────────────────────────────────────────────────────────────────┘
```

## 📈 PERFORMANCE ET OPTIMISATION

```
┌─────────────────────────────────────────────────────────────────┐
│                        OPTIMISATIONS                           │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │   CACHE     │  │   INDEX     │  │   QUERY     │            │
│  │             │  │             │  │             │            │
│  │ • Redis     │  │ • Primary   │  │ • Eager     │            │
│  │ • Session   │  │ • Foreign   │  │   Loading   │            │
│  │ • Views     │  │ • Composite │  │ • Lazy      │            │
│  │ • Database  │  │ • Unique    │  │   Loading   │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
│                                                                 │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │  PAGINATION │  │ COMPRESSION │  │   CDN       │            │
│  │             │  │             │  │             │            │
│  │ • Results   │  │ • Gzip      │  │ • Static    │            │
│  │ • API       │  │ • Images    │  │   Files     │            │
│  │ • Search    │  │ • CSS/JS    │  │ • Images    │            │
│  │ • Reports   │  │ • Database  │  │ • Fonts     │            │
│  └─────────────┘  └─────────────┘  └─────────────┘            │
└─────────────────────────────────────────────────────────────────┘
```

---

*Diagramme créé le : Janvier 2025*
*Version : 1.0*
*Statut : Validé* 
