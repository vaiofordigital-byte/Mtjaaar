# FILE-MAP.md

```
evelia/
  style.css                 Theme header 2.1.0
  functions.php             Bootstrap includes
  theme.json                Porcelain / lilac editor palette
  rtl.css                   RTL companion
  screenshot.png            WP preview
  header.php / footer.php   Global chrome (compact checkout header)
  front-page.php / index.php  Purchase journey via evelia_home_parts()
  page.php / single.php / search.php / 404.php / comments.php
  inc/
    helpers.php             Options, product, shipping, social, sanitization
    storefront.php          2.1 upgrade, official name, claim filter, marquees, AI hide, page fallbacks
    setup.php               Theme supports, body classes
    enqueue.php             CSS/JS (home.css global for shared sections)
    settings.php            Appearance → EVELIA Settings (incl. marquee tab)
    template-tags.php       Logo, cart badge, forms
    activation.php          Pages + menu (no overwrite)
    saudi-seal.php          Official SBC script + element (once)
    schema.php              Organization JSON-LD; OG fallback
    woocommerce.php         Hooks, fragments, shop redirect, description tab
    buy-now.php             Checkout redirect on evelia_buy_now
    emails.php              Email CSS/footer (luminous palette)
    compat.php              Do not break gateways / Commerce OS / cache
  template-parts/
    announcement.php        CSS infinite trust marquee
    mini-cart.php           Click-only drawer
    sticky-cta.php          Home + product only
    whatsapp.php            No auto-open; hidden on compact checkout
    home/                   Hero, trust, featured, why, benefits, story, formula,
                            formula-marquee, how-to, faq, reviews, commerce-trust, cta
    product/storytelling.php Unified product journey
  page-templates/           FAQ, contact, about, story, policy (fallbacks if empty)
  woocommerce/              Minimal overrides (see COMPATIBILITY.md)
  assets/
    images/evelia-logo.svg  SOURCE OF TRUTH — do not redraw
    images/packaging.jpg    Fallback hero if no product image
    images/pattern.svg      Delicate wash
    css/                    tokens, base, header-footer, home, product, commerce, pages, admin
    js/theme.js             Menu + click-only mini cart + gallery
    js/admin.js             Settings UI
    fonts/                  IBM Plex Sans Arabic woff2 + OFL.txt
  docs/                     Copies of project docs inside the zip
```
