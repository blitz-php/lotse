# Référence Email (`Mail` & `Mailable`)

BlitzPHP supporte `phpmailer` (défaut), `symfony` (`symfony/mailer` + transports `mailgun`, `sendgrid`, `postmark`, `ses`) et `log` (`LogMailer` en dev/test), configurés dans `app/Config/mail.php`.

## Configuration (`app/Config/mail.php`)

Clés principales : `from.address`, `from.name`, `view_dir` (défaut `'emails'` sous `app/Views/`), `template` (layout parent), `handler` (`'phpmailer'` | `'symfony'` | `'log'`), `protocol` (`'smtp'` | `'sendmail'` | `'mail'` | `'qmail'` | `'mailgun'` | `'sendgrid'` | `'postmark'` | `'ses'`), `host`, `port`, `timeout`, `username`, `password`, `encryption` (`'none'` | `'tls'` | `'ssl'`), `mailType` (`'html'` | `'text'`), `charset`, `priority`.

## Créer & Envoyer des `Mailable` (`php klinge make:mail WelcomeMail`)

```php
<?php

declare(strict_types=1);

namespace App\Mail;

use App\Entities\User;
use BlitzPHP\Mail\Mailable;

class WelcomeMail extends Mailable
{
    public function __construct(
        public readonly User $user,
    ) {
    }

    public function subject(): string
    {
        return __('Bienvenue sur :app', ['app' => config('app.name', 'BlitzPHP')]);
    }

    public function content(): array
    {
        return ['view' => 'welcome']; // résout app/Views/emails/welcome.php
    }

    public function with(): array
    {
        return ['username' => $this->user->username];
    }

    public function attachments(): array
    {
        return [
            ['path' => storage_path('docs/guide.pdf'), 'name' => 'guide.pdf'],
        ];
    }
}
```

### Envoyer un `Mailable`
```php
service('mail')->envoi(new WelcomeMail($user));
// ou via Facade :
\BlitzPHP\Facades\Mail::envoi(new WelcomeMail($user));
```

## API fluide `Mail` (`service('mail')`)

```php
service('mail')
    ->from('no-reply@example.com', 'SimplePay')
    ->to('customer@example.com', 'Ada')
    ->cc('audit@example.com')
    ->bcc('archive@example.com')
    ->replyTo('support@example.com')
    ->subject('Paiement confirmé')
    ->view('receipt', ['order' => $order])
    ->attach(storage_path('receipts/101.pdf'), 'recu.pdf')
    ->send();
```

### Envois en masse & Pièges
- **PIÈGE** : `to()` ajoute les destinataires ! En boucle, utilisez `Mail::bulk($recipients, static function (Mail $mail, array $recipient): void { ... })` ou appelez `$mail->clear()` / clonez l'instance.
- **Surcharge à la volée** : `service('mail')->merge(['host' => 'smtp.custom.test', 'port' => 587])`.
- **Diagnostic** : `$result = service('mail')->testConnection();`.
- **DKIM & S/MIME** : `->dkim($pk, $passphrase, $selector, $domain)` et `->sign($cert, $key, $pass)`.
