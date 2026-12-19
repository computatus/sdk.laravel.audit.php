<div></div>
<p align="center">
  <img src="assets/img/logo.svg" height="140" alt="Computatus Laravel Audit">
</p>
<div></div>

<p align="center">
  <img src="https://img.shields.io/badge/status-in%20development-orange.svg" alt="Status">
  <img src="https://img.shields.io/badge/PHP-%3E%3D%208.4-777BB4.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20.svg" alt="Laravel Version">
</p>

<p align="center">
  <a href="README.md">
    <img src="https://flagcdn.com/40x30/us.png" width="28" height="21" alt="English">
  </a>
  &nbsp;&nbsp;
  <a href="docs/README.pt-BR.md">
    <img src="https://flagcdn.com/40x30/br.png" width="28" height="21" alt="Português (Brasil)">
  </a>
  &nbsp;&nbsp;
  <a href="docs/README.es-ES.md">
    <img src="https://flagcdn.com/40x30/es.png" width="28" height="21" alt="Español">
  </a>
</p>

## About Computatus Laravel Audit

> **Note:** This repository contains the Audit package of the Computatus SDK. It is meant to be installed as a dependency of Laravel applications, not used as a standalone application.

**Computatus Laravel Audit** is the auditing package of the Computatus SDK for Laravel applications. Its goal is to keep a history of changes made to Eloquent models, making it possible to understand who changed what, when and from where, and helping to spot discrepancies, anomalies or suspicious activity.

This project is based on [Laravel Auditing](https://laravel-auditing.com/) ([owen-it/laravel-auditing](https://github.com/owen-it/laravel-auditing)), an open source auditing package for Laravel, and builds on its concepts and usage.

> ⚠️ **Early stage project.** The API, structure and requirements described below may still change.

## Learning

Installation, configuration and usage documentation will be added as the package 
evolves. For now, this README is the main reference for the project.

The package uses the `Computatus\Sdk\Laravel\Audit` namespace, autoloaded from `src/`.

Since the package builds on Laravel's Auditing, see also the official
documentation:

- [Laravel Auditing Documentation](https://laravel-auditing.com/)
- [Laravel Documentation](https://laravel.com/docs)
- [Package Development](https://laravel.com/docs/packages)

Repository: [computatus/sdk.laravel.audit.php](https://github.com/computatus/sdk.laravel.audit.php)

## Testing

Tests are written with [Pest](https://pestphp.com/) on top of
[Orchestra Testbench](https://github.com/orchestral/testbench),
and run against SQLite and PostgreSQL:

```bash
composer pest:run          # SQLite, then PostgreSQL
composer pest:run:sqlite   # SQLite in memory
composer pest:run:pgsql    # PostgreSQL in Docker (started and removed by the script)
```

## Version Information

The package is being built for **Laravel 13** and requires **PHP 8.4 or higher**.

Version | Illuminate      | Status                    | PHP Version
:-------|:----------------|:--------------------------|:-------------
0.x     | 13.x            | In development :construction: | > = 8.4

## Contributing

Contributions from the team are welcome. Create a branch from `master`, 
make your changes and open a merge/pull request for review.

## Credits

- Based on [Laravel Auditing](https://github.com/owen-it/laravel-auditing), by [owen-it](https://github.com/owen-it) and [its contributors](https://github.com/owen-it/laravel-auditing/graphs/contributors)

## Code of Conduct

Be respectful and constructive in issues, reviews and discussions.
Laravel's [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct)
is a good reference for what is expected.

## Security Vulnerabilities

If you discover a security vulnerability please do not open a public issue.
Report it directly to the Computatus team so it can be addressed promptly.

## License

**Computatus Laravel Audit** is open source software licensed under 
the [MIT LICENSE](LICENSE.md), the same license as Laravel Auditing.
