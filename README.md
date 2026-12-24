<div align="center">
<h1>Healthcare App</h1>
<strong>Role-based appointment management prototype</strong>
<p>Laravel university project developed during an exchange semester in Riga.</p>
</div>

## Overview

A web application exploring the workflows of patients, doctors and administrators. It demonstrates authentication, role-specific dashboards, appointment management and user profiles.

**Academic prototype:** not a clinically validated product, not intended for real patient data or production use. Some workflows remain unfinished.

## Stack

Laravel 11 · PHP 8.2+ · Blade · Tailwind CSS · Vite · SQLite

## Getting started

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run build
php artisan serve
```

Open `http://localhost:8000`. Register a local test user. Optional demo seeds are for disposable development databases only; never use their sample credentials in production.

## Privacy

The original local database, `.env`, logs, and user records have been excluded. Use synthetic data for demonstrations. This repository does not establish a license for custom application code; dependencies retain their respective licenses.
