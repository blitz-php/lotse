# Events System (`BlitzPHP\Event\*`)

BlitzPHP implements an event manager (`BlitzPHP\Event\EventManager`, global helper `event()`, service `'event'`, facade `BlitzPHP\Facades\Event`) with priorities, wildcard listeners (`EventManager::WILDCARD = '*'`), propagation control, and automatic listener discovery.

## Auto-Discovered Listeners (`Listeners/`)

Any class inside `{namespace}/Listeners/` implementing `BlitzPHP\Contracts\Event\EventListenerInterface` is automatically discovered at boot (`EventDiscover`):

```php
<?php

declare(strict_types=1);

namespace App\Listeners;

use BlitzPHP\Contracts\Event\EventInterface;
use BlitzPHP\Contracts\Event\EventListenerInterface;
use BlitzPHP\Contracts\Event\EventManagerInterface;
use BlitzPHP\Event\Event;

class OrderListener implements EventListenerInterface
{
    public function listen(EventManagerInterface $manager): void
    {
        $manager->on('order:paid', $this->onOrderPaid(...), EventInterface::PRIORITY_HIGH);
        $manager->on('order:*', $this->auditOrderEvent(...), EventInterface::PRIORITY_NORMAL);
    }

    public function onOrderPaid(Event $event): void
    {
        $order  = $event->getTarget();
        $amount = $event->getParam('amount');
        // Handle side effect; call $event->stopPropagation() (or return false) to halt subsequent listeners
    }

    public function auditOrderEvent(Event $event): void
    {
        logger()->info('Order event: ' . $event->getName());
    }
}
```

## Priorities (`EventInterface` vs `Event`)
- In `BlitzPHP\Contracts\Event\EventInterface` (`1.0.14-rc`): `PRIORITY_LOW = -10`, `PRIORITY_NORMAL = 0`, `PRIORITY_HIGH = 10` (check how `EventManager` orders priorities in your target app; same-priority callbacks execute in registration order).

## Emitting Events

```php
use BlitzPHP\Event\Event;
use BlitzPHP\Facades\Event as EventFacade;

// String event with target and params
event('order:paid', $order, ['amount' => 5000]);

// Or custom Event subclass
event(new OrderPaidEvent($order));

// Calling event() with no arguments returns the shared EventManager
event()->on('order:paid', static fn (Event $e) => null);

// Equivalents via service or facade
service('event')->emit('order:paid', $order, ['amount' => 5000]);
EventFacade::emit('order:paid', $order, ['amount' => 5000]);
```

## Built-in System Lifecycle Events
- `app:init` — fired during `Boot::setupApplication()` after container & config initialization (used by Wolke, Schild, Session custom extensions).
- `pre_system` — after URI/Request/Response creation, before page cache, routing, and middlewares.
- `post_controller_constructor` — immediately after controller instantiation, before controller action runs.
- `post_system` — just before the final response is emitted to the client.
