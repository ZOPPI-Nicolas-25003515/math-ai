# Conventions PHP

Ce document définit les conventions à suivre pour le nouveau code PHP de
MathAI. Le projet requiert PHP 8.3 ou supérieur, utilise Composer et un
autoload PSR-4, et suit une architecture MVC complétée par des dépôts et des
services.

Le code existant n'est pas entièrement homogène. Ces règles servent de
référence pour les nouveaux développements et les modifications ciblées ; elles
ne justifient pas un renommage global sans besoin fonctionnel.

## Architecture du dépôt

| Responsabilité | Emplacement | Règles |
| --- | --- | --- |
| Point d'entrée et ressources Web | `public/` | `index.php` initialise l'application et envoie la réponse ; `res/` contient les ressources statiques. |
| Contrôleurs HTTP | `app/Controller/` | Reçoivent les requêtes transmises par le routeur, coordonnent le cas d'usage et produisent une `Response`. |
| Infrastructure | `app/Core/` | Fournit notamment `Request`, `Response`, `Router`, `View`, `Env` et `Database`. |
| Modèles et accès aux données | `app/Model/` | Contient les objets métier, la validation existante, `UserRepository` et les fonctions liées aux courriels. |
| Intégrations applicatives | `app/Service/` | Regroupe les services tels que `OpenRouterService` ; ils ne rendent pas les vues. |
| Composants HTML | `app/Tags/` | Fournit les composants réutilisables utilisés pour construire les pages. |
| Bibliothèques | `app/Libs/` | Contient les bibliothèques utilisées par l'application, comme `Parsedown`. |
| Modèles de pages | `views/` | Contient les fichiers PHP rendus par `View`. Ce dossier est à la racine du dépôt, et non dans `app/`. |
| Tests | `tests/` | Contient les tests PHPUnit. |

Le point d'entrée `public/index.php` charge l'autoload, initialise
l'environnement et la session, assemble les dépendances, crée le routeur et
envoie la réponse. Le flux général est :

```text
Navigateur -> public/index.php -> Request -> Router -> Controller
                                                   -> Model/Repository ou Service
Controller -> View -> Response -> Navigateur
```

Les contrôleurs et leurs dépendances sont assemblés au point d'entrée. Garder
les responsabilités séparées : pas de requête SQL dans un contrôleur ou une
vue, pas de rendu HTML dans un dépôt ou un service, et pas de dépendance aux
vues depuis les modèles.

## Nommage et emplacement

- Respecter le mapping PSR-4 déclaré dans `composer.json` : les classes de
  l'application sont dans le namespace `App\` et leurs fichiers se trouvent
  sous `app/`.
- Faire correspondre la casse du namespace et celle des dossiers, par exemple
  `App\Controller`, `App\Core`, `App\Model`, `App\Service` et `App\Tags`.
- Nommer les classes et leurs fichiers en `PascalCase`, avec une classe
  principale par fichier.
- Nommer les méthodes et propriétés en `camelCase`, et les constantes en
  `UPPER_SNAKE_CASE`.
- Placer les vues dans `views/` et respecter la casse du nom transmis à
  `View::render()` : `render('Login')` correspond à `views/Login.php`.
- Terminer le nom des fichiers de test par `Test.php`, par exemple
  `ControllerRoutingTest.php`.
- Garder les scripts d'entrée et fichiers de configuration sans classe dans
  des fichiers descriptifs, par exemple `public/index.php` et
  `app/Core/config/routes.php`.

Utiliser un suffixe qui identifie la responsabilité d'une classe :

| Suffixe | Responsabilité | Exemple |
| --- | --- | --- |
| `Controller` | Traiter une action HTTP | `LoginController` |
| `Repository` | Lire et écrire des données persistées | `UserRepository` |
| `Service` | Encapsuler un traitement ou une intégration | `OpenRouterService` |
| `Exception` | Représenter une erreur applicative précise | `ControllerException` |
| `Test` | Identifier une classe de test | `ControllerRoutingTest` |

