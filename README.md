# Ledger — Client & Invoice Manager

A client and invoice management app: clients, invoices with line items, payment status, totals and a print-ready invoice view.

This repository hosts the **live UI preview** (GitHub Pages) of the app, so the interface can be clicked through without running PHP.

## What it shows

- Sign-in screen with the app shell (sidebar, top bar, account menu)
- Dashboard: collected, outstanding and overdue totals plus recent invoices
- Invoices: full list, status badges (paid, unpaid, overdue), mark as paid
- Clients: list with total invoiced per client, and an add-client form
- Invoice detail: billed-to / from blocks, line items, subtotal and total, print to PDF

## Planned Laravel implementation

The production version is a Laravel 11 application:

| Layer | Choice |
| --- | --- |
| Auth | Laravel Breeze (session auth) plus Sanctum tokens for the API |
| Data | MySQL, migrations and seeders |
| Models | `Client`, `Invoice`, `InvoiceItem` with Eloquent relationships |
| Access | Policies so a user only sees their own clients and invoices |
| API | `/api/clients`, `/api/invoices` as JSON resources |
| Views | Blade components with Tailwind CSS |
| Output | Invoice PDF export and print stylesheet |

## Demo credentials

`admin@ledger.test` / `password` — the sign-in form is pre-filled.

Data in this preview is stored in the browser only.

## Built by

Muhammad Maavia — [portfolio](https://muhammadmaavia06-cyber.github.io/portfolio/) · [GitHub](https://github.com/muhammadmaavia06-cyber)
