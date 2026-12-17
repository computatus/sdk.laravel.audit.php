<p align="center">
    <img width="130" src="../assets/img/logo.svg" alt="Computatus Laravel Audit">
</p>

<p align="center">
    <img src="https://img.shields.io/badge/status-em%20desenvolvimento-orange.svg" alt="Status">
    <img src="https://img.shields.io/badge/PHP-%3E%3D%208.3-777BB4.svg" alt="PHP Version">
    <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20.svg" alt="Laravel Version">
</p>

<p align="center">
    <a href="../README.md"><img src="https://flagcdn.com/40x30/us.png" width="28" height="21" alt="English"></a>&nbsp;&nbsp;<a href="README.pt-BR.md"><img src="https://flagcdn.com/40x30/br.png" width="28" height="21" alt="Português (Brasil)"></a>&nbsp;&nbsp;<a href="README.es-ES.md"><img src="https://flagcdn.com/40x30/es.png" width="28" height="21" alt="Español"></a>
</p>
<br>

O **Computatus Laravel Audit** é o pacote de auditoria do Computatus SDK para aplicações Laravel. O objetivo é registrar o histórico de alterações dos models Eloquent, permitindo entender quem mudou o quê, quando e de onde, e ajudando a identificar divergências, anomalias ou atividades suspeitas.

A ideia é que auditar um model seja simples (por exemplo, adicionando um trait) e que consultar o histórico auditado seja igualmente direto, para que os dados possam ser exibidos e analisados de várias formas.

Este projeto é baseado no [Laravel Auditing](https://laravel-auditing.com/) ([owen-it/laravel-auditing](https://github.com/owen-it/laravel-auditing)), pacote open source de auditoria para Laravel, e parte dos seus conceitos e da sua forma de uso.

> ⚠️ **Projeto em fase inicial.** A API, a estrutura e os requisitos descritos abaixo ainda podem mudar.

## Documentação

A documentação de instalação, configuração e uso será adicionada conforme o pacote evoluir. Por enquanto, este README é a referência principal do projeto.

Repositório: [computatus/sdk.laravel.audit.php](https://github.com/computatus/sdk.laravel.audit.php)

## Informações de versão

O pacote será desenvolvido para o **Laravel 13** e exige **PHP 8.3 ou superior**, a versão mínima suportada pelo Laravel 13.

Versão  | Illuminate      | Status                    | Versão do PHP
:-------|:----------------|:--------------------------|:-------------
0.x     | 13.x            | Em desenvolvimento :construction: | > = 8.3

## Contribuindo

Contribuições do time são bem-vindas. Abra uma branch a partir da `master`, faça suas alterações e envie um merge/pull request para revisão.

## Créditos

- Time Computatus
- Baseado no [Laravel Auditing](https://github.com/owen-it/laravel-auditing), de [owen-it](https://github.com/owen-it) e [seus contribuidores](https://github.com/owen-it/laravel-auditing/graphs/contributors)

## Licença

O **Computatus Laravel Audit** é software open source licenciado sob a [MIT LICENSE](../LICENSE.md), a mesma licença do Laravel Auditing.
