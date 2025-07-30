# CAHIER DES CHARGES - APPLICATION DE GESTION DE PRÉSENCE IFRAN

## 📋 INFORMATIONS GÉNÉRALES

**Projet :** Système de Gestion de Présence pour Institut de Formation
**Client :** IFRAN (Institut de Formation)
**Version :** 1.0
**Date :** Janvier 2025
**Développeur :** Kobenan Kouame Anani

---

## 🎯 OBJECTIFS DU PROJET

### Objectif Principal
Développer une application web complète de gestion de présence pour un institut de formation, permettant le suivi des présences des étudiants, la gestion des emplois du temps, et l'administration des utilisateurs selon leurs rôles.

### Objectifs Spécifiques
- ✅ Gérer les présences des étudiants par séance
- ✅ Permettre la saisie de présences par les enseignants et coordinateurs
- ✅ Gérer les emplois du temps par classe
- ✅ Administrer les utilisateurs selon leurs rôles (Admin, Enseignant, Coordinateur, Étudiant, Parent)
- ✅ Générer des rapports et statistiques de présence
- ✅ Gérer les justifications d'absences
- ✅ Permettre aux parents de suivre la présence de leurs enfants

---

## 👥 ACTEURS ET RÔLES

### 1. **Administrateur**
- **Responsabilités :**
  - Gestion complète des utilisateurs (création, modification, suppression)
  - Gestion des classes et modules
  - Gestion des années scolaires
  - Configuration du système
  - Promotion des étudiants
  - Passation annuelle

### 2. **Coordinateur**
- **Responsabilités :**
  - Gestion des emplois du temps pour ses classes assignées
  - Saisie de présences pour ses classes
  - Validation des justifications d'absences
  - Consultation des statistiques de ses classes

### 3. **Enseignant**
- **Responsabilités :**
  - Saisie de présences pour ses séances
  - Consultation de son emploi du temps
  - Suivi des présences de ses étudiants

### 4. **Étudiant**
- **Responsabilités :**
  - Consultation de son emploi du temps
  - Suivi de ses présences et absences
  - Consultation de ses statistiques

### 5. **Parent**
- **Responsabilités :**
  - Suivi de la présence de ses enfants
  - Consultation des absences et justifications
  - Accès aux statistiques de ses enfants

---

## 🏗️ ARCHITECTURE TECHNIQUE

### Stack Technologique
- **Backend :** Laravel 12 (PHP 8.2+)
- **Frontend :** Blade Templates + Tailwind CSS
- **Base de données :** MySQL
- **Serveur :** Apache/Nginx
- **Versioning :** Git

### Structure de la Base de Données

#### Tables Principales
1. **users** - Utilisateurs du système
2. **classes** - Classes de l'institut
3. **modules** - Modules d'enseignement
4. **seances** - Séances de cours
5. **presences** - Présences des étudiants
6. **emploi_du_temps** - Emplois du temps
7. **justifications** - Justifications d'absences
8. **annees_scolaires** - Années scolaires
9. **notifications** - Notifications système

#### Tables de Liaison
- **classe_user** - Relation many-to-many entre classes et utilisateurs
- **parent_etudiant** - Relation many-to-many entre parents et étudiants

---

## 📱 FONCTIONNALITÉS DÉTAILLÉES

### 1. **Gestion de l'Authentification**
- ✅ Connexion sécurisée par rôle
- ✅ Redirection automatique selon le rôle
- ✅ Gestion des mots de passe
- ✅ Photos de profil

### 2. **Gestion des Utilisateurs (Admin)**
- ✅ CRUD complet des utilisateurs
- ✅ Attribution des rôles
- ✅ Association classes/étudiants
- ✅ Association parents/enfants
- ✅ Gestion des photos de profil

### 3. **Gestion des Classes et Modules**
- ✅ Création et gestion des classes
- ✅ Attribution des coordinateurs
- ✅ Gestion des modules d'enseignement
- ✅ Association modules/classes

### 4. **Gestion des Emplois du Temps**
- ✅ Création d'emplois du temps par classe
- ✅ Planification hebdomadaire
- ✅ Types de cours : Présentiel, E-learning, Workshop
- ✅ Publication et activation des emplois
- ✅ Gestion des salles

### 5. **Gestion des Présences**
- ✅ Saisie de présences par séance
- ✅ Statuts : Présent, Absent, Justifié
- ✅ Interface adaptée selon le type de cours
- ✅ Validation par les coordinateurs

### 6. **Gestion des Justifications**
- ✅ Soumission de justifications par les étudiants
- ✅ Upload de fichiers justificatifs
- ✅ Validation par les coordinateurs
- ✅ Statuts : En attente, Approuvée, Refusée

### 7. **Statistiques et Rapports**
- ✅ Taux de présence par étudiant
- ✅ Statistiques par classe
- ✅ Rapports d'absences
- ✅ Export des données

### 8. **Promotion des Étudiants**
- ✅ Promotion automatique B1→B2→B3→Diplôme
- ✅ Gestion des années scolaires
- ✅ Passation annuelle complète
- ✅ Archivage des données

### 9. **Notifications**
- ✅ Notifications système
- ✅ Alertes d'absences
- ✅ Notifications de validation

---

## 🔐 SÉCURITÉ ET PERMISSIONS

