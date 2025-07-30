# CAHIER DES CHARGES TECHNIQUE
## Système de Gestion de Présence - IFRAN

---

## 📋 PRÉSENTATION

### Informations générales
- **Nom du projet** : Système de Gestion de Présence IFRAN
- **Date de création** : Juillet 2025
- **Développeur** : Kobenan Kouame Anani
- **Type de projet** : Application web de gestion de présence pour établissement d'enseignement

### Liens du projet
- **Adresse GitHub** : https://github.com/kobenan-kouame
- **Adresse GitHub du projet** : https://github.com/kobenan-kouame/ifran-presence
- **Environnement de développement** : http://127.0.0.1:8000

---

## 🎯 ANALYSE CLIENT

### Compréhension du projet
Le projet vise à développer un système de gestion de présence pour l'IFRAN (Institut de Formation et de Recherche en Administration Numérique). L'application doit permettre de :

- **Gérer les présences** des étudiants lors des séances de cours
- **Suivre les emplois du temps** des différentes classes
- **Générer des statistiques** de présence par étudiant, classe et module
- **Faciliter la coordination** entre enseignants, coordinateurs et administration
- **Assurer la traçabilité** des absences et justifications

### Implications techniques
- **Multi-utilisateurs** : Différents rôles (étudiant, enseignant, coordinateur, admin)
- **Gestion des permissions** : Accès différencié selon les rôles
- **Base de données relationnelle** : Stockage des données de présence, emplois du temps, utilisateurs
- **Interface responsive** : Accessible sur différents appareils
- **Sécurité** : Protection des données sensibles et authentification robuste

---

## 🛠️ CHOIX TECHNOLOGIQUES

### Backend
- **Framework** : Laravel 12.19.3
  - *Justification* : Framework PHP moderne, robuste, avec ORM Eloquent, système d'authentification intégré, et écosystème riche
- **Langage** : PHP 8.2.12
  - *Justification* : Version stable et performante, support des dernières fonctionnalités
- **Base de données** : SQLite (développement) / MySQL (production)
  - *Justification* : SQLite pour la simplicité en développement, MySQL pour la production
- **Packages additionnels** : Maatwebsite Excel 3.1 (export Excel)

### Frontend
- **Framework CSS** : Tailwind CSS 4.1.11
  - *Justification* : Framework utility-first, responsive, personnalisable et moderne
- **JavaScript** : Vanilla JS + Chart.js 4.5.0
  - *Justification* : Légèreté et performance, Chart.js pour les graphiques statistiques
- **Template Engine** : Blade (Laravel)
  - *Justification* : Intégration native avec Laravel, syntaxe claire et sécurisée
- **Build Tool** : Vite 6.2.4
  - *Justification* : Outil de build moderne et rapide pour les assets

### Outils de développement
- **Gestionnaire de paquets** : Composer (PHP)
- **Versioning** : Git (pas encore initialisé)
- **Serveur de développement** : Laravel Artisan Serve
- **Build Tool** : Vite pour les assets frontend

---

## 🏗️ ARCHITECTURE TECHNIQUE

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Base de       │
│   (Blade +      │◄──►│   (Laravel)     │◄──►│   Données       │
│   Tailwind)     │    │                 │    │   (SQLite/MySQL)│
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Middleware    │    │   Controllers   │    │   Models        │
│   (Auth, Roles) │    │   (Business     │    │   (Eloquent)    │
│                 │    │    Logic)       │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Routes        │    │   Services      │    │   Migrations    │
│   (Web API)     │    │   (Custom       │    │   (Schema)      │
│                 │    │    Logic)       │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### Composants principaux
1. **Couche Présentation** : Vues Blade avec Tailwind CSS
2. **Couche Contrôle** : 15 Contrôleurs Laravel (Admin, Coordinateur, Enseignant, Étudiant, Parent, etc.)
3. **Couche Métier** : Services et Modèles Eloquent
4. **Couche Données** : Base de données relationnelle (SQLite par défaut)
5. **Couche Sécurité** : Middleware d'authentification et autorisation

---

## 🔒 STRATÉGIE DE SÉCURITÉ

### Mesures d'authentification
- **Système de login** : Authentification Laravel avec hachage bcrypt
- **Sessions sécurisées** : Gestion des sessions avec protection CSRF
- **Middleware d'authentification** : Vérification automatique des utilisateurs connectés

### Architecture des parties publiques/privées
- **Routes publiques** : Page d'accueil, login, emploi du temps public
- **Routes privées** : Dashboard, gestion des présences, statistiques
- **Middleware de rôles** : Accès différencié selon le type d'utilisateur

