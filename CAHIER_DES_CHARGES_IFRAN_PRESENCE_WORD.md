# CAHIER DES CHARGES
## APPLICATION DE GESTION DE PRÉSENCE IFRAN

---

### **INFORMATIONS GÉNÉRALES**

| **Projet** | Système de Gestion de Présence pour Institut de Formation |
|------------|-----------------------------------------------------------|
| **Client** | IFRAN (Institut de Formation) |
| **Version** | 1.0 |
| **Date** | Janvier 2025 |
| **Développeur** | Kobenan Kouame Anani |
| **Type** | Application Web |

---

### **1. CONTEXTE ET OBJECTIFS**

#### **1.1 Contexte du Projet**
L'IFRAN (Institut de Formation) nécessite un système informatique complet pour gérer les présences de ses étudiants, les emplois du temps, et permettre un suivi efficace par tous les acteurs de l'établissement.

#### **1.2 Objectif Principal**
Développer une application web moderne et intuitive permettant la gestion complète des présences, des emplois du temps et de l'administration des utilisateurs selon leurs rôles respectifs.

#### **1.3 Objectifs Spécifiques**
- Gérer les présences des étudiants par séance de cours
- Permettre la saisie de présences par les enseignants et coordinateurs
- Gérer les emplois du temps par classe avec différents types de cours
- Administrer les utilisateurs selon leurs rôles (Admin, Enseignant, Coordinateur, Étudiant, Parent)
- Générer des rapports et statistiques de présence détaillés
- Gérer les justifications d'absences avec validation
- Permettre aux parents de suivre la présence de leurs enfants
- Automatiser les promotions d'étudiants entre niveaux

---

### **2. ACTEURS ET RÔLES**

#### **2.1 Administrateur**
**Responsabilités :**
- Gestion complète des utilisateurs (création, modification, suppression)
- Gestion des classes et modules d'enseignement
- Gestion des années scolaires
- Configuration du système et paramètres
- Promotion automatique des étudiants (B1→B2→B3→Diplôme)
- Passation annuelle et archivage des données
- Accès aux statistiques globales de l'établissement

#### **2.2 Coordinateur**
**Responsabilités :**
- Gestion des emplois du temps pour ses classes assignées
- Saisie de présences pour ses classes
- Validation des justifications d'absences soumises par les étudiants
- Consultation des statistiques de ses classes
- Gestion des alertes et notifications pour ses classes

#### **2.3 Enseignant**
**Responsabilités :**
- Saisie de présences pour ses séances de cours
- Consultation de son emploi du temps personnel
- Suivi des présences de ses étudiants
- Accès aux statistiques de ses cours

#### **2.4 Étudiant**
**Responsabilités :**
- Consultation de son emploi du temps personnel
- Suivi de ses présences et absences
- Soumission de justifications d'absences avec upload de documents
- Consultation de ses statistiques de présence

#### **2.5 Parent**
**Responsabilités :**
- Suivi de la présence de ses enfants
- Consultation des absences et justifications
- Accès aux statistiques de présence de ses enfants
- Réception de notifications en cas d'absences

---

### **3. ARCHITECTURE TECHNIQUE**

#### **3.1 Stack Technologique**
| **Composant** | **Technologie** | **Version** |
|---------------|-----------------|-------------|
| **Backend** | Laravel | 12.x |
| **Frontend** | Blade Templates + Vue.js | - |
| **CSS Framework** | Tailwind CSS | - |
| **Base de données** | MySQL/SQLite | 8.0+ |
| **Serveur Web** | Apache/Nginx | - |
| **PHP** | PHP | 8.2+ |
| **Versioning** | Git | - |

#### **3.2 Structure de la Base de Données**

**Tables Principales :**
1. **users** - Utilisateurs du système avec rôles
2. **classes** - Classes de l'institut
3. **modules** - Modules d'enseignement
4. **seances** - Séances de cours générées
5. **presences** - Présences des étudiants
6. **emploi_du_temps** - Emplois du temps par classe
7. **justifications** - Justifications d'absences
8. **annees_scolaires** - Années scolaires
9. **notifications** - Notifications système

**Tables de Liaison :**
- **classe_user** - Relation many-to-many entre classes et utilisateurs
- **parent_etudiant** - Relation many-to-many entre parents et étudiants

