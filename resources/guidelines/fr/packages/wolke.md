## Wolke ORM (`blitz-php/wolke`)

- **Nommage & Emplacement** : les classes ORM étendent `BlitzPHP\Wolke\Entity` et vivent dans `app/Entities/` (ou `modules/<Mod>/Entities/`). Les repositories Query-Builder étendent `BlitzPHP\Database\Model` dans `Models/`.
- **Attributs (`BlitzPHP\Wolke\Attributes\*`)** :
  - `#[Observe(UserObserver::class)]` / `#[ObservedBy]` (les observers dans `app/Observers/` sont auto-enregistrés à `app:init`).
  - `#[Scope]`, `#[ScopedBy]`, `#[CollectedBy]`, `#[UseWolkeBuilder]`.
- **Relations & Casts** :
  - `hasOne`, `hasMany`, `belongsTo`, `belongsToMany(...)->using(...)->withPivot(...)`, `morphOne`, `morphMany`, `morphTo`.
  - Utilisez `BlitzPHP\Wolke\SoftDeletes` (`onlyTrashed()`, `restore()`, `forceDelete()`).
  - Casts natifs (`BlitzPHP\Wolke\Casts\*`) : `AsArrayObject`, `AsCollection`, `AsEncryptedArrayObject`, `AsEncryptedCollection`, `AsEnumArrayObject`, `AsEnumCollection`, `AsFluent`, `AsIntBool`, `AsStringable`, `Json`, `Attribute`.
- **Commandes Klinge** : `php klinge make:entity`, `php klinge make:observer`, `php klinge entity:show`.
- N'importez jamais `Illuminate\Database\Eloquent\*` — utilisez toujours `BlitzPHP\Wolke\*` et `BlitzPHP\Utilities\Iterable\Collection`.
