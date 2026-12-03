# Système d'Événements (`BlitzPHP\Event\*`)

BlitzPHP fournit un gestionnaire d'événements (`BlitzPHP\Event\EventManager`, service `'event'`, facade `BlitzPHP\Facades\Event`) avec priorités, wildcards (`EventManager::WILDCARD = '*'`), arrêt de propagation et découverte automatique.

## Écouteurs auto-découverts (`Listeners/`)

Toute classe dans `{namespace}/Listeners/` implémentant `BlitzPHP\Contracts\Event\EventListenerInterface` est enregistrée automatiquement au démarrage (`EventDiscover`) :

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
        // Appelez $event->stopPropagation() (ou retournez false) pour stopper les écouteurs suivants
    }

    public function auditOrderEvent(Event $event): void
    {
        logger()->info('Événement commande : ' . $event->getName());
    }
}
```

## Priorités (`EventInterface`)
- `BlitzPHP\Contracts\Event\EventInterface` (`1.0.14-rc`) : `PRIORITY_LOW = -10`, `PRIORITY_NORMAL = 0`, `PRIORITY_HIGH = 10` (à priorité égale, l'ordre d'enregistrement prévaut).

## Déclencher un événement

```php
use BlitzPHP\Facades\Event as EventFacade;

service('event')->emit('order:paid', $order, ['amount' => 5000]);
EventFacade::emit('order:paid', $order, ['amount' => 5000]);
EventFacade::emit(new OrderPaidEvent($order));
```

## Événements système intégrés
- `app:init` — déclenché dans `Boot::setupApplication()` après initialisation du conteneur et de la config (utilisé par Wolke, Schild, Session).
- `pre_system` — après création d'URI/Request/Response, avant le cache de page, le routage et les middlewares.
- `post_controller_constructor` — juste après l'instanciation du contrôleur, avant l'appel de la méthode.
- `post_system` — juste avant l'envoi de la réponse finale au navigateur.
