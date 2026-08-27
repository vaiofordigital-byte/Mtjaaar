# CHANGELOG.md

## 2.0.0 — 2026-08-27

First production theme delivered in this repository (greenfield).

### Built
- Complete WordPress + WooCommerce theme `evelia` (installable zip)
- Official EVELIA SVG logo as source of truth
- Arabic-first RTL storefront, one-product purchase journey
- Appearance → EVELIA Settings (announcement, hero, FAQ, social, section visibility)
- Native Buy Now (WooCommerce add-to-cart + checkout redirect)
- Click-only mini cart (never auto-open)
- Saudi Business Center seal enqueued once with official token/script
- Dynamic free-shipping remainder from WooCommerce settings
- Real reviews only; honest empty state
- Conservative copy: Niacinamide 5% confirmed; no invented clinical claims
- Self-hosted IBM Plex Sans Arabic (SIL OFL)
- WooCommerce email colouring via filters
- Docs: README-AR, QA-REPORT, COMPATIBILITY, FILE-MAP, CHANGELOG

### Live-site problems this rebuild addresses
Inspected https://eveliaskincare.com (theme `evelia` 1.2.8-no-cart-drawer) before writing code:

1. Invented claims on the storefront (Niacinamide 4%, Hyaluronic Trio, 72-hour hydration, 1284 fake-style reviews, 96%/92% stats, GMP/ISO, 14-day opened-bottle guarantee, pH 5.5, Damask rose, etc.) while official brief confirms Niacinamide 5% only.
2. Homepage body class `home blog` — not a dedicated commerce landing.
3. Announcement marquee is noisy (duplicated scrolling messages).
4. Theme currency switcher used `?evelia_currency=` (symbol-level hack). Forbidden.
5. Shop archive still looks like a catalog (`Premium Radiance & Hydration Toner` only).
6. WooCommerce product price currently 187 SAR as regular=sale (199 SAR sale pair not set in WC). Theme will display whatever WC has.
7. Extra JS: wishlist + quick view (unnecessary for one product).
8. Cart-drawer CSS remnants despite version name `no-cart-drawer`.
9. Product short description still contains unconfirmed formula claims — theme does not invent extras; it prints WC content as-is (edit in WooCommerce).

### Not copied
30luna.com was studied for conversion/trust architecture only. No assets, copy, CSS, or layout clones.
