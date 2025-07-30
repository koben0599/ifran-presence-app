# GUIDE D'UTILISATION - IFRAN PRESENCE

## 📖 INTRODUCTION

Ce guide d'utilisation présente toutes les fonctionnalités de l'application de gestion de présence IFRAN pour chaque type d'utilisateur.

---

## 🔐 CONNEXION ET AUTHENTIFICATION

### Accès à l'application
1. Ouvrez votre navigateur
2. Allez sur `http://127.0.0.1:8000`
3. Cliquez sur "Se connecter"
4. Entrez vos identifiants

### Identifiants de test par rôle

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Admin** | `admin@ifran.edu` | `password` |
| **Coordinateur** | `coordinateur@ifran.edu` | `password` |
| **Enseignant** | `enseignant@ifran.edu` | `password` |
| **Étudiant** | `etudiant1.b1crea@ifran.edu` | `password` |
| **Parent** | `parent@example.com` | `password` |

---

## 👨‍💼 ADMINISTRATEUR

### Dashboard Principal
- **Vue d'ensemble** : Statistiques globales du système
- **Actions rapides** : Accès direct aux fonctionnalités principales
- **Alertes** : Notifications importantes

### Gestion des Utilisateurs
1. **Accès** : Menu "Utilisateurs"
2. **Créer un utilisateur** :
   - Cliquez sur "Ajouter un utilisateur"
   - Remplissez le formulaire
   - Choisissez le rôle approprié
   - Sauvegardez

3. **Modifier un utilisateur** :
   - Cliquez sur l'icône "Modifier"
   - Modifiez les informations
   - Pour les parents : sélectionnez les enfants (Ctrl+Cmd pour multiple)
   - Sauvegardez

4. **Supprimer un utilisateur** :
   - Cliquez sur l'icône "Supprimer"
   - Confirmez la suppression

### Gestion des Classes
1. **Créer une classe** :
   - Nom de la classe (ex: B1CREA)
   - Sélectionner le coordinateur
   - Choisir l'année scolaire

2. **Assigner des étudiants** :
   - Éditer la classe
   - Sélectionner les étudiants
   - Sauvegarder

### Gestion des Modules
- **Créer un module** : Nom, description, crédits
- **Associer aux classes** : Via l'édition de classe

### Emplois du Temps
1. **Créer un emploi** :
   - Sélectionner la classe
   - Choisir le module et l'enseignant
   - Définir jour, horaires, type de cours
   - Sauvegarder

2. **Publier un emploi** :
   - Cliquer sur "Publier"
   - L'emploi devient visible aux étudiants

### Promotions d'Étudiants
1. **Accès** : Menu "Promotions"
2. **Sélectionner** les étudiants à promouvoir
3. **Choisir** la nouvelle classe
4. **Exécuter** la promotion

### Passation Annuelle
1. **Accès** : Menu "Passation Annuelle"
2. **Vérifier** les statistiques de l'année
3. **Cocher** les options souhaitées
4. **Exécuter** la passation

---

## 👨‍🏫 COORDINATEUR

### Dashboard Principal
- **Mes classes** : Classes assignées
- **Actions rapides** : Saisie de présences, gestion des emplois

### Gestion des Emplois du Temps
1. **Voir les emplois** : Tous les emplois (lecture seule pour les classes non assignées)
2. **Modifier** : Seulement pour ses classes assignées
3. **Créer des séances** : À partir des emplois du temps

### Saisie de Présences
1. **Accès** : Via les emplois du temps ou menu "Mes classes"
2. **Sélectionner** la séance
3. **Marquer** les présences/absences
4. **Sauvegarder**

### Gestion des Justifications
1. **Accès** : Menu "Justifications"
2. **Consulter** les justifications soumises
3. **Valider/Refuser** avec commentaire
4. **Notifier** l'étudiant

### Statistiques
- **Par classe** : Taux de présence, absences
- **Par étudiant** : Détails individuels
- **Export** : Rapports Excel/PDF

---

## 👨‍🏫 ENSEIGNANT

### Dashboard Principal
- **Mes séances** : Séances du jour/semaine
- **Mon emploi du temps** : Planning personnel

