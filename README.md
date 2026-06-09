# UniERP — Plateforme de Gestion Universitaire UPF
## Université Privée de Fès · TW2 · Génie Informatique 3ème année

---

## Prérequis

| Outil | Version minimale | Téléchargement |
|---|---|---|
| PHP | 8.2+ | https://www.php.net/downloads |
| Composer | 2.x | https://getcomposer.org |
| MySQL | 8.0+ | https://dev.mysql.com/downloads |
| Node.js + npm | 18+ | https://nodejs.org |
| XAMPP (optionnel) | 8.x | https://www.apachefriends.org |

---

## Installation étape par étape

### Étape 1 — Cloner ou extraire le projet

```bash
# Option A : depuis Git
git clone https://github.com/votre-username/gestion-univ.git
cd gestion-univ

# Option B : extraire le ZIP
# Extraire dans c:\xamppppp\htdocs\gestion-univ
```

### Étape 2 — Installer les dépendances PHP

```bash
composer install
```

> Si erreur mémoire : `php -d memory_limit=-1 composer install`

### Étape 3 — Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Ouvrir `.env` et configurer la base de données :

```env
APP_NAME="UniERP UPF"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion-univ
DB_USERNAME=root
DB_PASSWORD=
```

### Étape 4 — Créer la base de données

Dans phpMyAdmin ou MySQL Workbench :

```sql
CREATE DATABASE `gestion-univ` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ou via terminal :

```bash
mysql -u root -p -e "CREATE DATABASE \`gestion-univ\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Étape 5 — Lancer les migrations et le seeder

```bash
# Migrations seules
php artisan migrate

# Migrations + données de démonstration (300 étudiants, 42 modules, etc.)
php artisan migrate --seed
```

> **Attention :** `migrate:fresh --seed` supprime toutes les données existantes

### Étape 6 — Installer les dépendances JavaScript et compiler

```bash
npm install
npm run build
```

> Pour le mode développement avec hot-reload : `npm run dev`

### Étape 7 — Créer le lien symbolique pour le stockage

```bash
php artisan storage:link
```

### Étape 8 — Démarrer le serveur

```bash
php artisan serve
```

L'application est accessible sur : **http://127.0.0.1:8000**

---

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| **Administrateur** | admin@univ.ma | password |
| **Professeur** | prof@univ.ma | password |
| **Étudiant** | etudiant@univ.ma | password |

---

## Structure du projet

```
gestion-univ/
├── app/
│   ├── Enums/                  → UserRole (Admin, Professeur, Etudiant)
│   ├── Helpers/                → Fonctions globales (calculate_final_grade, status_badge)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          → 13 controllers administration
│   │   │   ├── Professeur/     → 9 controllers (+ AssistantController IA)
│   │   │   ├── Etudiant/       → 9 controllers (+ ChatbotController IA)
│   │   │   ├── Api/V1/         → 6 controllers REST (NoteController, etc.)
│   │   │   └── Auth/           → Authentification Breeze
│   │   ├── Middleware/
│   │   │   ├── EnsureRole.php  → Contrôle d'accès par rôle
│   │   │   └── SetLocale.php   → Multilingue FR/EN/AR
│   │   └── Requests/           → Form Requests (validation)
│   ├── Models/                 → 16 modèles Eloquent
│   ├── Policies/               → NotePolicy, DemandePolicy, ReservationPolicy
│   ├── Providers/              → AppServiceProvider (rate limiter API)
│   ├── Services/               → GradeService, ReservationService
│   └── Support/                → EmploiDuTempsCalendar
├── database/
│   ├── migrations/             → 11 fichiers de migration
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── DemoDataSeeder.php  → 300 étudiants, 42 modules, données réalistes
├── resources/
│   ├── css/app.css             → Tailwind v4 + système couleurs sémantiques
│   ├── js/app.js               → Alpine.js, FullCalendar, Chart.js
│   ├── lang/                   → Traductions FR/EN/AR
│   └── views/                  → ~80 fichiers Blade
│       ├── layouts/            → premium, etudiant, professeur, guest
│       ├── admin/              → Vues administration
│       ├── professeur/         → Vues professeur
│       ├── etudiant/           → Vues étudiant
│       └── partials/           → Composants réutilisables
├── routes/
│   ├── web.php                 → ~60 routes web
│   └── api.php                 → API REST v1 + auth Sanctum
├── tests/
│   ├── api_test.py             → Script Python 27 tests API
│   └── UPF_API_Collection.postman_collection.json
└── .env.example
```