---

### **4. FONCTIONNALITÉS DÉTAILLÉES**

#### **4.1 Gestion de l'Authentification**
- ✅ Connexion sécurisée par rôle avec redirection automatique
- ✅ Gestion des mots de passe avec hachage sécurisé
- ✅ Photos de profil pour tous les utilisateurs
- ✅ Sessions sécurisées avec protection CSRF

#### **4.2 Gestion des Utilisateurs (Admin)**
- ✅ CRUD complet des utilisateurs
- ✅ Attribution des rôles (Admin, Coordinateur, Enseignant, Étudiant, Parent)
- ✅ Association classes/étudiants
- ✅ Association parents/enfants
- ✅ Gestion des photos de profil
- ✅ Promotion automatique des étudiants

#### **4.3 Gestion des Classes et Modules**
- ✅ Création et gestion des classes
- ✅ Attribution des coordinateurs aux classes
- ✅ Gestion des modules d'enseignement
- ✅ Association modules/classes
- ✅ Gestion des années scolaires

#### **4.4 Gestion des Emplois du Temps**
- ✅ Création d'emplois du temps par classe
- ✅ Planification hebdomadaire avec interface intuitive
- ✅ Types de cours : Présentiel, E-learning, Workshop
- ✅ Publication et activation des emplois
- ✅ Gestion des salles et créneaux horaires
- ✅ Génération automatique des séances

#### **4.5 Gestion des Présences**
- ✅ Saisie de présences par séance
- ✅ Statuts : Présent, Absent, Justifié, Retard
- ✅ Interface adaptée selon le type de cours
- ✅ Validation par les coordinateurs
- ✅ Calcul automatique des taux de présence

#### **4.6 Gestion des Justifications**
- ✅ Soumission de justifications par les étudiants
- ✅ Upload de fichiers justificatifs (PDF, images)
- ✅ Validation par les coordinateurs
- ✅ Statuts : En attente, Approuvée, Refusée
- ✅ Notifications automatiques

#### **4.7 Statistiques et Rapports**
- ✅ Taux de présence par étudiant, classe, module
- ✅ Statistiques détaillées avec graphiques Chart.js
- ✅ Rapports d'absences exportables (PDF, Excel, CSV)
- ✅ Évolution des présences dans le temps
- ✅ Alertes automatiques pour faible taux de présence

#### **4.8 Système de Notifications**
- ✅ Notifications système en temps réel
- ✅ Alertes d'absences automatiques
- ✅ Notifications de validation de justifications
- ✅ Notifications par email et interface

#### **4.9 Promotion des Étudiants**
- ✅ Promotion automatique B1→B2→B3→Diplôme
- ✅ Gestion des années scolaires
- ✅ Passation annuelle complète
- ✅ Archivage des données historiques

---

### **5. SÉCURITÉ ET PERMISSIONS**

#### **5.1 Système de Rôles**
- **Middleware personnalisés** pour chaque rôle
- **Permissions granulaires** par fonctionnalité
- **Validation des accès** côté serveur et client
- **Audit des actions** utilisateurs

#### **5.2 Mesures de Sécurité**
- ✅ Protection CSRF sur tous les formulaires
- ✅ Validation stricte des données d'entrée
- ✅ Hachage sécurisé des mots de passe (bcrypt)
- ✅ Sessions sécurisées avec régénération
- ✅ Protection contre les injections SQL
- ✅ Limitation de débit sur les actions sensibles

---

### **6. INTERFACES UTILISATEUR**

#### **6.1 Design System**
- **Framework CSS :** Tailwind CSS
- **Responsive Design :** Mobile-first approach
- **Thème :** Interface moderne et professionnelle
- **Couleurs :** Palette cohérente avec l'identité IFRAN
- **Composants :** Vue.js pour les interactions dynamiques

#### **6.2 Pages Principales par Rôle**

**Dashboard Administrateur :**
- Vue d'ensemble complète du système
- Statistiques globales
- Gestion des utilisateurs et classes
- Configuration système

**Dashboard Coordinateur :**
- Gestion de ses classes assignées
- Emplois du temps
- Saisie de présences
- Validation des justifications

