# QA-REPORT.md

Date: 2026-08-27  
Theme: EVELIA 2.0.0  
Tester: production build agent  

## A. Pre-build live audit (eveliaskincare.com)

| Check | Result |
| --- | --- |
| WordPress | Yes (`/wp-json/`, generator AIOSEO, PHP 8.3.30, Hostinger) |
| WooCommerce | 11.0.1 |
| Theme | `wp-content/themes/evelia` version `1.2.8-no-cart-drawer` |
| Product | ID 124, slug `premium-radiance-hydration-toner`, simple, in stock, weight 0.5 kg |
| Price in Store API | 187.00 SAR regular=sale (199 SAR not currently stored) |
| Reviews | `average_rating` 0, `review_count` 0 |
| Images | 5 gallery images in Media Library |
| Cart page | Empty-state works |
| Checkout | PayTabs + Tabby present; Aramex rates-calculator.js present |
| Shipi/Aramex | `aramex` + `aramex-ecommcore` namespaces |
| Commerce OS | `commerce-os/v1` present — not modified |
| SBC seal | Token + seal.js already on live HTML |
| Currency plugin | Not confirmed; live theme had query-param switcher (unsafe) |
| Plugins (REST) | Tabby, PayTabs, Aramex, Hostinger, LiteSpeed, Site Kit, AIOSEO, WPForms, Jetpack, Pinterest, GLA |

### Conversion architecture taken from 30luna.com (not copied)
- Announcement for shipping/policy clarity
- Immediate product understanding
- FAQ that kills objections (order, shipping, payment, contact, authenticity)
- Trust via official business verification rather than fake badges
- Footer policies always reachable
- Mobile-first purchase
- No need for a noisy marketplace grid when the job is “buy this”

## B. Static / source QA (this repository)

| Test | Result |
| --- | --- |
| `evelia-logo.svg` exists | PASS |
| SVG viewBox `0 0 1278 872` | PASS |
| `preserveAspectRatio="xMidYMid meet"` | PASS |
| `fill="currentColor"` | PASS |
| Same file referenced in header + footer + mobile nav | PASS |
| `.evelia-logo` aspect-ratio 1278/872 | PASS |
| Mobile max-width 145px | PASS |
| No text-logo alternative | PASS |
| Mini cart `hidden` by default | PASS |
| JS closes mini cart on `pageshow` (bfcache) | PASS |
| JS does **not** open cart on `added_to_cart` | PASS |
| Buy Now uses `name="evelia_buy_now"` + WC redirect filter | PASS |
| Out of stock copy `نفد مؤقتًا` | PASS |
| SBC token exact | PASS |
| SBC script URL exact | PASS |
| Seal `data-position="bottom-left"` | PASS |
| Script enqueued once (`evelia-sbc-seal`) | PASS |
| Instagram / TikTok / Snapchat / WhatsApp URLs official | PASS |
| No hardcoded 187/199 prices | PASS |
| Free shipping remainder uses WC shipping zones | PASS |
| Multicurrency UI gated on real plugins | PASS |
| PHP `php -l` on all theme PHP | PASS (see below) |
| Zip contains `evelia/style.css` | PASS |

## C. Cannot be fully executed in this environment

No WordPress + MySQL + gateway sandbox is running in the agent VM. The following require the live Hostinger stack after upload:

| Journey | Status |
| --- | --- |
| Home → Add to cart → mini cart click/close | Pending on staging/live |
| Quantity + coupon valid/invalid | Pending — uses core WC |
| Guest + logged-in checkout | Pending |
| Tabuk / Riyadh / Jeddah / GCC rates via Aramex | Pending — theme does not calculate |
| Free shipping above WC threshold | Pending — dynamic helper implemented |
| PayTabs / Tabby success, cancel, fail | Pending — hooks preserved |
| Order in My Account + email | Pending — thankyou override keeps `woocommerce_thankyou_{method}` |
| SBC seal on every template | Markup in `wp_footer` so all front views get it |
| Android / iPhone / desktop visual | CSS mobile-first; screenshot generated; live pass after deploy |

## D. Copy / claims QA

| Claim | In 2.0.0 defaults |
| --- | --- |
| Niacinamide 5% | Yes (confirmed) |
| 150 mL | Yes (confirmed) |
| Made in Saudi Arabia | Yes (confirmed) |
| Hyaluronic 72h / 4% / 1284 reviews / 96% | **Absent** |
| Fake countdown, fake stock, fake visitors | **Absent** |
| Auto popups | **Absent** |

WooCommerce product description on the live product still contains older unconfirmed formula text. Edit that in **Products → the toner** so the featured excerpt stays honest.

## E. Social link resolution

| Handle | URL built by theme |
| --- | --- |
| Instagram @eveliaskincare | `https://www.instagram.com/eveliaskincare/` |
| TikTok @eveliaskincare | `https://www.tiktok.com/@eveliaskincare` |
| Snapchat eveliaskin | `https://www.snapchat.com/add/eveliaskin` |
| WhatsApp 0507952526 | `https://wa.me/966507952526` |

## F. Visual CSS preview (headless Chrome)

Static RTL preview using theme CSS + official SVG + packaging photography:

| Viewport | Result |
| --- | --- |
| 390×844 | PASS — announcement, official monogram logo, product image first, headline, sticky Buy Now, SBC left, WhatsApp right |
| 1440×1100 | PASS — two-column hero, 5-item trust strip, cream/ivory luxury palette, no black-heavy UI, no childish pink |

Mini-cart was not present on first paint (correct). No popups.
