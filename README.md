# Ledger — Client & Invoice Manager

A client and invoice management app: clients, invoices with line items, payment status, totals and a print-ready invoice view.

**Live UI preview:** https://muhammadmaavia06-cyber.github.io/ledger-invoice-manager/?demo

The preview is the front end of the app, running as a static page so the interface can be clicked through without a PHP host. The Laravel source that powers it in production is in [`laravel/`](laravel).

## Live preview features

- Sign-in screen and app shell (sidebar, top bar, account menu)
- Dashboard: collected, outstanding and overdue totals, recent invoices
- Invoices: full list, status badges (paid, unpaid, overdue), mark as paid
- Clients: list with total invoiced per client, add-client form
- Invoice detail: billed-to / from blocks, line items, subtotal, print to PDF

Demo credentials: `admin@ledger.test` / `password`. Data is stored in the browser only.

## Laravel application (`laravel/`)

| Layer | Implementation |
| --- | --- |
| Framework | Laravel 11, PHP 8.2+ |
| Auth | Laravel Breeze (session) and Sanctum tokens for the API |
| Data | MySQL, migrations for `clients`, `invoices`, `invoice_items` |
| Models | `Client`, `Invoice`, `InvoiceItem` with Eloquent relationships and a `recalculateTotal()` helper |
| Controllers | `DashboardController`, `InvoiceController` (index, store, show, markPaid), `ClientController` |
| Validation | Request validation with ownership checks (`Rule::exists(...)->where('user_id', ...)`) |
| Transactions | Invoice and line items created inside `DB::transaction` |
| API | `/api/clients`, `/api/invoices`, `/api/invoices/{id}` behind `auth:sanctum` |

### Running it locally

```bash
cd laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The Laravel app is not deployed publicly here: it needs a PHP host with MySQL. The UI preview above runs without one.

## Built by

Muhammad Maavia — [portfolio](https://muhammadmaavia06-cyber.github.io/portfolio/) · [GitHub](https://github.com/muhammadmaavia06-cyber)