**Dashboard Enseignant :**
- Ses séances et présences
- Emploi du temps personnel
- Statistiques de ses cours

**Dashboard Étudiant :**
- Emploi du temps personnel
- Suivi des présences
- Soumission de justifications
- Statistiques personnelles

**Dashboard Parent :**
- Suivi de la présence de ses enfants
- Consultation des absences
- Statistiques des enfants

---

### **7. PROCESSUS MÉTIER**

#### **7.1 Processus de Saisie de Présences**
1. L'enseignant/coordinateur accède à la séance
2. Interface de saisie avec liste des étudiants
3. Sélection des statuts (Présent, Absent, Retard)
4. Validation et enregistrement
5. Notification automatique aux parents si absences

#### **7.2 Processus de Justification**
1. L'étudiant soumet une justification via l'interface
2. Upload du justificatif (PDF, image)
3. Validation par le coordinateur de la classe
4. Notification du résultat à l'étudiant
5. Mise à jour du statut de présence

#### **7.3 Processus de Promotion**
1. L'administrateur lance la promotion annuelle
2. Vérification automatique des critères de promotion
3. Promotion automatique des étudiants éligibles
4. Archivage des données de l'année précédente
5. Création des nouvelles classes

---

### **8. PERFORMANCES ET SCALABILITÉ**

#### **8.1 Optimisations Techniques**
- ✅ **Eager Loading** des relations pour éviter le problème N+1
- ✅ **Indexation** de la base de données sur les colonnes fréquemment utilisées
- ✅ **Cache** des requêtes fréquentes
- ✅ **Pagination** des listes longues
- ✅ **Lazy Loading** des composants Vue.js

#### **8.2 Capacités du Système**
- **Utilisateurs simultanés :** 100+
- **Étudiants :** 1000+
- **Classes :** 50+
- **Séances par jour :** 200+
- **Temps de réponse :** < 2 secondes

---

### **9. TESTS ET QUALITÉ**

#### **9.1 Tests Implémentés**
- ✅ **Tests unitaires** pour les modèles Eloquent
- ✅ **Tests d'intégration** pour les contrôleurs
- ✅ **Tests de régression** pour les fonctionnalités critiques
- ✅ **Tests de sécurité** pour les permissions

#### **9.2 Qualité du Code**
- ✅ **Standards PSR-12** respectés
- ✅ **Documentation** du code avec PHPDoc
- ✅ **Gestion d'erreurs** complète avec try-catch
- ✅ **Logs détaillés** pour le debugging
- ✅ **Code review** obligatoire

---

### **10. DÉPLOIEMENT**

#### **10.1 Environnements**
- **Développement :** Local avec XAMPP/WAMP
- **Staging :** Serveur de test
- **Production :** Serveur dédié avec SSL

#### **10.2 Configuration Requise**
| **Composant** | **Version Minimale** | **Version Recommandée** |
|---------------|---------------------|-------------------------|
| **PHP** | 8.2 | 8.3 |
| **MySQL** | 8.0 | 8.0+ |
| **Apache/Nginx** | Dernière stable | Dernière stable |
| **Extensions PHP** | PDO, MySQL, GD, FileInfo | Toutes les extensions Laravel |

#### **10.3 Procédure de Déploiement**
1. Installation des dépendances PHP (Composer)
2. Installation des dépendances Node.js (npm)
3. Configuration de l'environnement (.env)
4. Exécution des migrations de base de données
5. Génération de la clé d'application
6. Compilation des assets frontend
7. Configuration du serveur web
8. Tests de validation

---

### **11. DOCUMENTATION**

#### **11.1 Documentation Technique**
- ✅ **Architecture** détaillée avec diagrammes
- ✅ **API** documentée avec exemples
- ✅ **Base de données** schématisée
- ✅ **Guide de déploiement** étape par étape
- ✅ **Troubleshooting** et FAQ technique

#### **11.2 Documentation Utilisateur**
- ✅ **Manuels** par rôle utilisateur
- ✅ **Tutoriels** vidéo pour les fonctionnalités complexes
- ✅ **FAQ** complète
- ✅ **Support** utilisateur avec tickets

---

### **12. MAINTENANCE ET ÉVOLUTION**

