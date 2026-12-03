---
name: blitzphp-core
description: Référence complète du framework BlitzPHP 1.x — architecture (standard, modulaire, DDD), façade Route façon Laravel sur moteur de routage CI4, contrôleurs, middlewares PSR-15, vues NativeAdapter, configuration par tableaux/schémas, localisation via translator, services et CLI Klinge. S'active dès qu'il est question d'applications BlitzPHP, routes, contrôleurs, vues, configs ou commandes Klinge.
version: 2.0.0
---

# BlitzPHP Core — Référence du Framework

BlitzPHP (`^1.0.14-rc`, PHP `^8.2`) est un framework PHP hybride combinant les **fondations internes de CodeIgniter 4** (moteur de routage, `Autoloader`/`Locator`, `Services`, `Config\Registrar`, `Publisher`, vues `NativeAdapter`) et l'**ergonomie de Laravel** (`BlitzPHP\Facades\Route`, `DataValidation`, `Utilities\Resources\Resource`, Wolke ORM, CLI Klinge). Il n'est **ni du pur Laravel ni du pur CodeIgniter 4** — ne devinez jamais une API sans vérifier ici.

> **Skills associés** : `blitzphp-advanced` pour `modules/`/`domain/` & `Registrar`, `blitzphp-api` pour `RestController` & `DataValidation`, `blitzphp-database` / `blitzphp-wolke` pour la persistance, `blitzphp-infrastructure` pour Événements, Stockage, Mail, Cache, Session, Logs & Exceptions, `blitzphp-security` pour Chiffrement, Hashage, CSRF/CORS/CSP, `blitzphp-utilities` pour `Arr`/`Collection`/`Date`/`Text`/Helpers, `blitzphp-testing` pour les specs Kahlan.

## Documents de référence

Pour approfondir un sujet, lisez le fichier correspondant dans `references/` :

| Référence | Quand la lire |
|---|---|
| `references/routing.md` | Façade `Route::`, `app/Routes/{api,web}.php`, groupes, sous-domaines, placeholders, `resource()` |
| `references/controllers-http.md` | `BaseController`, `ApplicationController`, `ResourcePresenter`, `Request`, `Response`, redirections |
| `references/middlewares.md` | `MiddlewareInterface` PSR-15, `BaseMiddleware` (`$fillable`), `app/Config/middlewares.php` |
| `references/views-localization.md` | `NativeAdapter`, adaptateurs Blade/Twig/Smarty/Latte/Plates, décorateurs, URLs, `translator->setLocale()` |
| `references/services-klinge.md` | `service()`, `container()`, `config()`, helpers de chemins, commandes Klinge & générateurs |
| `references/container-facades-contracts.md` | PHP-DI `AbstractProvider`, `definitions()` vs `register()`, `aliases.php`, 22 Facades, 25 Contrats |
| `references/deployment-and-apps.md` | `ENVIRONMENT`, multi-app, Nginx/Apache, `php klinge optimize` & checklist de déploiement |
| `references/gotchas.md` | Pièges critiques et tableau comparatif **BlitzPHP vs Laravel vs CI4** |

---

## Structure des dossiers & choix du bon pattern

Respectez l'architecture existante du projet (`standard`, `modular` ou `ddd`). Ne créez jamais une seconde structure en parallèle et ne générez pas de dossiers vides à l'avance.

| Besoin | Outil / Classe | Emplacement (`standard`) | Emplacement (`modular` / `ddd`) |
|---|---|---|---|
| Amorçage & environnement | `Boot::web\|klinge\|test` | `public/index.php`, `klinge`, `boot/` | Racine identique |
| Définition des routes | `BlitzPHP\Facades\Route` | `app/Config/routes.php` ou `app/Routes/*.php` | `{modules\|domain}/<Nom>/Config/routes.php` |
| Contrôleur Web / MVC | `ApplicationController` ou `ResourcePresenter` | `app/Controllers/` | `<Nom>/Controllers/` |
| Contrôleur API REST | `RestController` ou `ResourceController` | `app/Controllers/Api/` | `<Nom>/Controllers/` |
| Logique métier | Service (ou Action invokable si complexe) | `app/Services/` (ou `app/Actions/`) | `<Nom>/Services/` |
| Validation d'entrée | Sous-classe `DataValidation` | `app/Validations/` | `<Nom>/Validations/` |
| Repository Query Builder | `BlitzPHP\Database\Model` via `model()` | `app/Models/` | `<Nom>/Models/` |
| ORM ActiveRecord | `BlitzPHP\Wolke\Entity` (`blitz-php/wolke`) | `app/Entities/` | `app/Entities/` ou `<Nom>/Entities/` |
| Formatage JSON API | `BlitzPHP\Utilities\Resources\Resource` | `app/Resources/` | `<Nom>/Resources/` |
| Middleware PSR-15 | `MiddlewareInterface` / `BaseMiddleware` | `app/Middlewares/` | `<Nom>/Middlewares/` |
| Commande CLI | `BlitzPHP\Cli\Console\Command` | `app/Commands/` | `<Nom>/Commands/` |
| Ensemble de valeurs fixes | `enum` typé PHP 8.2 | `app/Enums/` | `<Nom>/Enums/` |