### Système de Rôles
- **Middleware personnalisés** pour chaque rôle
- **Permissions granulaires** par fonctionnalité
- **Validation des accès** côté serveur et client

### Sécurité
- ✅ Protection CSRF
- ✅ Validation des données
- ✅ Hachage des mots de passe
- ✅ Sessions sécurisées
- ✅ Protection contre les injections SQL

---

## 📊 INTERFACES UTILISATEUR

### Design System
- **Framework CSS :** Tailwind CSS
- **Responsive Design :** Mobile-first
- **Thème :** Interface moderne et professionnelle
- **Couleurs :** Palette cohérente avec l'identité IFRAN

### Pages Principales

#### Dashboard par Rôle
- **Admin :** Vue d'ensemble complète du système
- **Coordinateur :** Gestion de ses classes assignées
- **Enseignant :** Ses séances et présences
- **Étudiant :** Son emploi du temps et statistiques
- **Parent :** Suivi de ses enfants

#### Formulaires
- **Saisie de présences :** Interface intuitive
- **Gestion des emplois :** Planification visuelle
- **Justifications :** Upload et validation
- **Statistiques :** Graphiques et tableaux

---

## 🔄 PROCESSUS MÉTIER

### 1. **Processus de Saisie de Présences**
1. L'enseignant/coordinateur accède à la séance
2. Sélection des étudiants présents/absents
3. Validation et enregistrement
4. Notification aux parents si absences

### 2. **Processus de Justification**
1. L'étudiant soumet une justification
2. Upload du justificatif
3. Validation par le coordinateur
4. Notification du résultat

### 3. **Processus de Promotion**
1. L'admin lance la promotion
2. Vérification des critères
3. Promotion automatique
4. Archivage des données

---

## 📈 PERFORMANCES ET SCALABILITÉ

### Optimisations
- ✅ **Eager Loading** des relations
- ✅ **Indexation** de la base de données
- ✅ **Cache** des requêtes fréquentes
- ✅ **Pagination** des listes longues

### Capacités
- **Utilisateurs simultanés :** 100+
- **Étudiants :** 1000+
- **Classes :** 50+
- **Séances par jour :** 200+

---

## 🧪 TESTS ET QUALITÉ

### Tests Implementés
- ✅ **Tests unitaires** pour les modèles
- ✅ **Tests d'intégration** pour les contrôleurs
- ✅ **Tests de régression** pour les fonctionnalités critiques

### Qualité du Code
- ✅ **Standards PSR** respectés
- ✅ **Documentation** du code
- ✅ **Gestion d'erreurs** complète
- ✅ **Logs** détaillés

---

## 📦 DÉPLOIEMENT

### Environnements
- **Développement :** Local avec XAMPP/WAMP
- **Production :** Serveur dédié avec SSL

### Configuration Requise
- **PHP :** 8.2+
- **MySQL :** 8.0+
- **Apache/Nginx :** Dernière version stable
- **Extensions PHP :** PDO, MySQL, GD, FileInfo

---

## 📚 DOCUMENTATION

### Documentation Technique
- ✅ **Architecture** détaillée
- ✅ **API** documentée
- ✅ **Base de données** schématisée
- ✅ **Déploiement** guidé

### Documentation Utilisateur
- ✅ **Manuels** par rôle
- ✅ **Tutoriels** vidéo
- ✅ **FAQ** complète
- ✅ **Support** utilisateur

---

## 🔮 ÉVOLUTIONS FUTURES

### Fonctionnalités Prévues
- 📱 **Application mobile** native
- 🤖 **Intelligence artificielle** pour la détection de présence
- 📊 **Tableaux de bord** avancés
- 🔔 **Notifications push** en temps réel
- 📈 **Analytics** avancés

### Améliorations Techniques
- ⚡ **Performance** optimisée
- 🔒 **Sécurité** renforcée
- 📱 **Responsive** amélioré
- 🔄 **API REST** complète

---

## ✅ VALIDATION ET RECETTE

### Critères de Validation
- ✅ **Fonctionnalités** complètes
- ✅ **Performance** satisfaisante
- ✅ **Sécurité** validée
- ✅ **Interface** intuitive
- ✅ **Documentation** complète

### Tests de Recette
- ✅ **Tests utilisateurs** par rôle
- ✅ **Tests de charge**
- ✅ **Tests de sécurité**
- ✅ **Tests de compatibilité**

---

## 📞 SUPPORT ET MAINTENANCE

### Support Technique
- **Niveau 1 :** Support utilisateur
- **Niveau 2 :** Support technique
- **Niveau 3 :** Développement

### Maintenance
- **Maintenance préventive** mensuelle
- **Mises à jour** de sécurité
- **Sauvegardes** automatiques
- **Monitoring** 24/7

---

## 🎯 CONCLUSION

L'application de gestion de présence IFRAN répond parfaitement aux besoins exprimés et offre une solution complète, moderne et évolutive pour la gestion des présences dans un institut de formation.

**Points forts :**
- ✅ Interface intuitive et responsive
- ✅ Gestion complète des rôles et permissions
- ✅ Fonctionnalités avancées (promotions, justifications)
- ✅ Architecture robuste et évolutive
- ✅ Documentation complète

**Prêt pour la production ! 🚀**

---

*Document créé le : Janvier 2025*
*Version : 1.0*
*Statut : Validé* 
