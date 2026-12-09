# VELEURA WordPress Theme (Gutenberg)

A Gutenberg block-theme recreation of the VELEURA store — strictly black-and-white, pre-assembled and fully editable through the native WordPress Site Editor and block editor. No Elementor, no page builder.

## Install

1. In your WordPress admin go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload `veleura-theme.zip` and click **Install**, then **Activate**.
3. Install and activate the **WooCommerce** plugin.
4. The homepage, product pages, and all templates are already assembled — nothing to build.

## What's pre-built

- **Homepage** (`templates/front-page.html`): hero → featured products → bundles → Q&A → newsletter. Every section is a reusable pattern you can edit, move, duplicate or remove in the Site Editor (Appearance → Editor).
- **Product pages** (`templates/single-product.html`): every new product automatically uses the same designed layout (gallery, title, price, add-to-cart, related products).
- **Shop pages** (`templates/archive-product.html`): grid layout, black sale badges, pill buttons.
- **Header / footer**: template parts in `parts/` — black sticky bar with navigation, cart/account icons; four-column footer with social icons.
- **Global styles** (`theme.json`): Montserrat typography, monochrome palette (black/white/greys only), pill buttons, consistent spacing.

## Editing content

- **Sections on any page**: open the page in the block editor. Every section is also available as a reusable pattern under **VELEURA Sections** when you click the + (block inserter) — insert them into any page.
- **Header/footer/menus**: Appearance → Editor (Site Editor). The navigation block manages menus visually.
- **Social icons** (WhatsApp, Instagram, Facebook, TikTok): Appearance → Customize → VELEURA Social & Contact. Icons appear in the footer as soon as at least one link is set.
- **Q&A section**: edit the **Homepage Q&A** page (created automatically on activation, format one `Question? | Answer.` per line); the homepage accordion reflects your edits. Publish it when ready.
- **Products, prices, stock, orders**: all from WooCommerce — it remains the source of truth. Flag products as "featured" to fill the homepage Featured grid; bundles are grouped products and fill the Bundles grid automatically.

## Colours

Strictly monochrome: `#000000`, `#111111`, greys (`#666666`, `#A6A6A6`, `#D9D9D9`, `#EEEEEE`, `#F7F7F7`), `#FFFFFF`, and black/white transparency variants. The palette in theme.json exposes only these.

## Notes

- Requires WordPress 6.0+ (block theme), PHP 7.4+, WooCommerce 8+.
- No companion plugin needed — patterns and shortcodes ship inside the theme.
- Newsletter form switches to MailPoet's automatically when that plugin is active.
- The routine quiz and recently-viewed tracking from the original React app are not part of the theme (would require a companion plugin — ask if wanted).
