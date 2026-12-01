# Laravel Rust Tenancy

This repository scaffolds a Laravel package with a standalone Rust library crate. The service provider is declared for Laravel package discovery. Tenant resolution, persistence, and the interface between PHP and Rust are open design decisions. Spatie's Laravel Multitenancy package is a candidate for the Laravel integration.

## Local development

The Composer package targets Laravel 12 and 13. Use PHP 8.2 or later for Laravel 12 and PHP 8.3 or later for Laravel 13. The Rust crate uses the 2024 edition (Rust 1.85 or later).

```sh
composer validate --strict
composer install
composer test
cargo test --locked --manifest-path rust/Cargo.toml
```

The PHP tests check that Laravel can register the service provider and that Composer declares it for package discovery. The Cargo command compiles the standalone crate.

## License

[MIT](LICENSE)
