# Frontend Inertia, Zygot & Contrôleurs Hybrides

## Pattern Hybride Inertia + Datatable AJAX

Lorsqu'un même endpoint affiche la vue Inertia en navigation classique et renvoie du JSON pour une datatable asynchrone :

```php
public function index(): ResponseInterface
{
    $filters = $this->request->query();

    if ($this->request->hasHeader('X-Inertia') || ! $this->request->ajax()) {
        return inertia('Admin/Formations/Index', [
            'open' => $this->request->query('open'),
        ]);
    }

    $items = $this->formationService->paginate($filters);

    return $this->response->json($items->toArray());
}
```

## Amorçage Frontend (`resources/js/main.js` + Vite + Vue 3)

```js
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/inertia-vue3';
import { ZygotVue } from 'zygot';
import AdminLayout from './layouts/AdminLayout.vue';

createInertiaApp({
    resolve(name) {
        const pages = import.meta.glob('./views/**/*.vue', { eager: true });
        const page = pages[`./views/${name}.vue`];
        if (!page) {
            throw new Error(`Page Inertia introuvable : ${name}`);
        }
        page.default.layout ??= AdminLayout;
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZygotVue)
            .mount(el);
    },
});
```

## Routes nommées côté JS avec `dimtrovich/zygot`

`dimtrovich/zygot` expose les routes nommées BlitzPHP dans `globalThis.Zygot` :
```js
Inertia.get(route('admin.formations.index', { page: 2 }), {}, {
    preserveState: true,
    replace: true,
});
```

## Configuration SSR (`app/Config/inertia.php`)
```php
return [
    'ssr' => [
        'enabled' => false,
        'url'     => 'http://127.0.0.1:13714/render',
    ],
];
```
