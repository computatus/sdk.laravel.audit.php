<p align="center">
    <img width="130" src="../assets/img/logo.svg" alt="Computatus Laravel Audit">
</p>

<p align="center">
    <img src="https://img.shields.io/badge/estado-en%20desarrollo-orange.svg" alt="Status">
    <img src="https://img.shields.io/badge/PHP-%3E%3D%208.3-777BB4.svg" alt="PHP Version">
    <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20.svg" alt="Laravel Version">
</p>

<p align="center">
    <a href="../README.md"><img src="https://flagcdn.com/40x30/us.png" width="28" height="21" alt="English"></a>&nbsp;&nbsp;<a href="README.pt-BR.md"><img src="https://flagcdn.com/40x30/br.png" width="28" height="21" alt="Português (Brasil)"></a>&nbsp;&nbsp;<a href="README.es-ES.md"><img src="https://flagcdn.com/40x30/es.png" width="28" height="21" alt="Español"></a>
</p>
<br>

**Computatus Laravel Audit** es el paquete de auditoría del Computatus SDK para aplicaciones Laravel. Su objetivo es mantener un historial de los cambios realizados en los modelos Eloquent, permitiendo entender quién cambió qué, cuándo y desde dónde, y ayudando a identificar discrepancias, anomalías o actividades sospechosas.

La idea es que auditar un modelo sea sencillo (por ejemplo, agregando un trait) y que consultar el historial auditado sea igual de directo, para que los datos puedan mostrarse y analizarse de diferentes formas.

Este proyecto está basado en [Laravel Auditing](https://laravel-auditing.com/) ([owen-it/laravel-auditing](https://github.com/owen-it/laravel-auditing)), un paquete open source de auditoría para Laravel, y parte de sus conceptos y de su forma de uso.

> ⚠️ **Proyecto en fase inicial.** La API, la estructura y los requisitos descritos a continuación aún pueden cambiar.

## Documentación

La documentación de instalación, configuración y uso se agregará a medida que el paquete evolucione. Por ahora, este README es la referencia principal del proyecto.

Repositorio: [computatus/sdk.laravel.audit.php](https://github.com/computatus/sdk.laravel.audit.php)

## Información de versiones

El paquete se desarrollará para **Laravel 13** y requiere **PHP 8.3 o superior**, la versión mínima soportada por Laravel 13.

Versión | Illuminate      | Estado                    | Versión de PHP
:-------|:----------------|:--------------------------|:-------------
0.x     | 13.x            | En desarrollo :construction: | > = 8.3

## Contribuir

Las contribuciones del equipo son bienvenidas. Crea una rama a partir de `master`, realiza tus cambios y abre un merge/pull request para revisión.

## Créditos

- Equipo Computatus
- Basado en [Laravel Auditing](https://github.com/owen-it/laravel-auditing), de [owen-it](https://github.com/owen-it) y [sus contribuidores](https://github.com/owen-it/laravel-auditing/graphs/contributors)

## Licencia

**Computatus Laravel Audit** es software open source licenciado bajo la [MIT LICENSE](../LICENSE.md), la misma licencia de Laravel Auditing.
