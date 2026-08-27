# COMPATIBILITY.md

## WordPress
- Requires: 6.4+
- Tested: 6.8
- PHP: 7.4+ (tested lint on 8.3)

## WooCommerce
- Requires: 8.0+
- Tested conceptually against WooCommerce 11.0.1 (live store)
- HPOS: declared compatible
- Cart/Checkout blocks: declared compatible (classic checkout styling still applied)
- Guest checkout, accounts, coupons, taxes, refunds, sessions, REST: supported via core

## Live store plugins observed on eveliaskincare.com (do not dequeue)
- WooCommerce 11.0.1
- Aramex eCommerce Core (`aramex-ecommcore`) — Shipi/Aramex rates
- PayTabs (`paytabs-woocommerce-main`) — Mada / cards / Apple Pay / STC Pay icons
- Tabby (`tabby/v1` REST, `checkout.tabby.sa`)
- Commerce OS (`commerce-os/v1`)
- Hostinger Reach, Tools, AI (storefront chat widget is disabled by theme hooks; plugin remains)

## Theme compatibility rules
- Theme = presentation
- Shipping logic = WooCommerce + Shipi/Aramex
- Payment logic = gateway plugins
- Currency conversion = dedicated plugin only
- Marketing pixels = dedicated plugins
- Commerce OS dashboards = untouched
- Future gateways (Moyasar / Tabby / Tamara already or later): styled as generic payment cards; no hardcoded method list

## 2.1.0 storefront guards
- `woocommerce_product_get_name` / `the_title` display `EVELIA FACIAL TONER` on the front only
- Description tab callback replaces banned WooCommerce product copy
- `template_include` maps about/story/faq/contact/shipping/returns/privacy/terms slugs to designed templates


## Template overrides (minimal)
| File | Why |
| --- | --- |
| `woocommerce/single-product.php` | Wrapper for editorial product page |
| `woocommerce/content-single-product.php` | Layout while keeping WC hooks |
| `woocommerce/archive-product.php` | One-product store should not look empty |
| `woocommerce/cart/cart-empty.php` | Calm empty cart |
| `woocommerce/checkout/thankyou.php` | Branded thank-you; payment hooks kept |

## Intentionally NOT overridden
Checkout form, payment templates, shipping calculator, emails (styled via filters), my-account forms.

## Browsers
Chrome Android, Samsung Internet, Safari iOS, Chrome desktop, Edge — CSS uses logical properties + physical exceptions for the Saudi seal vs WhatsApp.
