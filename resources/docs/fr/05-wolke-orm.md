# Wolke ORM (`blitz-php/wolke`)

## Convention Entités vs Modèles
Dans BlitzPHP, les classes ORM ActiveRecord étendent `BlitzPHP\Wolke\Entity` et résident dans `app/Entities/` (tandis que les repositories Query Builder résident dans `app/Models/`).

## Définir une Entité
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
- Relations : `hasOne`, `hasMany`, `belongsTo`, `belongsToMany(...)->using(...)->withPivot(...)`, `hasOneThrough`, `hasManyThrough`, `morphOne`, `morphMany`, `morphTo`, `morphToMany`.
- Attributs : `#[Scope]`, `#[ScopedBy]`, `#[Observe]`, `#[ObservedBy]`, `#[CollectedBy]`, `#[UseWolkeBuilder]`.
- Les observers dans `app/Observers/` annotés avec `#[Observe(Article::class)]` sont auto-découverts à `app:init`.
- Casts intégrés : `Attribute`, `AsArrayObject`, `AsCollection`, `AsEncryptedArrayObject`, `AsEncryptedCollection`, `AsEnumArrayObject`, `AsEnumCollection`, `AsFluent`, `AsIntBool`, `AsStringable`, `Json`.
- Commandes Klinge : `php klinge make:entity`, `php klinge make:observer`, `php klinge entity:show`.