---

## Règles essentielles (avec justification)

1. **Ajoutez toujours `declare(strict_types=1);` et des types stricts** — `BlitzPHP\CodingStandard\Blitz` et PHPStan niveau 4 imposent le typage strict et les retours explicites (`: void`, etc.).
2. **Placez la logique métier dans `Services/` (jamais dans les contrôleurs ou les vues)** — les contrôleurs valident les entrées, délèguent aux services/modèles et retournent une réponse HTTP.
3. **N'appelez jamais de modèles/entités depuis une vue** — passez des données préparées depuis le contrôleur pour garder les vues purement présentatives.
4. **Passez toujours une valeur par défaut à `config()` lors des lectures optionnelles** — `config('cle.absente')` à 1 argument lève `BlitzPHP\Exceptions\ConfigException` ! Écrivez `config('app.feature', false)`.
5. **Changez la langue uniquement via `service('translator')->setLocale($locale)`** — `$this->request->setLocale()` n'existe **pas** sur `BlitzPHP\Http\Request`.
6. **Conformez-vous aux fichiers voisins** — lisez un fichier existant du même module/domaine avant de créer un nouveau contrôleur, modèle, validation ou vue.

---

## Aide-mémoire Routage (Façade Laravel sur moteur CI4)

```php
<?php

declare(strict_types=1);

use BlitzPHP\Facades\Route;

Route::get('/', 'HomeController::index')->name('home');

Route::prefix('admin')->middleware(['auth:session', 'group:admin'])->namespace('App\Controllers\Admin')->group(function (): void {
    Route::get('users', 'UsersController::index')->name('admin.users.index');
    Route::get('users/(:num)', 'UsersController::show/$1')->name('admin.users.show');
    Route::post('users', 'UsersController::create')->name('admin.users.create');
    Route::resource('articles', 'ArticlesController');
});
```

- Placeholders : `(:num)`, `(:alpha)`, `(:alphanum)`, `(:slug)`, `(:any)`. Placeholders personnalisés via `Route::addPlaceholder('uuid', '[0-9a-f-]{36}')`.
- Les fichiers séparés (`app/Routes/api.php`, `app/Routes/web.php`) se déclarent dans `app/Config/routing.php` (`'route_files'`).

---

## Aide-mémoire Contrôleurs, Validation & Vues

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\PostService;
use App\Validations\StorePostValidation;
use Psr\Http\Message\ResponseInterface;

class PostsController extends ApplicationController
{
    public function index(PostService $posts): ResponseInterface
    {
        return $this->render('posts/index', [
            'posts' => $posts->paginateLatest(),
        ]);
    }

    public function store(PostService $posts): ResponseInterface
    {
        $input = $this->validate(StorePostValidation::class);
        $posts->create($input->all());

        return redirect()->route('posts.index')->with('success', __('Article créé.'));
    }
}
```

### Héritage `NativeAdapter` (`app/Views/posts/index.php`)
```php
<?php $this->extend('layouts/app'); ?>
<?php $this->section('title', __('Articles')); ?>
<?php $this->start('content'); ?>
    <?php foreach ($posts as $post): ?>
        <article><?= esc($post->title) ?></article>
    <?php endforeach; ?>
<?php $this->end(); ?>
```
Dans `app/Views/layouts/app.php`, rendez la vue enfant via `<?php $this->renderView(); ?>` et les sections via `<?= esc($this->show('title', 'BlitzPHP')) ?>`.

---

## Quand y recourir (techniques avancées situationnelles)

- **Opération métier complexe partagée entre HTTP, Queue et Klinge** (ex. annulation financière multi-étapes) : extrayez une Action invokable (`App\Actions\Order\CancelOrderAction` avec `__invoke()`) appelée par votre Service ou Contrôleur.
- **Jeux de statuts/catégories fixes** : utilisez un `enum` typé PHP 8.2 dans `app/Enums/` avec ses méthodes métier dédiées.
- **Payloads structurés inter-couches** : utilisez des DTO `readonly` lorsque les tableaux associatifs deviennent fragiles entre Services.

---

## ❌ Anti-patterns

- ❌ Appeler `$this->request->setLocale(...)` (méthode inexistante).
- ❌ Appeler `config('cle.optionnelle')` sans 2e argument `$default`.
- ❌ Écrire des directives Blade (`@foreach`, `@auth`, `@csrf`) dans les vues PHP `NativeAdapter`.
- ❌ Créer des classes `app/Config/Filters.php` façon CI4 — BlitzPHP utilise `app/Config/middlewares.php` et des tableaux de configuration.
- ❌ Afficher des données non échappées au lieu de `<?= esc($var) ?>`.
- ❌ Appeler `redirect()->to(...)` sans `return`.
