# QA-REPORT.md

Date: 2026-08-27  
Theme: EVELIA 2.1.0  
Method: source audit + PHP lint + static RTL CSS preview in headless Chrome.  
Live Hostinger WooCommerce (PayTabs / Shipi / guest checkout) cannot be executed inside this agent VM.

Format: Test | Page | Device | Result | Notes

## 1. Visual identity and colour

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Dusty bar `#3a322c` gone from CSS | Global | Source | PASS | No `#3a322c`, `#2b2521`, `#c4a484`, `#8a6a4f`, `#3d342e` remain in theme CSS/PHP |
| Porcelain / pearl / mist tokens | Tokens | Source | PASS | `--evelia-porcelain: #fffdfe`; ivory/paper remapped; `--evelia-cream` is pearl not beige |
| Announcement surface | Home ticker | 390 / 1440 preview | PASS | Pearl background, ink type, thin border — not a brown promo bar |
| Footer not beige/pink stack | Footer | Preview | PASS | Porcelain + line; Arabic titles without English tracking |
| Primary button contrast | Home CTA | Preview | PASS | Ink fill, mulberry hover — not pink pills |

## 2. Logo

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Official SVG paths | Header/Footer | Source | PASS | `assets/images/evelia-logo.svg` viewBox `0 0 1278 872`, `preserveAspectRatio`, `fill="currentColor"` |
| Mobile size reduced 25–35% | Header | 390 | PASS | CSS `max-width: 90px` vs 2.0.0 `145px` (~38% width). Official SVG is tall (monogram); geometry not altered. |
| Desktop balanced | Header | 1440 | PASS | `max-width: 168px`; checkout compact `108px` |
| No text-logo | All | Source | PASS | `evelia_the_logo()` only |

## 3. Top marquee

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Continuous CSS animation | Home | Source + preview | PASS | Two duplicated groups; `evelia-marquee` / RTL `evelia-marquee-rtl`; duration 12–60s (default 28) |
| Not slider/fade/static | Home | Source | PASS | `announcement.php` is a track, not a rotator |
| Seamless loop | Home | Source | PASS | Second group `aria-hidden`; separator after last item |
| `prefers-reduced-motion` | Home | CSS | PASS | Animation none; second group hidden; wrap |
| Admin control | EVELIA Settings → الأشرطة | Source | PASS | On/off, lines, order, speed, separator, motion |
| No 14-day claim | Ticker | Source | PASS | Default lines use SBC trust, not ضمان ١٤ يوماً |
| Payments only if named | Ticker | Source | PASS | `{payments}` lists detected gateway labels; otherwise «دفع آمن وموثوق». PayTabs does **not** invent مدى/فيزا unless those strings exist on the gateway |

## 4. Middle formula marquee

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Separate from top ticker | Home + Product | Source | PASS | Own template + pearl campaign strip |
| NIACINAMIDE 5% | Formula strip | Source | PASS | Default copy; 4% filtered |
| Flower separators | Formula strip | Source | PASS | Default `✿` |
| Placement | Home | Source | PASS | After Formula, before How To |
| Horizontal overflow | Strip | CSS | PASS | Viewport `overflow: hidden` |

## 5. Homepage conversion

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Section order | Home | Source | PASS | ticker → header → hero → trust → featured → why → benefits → story → formula → middle marquee → how-to → FAQ → reviews → commerce trust → CTA → footer |
| Hero luminous | Home | 390 / 1440 | PASS | Radial mist/petal glow; product `object-fit: contain`; no marble/gold/glitter |
| No WooCommerce customer copy | Home | Source | PASS | Reassurance and trust sections use human Arabic |
| FAQ then one CTA | Home | Source | PASS | CTA after the accordion, not after every answer |
| Reviews empty state | Home | Source | PASS | «كوني من أوائل من يشاركن تجربتهن مع EVELIA» — no fake stars |

## 6. Product

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Official name | Product | Source | PASS | `woocommerce_product_get_name` + `the_title` → EVELIA FACIAL TONER on storefront only |
| 5% / 150 mL / Saudi | Product | Source | PASS | Settings defaults; banned-claim filter on WC description |
| No Uncategorized | Product | Source | PASS | Single meta removed; breadcrumb filter |
| Same identity as Home | Product | Source | PASS | storytelling.php shares home parts + formula marquee + commerce trust |
| Price from WC | Product / Hero / Sticky | Source | PASS | `get_price_html()` only |
| Out of stock | Product | Source | PASS | «نفد مؤقتًا»; Buy Now not rendered |

