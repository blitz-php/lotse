# Email (`Mail` & `Mailable`) Reference

BlitzPHP supports `phpmailer` (default), `symfony` (`symfony/mailer` + `mailgun`, `sendgrid`, `postmark`, `ses` transports), and `log` (`LogMailer` for local dev/tests), configured in `app/Config/mail.php`.

## Configuration (`app/Config/mail.php`)

Key options: `from.address`, `from.name`, `view_dir` (default `'emails'` under `app/Views/`), `template` (parent layout for HTML emails), `handler` (`'phpmailer'` | `'symfony'` | `'log'`), `protocol` (`'smtp'` | `'sendmail'` | `'mail'` | `'qmail'` | `'mailgun'` | `'sendgrid'` | `'postmark'` | `'ses'`), `host`, `port`, `timeout`, `username`, `password`, `encryption` (`'none'` | `'tls'` | `'ssl'` — note docs mention port 465 nuances depending on transport), `mailType` (`'html'` | `'text'`), `charset`, `priority`.

## Creating & Sending `Mailable` Classes (`php klinge make:mail WelcomeMail`)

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
        return __('Welcome to :app', ['app' => config('app.name', 'BlitzPHP')]);
    }

    public function content(): array
    {
        return ['view' => 'welcome']; // resolves app/Views/emails/welcome.php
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

### Sending a `Mailable`
```php
service('mail')->envoi(new WelcomeMail($user));
// or via Facade:
\BlitzPHP\Facades\Mail::envoi(new WelcomeMail($user));
```

## Fluent `Mail` API (`service('mail')`)

```php
service('mail')
    ->from('no-reply@example.com', 'SimplePay')
    ->to('customer@example.com', 'Ada')
    ->cc('audit@example.com')
    ->bcc('archive@example.com')
    ->replyTo('support@example.com')
    ->subject('Payment Confirmed')
    ->view('receipt', ['order' => $order])
    ->attach(storage_path('receipts/101.pdf'), 'receipt.pdf')
    ->send();
```

### Batch Sending & Gotchas
- **GOTCHA**: `to()` appends recipients! In a loop, use `Mail::bulk($recipients, static function (Mail $mail, array $recipient): void { ... })` or call `$mail->clear()` / clone between sends.
- **On-the-fly config override**: `service('mail')->merge(['host' => 'smtp.custom.test', 'port' => 587])`.
- **Inspect config / test**: `$result = service('mail')->testConnection();`.
- **DKIM & S/MIME**: `->dkim($pk, $passphrase, $selector, $domain)` and `->sign($cert, $key, $pass)`.
