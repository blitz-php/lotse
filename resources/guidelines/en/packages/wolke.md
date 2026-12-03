## Wolke ORM (`blitz-php/wolke`)

- **Naming & Location**: ORM classes extend `BlitzPHP\Wolke\Entity` and live in `app/Entities/` (or `modules/<Mod>/Entities/`, `app/Entities/` in DDD). Query-Builder-only repositories extend `BlitzPHP\Database\Model` in `Models/`.
- **Attributes (`BlitzPHP\Wolke\Attributes\*`)**:
  - `#[Observe(UserObserver::class)]` / `#[ObservedBy]` (observers in `app/Observers/` are auto-discovered on `app:init`).
  - `#[Scope]`, `#[ScopedBy]`, `#[CollectedBy]`, `#[UseWolkeBuilder]`.
- **Relations & Casts**:
  - `hasOne`, `hasMany`, `belongsTo`, `belongsToMany(...)->using(...)->withPivot(...)`, `morphOne`, `morphMany`, `morphTo`.
  - Use `BlitzPHP\Wolke\SoftDeletes` for soft deletion (`onlyTrashed()`, `restore()`, `forceDelete()`).
  - Built-in casts (`BlitzPHP\Wolke\Casts\*`): `AsArrayObject`, `AsCollection`, `AsEncryptedArrayObject`, `AsEncryptedCollection`, `AsEnumArrayObject`, `AsEnumCollection`, `AsFluent`, `AsIntBool`, `AsStringable`, `Json`, `Attribute`.
- **Klinge commands**: `php klinge make:entity`, `php klinge make:observer`, `php klinge entity:show`.
- Never import `Illuminate\Database\Eloquent\*` — always use `BlitzPHP\Wolke\*` and `BlitzPHP\Utilities\Iterable\Collection`.
