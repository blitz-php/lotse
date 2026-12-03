# Controllers, Request & Response Reference

## Controller Hierarchy (`BlitzPHP\Controllers\*`)

| Class | Use when | Key capabilities |
|---|---|---|
| `BaseController` | Shared ancestor | `$request`, `$response`, `$logger`, `validate()`, `validateData()`, `validation()`, `forceHTTPS()`, `cachePage()` |
| `ApplicationController` | Standard web/HTML pages | Extends `BaseController`; adds `$layout`, `$viewDatas`, `view()`, `render()`, `addData()` |
| `ResourcePresenter` | HTML CRUD resource | Extends `ApplicationController`; `index()`, `show($id = null)`, `new()`, `create()`, `edit($id = null)`, `update($id = null)`, `remove($id = null)`, `delete($id = null)` |
| `RestController` | Custom JSON/XML APIs | Extends `BaseController` + `ApiResponseTrait`; `_remap()`, `before()`, `after()`, `handleException()`, `respondSuccess()`, etc. |
| `ResourceController` | RESTful CRUD APIs | Extends `RestController` with CRUD stubs |

**GOTCHA**: On `ResourceController` / `ResourcePresenter`, overridden methods like `show($id = null)` MUST NOT add a narrow parameter type hint like `show(int $id = null)` if the parent signature omits the type hint — PHP enforces signature compatibility.

## Lifecycle Hook: `initialize()`

`Dispatcher` invokes `initialize()` right after constructing the controller:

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
        // Hydrate shared layout data or authenticated user context
    }
}
```

## Request API (`BlitzPHP\Http\Request`)

`Request` extends PSR-7 `ServerRequest`:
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
Or use the global `request()` helper anywhere outside controllers.

## Response & Redirection API (`BlitzPHP\Http\Response`)

```php
return $this->response->json(['ok' => true], 200);
return $this->response->view('errors/custom', ['code' => 403], 403);
return $this->response->download($filePath, 'invoice.pdf');
return $this->response->noCache();

// Redirections (MUST be returned!)
return redirect()->to('/dashboard');
return redirect()->route('posts.show', [$post->id])->with('success', __('Saved!'));
return redirect()->back()->withInput()->withErrors($errors);
```
