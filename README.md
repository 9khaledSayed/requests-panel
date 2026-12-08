# Requests Panel

An approval request workflow for internal teams. Requests are submitted with a title and description, then approved or rejected from a Filament admin panel with a decision note.

**Stack:** PHP 8.2+, Laravel 12, Filament 4, MySQL (or any database Laravel supports), Vite, Pest 4

## Features

- Create, list, edit and review approval requests in the Filament admin panel, with approve and reject actions in the table.
- Three states, defined as a PHP enum: `pending`, `approved`, `rejected`.
- Approve and reject actions on the model. Only pending requests can change state; any other transition throws a `RuntimeException`.
- Each decision stores a decision note and a `decided_at` timestamp.
- Once a request is decided, its title and description are locked in the form.
- Query scopes `pending()`, `approved()` and `rejected()` on `ApprovalRequest`.

## Project structure

```
app/
├── Enums/StatusEnum.php                      # pending / approved / rejected
├── Models/ApprovalRequest.php                # fillable fields, casts, scopes, approve() and reject()
├── Filament/Resources/ApprovalRequests/      # Filament resource: pages, table and form schema
└── Providers/Filament/AdminPanelProvider.php # admin panel configuration
database/migrations/
└── 2025_12_18_150234_create_approval_requests_table.php
```

## Getting started

Requirements: PHP 8.2+, Composer, Node.js and npm, and a database (MySQL is configured by default).

```bash
git clone https://github.com/9khaledSayed/requests-panel.git
cd requests-panel
composer run setup      # installs dependencies, creates .env, generates the app key, runs migrations, builds assets
```

Or step by step:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

Then open `http://127.0.0.1:8000`. The Filament admin panel is at `/admin`.

## Configuration

Copy `.env.example` to `.env` and set the database block. Placeholder values are shown below; never commit real credentials.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=requests_panel
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

## Testing

```bash
php artisan test
```

The test suite currently contains the default Laravel example tests. The approval logic is the first thing I would cover next with feature tests for the approve and reject transitions.

## Domain notes

`ApprovalRequest::approve()` and `reject()` check the current status before changing it, so a decided request cannot be decided again. Both methods save the decision note and the decision time in one step.
