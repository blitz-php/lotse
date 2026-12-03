---
name: blitzphp-infrastructure
description: Sous-systèmes d'infrastructure cœur BlitzPHP — Événements (EventListenerInterface, Event::emit), Stockage de fichiers (Facade Storage / Flysystem, S3/FTP/SFTP, UploadedFile), Envoi d'emails (Mail, Mailable::envoi, PHPMailer/Symfony), Cache PSR-16, Session HTTP (flash/temp/close), Journalisation Monolog, Exceptions & Whoops, et Négociation de contenu. S'active sur "Event", "Listener", "Storage", "UploadedFile", "Mail", "Mailable", "envoi", "Cache", "Session", "Log", "Exception" ou "negotiate".
version: 2.0.0
---

# BlitzPHP Infrastructure — Événements, Stockage, Mail, Cache, Session, Logs & Exceptions

Ce skill couvre les huit sous-systèmes cœur intégrés à `blitz-php/framework` (`1.0.14-rc`) afin que les agents IA utilisent les facades, configurations et comportements exacts de BlitzPHP sans confondre avec Laravel ou CodeIgniter 4.

> **Skills associés** : `blitzphp-core` pour Conteneur/Facades/Contrats & Déploiement, `blitzphp-security` pour Chiffrement/Hashage/CSRF/CORS/CSP, `blitzphp-jobs-tasks` pour `Queue\Job` & `Tasks\Scheduler`.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/events.md` | Auto-découverte `EventListenerInterface` dans `Listeners/`, `Event`, priorités, `stopPropagation()`, hooks (`app:init`, `pre_system`, `post_system`) |
| `references/storage-and-files.md` | `Storage::disk()` (Flysystem `local`, `public`, `s3`, `ftp`, `sftp`, `scoped`), `storage:link`, `UploadedFile::store()` & `hashName()` |
| `references/mail.md` | `service('mail')`, `Mailable` (`make:mail`), `envoi()`, `bulk()`, `PHPMailer` / `SymfonyMailer` / `LogMailer`, pièces jointes & DKIM |
| `references/cache-and-session.md` | Cache PSR-16 (`write`, `remember`, limites de `deleteMatching`) & Session (`flash`, `temp`, `close()`, `session:table`) |
| `references/logging-exceptions-negotiation.md` | Monolog `Log` (`app/Config/log.php`, processeurs), `exceptions.php` & Whoops, `$request->negotiate()` |

---

## Règles essentielles (avec justification)

1. **Placez les écouteurs d'événements dans `Listeners/` en implémentant `BlitzPHP\Contracts\Event\EventListenerInterface`** — `EventDiscover` les enregistre automatiquement au démarrage dans tous les namespaces PSR-4.
2. **Envoyez les `Mailable` via `service('mail')->envoi(new WelcomeMail($user))` (ou `Mail::envoi(...)`)** — `to()` ajoute les destinataires en cumul ; dans une boucle, utilisez `Mail::bulk()` ou clonez/appelez `clear()`.
3. **Ne faites jamais confiance à `$uploadedFile->getClientFilename()` ou `clientExtension()`** — utilisez `$file->store('avatars', 'public')` ou `$file->hashName()` + `$file->extension()` (dérivée du type MIME).
4. **Appelez `session()->close()` avant tout traitement long HTTP/AJAX** lorsque vos écritures de session sont finies — libère le verrou de fichier session et évite de bloquer les requêtes parallèles du navigateur.
5. **Déclarez les handlers d'exceptions personnalisés dans `app/Config/exceptions.php` `'handlers'`** — contrairement aux listeners ou commandes, ils ne sont pas auto-découverts.

---

## Aide-mémoire rapide

```php
// 1. Événements
service('event')->emit('order.paid', $order, ['amount' => 5000]);
\BlitzPHP\Facades\Event::on('order.paid', static function (\BlitzPHP\Event\Event $event): void {
    $order = $event->getTarget();
}, \BlitzPHP\Contracts\Event\EventInterface::PRIORITY_HIGH);

// 2. Stockage & Uploads
$path = $this->request->file('avatar')->store('avatars', 'public');
$url  = \BlitzPHP\Facades\Storage::disk('public')->url($path);

// 3. Email
service('mail')->envoi(new \App\Mail\OrderPaidMail($order));

// 4. Cache (PSR-16)
$stats = cache()->remember('dashboard:stats', 300, static fn (): array => $repo->compute());

// 5. Session
session()->flash('success', __('Commande enregistrée.'));
session()->close();

// 6. Journalisation & Négociation
\BlitzPHP\Facades\Log::error('Échec passerelle', ['order_id' => $order->id]);
$format = $this->request->negotiate('media', ['json', 'xml']);
```

---

## ❌ Anti-patterns

- ❌ Appeler `Cache::deleteMatching('user_*')` sur `memcached` ou `wincache` (implémenté uniquement pour `file` et `redis`).
- ❌ Appeler `Cache::clear()` sur un serveur partagé en pensant qu'il respecte `cache.prefix` (`clear()` vide tout le store !).
- ❌ Sauvegarder un upload avec `$file->getClientFilename()` directement (risque de path traversal / usurpation d'extension).
- ❌ Appeler `->to($email)` en boucle sur la même instance `Mail` sans `clear()` ni `bulk()`.
- ❌ Compter sur `config('cache.ttl')` sans passer `$ttl` explicitement lors des écritures.
