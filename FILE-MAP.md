# FILE-MAP.md

```
evelia/
  style.css                 Theme header (required)
  functions.php             Bootstrap includes
  theme.json                Editor palette
  rtl.css                   RTL companion
  screenshot.png            WP.org-style preview 1200×900
  header.php / footer.php   Global chrome
  front-page.php            Purchase journey
  index.php / page.php / single.php / search.php / 404.php / comments.php
  inc/
    helpers.php             Options, product, shipping, social, sanitization
    setup.php               Theme supports, menus
    enqueue.php             Conditional CSS/JS
    settings.php            Appearance → EVELIA Settings
    template-tags.php       Logo, cart badge, forms
    activation.php          Pages + menu (no overwrite)
    saudi-seal.php          Official SBC script + element (once)
    schema.php              Organization JSON-LD; OG fallback
    woocommerce.php         Hooks, fragments, shop redirect
    buy-now.php             Checkout redirect on evelia_buy_now
    emails.php              Email CSS/footer
    compat.php              Do not break gateways / Commerce OS / cache
  template-parts/           Header extras + home sections
  page-templates/           FAQ, contact, about, story, policy
  woocommerce/              Minimal overrides (see COMPATIBILITY.md)
  assets/
    images/evelia-logo.svg  SOURCE OF TRUTH
    images/packaging.jpg    Fallback hero if no product image
    images/pattern.svg      Original geometric wash
    css/                    tokens, base, header-footer, home, product, commerce, pages, admin
    js/theme.js             Menu + click-only mini cart + gallery
    js/admin.js             Settings UI
    fonts/                  IBM Plex Sans Arabic woff2 + OFL.txt
  docs/                     Copies of project docs inside the zip
```
