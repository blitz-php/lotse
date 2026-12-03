# Wolke ORM (`blitz-php/wolke`)

## Entities vs Models Convention
In BlitzPHP, ActiveRecord ORM classes extend `BlitzPHP\Wolke\Entity` and live in `app/Entities/` (while Query-Builder repositories live in `app/Models/`).

## Defining an Entity
```php
use BlitzPHP\Wolke\Attributes\ObservedBy;
use BlitzPHP\Wolke\Casts\AsIntBool;
use BlitzPHP\Wolke\Entity;
use BlitzPHP\Wolke\SoftDeletes;

#[ObservedBy(ArticleObserver::class)]
class Article extends Entity
{
    use SoftDeletes;

    protected string $table = 'articles';
    protected array $fillable = ['title', 'body', 'published'];
    protected array $casts = ['published' => AsIntBool::class];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
```

## Relations, Scopes, Casts & Observers
- Relations: `hasOne`, `hasMany`, `belongsTo`, `belongsToMany(...)->using(...)->withPivot(...)`, `hasOneThrough`, `hasManyThrough`, `morphOne`, `morphMany`, `morphTo`, `morphToMany`.
- Attributes: `#[Scope]`, `#[ScopedBy]`, `#[Observe]`, `#[ObservedBy]`, `#[CollectedBy]`, `#[UseWolkeBuilder]`.
- Observers placed in `app/Observers/` with `#[Observe(Article::class)]` are auto-discovered at `app:init`.
- Built-in casts: `Attribute`, `AsArrayObject`, `AsCollection`, `AsEncryptedArrayObject`, `AsEncryptedCollection`, `AsEnumArrayObject`, `AsEnumCollection`, `AsFluent`, `AsIntBool`, `AsStringable`, `Json`.
- Klinge commands: `php klinge make:entity`, `php klinge make:observer`, `php klinge entity:show`.