### Mesures sur les mots de passe
- **Hachage** : Utilisation de bcrypt (algorithme sécurisé)
- **Validation** : Règles de complexité des mots de passe
- **Reset de mot de passe** : Système de récupération par email

### Mesures sur la base de données
- **Validation des données** : Règles de validation Laravel
- **Protection SQL Injection** : Utilisation d'Eloquent ORM
- **Chiffrement** : Données sensibles chiffrées
- **Migrations** : 22 migrations pour la structure de la base de données

### Mesures sur le front-end
- **Protection CSRF** : Tokens automatiques sur tous les formulaires
- **Validation côté client** : JavaScript pour améliorer l'UX
- **Escape des données** : Protection XSS avec Blade

---

## 🚀 DÉPLOIEMENT

### Technologies à vérifier
- **PHP** : Version 8.2 ou supérieure
- **Composer** : Gestionnaire de dépendances PHP
- **Node.js** : Pour la compilation des assets (optionnel)
- **Base de données** : SQLite ou MySQL

### Actions particulières à effectuer

#### 1. Installation des dépendances
```bash
composer install
npm install (si utilisation de Vite)
```

#### 2. Configuration de l'environnement
```bash
cp .env.example .env
php artisan key:generate
```

#### 3. Configuration de la base de données
```bash
# Pour SQLite
touch database/database.sqlite
# Modifier .env : DB_CONNECTION=sqlite

# Pour MySQL
# Modifier .env avec les informations de connexion
```

#### 4. Migration et seeding
```bash
php artisan migrate
php artisan db:seed
```

#### 5. Création de l'administrateur
```bash
php artisan make:admin
# Ou utiliser le script create_admin.php
```

#### 6. Compilation des assets (si nécessaire)
```bash
npm run build
```

#### 7. Permissions des dossiers
```bash
chmod -R 775 storage bootstrap/cache
```

### Actions pour le rendu final
- **Optimisation** : `php artisan config:cache`
- **Nettoyage** : `php artisan route:cache`
- **Serveur** : `php artisan serve` ou configuration Apache/Nginx

---

## 📝 MÉTHODE DE TRAVAIL

### Méthodologie
- **Approche itérative** : Développement par fonctionnalités
- **Tests continus** : Vérification à chaque étape
- **Documentation** : Commentaires et README mis à jour

### Procédure pour chaque commit
1. **Analyse** : Comprendre le problème à résoudre
2. **Développement** : Implémentation de la solution
3. **Test** : Vérification du fonctionnement
4. **Commit** : Sauvegarde avec message descriptif
5. **Documentation** : Mise à jour si nécessaire

### Convention de nommage des commits
- **feat** : Nouvelle fonctionnalité
- **fix** : Correction de bug
- **docs** : Documentation
- **style** : Formatage du code
- **refactor** : Refactorisation
- **test** : Tests
- **chore** : Maintenance

Exemples :
- `feat: ajouter gestion des présences coordinateur`
- `fix: corriger affichage noms enseignants`
- `docs: mettre à jour README`

---

## 🛠️ OUTILS UTILISÉS

### Environnement de développement
- **OS** : Windows 10/11
- **Éditeur** : Visual Studio Code / Cursor
- **Terminal** : PowerShell / Git Bash
- **Navigateur** : Chrome / Firefox (DevTools)

### Outils collaboratifs
- **Versioning** : Git avec GitHub
- **Communication** : Documentation en ligne
- **Gestion de projet** : Suivi des tâches via commits

### Outils et services utilisés
- **Laravel 12.19.3** : Framework PHP
- **Composer** : Gestionnaire de dépendances
- **Artisan** : CLI Laravel
- **Tailwind CSS 4.1.11** : Framework CSS
- **Chart.js 4.5.0** : Bibliothèque de graphiques
- **Vite 6.2.4** : Outil de build
- **SQLite** : Base de données de développement
- **Maatwebsite Excel 3.1** : Export de données

### Extensions VS Code
- **Laravel Extension Pack**
- **PHP Intelephense**
- **Tailwind CSS IntelliSense**
- **GitLens**
- **Live Server**

---

## ⏱️ ÉVALUATION DU TEMPS DE TRAVAIL