### Saisie de Présences
1. **Accès** : Dashboard ou menu "Saisie de présences"
2. **Sélectionner** la séance
3. **Marquer** les présences
4. **Sauvegarder**

### Consultation
- **Emploi du temps** : Planning personnel
- **Statistiques** : Présences de ses étudiants
- **Historique** : Séances passées

---

## 👨‍🎓 ÉTUDIANT

### Dashboard Principal
- **Mon taux de présence** : Pourcentage global
- **Absences non justifiées** : Nombre d'absences
- **Actions rapides** : Emploi du temps, absences, statistiques

### Emploi du Temps
1. **Accès** : Menu "Mon emploi du temps"
2. **Navigation** : Semaine précédente/actuelle/suivante
3. **Historique** : Tous les emplois publiés
4. **Détails** : Cliquer sur une séance pour plus d'informations

### Mes Absences
1. **Accès** : Menu "Mes absences"
2. **Voir** toutes les absences
3. **Statuts** : Justifiées/Non justifiées
4. **Justificatifs** : Télécharger les fichiers

### Statistiques
- **Taux de présence** : Par période
- **Détails** : Présences/absences par module
- **Évolution** : Graphiques de progression

### Soumettre une Justification
1. **Accès** : Via "Mes absences"
2. **Sélectionner** l'absence
3. **Remplir** le formulaire
4. **Uploader** le justificatif
5. **Soumettre**

---

## 👨‍👩‍👧‍👦 PARENT

### Dashboard Principal
- **Mes enfants** : Vue d'ensemble de tous les enfants
- **Taux de présence** : Par enfant
- **Alertes** : Absences non justifiées

### Suivi des Enfants
1. **Accès** : Menu "Mes enfants"
2. **Sélectionner** un enfant
3. **Voir** les détails complets

### Absences
1. **Accès** : Menu "Absences"
2. **Filtrer** par enfant
3. **Voir** les détails des absences
4. **Statuts** : Justifiées/Non justifiées

### Statistiques
- **Par enfant** : Taux de présence individuel
- **Comparaison** : Entre les enfants
- **Évolution** : Progression dans le temps

---

## 🔧 FONCTIONNALITÉS COMMUNES

### Navigation
- **Menu latéral** : Navigation principale
- **Breadcrumbs** : Localisation dans l'application
- **Recherche** : Filtrer les listes

### Profil Utilisateur
1. **Accès** : Icône utilisateur en haut à droite
2. **Modifier** : Informations personnelles
3. **Photo** : Upload d'une photo de profil
4. **Mot de passe** : Changer le mot de passe

### Notifications
- **Icône cloche** : Notifications système
- **Alertes** : Messages importants
- **Emails** : Notifications par email

### Export de Données
- **Excel** : Format .xlsx
- **PDF** : Rapports imprimables
- **CSV** : Données brutes

---

## ⚠️ DÉPANNAGE

### Problèmes de Connexion
1. **Vérifier** les identifiants
2. **Effacer** le cache du navigateur
3. **Contacter** l'administrateur

### Problèmes de Saisie
1. **Actualiser** la page
2. **Vérifier** les permissions
3. **Contacter** le coordinateur

### Problèmes d'Affichage
1. **Vérifier** la résolution d'écran
2. **Utiliser** un navigateur récent
3. **Désactiver** les bloqueurs de publicités

---

## 📞 SUPPORT

### Contact Administrateur
- **Email** : admin@ifran.edu
- **Téléphone** : [Numéro de support]

### Documentation
- **Guide utilisateur** : Ce document
- **FAQ** : Questions fréquentes
- **Tutoriels vidéo** : Disponibles sur l'intranet

### Formation
- **Sessions** : Formation organisée par l'établissement
- **Support** : Accompagnement personnalisé

---

## 🔄 MAINTENANCE

### Sauvegardes
- **Automatiques** : Quotidiennes
- **Manuelles** : Avant les mises à jour
- **Récupération** : En cas de problème

### Mises à Jour
- **Planifiées** : Hors heures d'ouverture
- **Notifications** : Informations préalables
- **Compatibilité** : Vérification des données

---

*Guide créé le : Janvier 2025*
*Version : 1.0*
*Dernière mise à jour : Janvier 2025* 
