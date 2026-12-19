<p align="center">
  <img src="../assets/img/logo.svg" height="140" alt="Computatus Laravel Audit">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/estado-en%20desarrollo-orange.svg" alt="Status">
  <img src="https://img.shields.io/badge/PHP-%3E%3D%208.4-777BB4.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20.svg" alt="Laravel Version">
</p>

<p align="center">
  <a href="../README.md">
    <img src="https://flagcdn.com/40x30/us.png" width="28" height="21" hspace="4" alt="English">
  </a>
  <a href="README.pt-BR.md">
    <img src="https://flagcdn.com/40x30/br.png" width="28" height="21" hspace="4" alt="Português (Brasil)">
  </a>
  <a href="README.es-ES.md">
    <img src="https://flagcdn.com/40x30/es.png" width="28" height="21" hspace="4" alt="Español">
  </a>
</p>

## Acerca de Computatus Laravel Audit

> **Nota:** Este repositorio contiene el paquete de auditoría del Computatus SDK. Está pensado para instalarse como dependencia de aplicaciones Laravel, no para usarse como una aplicación independiente.

**Computatus Laravel Audit** es el paquete de auditoría del Computatus SDK para aplicaciones Laravel. Su objetivo es mantener un historial de los cambios realizados en los modelos Eloquent, permitiendo entender quién cambió qué, cuándo y desde dónde, y ayudando a identificar discrepancias, anomalías o actividades sospechosas.

Este proyecto está basado en [Laravel Auditing](https://laravel-auditing.com/) ([owen-it/laravel-auditing](https://github.com/owen-it/laravel-auditing)), un paquete open source de auditoría para Laravel, y parte de sus conceptos y de su forma de uso.

> ⚠️ **Proyecto en fase inicial.** La API, la estructura y los requisitos descritos a continuación aún pueden cambiar.

## Aprendizaje

La documentación de instalación, configuración y uso se agregará a medida que el paquete
evolucione. Por ahora, este README es la referencia principal del proyecto.

El paquete usa el namespace `Computatus\Sdk\Laravel\Audit`, cargado automáticamente desde `src/`.

Como el paquete se basa en Laravel Auditing, consulta también la documentación oficial:

- [Documentación de Laravel Auditing](https://laravel-auditing.com/)
- [Documentación de Laravel](https://laravel.com/docs)
- [Desarrollo de paquetes](https://laravel.com/docs/packages)

Repositorio: [computatus/sdk.laravel.audit.php](https://github.com/computatus/sdk.laravel.audit.php)

## Pruebas

Las pruebas están escritas con [Pest](https://pestphp.com/) sobre
[Orchestra Testbench](https://github.com/orchestral/testbench)
y se ejecutan en SQLite y PostgreSQL:

```bash
composer pest:run          # SQLite y, después, PostgreSQL
composer pest:run:sqlite   # SQLite en memoria
composer pest:run:pgsql    # PostgreSQL en Docker (iniciado y eliminado por el script)
```

## Información de versiones

El paquete se está desarrollando para **Laravel 13** y requiere **PHP 8.4 o superior**.

Versión | Illuminate      | Estado                    | Versión de PHP
:-------|:----------------|:--------------------------|:-------------
0.x     | 13.x            | En desarrollo :construction: | > = 8.4

## Contribuir

Las contribuciones del equipo son bienvenidas. Crea una rama a partir de `master`,
realiza tus cambios y abre un merge/pull request para revisión.

## Créditos

- Basado en [Laravel Auditing](https://github.com/owen-it/laravel-auditing), de [owen-it](https://github.com/owen-it) y [sus contribuidores](https://github.com/owen-it/laravel-auditing/graphs/contributors)

## Código de conducta

Sé respetuoso y constructivo en issues, revisiones y discusiones.
El [Código de Conducta](https://laravel.com/docs/contributions#code-of-conduct) de Laravel
es una buena referencia de lo que se espera.

## Vulnerabilidades de seguridad

Si descubres una vulnerabilidad de seguridad, no abras un issue público.
Comunícala directamente al equipo de Computatus para que se atienda con rapidez.

## Licencia

**Computatus Laravel Audit** es software open source licenciado bajo
la [MIT LICENSE](../LICENSE.md), la misma licencia de Laravel Auditing.
