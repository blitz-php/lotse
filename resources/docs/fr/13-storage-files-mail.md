# Stockage de Fichiers (`Storage`) & Email (`Mail` / `Mailable`)

## Stockage de fichiers (`BlitzPHP\Facades\Storage`, `service('storage')`, Flysystem)
- Config (`app/Config/filesystems.php`) : disques `'local'`, `'public'`, `'s3'`, `'ftp'`, `'sftp'`, `'scoped'`, `'read-only'`, `'throw'`, `'links'`.
- Lien public CLI : `php klinge storage:link`, `php klinge storage:unlink`.
- Méthodes : `disk()`, `build()`, `get()`, `json()`, `exists()`, `missing()`, `download()`, `url()` (`url()` local n'est PAS encodé URL), `size()`, `lastModified()`, `mimeType()`, `path()`, `put()`, `putFile()`, `putFileAs()`, `prepend()`, `append()`, `copy()`, `move()`, `delete()`, `getVisibility()`, `setVisibility()`, `files()`, `allFiles()`, `directories()`, `makeDirectory()`, `deleteDirectory()`.
- `UploadedFile` (`$this->request->file('avatar')`) : `store()`, `storeAs()`, `storePublicly()`, `storePubliclyAs()`, `hashName()` & `extension()` (sûrs) vs `getClientFilename()` & `clientExtension()` (non fiables).

## Email (`service('mail')`, `BlitzPHP\Mail\Mail`, `BlitzPHP\Mail\Mailable`)
- Config (`app/Config/mail.php`) : handlers `'phpmailer'` (défaut), `'symfony'` (`mailgun`, `sendgrid`, `postmark`, `ses`), `'log'` ; `view_dir` (`'emails'`), `template`, `protocol`, `encryption`.
- Générer un Mailable : `php klinge make:mail WelcomeMail` (`from()`, `cc()`, `bcc()`, `replyTo()`, `subject()`, `content()`, `with()`, `attachments()`).
- Envoyer un Mailable : `service('mail')->envoi(new WelcomeMail($user))` ou `Mail::envoi(...)`.
- API fluide `Mail` : `from()`, `to()`, `cc()`, `bcc()`, `replyTo()`, `subject()`, `view()`, `html()`, `text()`, `alt()`, `attach()`, `attachBinary()`, `embedded()`, `dkim()`, `sign()`, `send()`, `merge()`, `clear()`, `bulk()`, `testConnection()`.
- Piège : `to()` cumule les destinataires — utilisez `Mail::bulk()` ou `$mail->clear()` dans les boucles.
