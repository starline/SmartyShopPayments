# SmartyShop Payments

A collection of **payment gateway modules** for **SmartyShop** (PHP storefronts built on the `Goodgin` API). Each module lives in its own folder and typically includes a main PHP class, `settings.xml` for admin-configurable fields, and optional Smarty templates (`*_admin.tpl`, `*_order.tpl`) or `callback.php` for provider notifications.

## Requirements

- PHP environment where SmartyShop / Goodgin is installed
- `api/Goodgin.php` available (modules extend `Goodgin`)
- Correct filesystem layout expected by your shop (e.g. payment modules under the configured `payment_dir`)

## Installation

1. Copy the module folders you need from `SmartyShopPayments/` into your shop’s payment modules directory (the path used as `payment_dir` in your configuration).
2. In the shop admin, enable the payment method and fill in credentials and options defined in each module’s `settings.xml`.
3. For gateways that use server-to-server notifications, deploy `callback.php` on a URL reachable by the provider and configure that URL in the provider’s dashboard as documented by the provider.

## Included gateways

| Folder | Notes |
|--------|--------|
| `BankCard` | Manual bank card / transfer-style checkout |
| `Best2Pay` | Best2Pay |
| `CdekPay` | CDEK Pay |
| `FopUa` | FOP UA |
| `Interkassa2` | Interkassa |
| `InvoiceBox` | InvoiceBox |
| `IpRu` | IP.ru |
| `Liqpay` | LiqPay |
| `NovaPoshtaPay` | Nova Poshta Pay |
| `OlxPay` | OLX Pay |
| `Pay2Pay` | Pay2Pay |
| `Payanyway` | PayAnyWay / Moneta (includes `MonetaAPI`) |
| `Paypal` | PayPal |
| `Paysto` | Paysto |
| `Platon` | Platon |
| `Qiwi` | Qiwi (bundled `nusoap`) |
| `RBKMoney` | RBK Money |
| `Robokassa` | Robokassa |
| `Webmoney` | WebMoney |
| `Yandex` | Yandex |
| `YandexMoney` | Yandex Money |

## Module layout

- **`<Name>/<Name>.php`** — main payment class extending `Goodgin`
- **`settings.xml`** — module metadata and admin settings (variables and labels)
- **`callback.php`** — present on some gateways for IPN / return URLs
- **`*.tpl`** — Smarty templates for checkout or admin when used

## Support and compliance

Payment APIs change over time. Verify each integration against the provider’s current documentation, TLS/callback requirements, and your region’s regulations before going live.

## License

This repository bundles third-party code in some modules (for example Qiwi `nusoap`). Refer to the license files inside those subtrees where applicable.
