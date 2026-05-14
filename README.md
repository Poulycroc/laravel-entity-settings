# Laravel Entity Settings

A polymorphic settings system for Laravel Eloquent models. Attach key-value settings to any model using a single `entity_settings` table.

## Installation

Add the repository to your `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/Poulycroc/laravel-entity-settings"
    }
  ]
}
```

Then require the package:

```bash
composer require poulycroc/laravel-entity-settings:dev-main
```

Run the migration:

```bash
php artisan migrate
```

## Usage

### Basic usage

Add the `HasSettings` trait to any Eloquent model:

```php
use Poulycroc\EntitySettings\HasSettings;

class User extends Model
{
    use HasSettings;
}
```

```php
$user->setSetting('theme', 'dark');
$user->getSetting('theme'); // 'dark'
$user->getSettings();       // ['theme' => 'dark']
```

### With schema validation

Implement `HasSettingsContract` to enforce allowed keys and define defaults:

```php
use Poulycroc\EntitySettings\HasSettings;
use Poulycroc\EntitySettings\HasSettingsContract;

class User extends Model implements HasSettingsContract
{
    use HasSettings;

    public function settingsSchema(): array
    {
        return [
            'theme' => ['default' => 'light'],
            'notifications_enabled' => ['default' => true],
        ];
    }
}
```

- `getSetting('theme')` returns `'light'` if no value has been set
- `setSetting('unknown_key', 'value')` throws `InvalidArgumentException`

## License

MIT
