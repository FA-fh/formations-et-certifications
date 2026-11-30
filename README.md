<p align="center">
  <a href="https://laravel.com" target="_blank" rel="noopener noreferrer">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status du framework Laravel"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Téléchargements Laravel"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Version Laravel"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="Licence Laravel"></a>
</p>

# Formations et Certifications

Application web de gestion de formations en ligne et de certifications, réalisée dans le cadre d’un projet de fin d’études (PFE).

## Présentation du projet

La plateforme met en relation les visiteurs, les participants, les formateurs et l’administration. Elle permet de consulter des formations, de suivre des cours, de passer des quiz et d’obtenir des certificats.

### Fonctionnalités principales

- Consultation des pages publiques et du catalogue de formations.
- Inscription, connexion et espace participant.
- Consultation des formations, cours et chapitres.
- Passage de quiz et consultation des résultats.
- Génération et téléchargement de certificats PDF.
- Espace formateur pour créer et gérer des formations, cours et quiz.
- Espace d’administration pour gérer les participants, formateurs, visiteurs et formations.

## Technologies

- PHP 8.2 ou supérieur
- Laravel 11
- Blade pour les vues
- SQLite par défaut dans `.env.example` ; MySQL/MariaDB peut aussi être configuré
- Composer
- Node.js, npm et Vite pour les ressources front-end
- DomPDF pour la génération des certificats PDF

## Prérequis

Installez PHP 8.2+, Composer et Node.js avec npm. Vérifiez leur disponibilité dans un terminal :

```bash
php -v
composer --version
node -v
npm -v
```

## Installation locale

Depuis le dossier du projet, celui qui contient `artisan` et `composer.json` :

```bash
composer install
```

Sous **Git Bash** :

```bash
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan storage:link
php artisan serve
```

Sous **PowerShell**, remplacez les commandes de copie et création du fichier par :

```powershell
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite -Force
```

Ouvrez ensuite l’adresse affichée par Artisan, généralement `http://127.0.0.1:8000`.

### Utiliser MySQL ou MariaDB

Créez une base de données vide, puis configurez les paramètres `DB_*` dans votre fichier `.env` local. Exemple :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=formations_certifications
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe_local
```

Lancez ensuite les migrations :

```bash
php artisan migrate
```

Ne publiez jamais le fichier `.env` ni des identifiants de base de données. Le fichier `.env.example` sert de modèle sans secrets.

## Structure du projet

- `app/Http/Controllers/` : contrôleurs de l’application.
- `app/Models/` : modèles de données.
- `database/migrations/` : structure de la base de données.
- `database/seeders/` : données de démarrage éventuelles.
- `resources/views/` : pages Blade.
- `routes/web.php` : routes web.
- `public/` : point d’entrée et ressources publiques.

## Développement front-end

Pour lancer Vite en mode développement dans un autre terminal :

```bash
npm run dev
```

Pour générer les ressources front-end :

```bash
npm run build
```

## Données et fichiers à ne pas publier

Avant le premier commit, vérifiez que le dépôt exclut les fichiers locaux ou sensibles : `.env`, base SQLite locale, journaux, répertoire `vendor/`, `node_modules/`, fichiers téléversés dans `storage/` et `public/storage/`, ainsi que toute sauvegarde SQL contenant des données personnelles ou réelles.

Le projet utilise des migrations Laravel pour créer le schéma d’une base vierge. Les ressources statiques nécessaires à l’application peuvent être conservées dans `public/assets/` après vérification de leur origine et de leur taille.

## Équipe

- Hafsa FARAH
- Siham JARDI

## À propos de Laravel

Laravel est un framework d’application web doté d’une syntaxe expressive. Il fournit des outils pour construire des applications web, notamment le routage, l’injection de dépendances, l’accès aux bases de données via Eloquent, les migrations, les files d’attente et la diffusion d’événements.

Les badges en haut de ce README affichent des informations concernant **le framework Laravel**, et non les tests ou les statistiques de ce projet.

### Pour apprendre Laravel

- [Documentation officielle Laravel](https://laravel.com/docs)
- [Laravel Bootcamp](https://bootcamp.laravel.com)
- [Laracasts](https://laracasts.com)

### Sponsors de Laravel

Merci aux organisations qui soutiennent le développement de Laravel. Pour en savoir plus, consultez le [programme Laravel Partners](https://partners.laravel.com).

- [Vehikl](https://vehikl.com/)
- [Tighten](https://tighten.co)
- [WebReinvent](https://webreinvent.com)
- [Kirschbaum Development Group](https://kirschbaumdevelopment.com)
- [64 Robots](https://64robots.com)
- [Curotec](https://www.curotec.com/services/technologies/laravel/)
- [Cyber-Duck](https://cyber-duck.co.uk)
- [DevSquad](https://devsquad.com/hire-laravel-developers)
- [Jump24](https://jump24.co.uk)
- [Redberry](https://redberry.international/laravel/)
- [Active Logic](https://activelogic.com)
- [byte5](https://byte5.de)
- [OP.GG](https://op.gg)

## Contribution

Les contributions au framework Laravel suivent le [guide officiel de contribution](https://laravel.com/docs/contributions). Pour contribuer à ce projet, contactez l’équipe du PFE et proposez vos modifications dans une branche ou une pull request.

## Code de conduite

Le [code de conduite Laravel](https://laravel.com/docs/contributions#code-of-conduct) décrit les règles de collaboration de la communauté Laravel.

## Sécurité

Pour signaler une vulnérabilité dans Laravel, consultez les [consignes de sécurité du framework](https://github.com/laravel/framework/security). Pour une vulnérabilité propre à cette application, contactez l’équipe du projet sans publier de détails exploitables dans une issue publique.

## Licence

Le framework Laravel est distribué sous licence [MIT](https://opensource.org/licenses/MIT). La licence de cette application reste à définir par l’équipe du projet avant toute redistribution publique.
