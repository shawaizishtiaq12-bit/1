# VELEURA WordPress Theme

A close recreation of the VELEURA store as a classic WordPress + WooCommerce theme.

## What's inside

- `style.css` — full theme styles (black-and-white minimal design, product grids, Q&A accordion, footer, WooCommerce overrides)
- `functions.php` — theme setup, menus, social icon renderer (WhatsApp, Instagram, Facebook, TikTok), Customizer settings for social URLs, homepage Q&A content filter
- `header.php` — sticky black header, menu, cart/account icons, mobile drawer **with Follow Us social row at the bottom**
- `footer.php` — four-column footer **with social icons in the brand column**, plus mobile-menu open/close script
- `front-page.php` — homepage: hero, featured products, bundles, **Questions & Answers accordion**, newsletter signup
- `page.php`, `index.php`, `single-product.php` — content and WooCommerce product templates

## Install

1. In your WordPress admin go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload `veleura-theme.zip` and click **Install**, then **Activate**.
3. Install and activate the **WooCommerce** plugin.
4. Go to **Appearance → Customize → VELEURA Social & Contact** and paste your WhatsApp number, Instagram, Facebook and TikTok URLs. Icons appear in the mobile menu and footer as soon as at least one is filled in.
5. Go to **Settings → Reading** and set "Your homepage displays" to **A static page**, choosing any page — the theme automatically uses its homepage layout for the front page.

## Menus

Create three menus under **Appearance → Menus** and assign them:
- **Primary** — shown in the header (with dropdown sub-menus) and the mobile drawer
- **Footer — Shop / Support / Company** — the three footer link columns

## Homepage Q&A

Edit the questions and answers in `functions.php` inside the `veleura_home_qna_items()` function, or filter them from a plugin/child theme with the `veleura_home_qna_items` filter.

## Notes

- Product grid, prices, sale badges, cart and checkout pages are styled through WooCommerce's standard markup — no WooCommerce template overrides, so plugin updates stay safe.
- Newsletter form: connect MailPoet (or similar) and its form replaces the placeholder automatically.
- Requires PHP 7.4+ and WordPress 6.0+.
