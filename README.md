# A filamentphp plugin for creating and displaying beautiful release note / changelog pages

[![Latest Version on Packagist](https://img.shields.io/packagist/v/meetplume/filament-release-notes.svg?style=flat-square)](https://packagist.org/packages/meetplume/filament-release-notes)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/meetplume/filament-release-notes/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/meetplume/filament-release-notes/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/meetplume/filament-release-notes/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/meetplume/filament-release-notes/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/meetplume/filament-release-notes.svg?style=flat-square)](https://packagist.org/packages/meetplume/filament-release-notes)


## Installation

You can install the package via composer:

```bash
composer require meetplume/filament-release-notes
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="filament-release-notes-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="filament-release-notes-config"
```

This is the contents of the published config file:

```php
use Plume\FilamentReleaseNotes\Models\ReleaseNote;
use Plume\FilamentReleaseNotes\Policies\ReleaseNotePolicy;
use Plume\FilamentReleaseNotes\Resources\ReleaseNoteResource;

return [
    'models' => [
        'ReleaseNote' => ReleaseNote::class,
    ],
    'policies' => [
        'ReleaseNote' => ReleaseNotePolicy::class,
    ],
    'resources' => [
        'ReleaseNoteResource' => ReleaseNoteResource::class,
    ],
    'can_manage' => true,
    'version_badge_in_admin' => false,
    'version_badge_in_frontend' => false,
    'slug' => 'changelog',
    'has_page' => true,
    'per_page' => 50,
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="filament-release-notes-views"
```

## Usage

```php
$filamentReleaseNotes = new Plume\FilamentReleaseNotes();
echo $filamentReleaseNotes->echoPhrase('Hello, Plume!');
```

## Testing

```bash
composer test
```

## Credits

- [CharlieEtienne](https://github.com/CharlieEtienne)
- [Nicepants](https://github.com/mark-nicepants)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
