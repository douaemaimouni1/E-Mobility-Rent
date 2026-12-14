<div align="center">

# ⚡ E-Mobility Rent

**La plateforme marocaine de location de matériel de mobilité électrique entre particuliers**

Trottinettes · Vélos · Scooters · Équipements

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVC-2ea44f)
![Licence](https://img.shields.io/badge/Licence-Académique-lightgrey)

[Démo en ligne](#) · [Installation](#-installation) · [Fonctionnalités](#-fonctionnalités) · [Équipe](#-équipe)

</div>

---

## 📑 Sommaire

1. [Présentation](#-présentation)
2. [Fonctionnalités](#-fonctionnalités)
3. [Stack technique](#-stack-technique)
4. [Installation](#-installation)
5. [Double authentification et emails](#-double-authentification-2fa-et-emails)
6. [Comptes de test](#-comptes-de-test)
7. [Tâches planifiées](#-tâches-planifiées)
8. [Architecture du projet](#-architecture-du-projet)
9. [Workflow Git](#-workflow-git)
10. [Équipe](#-équipe)
11. [Licence](#-licence)

---

## 📖 Présentation

**E-Mobility Rent** est une application web qui met en relation :

- des **partenaires**, qui proposent leur matériel à la location ;
- des **clients**, qui recherchent, réservent et évaluent ce matériel ;
- un **administrateur**, qui supervise et modère la plateforme.

> 🎓 Projet du module **Programmation Web Avancée** — année universitaire 2026/2027.

**Démo :** [lien d'hébergement]

### Rôles

| Rôle | Description |
|:---|:---|
| 👀 **Visiteur** | Consulte les annonces sans compte |
| 🧑 **Client** | Recherche, réserve, note et commente |
| 🤝 **Partenaire** | Publie et gère ses annonces et les demandes de réservation |
| 🛡️ **Administrateur** | Gère les comptes et les catégories |

---

## ✨ Fonctionnalités

### 🔐 Tous les utilisateurs
- Inscription et connexion avec **double authentification (2FA) par email** : code à 6 chiffres valable 60 secondes, 5 envois maximum
- Profil consultable et modifiable, changement de mot de passe

### 🔎 Visiteurs et clients
- Page d'accueil : annonces premium, catégories et dernières annonces
- Recherche et filtres (ville, catégorie, prix, dates, notes), résultats en liste et sur carte
- Fiche objet : galerie, caractéristiques, calendrier de disponibilité, avis, objets similaires
- Réservation avec calcul du prix, retrait ou livraison (connexion obligatoire)
- Évaluation croisée de l'objet et du propriétaire

### 🛴 Partenaires
- Création, modification et archivage d'annonces avec photos
- Gestion des disponibilités et des demandes de réservation (accepter, refuser)
- Annonces **premium** (7 jours, 15 jours, 1 mois) affichées en première page
- Consultation de la fiche client

### 🛡️ Administrateur
- Tableau de bord (utilisateurs, annonces, réservations, comptes bloqués)
- Gestion des utilisateurs : recherche, blocage immédiat, suppression
- Gestion des catégories

### ⚙️ Automatisations
- Notifications internes et emails après confirmation de réservation
- Relances automatiques pour les évaluations
- Publication différée des commentaires
- Expiration des annonces premium et des réservations non traitées

---

## 🧰 Stack technique

| Domaine | Outils |
|:---|:---|
| **Backend** | PHP 8.2, Laravel 12, Eloquent ORM |
| **Base de données** | MySQL |
| **Frontend** | Blade, HTML5, CSS3, Bootstrap 5, JavaScript |
| **Emails** | SMTP (Gmail) |
| **Gestion de projet** | Git et GitHub, Trello, Slack |
| **Maquettes** | Balsamiq |

Le projet suit une architecture **MVC**.

---

## 🚀 Installation

### Prérequis

- PHP **8.2+** avec les extensions `curl`, `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_mysql`, `zip`
- [Composer](https://getcomposer.org/)
- MySQL (XAMPP, WAMP ou autre)
- Node.js (LTS), uniquement si vous modifiez les assets
- Git

### Étapes

**1. Cloner le dépôt et installer les dépendances**

```bash
git clone https://github.com/douaemaimouni1/E-Mobility-Rent.git
cd E-Mobility-Rent
composer install
```

**2. Configurer l'environnement**

```bash
cp .env.example .env        # Windows : copy .env.example .env
php artisan key:generate
```

**3. Créer la base de données**

Créez une base MySQL vide nommée `emobility_rent`, puis vérifiez les paramètres dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=emobility_rent
DB_USERNAME=root
DB_PASSWORD=
```

**4. Créer les tables, charger les données et lancer le serveur**

```bash
php artisan migrate
php artisan db:seed --class=DonneesTestSeeder
php artisan db:seed --class=DemoAnnoncesSeeder   # annonces de démonstration avec photos
php artisan serve
```

L'application est accessible sur **http://127.0.0.1:8000**

---

## 📧 Double authentification (2FA) et emails

> La 2FA est **obligatoire** à chaque connexion et à l'inscription.

<details>
<summary><b>🧪 En développement (sans compte mail)</b></summary>

<br>

Dans `.env` :

```env
MAIL_MAILER=log
```

Puis :

```bash
php artisan config:clear
```

Le code se lit dans `storage/logs/laravel.log` (dernier message, valeur située dans la balise en grand format). Il est valable **60 secondes**.

</details>

<details>
<summary><b>📨 Avec de vrais emails (SMTP Gmail)</b></summary>

<br>

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre.adresse@gmail.com
MAIL_PASSWORD=mot_de_passe_application
MAIL_FROM_ADDRESS="votre.adresse@gmail.com"
MAIL_FROM_NAME="E-Mobility Rent"
```

Le mot de passe est un **mot de passe d'application Google** (validation en deux étapes requise).

> ⚠️ Ne publiez jamais ce mot de passe sur GitHub : le fichier `.env` est ignoré par Git.

</details>

💡 **Astuce :** pour remettre à zéro le compteur de codes pendant les tests, lancez `php artisan cache:clear`.

---

## 👤 Comptes de test

Mot de passe commun : `password123`

| Rôle | Email |
|:---|:---|
| 🛡️ Administrateur | `admin@emobility.ma` |
| 🤝 Partenaire | `partenaire1@emobility.ma` · `partenaire2@emobility.ma` |
| 🧑 Client | `client1@emobility.ma` · `client2@emobility.ma` |

> Ces adresses sont fictives : utilisez `MAIL_MAILER=log` pour lire le code 2FA, ou remplacez l'email du compte par une vraie adresse dans la base.

---

## ⏱️ Tâches planifiées

Certaines fonctions (relances, expiration, publication des avis) passent par des commandes Artisan :

```bash
php artisan list            # voir les commandes disponibles
php artisan schedule:work   # exécuter le planificateur en local
```

**En production**, ajoutez la tâche cron suivante :

```cron
* * * * * php /chemin/vers/artisan schedule:run
```

---

## 🗂️ Architecture du projet

```text
app/
├── Console/Commands/     # Commandes planifiées
├── Http/
│   ├── Controllers/      # Contrôleurs (dont Admin/)
│   └── Middleware/       # Contrôle des rôles, comptes bloqués
├── Mail/                 # Emails
├── Models/               # Modèles Eloquent
└── Services/             # Logique métier (notifications, évaluations)
database/
├── migrations/           # Création du schéma
└── seeders/              # Données de test et de démonstration
resources/views/          # Vues Blade
routes/web.php            # Routes
public/                   # CSS, JS, images
```

---

## 🌿 Workflow Git

| Branche | Rôle |
|:---|:---|
| `main` | Version stable (alpha, beta, finale) |
| `develop` | Intégration du travail de l'équipe |
| `feature/<prénom>` | Branche personnelle de chaque membre |

Toute modification passe par une **Pull Request** vers `develop`.

---

## 👥 Équipe

| Membre | Rôle |
|:---|:---|
| Douae MAIMOUNI |  Chef de projet |
| Ahlma EL FETTAHI | Responsable Front-end |
| Ismail EDDAMOUN | Responsable Back-end |
| Aymen OUGGOURNI | Responsable Tests et sécurité |

**Encadrant :** PR.Mohammed AL ACHHAB

---

## 📄 Licence

Projet académique, à usage pédagogique uniquement.

<div align="center">

<sub>Réalisé avec ❤️ dans le cadre du module Programmation Web Avancée · 2026/2027</sub>

</div>