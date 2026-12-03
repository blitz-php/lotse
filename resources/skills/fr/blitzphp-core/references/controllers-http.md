# Référence Contrôleurs, Request & Response

## Hiérarchie des contrôleurs (`BlitzPHP\Controllers\*`)

| Classe | Cas d'usage | Capacités clés |
|---|---|---|
| `BaseController` | Ancêtre commun | `$request`, `$response`, `$logger`, `validate()`, `validateData()`, `validation()`, `forceHTTPS()`, `cachePage()` |
| `ApplicationController` | Pages Web / HTML | Étend `BaseController` ; ajoute `$layout`, `$viewDatas`, `view()`, `render()`, `addData()` |
| `ResourcePresenter` | CRUD HTML | Étend `ApplicationController` ; `index()`, `show($id = null)`, `new()`, `create()`, `edit($id = null)`, `update($id = null)`, `remove($id = null)`, `delete($id = null)` |
| `RestController` | APIs JSON/XML | Étend `BaseController` + `ApiResponseTrait` ; `_remap()`, `before()`, `after()`, `handleException()`, `respondSuccess()`, etc. |
| `ResourceController` | APIs CRUD REST | Étend `RestController` avec les méthodes CRUD pré-câblées |

**PIÈGE** : Sur `ResourceController` / `ResourcePresenter`, n'ajoutez pas de type restrictif sur les paramètres surchargés (écrivez `show($id = null)` et non `show(int $id = null)`).

## Hook d'initialisation : `initialize()`

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use BlitzPHP\Controllers\ApplicationController;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;

abstract class AppController extends ApplicationController
{
    public function initialize(ServerRequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initialize($request, $response, $logger);
        // Hydrater l'utilisateur courant ou le contexte partagé
    }
}
```

## API `Request` (`BlitzPHP\Http\Request`)

```php
$all     = $this->request->all();
$email   = $this->request->input('email');
$page    = (int) $this->request->query('page', 1);
$title   = $this->request->post('title');
$token   = $this->request->bearerToken();
$file    = $this->request->file('avatar');
$hasFile = $this->request->hasFile('avatar');
$isAjax  = $this->request->is('ajax');
$isHttps = $this->request->is('ssl');
$ip      = $this->request->clientIp();
$url     = $this->request->fullUrlWithQuery(['lang' => 'fr']);
```

## API `Response` & Redirections

```php
return $this->response->json(['ok' => true], 200);
return $this->response->view('errors/custom', ['code' => 403], 403);
return $this->response->download($filePath, 'facture.pdf');
return $this->response->noCache();

// Redirections (TOUJOURS avec return !)
return redirect()->to('/dashboard');
return redirect()->route('posts.show', [$post->id])->with('success', __('Enregistré !'));
return redirect()->back()->withInput()->withErrors($errors);
```