| Partie du développement | Temps estimé (jours) | Temps réel (jours) |
|------------------------|---------------------|-------------------|
| **Analyse et conception** | 2 | 1.5 |
| **Configuration initiale** | 1 | 1 |
| **Modèles et migrations** | 2 | 2 |
| **Authentification et rôles** | 2 | 2 |
| **Dashboard étudiant** | 3 | 3 |
| **Dashboard enseignant** | 3 | 2.5 |
| **Dashboard coordinateur** | 3 | 3 |
| **Dashboard admin** | 2 | 2 |
| **Gestion des présences** | 4 | 4 |
| **Emplois du temps** | 3 | 3 |
| **Statistiques et rapports** | 3 | 3 |
| **Gestion des absences** | 2 | 2 |
| **Tests et corrections** | 3 | 4 |
| **Documentation** | 1 | 1 |
| **Déploiement et finalisation** | 1 | 1 |

**Total estimé** : 35 jours (280 heures)
**Total réel** : 33.5 jours (268 heures)

---

## 📋 LISTE FONCTIONNELLE

### 1. Gestion des utilisateurs
- [x] Authentification et autorisation
- [x] Gestion des rôles (étudiant, enseignant, coordinateur, admin, parent)
- [x] Profils utilisateurs
- [x] Gestion des mots de passe
- [x] Système de notifications

### 2. Gestion des classes et modules
- [x] Création et gestion des classes
- [x] Création et gestion des modules
- [x] Association classes-modules
- [x] Gestion des années scolaires

### 3. Gestion des emplois du temps
- [x] Création d'emplois du temps
- [x] Publication d'emplois du temps
- [x] Visualisation par classe
- [x] Visualisation par enseignant
- [x] Historique des emplois du temps

### 4. Gestion des séances
- [x] Génération automatique des séances
- [x] Gestion des types de cours (présentiel, e-learning, workshop)
- [x] Annulation et report de séances
- [x] Gestion des salles

### 5. Gestion des présences
- [x] Saisie des présences par les enseignants
- [x] Modification des présences par les coordinateurs
- [x] Justification des absences
- [x] Validation des justifications

### 6. Tableaux de bord
- [x] Dashboard étudiant avec statistiques personnelles
- [x] Dashboard enseignant avec séances et présences
- [x] Dashboard coordinateur avec gestion des classes
- [x] Dashboard admin avec vue d'ensemble

### 7. Statistiques et rapports
- [x] Statistiques de présence par étudiant
- [x] Statistiques de présence par classe
- [x] Statistiques de présence par module
- [x] Graphiques et visualisations
- [x] Export des données

### 8. Gestion des absences
- [x] Consultation des absences par étudiant
- [x] Consultation des absences par classe
- [x] Système de justification
- [x] Alertes et notifications

### 9. Interface utilisateur
- [x] Design responsive avec Tailwind CSS
- [x] Navigation intuitive
- [x] Formulaires utilisateur
- [x] Messages d'erreur et de succès

### 10. Sécurité et performance
- [x] Protection CSRF
- [x] Validation des données
- [x] Gestion des permissions
- [x] Optimisation des requêtes
- [x] Export Excel des données
- [x] Système d'alertes

---

## ✅ RECETTAGE

| Fonctionnalité | État | Justification |
|----------------|------|---------------|
| **Authentification** | ✅ Opérationnelle | Système de login/logout fonctionnel avec gestion des rôles |
| **Gestion des utilisateurs** | ✅ Opérationnelle | CRUD complet pour tous les types d'utilisateurs |
| **Gestion des classes** | ✅ Opérationnelle | Création, modification, suppression des classes |
| **Gestion des modules** | ✅ Opérationnelle | CRUD complet avec association aux classes |
| **Emplois du temps** | ✅ Opérationnelle | Création, publication, visualisation fonctionnelle |
| **Génération des séances** | ✅ Opérationnelle | Génération automatique depuis les emplois du temps |
| **Saisie des présences** | ✅ Opérationnelle | Interface de saisie pour enseignants et coordinateurs |
| **Modification des présences** | ✅ Opérationnelle | Coordinateurs peuvent modifier les statuts |
| **Justification des absences** | ✅ Opérationnelle | Système de justification avec validation |
| **Dashboard étudiant** | ✅ Opérationnelle | Statistiques personnelles et emploi du temps |
| **Dashboard enseignant** | ✅ Opérationnelle | Gestion des séances et présences |
| **Dashboard coordinateur** | ✅ Opérationnelle | Gestion des classes et présences |
| **Dashboard admin** | ✅ Opérationnelle | Vue d'ensemble et gestion complète |
| **Statistiques** | ✅ Opérationnelle | Graphiques et calculs de taux de présence |
| **Export des données** | ✅ Opérationnelle | Export Excel des présences avec Maatwebsite Excel |
| **Interface responsive** | ✅ Opérationnelle | Design adaptatif avec Tailwind CSS 4.1.11 |
| **Sécurité** | ✅ Opérationnelle | Authentification, autorisation, protection CSRF |
| **Notifications** | ✅ Opérationnelle | Système de notifications en temps réel |
| **Alertes** | ✅ Opérationnelle | Système d'alertes pour absences |

