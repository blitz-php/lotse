## Parametres (`blitz-php/parametres`)

- **Helper name**: Always use `parametre(...)` (French spelling, NOT `setting()`).
- **Mandatory dot notation**: Keys MUST contain at least one dot (`'file.property'`, e.g. `'app.site_name'`). Missing entries fall back automatically to `config($file)`.
- **Critical read vs write trap**:
  - `parametre('app.foo')` (1 argument) **reads** the setting.
  - `parametre('app.foo', null)` (2 arguments) **writes** `null`!
  - To pass a default value on read, use `service('parametres')->get('app.foo', default: 'bar')`.
- Handlers: `FileHandler` (default), `JsonHandler`, `DatabaseHandler`, `ArrayHandler`. Clear cache with `php klinge parametres:clear`.
