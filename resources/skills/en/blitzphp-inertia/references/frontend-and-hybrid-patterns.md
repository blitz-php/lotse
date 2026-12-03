# Inertia Frontend, Zygot & Hybrid Controller Patterns

## Hybrid Inertia + AJAX Datatable Pattern

When a listing endpoint renders the Inertia page on initial navigation and serves JSON rows for async datatables/modals:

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

## Frontend Bootstrap (`resources/js/main.js` + Vite + Vue 3)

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
            throw new Error(`Inertia page not found: ${name}`);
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

## Named Routes in JS with `dimtrovich/zygot`

`dimtrovich/zygot` exposes BlitzPHP named routes to `globalThis.Zygot`, allowing:
```js
Inertia.get(route('admin.formations.index', { page: 2 }), {}, {
    preserveState: true,
    replace: true,
});
```

## SSR Configuration (`app/Config/inertia.php`)
```php
return [
    'ssr' => [
        'enabled' => false,
        'url'     => 'http://127.0.0.1:13714/render',
    ],
];
```
