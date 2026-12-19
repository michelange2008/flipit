# Flipit

Révision français–italien, conçue pour smartphone. Laravel 13, PHP 8.3 minimum,
MariaDB, vues Blade et JavaScript natif. Aucun build Node nécessaire.

## Démarrage

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Configurer les variables `DB_*` et `MAIL_*` dans `.env`, puis :

```sh
php artisan migrate
php artisan flipit:user votre@email.fr --name=Michel
php artisan serve --host=127.0.0.1 --port=8000
```

Les cartes sont communes. Seuls les comptes préalablement autorisés peuvent jouer
ou modifier les cartes. L’accueil est consultable sans connexion.

## Base de données

Utiliser `DB_CONNECTION=mariadb`, l’hôte, le port, la base, l’utilisateur et le mot
de passe MariaDB. `DB_PREFIX=flip_` s’applique à toutes les tables, y compris les
migrations, les sessions et le cache. Une base existante peut accueillir ces tables.
Utiliser `php artisan migrate`, jamais `migrate:fresh` sur une base partagée.

Les tests automatisés emploient SQLite en mémoire et ne modifient pas MariaDB.
Les fichiers SQLite présents dans `database/` sont des essais locaux ignorés par Git.

## Connexion par email

Le code à six chiffres est valable dix minutes, limité à cinq tentatives et détruit
après utilisation. Une nouvelle demande est limitée à une par minute et par adresse.
Le cookie de connexion est mémorisé pendant 183 jours (environ six mois).

Pour Mailtrap Sandbox :

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=identifiant_de_la_sandbox
MAIL_PASSWORD=mot_de_passe_de_la_sandbox
MAIL_FROM_ADDRESS=bonjour@flipit.test
MAIL_FROM_NAME=Flipit
FLIPIT_LOCAL_CODE=false
```

Les emails sont capturés dans Mailtrap Sandbox. Pour livrer réellement les messages,
utiliser un service SMTP d’envoi et une adresse expéditrice autorisée.
Après un changement de configuration : `php artisan config:clear`.

Pour les seuls essais locaux, `MAIL_MAILER=log` et `FLIPIT_LOCAL_CODE=true`
affichent le code dans la page de connexion. Cette option est désactivée hors
`APP_ENV=local`. Les journaux locaux peuvent alors contenir les emails de test.

## Révision

Chaque tour présente toutes les cartes une fois : inconnues ou ratées en priorité,
puis difficulté décroissante, puis dernière révision la plus ancienne. Le suivi
est propre à chaque utilisateur. Un nouveau tour est recalculé après la dernière
carte. Une bonne réponse retire la priorité de révision.

Toucher le recto affiche l’italien. Toucher le verso compte une bonne réponse.
« Je me suis trompé » et « Je ne sais pas » comptent une réponse incorrecte.
Pour une expression inconnue, la traduction est montrée avant de continuer.
Échap ou Esc termine la session ; le score apparaît à partir de dix réponses.
Une carte seulement retournée n’est pas comptée. Le serveur protège contre le
double enregistrement d’une réponse. Recharger une partie conserve sa progression.

La recherche agit dès trois caractères, en français et en italien. Le tri alterne
entre ordre alphabétique français et date d’ajout, la plus récente en premier.

## Vérification

```sh
php artisan test --compact
php artisan view:cache
node --check public/app.js
```

Des cartes d’exemple sont disponibles, facultativement :

```sh
php artisan db:seed --class=DemoCardsSeeder
```

## Importer le vocabulaire sur le serveur distant

Déployer ces quatre fichiers dans `database/seeders/` : `DatabaseSeeder.php`,
`VocabularySeeder.php`, `HumanBodyCardsSeeder.php` et `HouseCardsSeeder.php`.
Depuis la racine Laravel du serveur, avec la base et les migrations déjà configurées :

```sh
composer install --no-dev --optimize-autoloader --no-scripts
rm -f bootstrap/cache/packages.php bootstrap/cache/services.php bootstrap/cache/config.php
composer dump-autoload --no-dev
php artisan db:seed --force
```

Le seeder par défaut importe les 50 cartes du corps (avec les six pluriels irréguliers)
et les 100 cartes de la maison. Les articles et les difficultés sont inclus.
Il est aussi possible de cibler uniquement ce vocabulaire :

```sh
php artisan db:seed --class=VocabularySeeder --force
```

Une carte existante portant le même texte français est conservée, sans doublon ni
écrasement de sa traduction, difficulté ou progression. Les deux ensembles sont
importés dans une transaction. Aucun compte utilisateur ni résultat de jeu n’est importé.

## Mise en ligne

Pointer la racine du serveur vers `public/`. Configurer MariaDB et SMTP dans `.env`,
conserver une clé `APP_KEY` stable, définir `APP_ENV=production`, `APP_DEBUG=false`,
`APP_URL=https://votre-domaine` et `SESSION_SECURE_COOKIE=true`.
Désactiver `FLIPIT_LOCAL_CODE`. Le dossier `storage/` et `bootstrap/cache/` doivent
être accessibles en écriture au processus PHP. Utiliser HTTPS.

```sh
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

Roboto Light (titres) et Medium (interface) sont servis localement dans `public/fonts`.
La palette vient du cahier des charges. Aucun service externe de police n’est appelé.
