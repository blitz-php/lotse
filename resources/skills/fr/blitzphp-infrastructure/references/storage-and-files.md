# Stockage de Fichiers (`Storage`) & Uploads (`UploadedFile`)

BlitzPHP encapsule `league/flysystem` derrière `BlitzPHP\Facades\Storage` (`service('storage')`) configuré dans `app/Config/filesystems.php`.

## Disques & Configuration (`app/Config/filesystems.php`)

Pilotes supportés :
- `local` / `public` (système de fichiers local)
- `s3` (`league/flysystem-aws-s3-v3 ^3.0`)
- `ftp` (`league/flysystem-ftp ^3.0`)
- `sftp` (`league/flysystem-sftp-v3 ^3.0`)
- `scoped` (`league/flysystem-path-prefixing ^3.0`)
- Options `'read-only' => true` (`league/flysystem-read-only ^3.0`) et `'throw' => true` (lève `UnableToWriteFile` au lieu de retourner `false`).

### Lien symbolique public
Configurez `'links' => [public_path('storage') => storage_path('app/public')]` puis exécutez :
```bash
php klinge storage:link
php klinge storage:unlink
```

## API `Storage` (`BlitzPHP\Facades\Storage`)

```php
use BlitzPHP\Facades\Storage;

// Disque nommé ou à la volée
$disk = Storage::disk('s3');
$temp = Storage::build(['driver' => 'local', 'root' => storage_path('tmp')]);

// Lecture & métadonnées
$content  = Storage::get('invoices/2026.pdf');
$json     = Storage::json('exports/data.json');
$exists   = Storage::exists('invoices/2026.pdf'); // ou ->missing(...)
$size     = Storage::size('invoices/2026.pdf');   // octets
$mime     = Storage::mimeType('invoices/2026.pdf');
$modified = Storage::lastModified('invoices/2026.pdf');
$url      = Storage::disk('public')->url('avatars/user-1.png'); // PIÈGE : url() local n'est PAS encodé URL !
$response = Storage::download('invoices/2026.pdf', 'facture.pdf');

// Écriture, copie, suppression & répertoires
Storage::put('logs/export.txt', $data, 'public');
Storage::prepend('logs/export.txt', "En-tête\n");
Storage::append('logs/export.txt', "Pied\n");
Storage::copy('a.txt', 'b.txt');
Storage::move('b.txt', 'c.txt');
Storage::delete(['a.txt', 'c.txt']);
Storage::setVisibility('file.txt', 'private');

$files = Storage::allFiles('uploads');
Storage::makeDirectory('exports/2026');
Storage::deleteDirectory('exports/2025');
```

## Gestion des fichiers uploadés (`UploadedFile`)

```php
$file = $this->request->file('avatar');

if ($file !== null && $file->isValid()) {
    // Sûr : génère un nom aléatoire + extension déduite du type MIME
    $path = $file->store('avatars', 'public');
    // Ou explicitement :
    $path = $file->storePubliclyAs('avatars', $file->hashName(), 'public');
    // $safeExt = $file->extension(); // SÛR (MIME)
    // NE JAMAIS utiliser $file->getClientFilename() ou clientExtension() pour le chemin disque !
}
```
Note : `League\Flysystem\WhitespacePathNormalizer` nettoie automatiquement les caractères Unicode non imprimables.
