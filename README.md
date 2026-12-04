# specsnl/laravel-acme

The laravel-acme package for Laravel.

## Installation

You can install the package via composer:

```bash
composer require specsnl/laravel-acme
```

### Publish the config file

Run the following command to publish the config file:

```bash
php artisan vendor:publish --tag="acme-config"
```

## Local development

### Requirements

- [Docker](https://www.docker.com/products/docker-desktop) (macOS users should prefer
  [OrbStack](https://orbstack.dev/download))
- [Task](https://taskfile.dev/installation/)

Everything runs in Docker through [Task](https://taskfile.dev/). Run `task --list` for all tasks. To get started:

- `task composer:install` — install the Composer dependencies
- `task checkall` — run all checks: lint, code style, static analysis, tests and the markdown style
- `task composer:script:test` — run the PHPUnit tests (any Composer script works, e.g. `composer:script:fixstyle`)
- `task shell` — open a bash shell in the PHP container
- `task tinker` — start a Tinker shell in the Testbench application
- `task down` — remove the containers and volumes

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
