# File Storage (`Storage`) & Uploads (`UploadedFile`)

BlitzPHP wraps `league/flysystem` behind `BlitzPHP\Facades\Storage` (`service('storage')`) configured in `app/Config/filesystems.php`.

## Disks & Configuration (`app/Config/filesystems.php`)

Supported disk drivers:
- `local` / `public` (local filesystem)
- `s3` (requires `league/flysystem-aws-s3-v3 ^3.0`)
- `ftp` (requires `league/flysystem-ftp ^3.0`)
- `sftp` (requires `league/flysystem-sftp-v3 ^3.0`)
- `scoped` (requires `league/flysystem-path-prefixing ^3.0`)
- Optional `'read-only' => true` (requires `league/flysystem-read-only ^3.0`) and `'throw' => true` (throws `UnableToWriteFile` instead of returning `false`).

### Symlink Public Storage
Configure `'links' => [public_path('storage') => storage_path('app/public')]` and run:
```bash
php klinge storage:link
php klinge storage:unlink
```

## `Storage` API (`BlitzPHP\Facades\Storage`)

```php
use BlitzPHP\Facades\Storage;

// Disk selection & dynamic on-demand disks
$disk = Storage::disk('s3');
$temp = Storage::build(['driver' => 'local', 'root' => storage_path('tmp')]);

// Reading & metadata
$content  = Storage::get('invoices/2026.pdf');
$json     = Storage::json('exports/data.json');
$exists   = Storage::exists('invoices/2026.pdf'); // or ->missing(...)
$size     = Storage::size('invoices/2026.pdf');   // bytes
$mime     = Storage::mimeType('invoices/2026.pdf');
$modified = Storage::lastModified('invoices/2026.pdf');
$url      = Storage::disk('public')->url('avatars/user-1.png'); // GOTCHA: local url() is NOT URL-encoded!
$response = Storage::download('invoices/2026.pdf', 'invoice.pdf');

// Writing, copying, deleting & directories
Storage::put('logs/export.txt', $data, 'public');
Storage::prepend('logs/export.txt', "Header\n");
Storage::append('logs/export.txt', "Footer\n");
Storage::copy('a.txt', 'b.txt');
Storage::move('b.txt', 'c.txt');
Storage::delete(['a.txt', 'c.txt']);
Storage::setVisibility('file.txt', 'private');

$files = Storage::allFiles('uploads');
Storage::makeDirectory('exports/2026');
Storage::deleteDirectory('exports/2025');
```

## Handling Uploaded Files (`UploadedFile`)

```php
$file = $this->request->file('avatar');

if ($file !== null && $file->isValid()) {
    // Safe: generates random hash filename + MIME-derived extension
    $path = $file->store('avatars', 'public');
    // Or explicit safe name:
    $path = $file->storePubliclyAs('avatars', $file->hashName(), 'public');
    // $safeExt = $file->extension(); // SAFE (MIME-based)
    // NEVER trust $file->getClientFilename() or $file->clientExtension() for disk paths!
}
```
Note: `League\Flysystem\WhitespacePathNormalizer` strips invalid/non-printable Unicode characters automatically.
