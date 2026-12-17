<p align="center">
    <img width="130" src="assets/img/logo.svg" alt="Computatus Laravel Audit">
</p>

<p align="center">
    <img src="https://img.shields.io/badge/status-in%20development-orange.svg" alt="Status">
    <img src="https://img.shields.io/badge/PHP-%3E%3D%208.3-777BB4.svg" alt="PHP Version">
    <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20.svg" alt="Laravel Version">
</p>

<p align="center">
    <a href="README.md"><img src="https://flagcdn.com/40x30/us.png" width="28" height="21" alt="English"></a>&nbsp;&nbsp;<a href="docs/README.pt-BR.md"><img src="https://flagcdn.com/40x30/br.png" width="28" height="21" alt="Português (Brasil)"></a>&nbsp;&nbsp;<a href="docs/README.es-ES.md"><img src="https://flagcdn.com/40x30/es.png" width="28" height="21" alt="Español"></a>
</p>
<br>

**Computatus Laravel Audit** is the auditing package of the Computatus SDK for Laravel applications. Its goal is to keep a history of changes made to Eloquent models, making it possible to understand who changed what, when and from where, and helping to spot discrepancies, anomalies or suspicious activity.

The idea is that auditing a model should be simple (for example, by adding a trait) and that retrieving the audited history should be just as straightforward, so the data can be displayed and analyzed in different ways.

This project is based on [Laravel Auditing](https://laravel-auditing.com/) ([owen-it/laravel-auditing](https://github.com/owen-it/laravel-auditing)), an open source auditing package for Laravel, and builds on its concepts and usage.

> ⚠️ **Early stage project.** The API, structure and requirements described below may still change.

## Documentation

Installation, configuration and usage documentation will be added as the package evolves. For now, this README is the main reference for the project.

Repository: [computatus/sdk.laravel.audit.php](https://github.com/computatus/sdk.laravel.audit.php)

## Version Information

The package is being built for **Laravel 13** and requires **PHP 8.3 or higher**, the minimum version supported by Laravel 13.

Version | Illuminate      | Status                    | PHP Version
:-------|:----------------|:--------------------------|:-------------
0.x     | 13.x            | In development :construction: | > = 8.3

## Contributing

Contributions from the team are welcome. Create a branch from `master`, make your changes and open a merge/pull request for review.

## Credits

- Computatus Team
- Based on [Laravel Auditing](https://github.com/owen-it/laravel-auditing), by [owen-it](https://github.com/owen-it) and [its contributors](https://github.com/owen-it/laravel-auditing/graphs/contributors)

## License

**Computatus Laravel Audit** is open source software licensed under the [MIT LICENSE](LICENSE.md), the same license as Laravel Auditing.
