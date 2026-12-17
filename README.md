# Chat'elier Web — Site vitrine de l'agence

Site vitrine de **Chat'elier Web**, agence web indépendante basée à La Rochelle, développé en PHP natif par l'équipe elle-même.

## Présentation

Ce dépôt contient le site public de l'agence Chat'elier Web. Il présente l'équipe, les engagements et les réalisations de l'agence, et propose à ses visiteurs deux parcours principaux : un formulaire de contact classique et un simulateur de devis interactif qui calcule une estimation tarifaire en fonction du type de projet et des options choisies.

Le site est entièrement écrit en **PHP natif** (sans framework), avec une base de données MySQL pour la persistance des demandes, et un front-end en HTML / SCSS / JavaScript vanilla.

## Fonctionnalités

- **Pages vitrine** : accueil, présentation de l'équipe, nos engagements, nos services et nos réalisations (dont une fiche détaillée consacrée au site lui-même).
- **Simulateur de devis** (`devis.php`) : formulaire multi-étapes qui calcule en temps réel, côté client, une estimation de prix à partir du type de projet (vitrine, e-commerce, application web), du nombre de pages et des options sélectionnées (catalogue chargé depuis la base de données). La soumission est revalidée et recalculée côté serveur avant tout enregistrement.
- **Formulaire de contact** (`contact.php`) : saisie d'une demande (particulier ou entreprise), avec validation serveur complète.
- **Gestion particulier / entreprise** : les deux formulaires s'adaptent dynamiquement (nom/prénom ou raison sociale) selon le type de contact choisi.
- **Envoi d'e-mails transactionnels** : un accusé de réception est envoyé au client via SMTP (PHPMailer) ; la demande n'est enregistrée en base que si cet envoi réussit. Une notification interne est ensuite envoyée en meilleur effort à l'agence.
- **Persistance en base de données** : les contacts, devis, options et types de projet sont stockés via une couche d'accès aux données dédiée (`DbManager`), avec entités et énumérations typées.
- **Mode nuit** : bascule de thème clair/sombre, mémorisée dans le navigateur du visiteur.
- **Pages légales** : mentions légales, CGU, politique de confidentialité, gestion des cookies.
- **Référencement** : balises meta, Open Graph, données structurées JSON-LD (schema.org) sur la page d'accueil, `sitemap.xml` et `robots.txt`.

## Technologies utilisées

### Front-end
- HTML5 et PHP natif pour le gabarit des pages (templates `header.php` / `footer.php` partagés).
- **SCSS** (architecture en partials : `abstracts`, `base`, `pages`, `themes`), compilé en CSS via `sass`.
- **JavaScript** natif (ES modules), notamment un module dédié au simulateur de devis (`public/assets/js/devis/`) découpé en sous-modules (configuration, DOM, rendu, calcul, événements, accès aux données).

