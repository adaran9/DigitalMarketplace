# DigiMart — architecture

Full audit (history, risks, recommendations): https://claude.ai/artifact/2dCREvz71NQBmMCSmNHtwp

## Request lifecycle

Controllers contain no business logic: they validate (Form Request), authorize (Policy),
call a service through its interface and return a view/redirect/JSON.

```mermaid
flowchart LR
  B[Browser: app-nav.js, AJAX filters] --> R[Routes: web.php, admin.php]
  R --> M[Middleware: auth, auth:admin, author, SetLocale]
  M --> C[Thin controller]
  C --> FR[Form Request]
  C --> P[Policy]
  C --> I[Interface - app/Contracts]
  I --> S[Service - app/Services]
  S --> MO[Eloquent models + Enums]
  S --> G[Payment gateway: Test / Stripe]
  S --> ML[Mailables]
  MO --> DB[(MySQL)]
```

`App\Providers\DomainServiceProvider` binds every interface to its implementation
(`PAYMENT_DRIVER=test|stripe` picks the gateway).

## Layers

| Folder | Role |
|---|---|
| `app/Enums` | Typed statuses (ProductStatus, OrderStatus, WalletTransactionType/Status, UserType, AuthorApplicationStatus, PayoutMethod) |
| `app/Contracts` | Service interfaces, grouped by domain |
| `app/DTOs` | `ProductFilters`, `PayoutDetails` |
| `app/Services` | Business logic; `BaseService` gives transactions + safe mail sending |
| `app/Policies` | Ownership rules (other users' orders/transactions answer 404) |
| `app/Http/Requests` | Validation; `PayoutRequest` is the base for withdrawal requests |
| `app/Exceptions/Business` | Business-rule violations, rendered as field errors / 422 in `bootstrap/app.php` |

## Inheritance

```mermaid
classDiagram
  AbstractPaymentGateway <|-- TestGateway
  AbstractPaymentGateway <|-- StripeGateway
  AbstractSalesMetrics <|-- PlatformSalesMetrics
  AbstractSalesMetrics <|-- AuthorSalesMetrics
  BaseService <|-- CheckoutService
  BaseService <|-- WalletService
  PayoutRequest <|-- WithdrawRequest
  PayoutRequest <|-- PlatformWithdrawRequest
  AbstractMarkdownMail <|-- AbstractNewsletterMail
  AdminController <|-- RevenueController
```

## Money

```mermaid
flowchart LR
  Buyer -- card / wallet --> Order[Paid order 100%]
  Order -- 75% AUTHOR_SHARE --> AW[Author wallet: wallet_transactions]
  Order -- 25% commission --> PR[Platform revenue: derived from sales]
  AW -- withdrawal --> Bank1[Author bank]
  PR -- admin withdrawal: platform_payouts --> Bank2[Platform bank]
```

`users.balance` is a cache of the `wallet_transactions` ledger (`WalletService::recalculate`).

## Tests

```bash
php artisan test tests/Feature/Marketplace tests/Unit   # MySQL test DB: DigitalMarketplace_test
```
