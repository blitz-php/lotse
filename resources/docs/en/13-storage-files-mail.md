# File Storage (`Storage`) & Email (`Mail` / `Mailable`)

## File Storage (`BlitzPHP\Facades\Storage`, `service('storage')`, Flysystem)
- Config (`app/Config/filesystems.php`): disks `'local'`, `'public'`, `'s3'`, `'ftp'`, `'sftp'`, `'scoped'`, `'read-only'`, `'throw'`, `'links'`.
- Symlink CLI: `php klinge storage:link`, `php klinge storage:unlink`.
- Methods: `disk()`, `build()`, `get()`, `json()`, `exists()`, `missing()`, `download()`, `url()` (local `url()` is NOT URL-encoded), `size()`, `lastModified()`, `mimeType()`, `path()`, `put()`, `putFile()`, `putFileAs()`, `prepend()`, `append()`, `copy()`, `move()`, `delete()`, `getVisibility()`, `setVisibility()`, `files()`, `allFiles()`, `directories()`, `makeDirectory()`, `deleteDirectory()`.
- `UploadedFile` (`$this->request->file('avatar')`): `store()`, `storeAs()`, `storePublicly()`, `storePubliclyAs()`, `hashName()` & `extension()` (safe) vs `getClientFilename()` & `clientExtension()` (unsafe).

## Email (`service('mail')`, `BlitzPHP\Mail\Mail`, `BlitzPHP\Mail\Mailable`)
- Config (`app/Config/mail.php`): handlers `'phpmailer'` (default), `'symfony'` (`mailgun`, `sendgrid`, `postmark`, `ses`), `'log'`; `view_dir` (`'emails'`), `template`, `protocol`, `encryption`.
- Generate Mailable: `php klinge make:mail WelcomeMail` (methods `from()`, `cc()`, `bcc()`, `replyTo()`, `subject()`, `content()`, `with()`, `attachments()`).
- Send Mailable: `service('mail')->envoi(new WelcomeMail($user))` or `Mail::envoi(...)`.
- Fluent `Mail` API: `from()`, `to()`, `cc()`, `bcc()`, `replyTo()`, `subject()`, `view()`, `html()`, `text()`, `alt()`, `attach()`, `attachBinary()`, `embedded()`, `dkim()`, `sign()`, `send()`, `merge()`, `clear()`, `bulk()`, `testConnection()`.
- Gotcha: `to()` appends recipients — use `Mail::bulk()` or `$mail->clear()` in loops.