### Back-end
- **PHP 8.1+**, organisé en namespaces PSR-4 sous `App\` (`src/`).
- Architecture en couches : `Forms` (validation et traitement des formulaires), `Manager` (logique métier), `BDD` (accès aux données et entités), `Mail` (templates et envoi SMTP), `DTO` et `enums`.
- **PHPMailer** pour l'envoi d'e-mails via SMTP.
- **vlucas/phpdotenv** pour le chargement des variables d'environnement.

### Base de données
- **MySQL**, via **PDO** (extension `pdo_mysql`).
- Tables principales : `personne`, `contact_form`, `devis_form`, `option`, `devis_option`, `type_projet`.

### Outils et environnement
- **Composer** pour la gestion des dépendances PHP et l'autoload PSR-4.
- **npm** pour la compilation SCSS.
- **PHPUnit 10** pour les tests (unitaires et d'intégration).
- **GitLab CI/CD** (`.gitlab-ci.yml`) : pipeline en quatre étapes (installation des dépendances, tests PHPUnit, build des assets SCSS et du vendor de production, déploiement par rsync/SSH sur push vers `main`).

## Architecture du projet

```
├── public/                  # Racine web (document root)
│   ├── index.php            # Page d'accueil
│   ├── contact.php / traitementContact.php
│   ├── devis.php / traitementDevis.php   # Simulateur de devis
│   ├── nosServices.php, nosRealisations.php, nosEngagements.php
│   ├── ficheRealisationAgence.php
│   ├── mentionsLegales.php, nosCGU.php, cookies.php, politiqueDeConfidentialite.php
│   └── assets/               # CSS compilé, JS, images
├── src/                     # Code PHP (namespace App\)
│   ├── BDD/                  # Connexion PDO, DbManager, entités, exceptions
│   ├── Forms/                 # Extraction et validation des formulaires
│   ├── Manager/               # Logique métier (options, types de projet)
│   ├── Mail/                  # Rendu des templates et envoi SMTP
│   ├── DTO/                   # Objets de transfert de données
│   ├── Bootstrap/              # Construction des services du module devis
│   └── enums/                 # Statuts et types métier
├── templates/                # Vues PHP partagées (header, footer)
├── resources/mail/            # Templates JSON des e-mails transactionnels
├── scss/                     # Sources SCSS (non versionnées en CSS)
├── tests/                    # Tests PHPUnit (Unit / Integration)
├── config.php                # Constantes globales et chargement de l'environnement
├── composer.json / package.json
└── .gitlab-ci.yml            # Pipeline CI/CD
```

## Installation

### 1. Cloner le dépôt

```bash
git clone <url-du-depot>
cd site-agence
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JS et compiler le SCSS

```bash
npm install
npm run build:css
```

### 4. Configurer l'environnement

Créer un fichier `.env` à la racine du projet avec les variables suivantes :

```
DB_HOST=
DB_NAME=
DB_USER=
DB_PASSWORD=

MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=

MAIL_ADDRESS=
```

- Les variables `DB_*` configurent la connexion PDO/MySQL (`src/BDD/DbConnection.php`).
- Les variables `MAIL_*` configurent l'envoi SMTP via PHPMailer (`src/Mail/SmtpMailerFactory.php`), et `MAIL_ADDRESS` est l'adresse d'expédition/réception utilisée par les formulaires.

### 5. Préparer la base de données

Créer une base MySQL correspondant aux tables utilisées par `DbManager` (`personne`, `contact_form`, `devis_form`, `option`, `devis_option`, `type_projet`). Le schéma SQL n'est pas fourni dans ce dépôt.

## Lancement du projet

En local, avec le serveur intégré de PHP, en pointant sur le dossier `public/` :

```bash
php -S 127.0.0.1:8000 -t public
```

Le site est alors accessible sur `http://127.0.0.1:8000/`.

Pendant le développement, pour recompiler le SCSS automatiquement :

```bash
npm run watch:css
```

> En production, le document root doit être pointé sur `public/`. Si l'hébergeur ne le permet pas, un `.htaccess` à la racine se charge de rediriger les requêtes vers `public/` et de retirer l'extension `.php` des URLs.

## Tests

```bash
composer test
# ou directement :
vendor/bin/phpunit
```

Les tests sont répartis entre `tests/Unit` (entités, énumérations, validation des formulaires) et `tests/Integration` (accès base de données, requiert une configuration dédiée dans `tests/Integration/configIntegration.php`).

## Utilisation

- La page d'accueil (`/`) présente l'agence et redirige vers les autres sections.
- `/devis` permet de simuler un devis : choisir un type de projet, ajuster les options et le nombre de pages met à jour le prix estimé en direct, puis soumettre le formulaire enregistre la demande et envoie un e-mail de confirmation.
- `/contact` permet d'envoyer une demande de contact libre (objet + message), avec les mêmes informations de coordonnées que le devis.
- Le bouton de bascule jour/nuit change l'apparence du site et mémorise le choix du visiteur.

## Licence

Projet sous licence **propriétaire** (voir `composer.json`), tous droits réservés à Chat'elier Web.