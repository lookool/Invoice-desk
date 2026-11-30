# Invoice Desk
[![CI](https://github.com/lookool/Invoice-desk/actions/workflows/ci.yml/badge.svg)](https://github.com/lookool/Invoice-desk/actions/workflows/ci.yml)
A small, server-rendered invoicing workspace built with Laravel and SQLite. Manage billing contacts, catalog items, draft invoices, and payment status in a single local workspace.

## Preview

![Invoice Desk Dashboard](docs/dashboard.png)

## Features

- Customer and product/service management
- Multi-line invoices
- Integer-cent monetary calculations, percentage discounts and tax
- Draft → sent → paid workflow, with voiding
- Dashboard, invoice search, status filters and pagination
- Print-friendly invoices (browser Save as PDF)
- Responsive Blade templates with separate CSS and JavaScript

## Setup

Requires PHP 8.5, Composer 2, and Laravel's PHP extensions including PDO SQLite, mbstring and XML. From PowerShell in the repository root:

```powershell
composer install
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`. Only run the setup commands on a new installation; do not overwrite existing configuration or data. Commit the generated `composer.lock` for reproducible installs.

## Tests

```sh
php tests/calculator.php
composer test
```

## Architecture

Controllers validate requests and coordinate Eloquent models. The calculator is independent of Laravel and performs monetary arithmetic in integer cents, rounding discounts and taxes to the nearest cent. Invoice items snapshot descriptions and prices; the workspace uses USD only. Tax applies after discount.

## Scope

This is a local single-workspace portfolio application, not a hosted accounting platform. It has no authentication, tenant isolation, payment gateway, email delivery, or jurisdiction-specific tax compliance. Do not expose it to the public internet. Customer billing details are referenced from the live contact record; production invoicing would require immutable billing snapshots and additional concurrency controls.
