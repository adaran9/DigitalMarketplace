# DigiMart

A marketplace for digital products (themes, templates, scripts, plugins). A demo project built with Laravel 12, Blade, Bootstrap and vanilla JavaScript.

## Features

- Catalogue with live filters (category, search, rating, price, sorting) that update the results without a page reload
- In-place navigation: header and footer stay loaded, only the page content is swapped
- Cart, checkout and simulated card payments; optional Stripe Checkout in test mode
- Wallet: top-ups, paying orders from the balance, author withdrawals (IBAN or PayPal)
- Authors are verified: users apply, an admin approves or rejects with a note
- 75% of every sale goes to the author's wallet, 25% is the platform commission
- Reviews from verified buyers only; product ratings and sales counts come from real orders
- Sales analytics for admins and authors: KPIs vs the previous period, interactive chart, top products
- Newsletter with confirmation email, unsubscribe link and a weekly digest
- Admin area: product moderation and featuring, orders, users, author applications, withdrawals, platform revenue, messages, newsletter
- English / Romanian, responsive down to 375 px, transactional emails (Mailpit locally)

## Run it locally

Requirements: PHP 8.4, Composer, Node 22+, MySQL 8 (the analytics use MySQL date functions).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# in .env: DB_CONNECTION=mysql plus DB_HOST / DB_PORT / DB_DATABASE / DB_USERNAME / DB_PASSWORD
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. Emails go to Mailpit (`MAIL_PORT=1025`, inbox at http://localhost:8025).

## Demo accounts

| Email | Password | Role |
|---|---|---|
| admin@admin.com | admin123 | Admin (sign in at `/admin/login`) |
| author@author.com | author123 | Author |
| user@user.com | user123 | Buyer |

Seeded authors and buyers use the password `password`.

Test cards for the simulated payments: `4242 4242 4242 4242` is approved, `4000 0000 0000 0002` is declined. Set `PAYMENT_DRIVER=stripe` and an `sk_test_` key to use Stripe Checkout instead.

## Tests

The tests run on a separate MySQL database, `DigitalMarketplace_test` (create it once; it is set in `phpunit.xml`).

```bash
php artisan test tests/Feature/Marketplace tests/Unit
```

## Architecture

- Controllers stay thin: Form Request (validation) → Policy (authorization) → a service through its interface → response.
- Business logic lives in `app/Services`, behind interfaces in `app/Contracts`, bound in `DomainServiceProvider`.
- Statuses are enums (`app/Enums`); business-rule violations are exceptions rendered as form errors.
- Balances are derived from a `wallet_transactions` ledger; balance changes lock the user row.
- Base classes share common logic: payment gateways (test / Stripe), sales metrics (platform / author), payout requests, mailables, admin controllers.

See [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) for diagrams of the request flow, the class hierarchy and the money flow.