Les objets métier gardent un nom de domaine, comme `User`. Pour tout nouveau
code, préférer `Validator` pour une classe de validation et `Mailer` pour un
composant d'envoi de courriels. `UserInscriptionValidate` et `UserMail` sont
des noms présents dans le code existant ; ne pas les reproduire pour de
nouveaux composants.

## Documentation PHPDoc

La documentation PHPDoc publiée dans [`../phpdoc/index.html`](../phpdoc/index.html)
est générée à partir du code. Les commentaires PHPDoc dans les fichiers source
font donc autorité : ne pas modifier manuellement les pages HTML générées.

- Rédiger les descriptions en français, de façon concise, en expliquant la
  responsabilité ou le comportement utile à connaître.
- Documenter les classes et les méthodes publiques ou protégées qui constituent
  l'API interne du projet. Ajouter une description aux propriétés ou méthodes
  privées seulement si leur rôle n'est pas évident.
- Faire correspondre les annotations au code et à ses types natifs. Ne pas
  répéter `@param` ou `@return` uniquement pour recopier une signature déjà
  explicite ; les utiliser pour préciser le sens, les formes de tableaux ou les
  effets de bord.
- Décrire les tableaux avec des types précis, par exemple
  `array<string, string>` pour une correspondance de chaînes ou un type de
  forme tel que `array{subject: string, message: string, to: string}` pour un
  tableau associatif structuré.
- Documenter `@throws` seulement lorsque l'exception fait partie du
  comportement pertinent de la méthode. Maintenir à jour les références
  `@see` et les mentions `@deprecated` lorsqu'elles sont nécessaires.
- Éviter les annotations vagues telles que `array`, `mixed` ou `string[]`
  lorsqu'une forme plus précise peut être établie à partir du code.

Exemple de description d'un résultat structuré :

```php
/**
 * Construit le contenu du courriel de réinitialisation.
 *
 * @return array{subject: string, message: string, to: string}
 */
```

Pour les nouveaux types, préférer les déclarations PHP natives : typer les
paramètres, propriétés et retours, et utiliser les types PHPDoc pour compléter
les types complexes que PHP ne peut pas exprimer, notamment les génériques de
tableaux. Utiliser `mixed` uniquement lorsqu'aucun type plus précis n'est
justifié.

## Règles de code

- Suivre un style cohérent avec PSR-12 : indentation de quatre espaces,
  accolades lisibles, une instruction par ligne et aucun espace final.
- Commencer chaque fichier PHP par `<?php` et omettre la balise de fermeture
  `?>`.
- Pour une classe, déclarer le namespace avant les imports et utiliser
  l'autoload Composer plutôt que des inclusions manuelles de classes.
- Pour tout nouveau fichier de code, déclarer `strict_types=1` et typer les
  paramètres, propriétés et valeurs de retour. Utiliser `readonly` lorsque
  l'état ne doit pas changer après la construction.
- Garder les méthodes centrées sur une responsabilité. Factoriser une règle
  métier ou une intégration réutilisable plutôt que de la dupliquer dans
  plusieurs contrôleurs.
- Utiliser des requêtes PDO préparées ; ne jamais concaténer une entrée
  utilisateur dans du SQL.
- Ne pas intégrer de secrets ou de valeurs d'environnement au code. Utiliser
  la configuration du projet et ne pas committer `.env`.
- Échapper les données au moment de leur sortie HTML. Réserver le rendu HTML
  brut aux contenus explicitement maîtrisés.
- Signaler les erreurs de manière explicite et adaptée au contexte ; ne pas
  masquer une erreur derrière une valeur de repli qui ressemble à un succès.

## Tests et vérifications

Ajouter ou mettre à jour des tests PHPUnit pour le comportement modifié.
`composer.json` déclare les commandes `composer test`, `composer phpstan` et
`composer check`.

La configuration PHPStan actuelle référence `core/`, chemin qui n'existe pas
dans le dépôt ; `composer phpstan` et `composer check` nécessitent donc que ce
chemin soit corrigé dans `phpstan.neon`. PHPUnit nécessite les extensions PHP
requises par sa version, notamment DOM, mbstring et XMLWriter.

Pour les dépendances, utiliser Composer et maintenir `composer.lock` à jour
lorsque `composer.json` change. Ne pas versionner `vendor/`.