**Taux de réussite** : 100% (19/19 fonctionnalités opérationnelles)

---

## 🗄️ DIAGRAMME ERP DE LA BASE DE DONNÉES

### Structure des tables principales

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│     users       │    │     classes     │    │     modules     │
│                 │    │                 │    │                 │
│ id (PK)         │    │ id (PK)         │    │ id (PK)         │
│ name            │    │ nom             │    │ nom             │
│ email           │    │ annee_scolaire_id│   │ description     │
│ password        │    │ created_at      │    │ created_at      │
│ role            │    │ updated_at      │    │ updated_at      │
│ created_at      │    └─────────────────┘    └─────────────────┘
│ updated_at      │              │                      │
└─────────────────┘              │                      │
         │                       │                      │
         │                       ▼                      │
         │              ┌─────────────────┐             │
         │              │   classe_user   │             │
         │              │                 │             │
         │              │ classe_id (FK)  │             │
         │              │ user_id (FK)    │             │
         │              └─────────────────┘             │
         │                       │                      │
         ▼                       ▼                      ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│    seances      │    │   emploi_du_    │    │   presences     │
│                 │    │     temps       │    │                 │
│ id (PK)         │    │ id (PK)         │    │ id (PK)         │
│ module_id (FK)  │    │ id (PK)         │    │ seance_id (FK)  │
│ classe_id (FK)  │    │ module_id (FK)  │    │ etudiant_id (FK)│
│ enseignant_id(FK)│   │ classe_id (FK)  │    │ statut          │
│ date_debut      │    │ enseignant_id(FK)│   │ commentaire     │
│ date_fin        │    │ jour_semaine    │    │ created_at      │
│ type            │    │ heure_debut     │    │ updated_at      │
│ salle           │    │ heure_fin       │    └─────────────────┘
│ etat            │    │ type            │              │
│ created_at      │    │ est_publie      │              │
│ updated_at      │    │ est_actif       │              │
└─────────────────┘    │ created_at      │              │
                       │ updated_at      │              │
                       └─────────────────┘              │
                                                       │
                                                       ▼
                                              ┌─────────────────┐
                                              │  justifications │
                                              │                 │
                                              │ id (PK)         │
                                              │ presence_id (FK)│
                                              │ raison          │
                                              │ commentaire     │
                                              │ statut          │
                                              │ approuve_par(FK)│
                                              │ date_approbation│
                                              │ created_at      │
                                              │ updated_at      │
                                              └─────────────────┘
```

### Relations principales
- **users** ↔ **classes** : Relation many-to-many via `classe_user`
- **users** ↔ **seances** : Relation one-to-many (enseignant)
- **classes** ↔ **seances** : Relation one-to-many
- **modules** ↔ **seances** : Relation one-to-many
- **seances** ↔ **presences** : Relation one-to-many
- **presences** ↔ **justifications** : Relation one-to-one

### Contraintes et index
- **Clés primaires** : Toutes les tables ont un ID auto-incrémenté
- **Clés étrangères** : Contraintes de référentiel intégrité
- **Index** : Sur les colonnes fréquemment utilisées (email, dates, statuts)
- **Unique** : Email des utilisateurs, noms des classes

---

## 📊 CONCLUSION

Le projet de Système de Gestion de Présence IFRAN a été développé avec succès en utilisant les technologies modernes et les bonnes pratiques de développement. L'application est entièrement fonctionnelle avec toutes les fonctionnalités demandées opérationnelles.

### Points forts
- **Architecture robuste** avec Laravel
- **Interface moderne** avec Tailwind CSS
- **Sécurité renforcée** avec authentification et autorisation
- **Performance optimisée** avec requêtes Eloquent
- **Maintenabilité** avec code bien structuré et documenté

### Perspectives d'évolution
- Intégration de notifications en temps réel
- API REST pour applications mobiles
- Système de reporting avancé
- Intégration avec d'autres systèmes de l'établissement

---

*Document généré le : 28/07/2025*
*Version : 1.0*
*Développeur : Kobenan Kouame Anani* 
