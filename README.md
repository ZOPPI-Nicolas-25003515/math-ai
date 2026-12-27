# MathAI

MathAI est une application web destinée aux lycéens pour explorer l’usage des
intelligences artificielles génératives dans l’apprentissage des mathématiques.
Elle propose notamment un assistant conversationnel qui répond aux questions
avec des formules mathématiques.

Une version du site est accessible à l’adresse [mathai.alwaysdata.net](https://mathai.alwaysdata.net/).

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Technologies](#technologies)
- [Prérequis](#prérequis)
- [Installation et démarrage local](#installation-et-démarrage-local)
- [Configuration](#configuration)
- [Structure du dépôt](#structure-du-dépôt)
- [Fonctionnement général](#fonctionnement-général)
- [Tests et qualité](#tests-et-qualité)
- [Contribution](#contribution)
- [Licence](#licence)

## Fonctionnalités

- Assistant de mathématiques avec choix parmi les modèles OpenRouter configurés
  dans le projet.
- Réponses de l’assistant avec formatage Markdown et formules mathématiques.
- Création de compte, connexion et déconnexion.
- Réinitialisation du mot de passe par courriel, avec un lien temporaire.
- Suppression d’un compte depuis les paramètres.
- Pages d’accueil, de contact, de mentions et de plan du site.

## Technologies

- **PHP 8.3 ou supérieur**, avec Composer et autoload PSR-4.
- **MySQL via PDO** pour les comptes et les jetons de réinitialisation.
- **PHPMailer** pour l’envoi de courriels par SMTP.
- **OpenRouter** pour les requêtes à l’assistant IA.
- **PHPUnit** pour les tests et **PHPStan** pour l’analyse statique.

## Prérequis

- PHP **8.3 ou supérieur**.
- Les extensions PHP **PDO** et **PDO MySQL** ; l’extension **cURL** est
  nécessaire à l’assistant IA.
- Pour PHPUnit, les extensions **DOM**, **mbstring** et **XMLWriter** doivent
  également être disponibles.
- [Composer](https://getcomposer.org/).
- Un serveur MySQL et une base de données accessibles par l’application.
- Un accès à OpenRouter pour utiliser l’assistant IA.
- Un serveur SMTP pour l’envoi des courriels de réinitialisation.

Les services OpenRouter et SMTP sont nécessaires uniquement aux fonctionnalités
qui les utilisent.

## Installation et démarrage local

Depuis la racine du dépôt, installez les dépendances :

```bash
composer install
```

Créez le fichier de configuration local à partir du modèle :

```bash
cp .env.example .env
```

Renseignez ensuite les variables décrites dans la section
[Configuration](#configuration), puis assurez-vous que la base MySQL indiquée
existe et que l’utilisateur configuré peut s’y connecter. Au démarrage,
l’application crée la table `users` si elle n’existe pas.

Le dépôt utilise `public/.htaccess` pour diriger les URL de l’application vers
son point d’entrée. Le serveur PHP intégré ne lit pas les fichiers `.htaccess` :
la commande suivante permet de vérifier la racine du site, mais ne configure
pas à elle seule le routage des autres pages :

```bash
php -S 127.0.0.1:8000 -t public
```

Pour tester l’application avec l’ensemble de ses routes, utilisez un serveur
Apache configuré avec `public/` comme racine Web et la prise en charge de
`public/.htaccess` (notamment `mod_rewrite`). Aucune configuration Apache
spécifique n’est fournie dans le dépôt.

## Configuration

Le fichier `.env` est chargé au démarrage et ne doit contenir que des valeurs
locales ou des secrets conservés hors du dépôt. Le fichier `.env.example` est un
modèle à adapter ; vérifiez que chaque ligne utilise la forme `NOM=valeur`.

| Variable | Utilisation |
| --- | --- |
| `DB_DRIVER` | Pilote PDO ; utiliser `mysql` avec la configuration actuelle. |
| `DB_HOST` | Hôte du serveur MySQL. |
| `DB_NAME` | Nom de la base MySQL existante. |
| `DB_USERNAME` | Utilisateur MySQL. |
| `DB_PASSWORD` | Mot de passe MySQL. |
| `OPENROUTER_API_KEY` | Clé d’accès à OpenRouter, requise par l’assistant IA. |
| `SMTP_HOST` | Hôte du serveur SMTP. |
| `SMTP_USER` | Identifiant SMTP. |
| `SMTP_PASS` | Mot de passe SMTP. |
| `SMTP_PORT` | Port SMTP. |
| `SMTP_FROM` | Adresse d’expédition des courriels. |

Les variables SMTP sont utilisées pour envoyer les liens de réinitialisation du
mot de passe. Ne publiez jamais de clé API, de mot de passe ou de valeur réelle
de configuration.

## Structure du dépôt

```text
.
├── app/
│   ├── Controller/       # Contrôleurs des pages et des actions HTTP
│   ├── Core/             # Requête, réponse, routeur, vues, configuration
│   ├── Model/            # Utilisateur, dépôt et envoi de courriels
│   ├── Service/          # Intégration OpenRouter
│   └── Tags/             # Composants HTML réutilisables
├── docs/
│   ├── conventions/      # Conventions PHP et Git
│   ├── phpdoc/           # Documentation PHP générée
│   └── uml/              # Diagrammes UML
├── public/
│   ├── index.php         # Point d’entrée Web
│   └── res/              # CSS, JavaScript, images et ressources KaTeX
├── tests/                # Tests PHPUnit
├── views/                # Modèles de pages PHP
├── .env.example          # Modèle de configuration locale
├── composer.json         # Dépendances et scripts Composer
├── phpstan.neon          # Configuration PHPStan
└── phpunit.xml           # Configuration PHPUnit
```

## Fonctionnement général

`public/index.php` charge l’autoloader Composer, lit la configuration,
initialise la session et assemble les dépendances. Le routeur défini dans
`app/Core/config/routes.php` associe les méthodes et chemins HTTP aux
contrôleurs de `app/Controller/`. Ceux-ci utilisent les modèles et services
nécessaires, puis rendent une vue de `views/`.

Les données de compte sont gérées par `app/Model/UserRepository.php`, via PDO.
L’assistant transmet les questions à OpenRouter au moyen de
`app/Service/OpenRouterService.php`.

## Tests et qualité

Les scripts Composer déclarés dans `composer.json` permettent de lancer les
tests PHPUnit et l’analyse PHPStan :

```bash
composer test
composer phpstan
```

La commande qui regroupe les deux vérifications est également définie :

```bash
composer check
```

Le workflow GitHub Actions `.github/workflows/ci-cd.yml` exécute également le
lint PHP et PHPStan lors des pull requests et des pushes sur `main`. Aucun
script de build n’est défini dans `composer.json`.

À noter : la configuration actuelle de PHPStan référence `core/`, un chemin
absent du dépôt ; `composer phpstan` et `composer check` échouent donc tant que
ce chemin n’est pas corrigé dans `phpstan.neon`. PHPUnit nécessite par ailleurs
les extensions indiquées dans les prérequis.

## Contribution

Les contributions sont les bienvenues. Pour les branches, les commits et les
vérifications avant soumission, consultez les
[conventions Git](docs/conventions/git.md) et les
[conventions PHP](docs/conventions/php.md).

## Licence

Le projet est distribué sous licence MIT, avec les conditions d’attribution
supplémentaires indiquées dans le fichier [LICENSE](LICENSE).
