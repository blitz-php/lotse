---
name: blitzphp-infrastructure
description: Core BlitzPHP infrastructure subsystems — PSR-14-style Events (EventListenerInterface, Event::emit), File Storage (Flysystem Storage facade, S3/FTP/SFTP, UploadedFile), Email (Mail, Mailable::envoi, PHPMailer/Symfony), PSR-16 Cache, HTTP Session (flash/temp/close), Monolog Logging, Exceptions & Whoops handlers, and Content Negotiation. Activates on mentions of "Event", "Listener", "Storage", "UploadedFile", "Mail", "Mailable", "envoi", "Cache", "Session", "Log", "Exception", or "negotiate".
version: 2.0.0
---

# BlitzPHP Infrastructure — Events, Storage, Mail, Cache, Session, Logs & Exceptions

This skill covers the eight core runtime subsystems built into `blitz-php/framework` (`1.0.14-rc`) so AI coding agents use exact BlitzPHP facades, configs, and semantics instead of guessing Laravel or raw CI4 equivalents.

> **Related skills**: `blitzphp-core` for Container/Facades/Contracts & Deployment, `blitzphp-security` for Encryption/Hashing/CSRF/CORS/CSP, `blitzphp-jobs-tasks` for `Queue\Job` & `Tasks\Scheduler`.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/events.md` | `EventListenerInterface` auto-discovery in `Listeners/`, `Event`, priorities, `stopPropagation()`, built-in hooks (`app:init`, `pre_system`, `post_system`) |
| `references/storage-and-files.md` | `Storage::disk()` (Flysystem `local`, `public`, `s3`, `ftp`, `sftp`, `scoped`), `storage:link`, `UploadedFile::store()` & `hashName()` |
| `references/mail.md` | `service('mail')`, `Mailable` (`make:mail`), `envoi()`, `bulk()`, `PHPMailer` / `SymfonyMailer` / `LogMailer`, attachments & DKIM |
| `references/cache-and-session.md` | PSR-16 `Cache` (`write`, `remember`, `deleteMatching` driver limits) & `Session` (`flash`, `temp`, `close()`, `session:table`) |
| `references/logging-exceptions-negotiation.md` | Monolog `Log` (`app/Config/log.php`, processors), `exceptions.php` custom Whoops handlers, `$request->negotiate()` |

---

## Core Rules (With Reasons)

1. **Put event listeners in `Listeners/` implementing `BlitzPHP\Contracts\Event\EventListenerInterface`** — `EventDiscover` auto-registers them at boot across all PSR-4 namespaces without manual wiring.
2. **Send `Mailable` classes with `service('mail')->envoi(new WelcomeMail($user))` (or `Mail::envoi(...)`)** — `Mailable::send(MailerInterface $mail)` is called internally by `envoi()`; recreate/clear instances in loops or use `Mail::bulk()` because `to()` appends recipients.
3. **Never trust `$uploadedFile->getClientFilename()` or `clientExtension()` for storage paths** — always use `$file->store('avatars', 'public')` or `$file->hashName()` + `$file->extension()` (MIME-derived).
4. **Call `session()->close()` before long-running HTTP/AJAX work** when session writes are finished — releases the PHP session file lock so concurrent browser requests do not block.
5. **Register custom exception handlers explicitly in `app/Config/exceptions.php` `'handlers'`** — unlike listeners or commands, exception handlers are NOT auto-discovered.

---

## Quick Reference

```php
// 1. Events
service('event')->emit('order.paid', $order, ['amount' => 5000]);
\BlitzPHP\Facades\Event::on('order.paid', static function (\BlitzPHP\Event\Event $event): void {
    $order = $event->getTarget();
}, \BlitzPHP\Contracts\Event\EventInterface::PRIORITY_HIGH);

// 2. File Storage & Uploads
$path = $this->request->file('avatar')->store('avatars', 'public');
$url  = \BlitzPHP\Facades\Storage::disk('public')->url($path);

// 3. Mail
service('mail')->envoi(new \App\Mail\OrderPaidMail($order));

// 4. Cache (PSR-16)
$stats = cache()->remember('dashboard:stats', 300, static fn (): array => $repo->compute());

// 5. Session
session()->flash('success', __('Order saved.'));
session()->close(); // release session lock early

// 6. Logging & Content Negotiation
\BlitzPHP\Facades\Log::error('Gateway failed', ['order_id' => $order->id]);
$format = $this->request->negotiate('media', ['json', 'xml']);
```

---

## ❌ Anti-Patterns

- ❌ Calling `Cache::deleteMatching('user_*')` expecting it to work on `memcached` or `wincache` (implemented only for `file` and `redis`).
- ❌ Calling `Cache::clear()` in a shared cache server assuming it respects `cache.prefix` (`clear()` wipes the entire store!).
- ❌ Saving uploads using `$file->getClientFilename()` directly (path traversal / extension spoofing vulnerability).
- ❌ Calling `->to($email)` repeatedly on the same `Mail` instance inside a loop without `clear()` or `bulk()` (leaks previous recipients into CC/TO!).
- ❌ Relying on `config('cache.ttl')` as a global default without passing `$ttl` explicitly (handlers default to `60`s unless passed).
