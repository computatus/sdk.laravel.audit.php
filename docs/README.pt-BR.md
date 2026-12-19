<p align="center">
  <img src="../assets/img/logo.svg" height="140" alt="Computatus Laravel Audit">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/status-em%20desenvolvimento-orange.svg" alt="Status">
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

## Sobre o Computatus Laravel Audit

> **Nota:** Este repositório contém o pacote de auditoria do Computatus SDK. Ele deve ser instalado como dependência de aplicações Laravel, e não usado como uma aplicação independente.

O **Computatus Laravel Audit** é o pacote de auditoria do Computatus SDK para aplicações Laravel. O objetivo é registrar o histórico de alterações dos models Eloquent, permitindo entender quem mudou o quê, quando e de onde, e ajudando a identificar divergências, anomalias ou atividades suspeitas.

Este projeto é baseado no [Laravel Auditing](https://laravel-auditing.com/) ([owen-it/laravel-auditing](https://github.com/owen-it/laravel-auditing)), pacote open source de auditoria para Laravel, e parte dos seus conceitos e da sua forma de uso.

> ⚠️ **Projeto em fase inicial.** A API, a estrutura e os requisitos descritos abaixo ainda podem mudar.

## Aprendizado

A documentação de instalação, configuração e uso será adicionada conforme o pacote
evoluir. Por enquanto, este README é a referência principal do projeto.

O pacote usa o namespace `Computatus\Sdk\Laravel\Audit`, carregado automaticamente a partir de `src/`.

Como o pacote se baseia no Laravel Auditing, consulte também a documentação oficial:

- [Documentação do Laravel Auditing](https://laravel-auditing.com/)
- [Documentação do Laravel](https://laravel.com/docs)
- [Desenvolvimento de pacotes](https://laravel.com/docs/packages)

Repositório: [computatus/sdk.laravel.audit.php](https://github.com/computatus/sdk.laravel.audit.php)

## Testes

Os testes são escritos com [Pest](https://pestphp.com/) sobre o
[Orchestra Testbench](https://github.com/orchestral/testbench)
e executados em SQLite e PostgreSQL:

```bash
composer pest:run          # SQLite e, em seguida, PostgreSQL
composer pest:run:sqlite   # SQLite em memória
composer pest:run:pgsql    # PostgreSQL no Docker (iniciado e removido pelo script)
```

## Informações de versão

O pacote está sendo desenvolvido para o **Laravel 13** e exige **PHP 8.4 ou superior**.

Versão  | Illuminate      | Status                    | Versão do PHP
:-------|:----------------|:--------------------------|:-------------
0.x     | 13.x            | Em desenvolvimento :construction: | > = 8.4

## Contribuindo

Contribuições do time são bem-vindas. Crie uma branch a partir da `master`,
faça suas alterações e abra um merge/pull request para revisão.

## Créditos

- Baseado no [Laravel Auditing](https://github.com/owen-it/laravel-auditing), de [owen-it](https://github.com/owen-it) e [seus contribuidores](https://github.com/owen-it/laravel-auditing/graphs/contributors)

## Código de conduta

Seja respeitoso e construtivo em issues, revisões e discussões.
O [Código de Conduta](https://laravel.com/docs/contributions#code-of-conduct) do Laravel
é uma boa referência do que se espera.

## Vulnerabilidades de segurança

Se você descobrir uma vulnerabilidade de segurança, não abra uma issue pública.
Comunique-a diretamente ao time Computatus para que seja tratada com rapidez.

## Licença

O **Computatus Laravel Audit** é software open source licenciado sob
a [MIT LICENSE](../LICENSE.md), a mesma licença do Laravel Auditing.
