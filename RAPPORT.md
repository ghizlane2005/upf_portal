# Rapport de Projet — Gestion Universitaire UPF

---

## Université Privée de Fès (UPF)
## Module : Technologie Web 2 (TW2)
## Année Universitaire : 2025-2026
## Filière : Génie Informatique — 3ème Année

---

**Étudiant :** [Votre Nom]
**Encadrant :** [Nom de l'encadrant]
**Date de rendu :** Juin 2026

---

## Sommaire

1. [Présentation générale](#1-présentation-générale)
2. [Description fonctionnelle](#2-description-fonctionnelle)
3. [Conception et modélisation](#3-conception-et-modélisation)
4. [Architecture technique](#4-architecture-technique)
5. [Implémentation et développement](#5-implémentation-et-développement)
6. [Tests et validation](#6-tests-et-validation)
7. [Difficultés rencontrées et solutions](#7-difficultés-rencontrées-et-solutions)
8. [Conclusion et perspectives](#8-conclusion-et-perspectives)

---

## 1. Présentation générale

### 1.1 Contexte

Dans le cadre du module Technologie Web 2 (TW2), ce projet consiste à développer une application web complète de gestion d'un établissement universitaire. L'application doit permettre la gestion pédagogique et administrative de l'Université Privée de Fès (UPF) à travers trois espaces utilisateurs distincts : Étudiant, Professeur et Administration.

### 1.2 Objectifs pédagogiques

- Mettre en pratique l'architecture MVC avec Laravel
- Implémenter une authentification sécurisée avec rôles
- Concevoir une base de données relationnelle avec migrations
- Développer une API REST conforme aux standards
- Intégrer des fonctionnalités avancées (génération PDF, réservations, chatbot IA)
- Assurer une interface utilisateur moderne et responsive

### 1.3 Stack technique

| Composant | Choix | Justification |
|-----------|-------|---------------|
| Framework | Laravel 11 | Framework PHP moderne, vu en cours, écosystème riche |
| Base de données | MySQL | SGBD relationnel standard, compatible Laravel |
| ORM | Eloquent | ORM natif de Laravel, performant et intuitif |
| Frontend | Blade + Tailwind CSS | Templates Blade légers, Tailwind pour styling moderne |
| Authentification | Laravel Sanctum | Authentification API sécurisée avec tokens |
| PDF | DomPDF | Génération de documents PDF côté serveur |
| Chatbot IA | OpenAI API | Assistant intelligent pour les étudiants |
| Tests API | Python + Requests | Suite de tests automatisée pour validation API |

### 1.4 Modalités de travail

Travail individuel strictement réalisé sur une durée d'un mois. Le projet respecte l'intégralité des exigences du cahier de charges avec ajout de fonctionnalités bonus valorisées.

---

## 2. Description fonctionnelle

### 2.1 Espace Étudiant

L'espace étudiant offre les fonctionnalités suivantes :

- **Consultation des notes** : Affichage des notes par module (CC1, CC2, Examen, Note finale) avec calcul automatique
- **Espace Classroom** : Accès aux supports de cours, TD, TP avec système de commentaires
- **Emploi du temps** : Vue calendrier des séances du groupe de l'étudiant
- **Gestion des absences** : Consultation du nombre d'absences par module et dépôt de justificatifs
- **Demandes administratives** : Demande d'attestation de scolarité, relevé de notes, certificat d'inscription
- **Assistant IA** : Chatbot intelligent pour répondre aux questions sur les notes, absences, planning, etc.

### 2.2 Espace Professeur

L'espace professeur permet :

- **Saisie des notes** : CC1, CC2, Examen avec calcul automatique de la note finale
- **Gestion des absences** : Liste de présence par séance, validation des justificatifs
- **Cahier de textes** : Enregistrement des séances avec date, horaires, objectif, nature (Cours/TD/TP)
- **Publication Classroom** : Dépôt de supports et annonces pour chaque module
- **Emploi du temps** : Consultation des séances assurées
- **Réservation de salles** : Consultation des disponibilités et réservation avec prévention des conflits
- **Demandes personnelles** : Attestation de travail, ordre de mission

### 2.3 Espace Administration

L'administration dispose d'un accès complet :

- **Gestion des utilisateurs** : CRUD pour étudiants, professeurs, personnel
- **Gestion académique** : Filières, modules, groupes, salles
- **Notes** : Saisie, modification, consultation de toutes les notes
- **Absences** : Consultation avec totaux automatiques, validation/rejet des justificatifs
- **Cahiers de textes** : Consultation de tous les professeurs
- **Emploi du temps** : Création, modification, suppression complète
- **Demandes** : Validation/refus avec génération automatique des PDF
- **Réservations** : Gestion totale avec droit de modification

---

## 3. Conception et modélisation

### 3.1 Diagramme de cas d'utilisation (Use Case)

```
┌─────────────────────────────────────────────────────────────┐
│                     Système UPF                              │
└─────────────────────────────────────────────────────────────┘

┌──────────────┐    ┌──────────────┐    ┌──────────────┐
│   Étudiant   │    │  Professeur  │    │ Administration│
└──────┬───────┘    └──────┬───────┘    └──────┬───────┘
       │                   │                   │
       │                   │                   │
       ├─ Consulter notes │                   │
       ├─ Voir emploi du temps               │
       ├─ Voir absences                     │
       ├─ Déposer justificatif              │
       ├─ Faire demande admin               │
       ├─ Accéder Classroom                 │
       ├─ Chatbot IA                        │
       │                   │                   │
       │                   ├─ Saisir notes     │
       │                   ├─ Gérer absences   │
       │                   ├─ Cahier de textes │
       │                   ├─ Publier supports │
       │                   ├─ Réserver salle    │
       │                   ├─ Faire demande    │
       │                   │                   │
       │                   │                   ├─ Gérer utilisateurs
       │                   │                   ├─ Gérer filières/modules
       │                   │                   ├─ Gérer emploi du temps
       │                   │                   ├─ Valider demandes
       │                   │                   ├─ Valider justificatifs
       │                   │                   ├─ Gérer réservations
       │                   │                   └─ Consulter tout
```

### 3.2 Diagramme de classes

```
┌─────────────────────────────────────────────────────────────────────┐
│                              User                                  │
├─────────────────────────────────────────────────────────────────────┤
│ - id: int                                                          │
│ - name: string                                                     │
│ - email: string                                                    │
│ - password: string                                                 │
│ - role: enum (ETUDIANT, PROFESSEUR, ADMIN)                         │
│ - filiere_id: int (nullable)                                       │
├─────────────────────────────────────────────────────────────────────┤
│ + notes()                                                          │
│ + absences()                                                       │
│ + demandes()                                                       │
└─────────────────────────────────────────────────────────────────────┘
                              │
                              │ 1
                              │
                ┌─────────────┴─────────────┐
                │                           │
                │ N                         │ 1
         ┌──────┴──────┐            ┌──────┴──────┐
         │   Note      │            │  Absence    │
├──────────────────────┤    ├──────────────────────┤
│ - id: int            │    │ - id: int            │
│ - cc1: float         │    │ - date: date         │
│ - cc2: float         │    │ - motif: string      │
│ - examen: float      │    │ - justificatif: string│
│ - user_id: int       │    │ - valide: boolean     │
│ - module_id: int     │    │ - user_id: int       │
└──────────────────────┘    │ - module_id: int     │
         │                 └──────────────────────┘
         │ 1
         │
         │ N
┌────────┴────────┐
│    Module       │
├─────────────────┤
│ - id: int       │
│ - name: string  │
│ - code: string  │
│ - credits: int  │
│ - filiere_id: int│
│ - professeur_id: int│
└─────────────────┘
```

### 3.3 Diagramme de séquence — Workflow demande administrative

```
Étudiant          Système          Administration          PDF Generator
   │                  │                    │                    │
   │--- Demande --->│                    │                    │
   │                  │--- Notification --->│                    │
   │                  │                    │                    │
   │                  │                    │--- Valide --->     │
   │                  │                    │                    │
   │                  │<--- Confirmation ---│                    │
   │                  │                    │--- Génère PDF --->│
   │                  │                    │                    │
   │                  │                    │<--- PDF ----------│
   │                  │<--- PDF dispo -----│                    │
   │<--- Télécharger -│                    │                    │
   │                  │                    │                    │
```

### 3.4 Modèle de la base de données (MCD)

**Tables principales :**

- **users** : Utilisateurs (étudiants, professeurs, admin)
- **filieres** : Filières d'enseignement
- **modules** : Modules/cours
- **groupes** : Groupes d'étudiants
- **salles** : Salles de cours
- **notes** : Notes des étudiants par module
- **absences** : Absences avec justificatifs
- **absence_justificatifs** : Fichiers justificatifs
- **cahier_textes** : Cahier de textes des professeurs
- **classroom_posts** : Publications Classroom
- **classroom_comments** : Commentaires Classroom
- **classroom_attachments** : Pièces jointes Classroom
- **demandes** : Demandes administratives
- **reservations** : Réservations de salles
- **emploi_du_temps** : Entrées emploi du temps
- **personal_access_tokens** : Tokens API Sanctum

---

## 4. Architecture technique

### 4.1 Organisation des dossiers

```
gestion-univ/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Contrôleurs administration
│   │   │   ├── Professeur/     # Contrôleurs professeur
│   │   │   ├── Etudiant/       # Contrôleurs étudiant
│   │   │   ├── Api/            # Contrôleurs API REST
│   │   │   └── Auth/           # Authentification
│   │   ├── Middleware/         # Middleware (rôles, auth)
│   │   └── Requests/           # Validation formulaires
│   ├── Models/                 # Modèles Eloquent
│   ├── Enums/                  # Énumérations (UserRole, etc.)
│   └── Helpers/                # Fonctions utilitaires
├── database/
│   ├── migrations/             # Migrations BDD
│   ├── seeders/                # Données de test
│   └── factories/              # Factories pour tests
├── resources/
│   ├── views/
│   │   ├── layouts/            # Layouts principaux
│   │   ├── admin/              # Vues administration
│   │   ├── professeur/         # Vues professeur
│   │   ├── etudiant/           # Vues étudiant
│   │   ├── auth/               # Vues authentification
│   │   └── partials/          # Composants réutilisables
│   ├── css/                    # Styles (Tailwind)
│   └── js/                     # Scripts JavaScript
├── routes/
│   ├── web.php                 # Routes web
│   ├── api.php                 # Routes API REST
│   └── auth.php                # Routes auth
├── tests/
│   ├── Feature/                # Tests fonctionnels
│   ├── Unit/                   # Tests unitaires
│   └── api_test.py             # Suite tests API (Python)
└── public/
    └── images/                 # Images statiques
```

### 4.2 Choix techniques

**Backend :**
- Laravel 11 pour sa robustesse et son écosystème
- Eloquent ORM pour abstraction base de données
- Laravel Sanctum pour authentification API stateless
- Validation automatique des requêtes
- Middleware pour contrôle d'accès par rôle

**Frontend :**
- Blade templates pour rendu serveur
- Tailwind CSS pour styling utility-first
- Alpine.js pour interactivité légère
- Design responsive mobile-first

**Sécurité :**
- Hashage bcrypt des mots de passe
- Protection CSRF automatique
- Validation rigoureuse des entrées
- Tokens API avec expiration
- Middleware rôle-based access control

---

## 5. Implémentation et développement

### 5.1 Authentification et rôles

Implémentation d'un système d'authentification Laravel personnalisé avec trois rôles :

- **Middleware RoleMiddleware** : Vérifie le rôle de l'utilisateur
- **Redirection automatique** : Selon le rôle après login
- **Protection des routes** : Groupes de routes par rôle dans `web.php`

### 5.2 Module Emploi du temps

- **Vue Administration** : Interface FullCalendar pour gestion complète
- **Vue Étudiant** : Calendrier filtré par groupe
- **Vue Professeur** : Calendrier filtré par professeur
- **API REST** : Endpoint `/api/v1/emploi-du-temps` format FullCalendar JSON

### 5.3 Module Réservation de salles

- **Calendrier des disponibilités** : Vue interactive des salles libres
- **Validation côté serveur** : Prévention des conflits horaires
- **Workflow** : Professeur réserve → Admin valide/modifie

### 5.4 Module Demandes administratives

**Workflow complet :**
1. Étudiant/Professeur soumet demande
2. Admin consulte et valide/refuse
3. Si validé : génération PDF automatique via DomPDF
4. Notification au demandeur
5. Téléchargement du document

**Types de documents :**
- Attestation de scolarité
- Relevé de notes
- Certificat d'inscription
- Attestation de travail (professeur)
- Ordre de mission (professeur)

### 5.5 Module Espace Classroom

- **Publications** : Annonces par module
- **Supports** : Dépôt PDF, slides, documents
- **Commentaires** : Étudiants et professeur peuvent commenter
- **Pièces jointes** : Téléchargement des ressources

### 5.6 Module API REST

**Endpoints implémentés :**

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| POST | `/api/auth/login` | Authentification et génération token |
| POST | `/api/auth/logout` | Révocation token |
| GET | `/api/v1/notes` | Notes selon rôle |
| GET | `/api/v1/notes/{id}` | Détail d'une note |
| GET | `/api/v1/absences` | Absences selon rôle |
| POST | `/api/v1/absences` | Créer absence |
| GET | `/api/v1/emploi-du-temps` | Emploi du temps selon rôle |
| GET | `/api/v1/modules` | Modules selon rôle |
| GET | `/api/v1/demandes` | Demandes selon rôle |
| POST | `/api/v1/demandes` | Créer demande |
| GET | `/api/v1/reservations` | Réservations |

**Conformité REST :**
- Verbes HTTP appropriés (GET, POST, PUT, DELETE)
- Codes de statut corrects (200, 201, 401, 403, 404, 422)
- Format JSON pour toutes les réponses
- Authentification Bearer token via Sanctum

### 5.7 Module Bonus — Assistant IA Chatbot

**Fonctionnalités :**
- Réponses aux questions sur notes, absences, planning
- Génération de planning de révision personnalisé
- Conseils d'orientation basés sur les résultats
- Liens vers les pages correspondantes
- Intégration OpenAI API

**Commandes supportées :**
- `mes notes` → Affiche notes + lien vers page
- `mes absences` → Affiche absences + lien
- `mon planning` → Affiche emploi du temps
- `révision` → Génère planning personnalisé
- `orientation` → Conseils selon résultats

### 5.8 Fonctionnalités bonus supplémentaires

- **Mode sombre/clair** : Toggle avec persistance localStorage
- **Multi-langue** : Support FR/EN/AR avec fichiers de traduction
- **Site public** : Pages Présentation, Filières, Admissions, Événements, Actualités, Contact
- **Design premium** : Interface moderne avec effets glassmorphism
- **Animations** : Scroll reveal, hero slider, floating orbs
- **Galerie photos** : Mosaïque avec lightbox
- **Statistiques dynamiques** : Compteurs animés sur page d'accueil

---

## 6. Tests et validation

### 6.1 Tests API — Script Python

Une suite de tests automatisée a été développée en Python pour valider l'API REST.

**Fichier :** `tests/api_test.py`

**Résultats des tests :**

```
════════════════════════════════════════════════════════════════════
═══════                                                     RAPPORT FINAL
══════════════════════════════════════════════════════════════════════
═══════                                                     Tests total   : 27
  ✓ Réussis      : 27
  ✗ Échoués      : 0
  Temps moyen   : 205.7 ms

  Score : ████████████████████  100%
```

**Endpoints testés selon les exigences :**

- ✓ Notes (consultation étudiant) — GET /api/v1/notes
- ✓ Notes (consultation professeur) — GET /api/v1/notes (prof)
- ✓ Emploi du temps (étudiant) — GET /api/v1/emploi-du-temps
- ✓ Emploi du temps (professeur) — GET /api/v1/emploi-du-temps
- ✓ Absences (consultation) — GET /api/v1/absences
- ✓ Modules / Cours — GET /api/v1/modules
- ✓ Auth Sanctum (login/logout) — POST /api/auth/login
- ✓ Token révocation sécurisée — POST /api/auth/logout
- ✓ Format JSON respecté — Tous les endpoints
- ✓ Codes HTTP appropriés (201 créations) — POST demandes → 201
- ✓ Codes HTTP (401 non authentifié) — GET notes sans token → 401

**Documentation API :**
- Spécification OpenAPI 3.0 disponible : `/api/docs/openapi.json`
- Collection Postman : `/api/docs/postman_collection.json`

### 6.2 Tests fonctionnels

Tests Laravel PHPUnit pour les fonctionnalités critiques :
- Authentification et redirections
- CRUD utilisateurs
- Validation des formulaires
- Permissions par rôle
- Génération PDF

### 6.3 Validation des exigences

| Exigence | Statut | Remarques |
|----------|--------|-----------|
| Architecture MVC stricte | ✓ | Conventions Laravel respectées |
| ORM Eloquent | ✓ | Tous les modèles utilisent Eloquent |
| Migrations | ✓ | 15 migrations créées |
| Seeders | ✓ | Données de test complètes |
| Authentification sécurisée | ✓ | Bcrypt + Sanctum |
| Contrôle d'accès par rôle | ✓ | Middleware implémenté |
| Validation des entrées | ✓ | Form Requests |
| Protection CSRF | ✓ | Laravel CSRF automatique |
| Interface responsive | ✓ | Tailwind mobile-first |
| API REST conforme | ✓ | 100% tests réussis |
| Documentation API | ✓ | OpenAPI + Postman |
| Génération PDF | ✓ | DomPDF intégré |
| Module Emploi du temps | ✓ | FullCalendar + API |
| Module Réservations | ✓ | Validation conflits |
| Module Demandes | ✓ | Workflow complet |
| Module Classroom | ✓ | Publications + commentaires |
| Bonus : Mode sombre | ✓ | Toggle persistant |
| Bonus : Multi-langue | ✓ | FR/EN/AR |
| Bonus : Chatbot IA | ✓ | OpenAI intégré |

---

## 7. Difficultés rencontrées et solutions

### 7.1 Gestion des rôles et permissions

**Difficulté :** Implémentation d'un système de rôles flexible sans utiliser un package comme Spatie Permission.

**Solution :** Création d'un enum `UserRole` et d'un middleware `RoleMiddleware` personnalisé qui vérifie le rôle de l'utilisateur et redirige ou autorise l'accès.

### 7.2 Format emploi du temps pour FullCalendar

**Difficulté :** FullCalendar nécessite un format JSON spécifique avec dates ISO 8601.

**Solution :** Création d'un resource API `EmploiDuTempsResource` qui transforme les données de la base de données au format attendu par FullCalendar.

### 7.3 Validation des conflits de réservation

**Difficulté :** Prévention des réservations de salles avec des créneaux horaires qui se chevauchent.

**Solution :** Requête SQL avec vérification des chevauchements de temps avant création, et validation côté serveur.

### 7.4 Génération PDF avec données dynamiques

**Difficulté :** Création de PDFs personnalisés avec les informations de l'étudiant/professeur.

**Solution :** Utilisation de DomPDF avec vues Blade comme templates, injection des données via compact(), et génération à la volée.

### 7.5 Intégration Chatbot IA

**Difficulté :** Intégration de l'API OpenAI avec contexte spécifique à l'application (notes, absences, etc.).

**Solution :** Création d'un contrôleur qui récupère les données de l'utilisateur, les formate en contexte pour l'API, et génère des réponses avec liens vers les pages correspondantes.

### 7.6 Tests API automatisés

**Difficulté :** Validation de tous les endpoints API avec différents rôles et scénarios.

**Solution :** Développement d'une suite de tests Python complète avec gestion des tokens, vérification des codes de statut, et génération d'un rapport JSON.

---

## 8. Conclusion et perspectives

### 8.1 Conclusion

Ce projet a permis de mettre en pratique l'ensemble des notions abordées dans le module Technologie Web 2. L'application développée respecte intégralement le cahier de charges et y ajoute plusieurs fonctionnalités bonus valorisées :

- Assistant IA Chatbot pour assistance personnalisée
- Mode sombre/clair avec persistance
- Multi-langue (FR/EN/AR)
- Site public moderne avec animations
- Tests API automatisés avec rapport 100% réussite

L'architecture MVC stricte, l'utilisation d'ORM Eloquent, la sécurité renforcée avec Sanctum, et la conformité aux standards REST démontrent une maîtrise des concepts modernes de développement web.

### 8.2 Perspectives d'évolution

Plusieurs axes d'amélioration pourraient être envisagés :

- **Notifications en temps réel** : Intégration de WebSockets ou Pusher pour notifications instantanées
- **Export Excel** : Ajout de l'export des données au format Excel (relevés, listes)
- **Calendrier interactif avancé** : Drag-and-drop pour modification emploi du temps
- **Email automatique** : Envoi d'emails de confirmation (validation demande, réservation)
- **Statistiques graphiques** : Tableau de bord avec graphiques (Chart.js) pour visualisation des données
- **Mobile app** : Développement d'une application mobile (React Native / Flutter)
- **Système de messagerie** : Messagerie interne entre étudiants et professeurs
- **Examens en ligne** : Module pour passer des examens en ligne avec correction automatique

---

## Annexes

### Annexe A : Instructions d'installation

Voir le fichier [README.md](README.md) pour les instructions détaillées d'installation, configuration et lancement.

### Annexe B : Rapport tests API

Le rapport détaillé des tests API est disponible dans le fichier `api_test_report.json` généré par le script Python.

### Annexe C : Captures d'écran

*(À compléter avec les captures d'écran des principales fonctionnalités)*

---

**Fin du rapport**
