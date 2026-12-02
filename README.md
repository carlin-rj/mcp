<p align="center">
    <img alt="Laravel MCP Logo Light Mode" src="/art/logo-light-mode.svg#gh-light-mode-only"/>
    <img alt="Laravel MCP Logo Dark Mode" src="/art/logo-dark-mode.svg#gh-dark-mode-only"/>
</p>

<p align="center">
<a href="https://github.com/carlin-rj/mcp/actions/workflows/compat-tests.yml"><img src="https://github.com/carlin-rj/mcp/actions/workflows/compat-tests.yml/badge.svg?branch=compat%2Flaravel-8-11" alt="Compat Tests"></a>
<a href="https://packagist.org/packages/carlin/laravel-mcp"><img src="https://img.shields.io/packagist/dt/carlin/laravel-mcp" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/carlin/laravel-mcp"><img src="https://img.shields.io/packagist/v/carlin/laravel-mcp" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/carlin/laravel-mcp"><img src="https://img.shields.io/packagist/l/carlin/laravel-mcp" alt="License"></a>
</p>

## Introduction

`carlin/laravel-mcp` is a drop-in compatibility fork of [`laravel/mcp`](https://github.com/laravel/mcp) supporting **PHP 8.1+** and **Laravel 8.77+, 9.x, 10.x, 11.x, 12.x, and 13.x**, while keeping identical `Laravel\Mcp\*` namespaces and declaring `"replace": { "laravel/mcp": "self.version" }`.

Laravel MCP allows you to rapidly build MCP servers for your Laravel applications. MCP servers allow AI clients to interact with your Laravel application through the [Model Context Protocol](https://modelcontextprotocol.io/docs/getting-started/intro).

## Laravel 8–13 Compatibility & Installation

```bash
composer require carlin/laravel-mcp
```

- Preserves the exact `Laravel\Mcp\*` namespaces, service provider, and Artisan commands so upgrading back to official `laravel/mcp` on Laravel 12/13 requires zero code changes.
- Pairs cleanly with [`carlin/laravel-ai`](https://github.com/carlin-rj/ai) (`composer require carlin/laravel-ai`).
- See [COMPAT.md](COMPAT.md) for full compatibility matrix and polyfill details.

## Official Documentation

Documentation for Laravel MCP can be found on the [Laravel website](https://laravel.com/docs/mcp).

## Contributing

Thank you for considering contributing to Laravel MCP! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

Please review [our security policy](https://github.com/laravel/mcp/security/policy) on how to report security vulnerabilities.

## License

Laravel MCP is open-sourced software licensed under the [MIT license](LICENSE.md).