---

## API REST

### Authentification

```bash
# Obtenir un token
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"etudiant@univ.ma","password":"password","device_name":"curl"}'
```

### Endpoints principaux

```bash
# Notes
GET  /api/v1/notes
GET  /api/v1/notes/{id}

# Absences
GET  /api/v1/absences
POST /api/v1/absences

# Emploi du temps
GET  /api/v1/emploi-du-temps

# Modules
GET  /api/v1/modules
GET  /api/v1/modules/{id}

# Demandes
GET  /api/v1/demandes
POST /api/v1/demandes
GET  /api/v1/demandes/{id}
```

Tous les endpoints nécessitent le header :
```
Authorization: Bearer {token}
Accept: application/json
```

### Documentation
- OpenAPI : http://127.0.0.1:8000/api/docs/openapi.json
- Postman : http://127.0.0.1:8000/api/docs/postman_collection.json

### Tests automatiques

```bash
cd tests
python api_test.py
```

---

## Lancer les tests API Python

```bash
# Installer la dépendance
pip install requests

# Lancer les 27 tests
cd tests
python api_test.py
```

---

## Commandes utiles

```bash
# Vider les caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Recompiler les assets
npm run build

# Réinitialiser la BDD + données de test
php artisan migrate:fresh --seed

# Voir toutes les routes
php artisan route:list

# Créer un lien de stockage
php artisan storage:link
```

---

## Technologies utilisées

| Catégorie | Technologie | Version |
|---|---|---|
| Backend | Laravel | 12.x |
| Langage | PHP | 8.2+ |
| BDD | MySQL | 8.0+ |
| Auth API | Laravel Sanctum | 4.x |
| Frontend CSS | Tailwind CSS | 4.0 |
| Frontend JS | Alpine.js | 3.x |
| Bundler | Vite | 7.x |
| Calendrier | FullCalendar | 6.x |
| Graphiques | Chart.js | 4.x |
| PDF | barryvdh/laravel-dompdf | 3.x |
| Excel | maatwebsite/excel | 3.x |
| Alertes | SweetAlert2 | 11.x |

---

## Fonctionnalités principales

- ✅ 3 espaces distincts (Étudiant / Professeur / Admin)
- ✅ Authentification Sanctum + middleware rôles
- ✅ Gestion complète notes (CC1/CC2/Examen + formule automatique)
- ✅ Emploi du temps FullCalendar récurrent (toute l'année scolaire)
- ✅ Classroom avec pièces jointes téléchargeables
- ✅ Absences + justificatifs
- ✅ Demandes administratives avec workflow validation/rejet
- ✅ Réservation salles avec détection conflits
- ✅ API REST complète (6 ressources, auth Sanctum)
- ✅ Chatbot IA étudiant (navigation contextuelle + planning révision)
- ✅ Assistant IA professeur (correction TP/TD + génération sujets)
- ✅ Multilingue FR/EN/AR avec support RTL
- ✅ Mode sombre/clair
- ✅ Site public vitrine avec vraies photos UPF
- ✅ Audit logs complets
- ✅ 300 étudiants + données réalistes en seed

---

## Auteur

**Nom :** [Votre nom]  
**Filière :** Génie Informatique — 3ème année  
**Encadrant :** [Nom de l'encadrant]  
**Année universitaire :** 2025-2026  
**Université :** Université Privée de Fès (UPF)
