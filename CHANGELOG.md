# CHANGELOG.md

## 2.1.0 — 2026-08-27

Production correction of 2.0.0. Same theme, unified storefront. Not a new prototype.

### Art direction
- Removed the dusty/brown announcement colour (`#3a322c`) and every beige/taupe/rose-brown descendant from tokens, CSS, WhatsApp, checkout hover, emails, and footer.
- New luminous palette: Porcelain `#FFFDFE`, Pearl `#FAF8FC`, Lavender Mist `#F0EAF6`, Petal Blush `#F8EAF1`, Orchid `#D9B8D4`, Deep Mulberry `#5E3F58`, EVELIA Ink `#151215`.
- Femininity via light, spacing, photography, and type — not stacked pink sections.
- Primary CTAs stay high-contrast Ink / Mulberry hover, not pink pills.

### Marquees
- Restored a continuous CSS top trust marquee (not a static line, slider, or fade). Duplicate track, ~28s cycle, `prefers-reduced-motion` static.
- Restored a **separate** middle formula marquee: FORMULA 01 · NIACINAMIDE 5% · BRIGHTENING + RADIANCE · FACIAL TONER · 150 mL · MADE IN SAUDI ARABIA with flower separators.
- Both are editable from **Appearance → EVELIA Settings → الأشرطة** (on/off, copy, order, speed, separator, motion).
- `{free_shipping}` and `{payments}` resolve from live WooCommerce settings. No invented 14-day guarantee. Payment brands listed only when the gateway blob actually names them.

### Product accuracy
- Storefront display name: **EVELIA FACIAL TONER** (WooCommerce catalog title unchanged in wp-admin).
- Banned-claim filter stops 4%, 72-hour, hyaluronic, rose water, pH, cruelty-free, `care@evelia.store`, and the word WooCommerce from reaching customers.
- Uncategorized hidden from product meta and breadcrumbs.
- Product page now uses the same journey as Home (benefits, formula, middle marquee, how-to, FAQ, shipping, reviews, trust, final CTA).

### Commerce UI
- Compact checkout header: smaller logo, no nav, no marketing ticker, no sticky buy, no WhatsApp.
- Mini cart restyled as a light panel (image, name, qty, price, remove, subtotal, free-shipping remainder, عرض السلة / إتمام الطلب). Still click-to-open only. No search.
- Sticky mobile CTA only on Home and Product.
- WhatsApp smaller, ink-coloured, lifted above the sticky bar; SBC seal stays official `bottom-left`.
- Customer copy no longer mentions WooCommerce. Payment/shipping language is human.
- Hostinger/AI chatbot handles dequeued on the storefront; CSS last-resort hide. Plugins are not deleted.

### Pages
- About, Story, FAQ, Contact, Shipping, Returns, Privacy, Terms render designed fallbacks when the WP page body is empty (activation never overwrites existing pages).
- FAQ grouped: المنتج، الاستخدام، الطلب، الشحن، الدفع، الاسترجاع، الحساب، التواصل.
- Forced templates by slug so legacy pages pick up the EVELIA templates.

### Not changed
- PayTabs / Tabby / Shipi / Aramex / Commerce OS logic.
- Official SVG logo paths.
- SBC token `aHdyekV3ZTRtbW9TNHBsbEtkeDRpQT09` and `seal.js` enqueue-once.

## 2.0.0 — 2026-08-27

First production theme delivered in this repository (greenfield). See git history for the original 2.0.0 notes.
