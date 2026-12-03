## Conventions de code & Qualité

- Ajoutez systématiquement `declare(strict_types=1);` en tête de chaque fichier PHP.
- Utilisez le typage strict PHP 8.2+ (scalaires, unions, nullables, types de retour `void` selon `BlitzPHP\CodingStandard\Blitz`).
- Gardez les contrôleurs légers : déléguez la logique métier aux `Services/`, la validation aux `DataValidation`, la persistance aux `Models/` ou `Entities/`, et la sérialisation API aux `Resource`.
- N'injectez jamais d'entrées utilisateur brutes dans du SQL (utilisez le Query Builder ou des requêtes préparées) ni dans les vues HTML (utilisez `esc()`).
- Exécutez les vérifications du projet lorsqu'elles sont configurées : `composer test` (Kahlan), `composer analyze` (PHPStan), `composer cs` / `composer cs:fix` (PHP-CS-Fixer).
