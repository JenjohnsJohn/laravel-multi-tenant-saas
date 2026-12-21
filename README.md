# laravel-multi-tenant-saas

Scope an invoice lookup to a trusted Laravel tenant.

## Run and test

Use a clean checkout. CI runs the same commands.

```sh
composer install --no-interaction --no-plugins --no-scripts
php test.php
```

## Example

Use PHP 8.3 and Composer. In an authenticated Laravel controller, pass a collection of invoices, the tenant ID from verified membership and the route ID to `invoice($rows, 7, 42)`. A matching record returns only its ID and total. Missing and foreign records both return null.

## Limitations

An Illuminate Collections component for integration into Laravel. Load only authorized rows in the database, add a compound unique constraint and apply policies before returning financial data.

[Contribute](CONTRIBUTING.md) · [Security](SECURITY.md) · [MIT](LICENSE)