## 7. Mini cart / cart / checkout

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Never auto-open | Global | JS | PASS | `hidden` + `pageshow` close; no `added_to_cart` open |
| No search in drawer | Mini cart | CSS | PASS | search inputs / wp-block-search hidden |
| Light panel | Mini cart | CSS | PASS | Porcelain panel, product grid, two stacked buttons |
| Compact checkout | Checkout | Source + CSS | PASS | No nav, no ticker, no sticky, no WhatsApp, smaller logo |
| Payment cards | Checkout | CSS | PASS | Equal-height pearl rows, RTL radio, selected ink border. Active gateways only (WC) |
| PayTabs logic | Checkout | Source | PASS | No callback/API/status changes |
| Sticky CTA hidden | Cart / Checkout / Account / About / Story / FAQ / Contact / Policies | Source | PASS | `evelia_show_sticky_cta()` is home+product only |

## 8. Pages and trust

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Empty WP body fallback | About / Story / FAQ / Contact / Policies | Source | PASS | `evelia_the_designed_content()`; `template_include` by slug |
| FAQ groups | FAQ | Source | PASS | المنتج / الاستخدام / الطلب / الشحن / الدفع / الاسترجاع / الحساب / التواصل |
| Return period | Policies / ticker | Source | PASS | 14 days **not** claimed |
| SBC seal | Footer | Source | PASS | Token + URL unchanged; enqueue once; `bottom-left` |
| Social | Footer / Contact / Thank you | Source | PASS | Instagram, TikTok, Snapchat, WhatsApp official |
| AI widget | Storefront | Source | PASS | Dequeue + filters + CSS last resort. Plugin not deleted |

## 9. Floating UI

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Seal left / WhatsApp right | Home mobile | CSS | PASS | Physical `bottom-left` seal vs `right` WhatsApp |
| Sticky padding for seal | Home/Product 360–430 | CSS | PASS | `padding-left: 6.5rem`; WhatsApp lifted above bar |
| WhatsApp size | Global | CSS | PASS | 2.55rem, ink, no auto-open |

## 10. Technical

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| `php -l` all theme PHP | Theme | CLI | PASS | 0 syntax errors |
| Zip installable | `evelia-theme.zip` | CLI | PASS | Root folder `evelia/` with `style.css` Version 2.1.0 |
| No hardcoded 187/199 | Theme | Grep | PASS | |
| `4%` / `72 ساعة` / `care@evelia.store` in customer templates | Theme PHP | Grep | PASS | Only appear as **banned** needles, not as copy |
| Reduced motion | CSS | Source | PASS | Global animation/transition cut + marquee static |

## 11. Cannot run here (must pass on live after upload)

| Test | Page | Device | Result | Notes |
| --- | --- | --- | --- | --- |
| Add/remove/qty/coupon | Cart | Incognito | PENDING | Core WooCommerce; theme only presents |
| Guest Tabuk / Riyadh / Jeddah rates | Checkout | Phone + desktop | PENDING | Shipi/Aramex; theme does not create rates |
| Free shipping above WC min | Cart/Checkout | Incognito | PENDING | Remainder helper reads WC zones |
| PayTabs success/fail/cancel | Checkout | Staging gateway | PENDING | Hooks preserved |
| Thank you + email | Order received | Incognito | PENDING | `woocommerce_thankyou_{method}` kept |
| Multi-currency SAR→AED… | Product→Cart→Checkout | If plugin active | PENDING | UI gated on real plugin |
| Chrome Android / Samsung / Safari iOS / Edge | All listed pages | Real devices | PENDING | Static 390 and 1440 previews generated; live pass after deploy |
| AI widget gone for a logged-out visitor | Home | Incognito | PENDING | Cache purge required on Hostinger |

## 12. Visual CSS preview (this run)

Static RTL file using theme CSS + official SVG:

| Viewport | Result | Notes |
| --- | --- | --- |
| 360×800 | See artifacts | Compact header, smaller logo, pearl ticker |
| 390×844 | See artifacts | Sticky CTA + WhatsApp + seal clearance |
| 430×932 | See artifacts | Same rhythm |
| 1440×1100 | See artifacts | Two-column luminous hero, no dusty bar |