#### **12.1 Maintenance Préventive**
- **Sauvegardes automatiques** quotidiennes
- **Mises à jour de sécurité** mensuelles
- **Monitoring** 24/7 des performances
- **Nettoyage** automatique des logs anciens

#### **12.2 Évolutions Futures**
- 📱 **Application mobile** native (iOS/Android)
- 🤖 **Intelligence artificielle** pour la détection de présence
- 📊 **Tableaux de bord** avancés avec métriques
- 🔔 **Notifications push** en temps réel
- 📈 **Analytics** avancés avec prédictions
- 🔄 **API REST** complète pour intégrations
- 🌐 **Multi-tenant** pour plusieurs établissements

---

### **13. VALIDATION ET RECETTE**

#### **13.1 Critères de Validation**
- ✅ **Fonctionnalités** complètes selon le cahier des charges
- ✅ **Performance** satisfaisante (< 2s de temps de réponse)
- ✅ **Sécurité** validée par tests de pénétration
- ✅ **Interface** intuitive et responsive
- ✅ **Documentation** complète et à jour

#### **13.2 Tests de Recette**
- ✅ **Tests utilisateurs** par rôle (5 utilisateurs par rôle)
- ✅ **Tests de charge** (100 utilisateurs simultanés)
- ✅ **Tests de sécurité** (OWASP Top 10)
- ✅ **Tests de compatibilité** (navigateurs, mobile)

---

### **14. SUPPORT ET MAINTENANCE**

#### **14.1 Support Technique**
- **Niveau 1 :** Support utilisateur (réponse < 4h)
- **Niveau 2 :** Support technique (réponse < 24h)
- **Niveau 3 :** Développement (réponse < 48h)

#### **14.2 Maintenance**
- **Maintenance préventive** mensuelle
- **Mises à jour** de sécurité automatiques
- **Sauvegardes** automatiques quotidiennes
- **Monitoring** 24/7 avec alertes

---

### **15. LIVRABLES**

#### **15.1 Code Source**
- Application Laravel complète
- Base de données avec données de test
- Documentation technique complète
- Scripts de déploiement

#### **15.2 Documentation**
- Cahier des charges (ce document)
- Guide d'installation et déploiement
- Manuel utilisateur par rôle
- Documentation API

#### **15.3 Formation**
- Formation administrateurs (1 jour)
- Formation coordinateurs (0.5 jour)
- Formation enseignants (0.5 jour)
- Support post-déploiement (1 mois)

---

### **16. PLANNING ET LIVRAISON**

#### **16.1 Phases de Développement**
- **Phase 1 :** Architecture et base de données (2 semaines)
- **Phase 2 :** Authentification et gestion des utilisateurs (2 semaines)
- **Phase 3 :** Gestion des emplois du temps (3 semaines)
- **Phase 4 :** Système de présences (3 semaines)
- **Phase 5 :** Justifications et notifications (2 semaines)
- **Phase 6 :** Statistiques et rapports (2 semaines)
- **Phase 7 :** Tests et optimisation (2 semaines)
- **Phase 8 :** Déploiement et formation (1 semaine)

#### **16.2 Livraison**
- **Date de livraison prévue :** Mars 2025
- **Période de garantie :** 3 mois
- **Support post-déploiement :** 6 mois

---

### **17. CONCLUSION**

L'application de gestion de présence IFRAN répond parfaitement aux besoins exprimés et offre une solution complète, moderne et évolutive pour la gestion des présences dans un institut de formation.

**Points forts du projet :**
- ✅ Interface intuitive et responsive adaptée à tous les appareils
- ✅ Gestion complète des rôles et permissions avec sécurité renforcée
- ✅ Fonctionnalités avancées (promotions automatiques, justifications, notifications)
- ✅ Architecture robuste et évolutive basée sur Laravel 12
- ✅ Documentation complète et formation utilisateur
- ✅ Performance optimisée pour une utilisation intensive

**Le projet est prêt pour la production et répond aux standards de qualité professionnels.**

---

**Document créé le :** Janvier 2025  
**Version :** 1.0  
**Statut :** Validé  
**Auteur :** Kobenan Kouame Anani  
**Client :** IFRAN (Institut de Formation) 
