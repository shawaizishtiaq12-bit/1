# Project memory

## Product intent & audience

- E-commerce store **VELEURA**: 7 products with descriptions, ingredients, instructions, precautions, prices, plus bundles and product images.
- Targets a Pakistani audience; payments expected: Cash on Delivery, JazzCash/Easypaisa; PKR pricing; Pakistan shipping zones.

## Brand personality & voice

- Premium, distinctive positioning; minimalistic, restrained aesthetic.

## Visual design & UX direction

- **Color scheme:** strict black/white/neutral grayscale — no colored accents anywhere (verified in global styles: backgrounds, text, buttons, badges, forms, footer, hovers).
- Typography: Montserrat with preserved font weights; pill-shaped buttons.
- Black sticky header (social icons in menu), footer with social icons; consistent section order and spacing.
- Logo is a supplied image file, shared across header/menu/footer.

## Decisions, constraints & rationale

- Stack: JSX + Tailwind CSS + React hooks + Lucide React icons; no extra UI/theme/icon packages unless explicitly requested (per `.bolt/prompt`). Alias `@/` → `src/`.
- Color system centralized in shared tokens for single-pass theme changes.
- **Resolved: platform migrated to WordPress, now as a Gutenberg block theme** (`wordpress-theme/veleura-theme.zip`, upload via Appearance → Themes).
  - Homepage, product pages, shop pages, header/footer are native block templates; header/footer template parts are HTML block files (PHP not loadable there), with shortcodes for dynamic bits.
  - Site is pre-assembled on activation; everything editable in Site Editor; every section also a reusable "VELEURA Sections" pattern.
  - WooCommerce is source of truth: new products get pre-designed product layout; Featured fills from starred products; Bundles from grouped products; empty sections don't render — nothing hardcoded.
  - Classic PHP templates removed as obsolete after block conversion.
  - No Elementor or companion plugin needed.
  - Legacy editable options (hero/section titles via Customize → VELEURA Homepage, Q&A draft page pattern, newsletter plugin auto-switch) carried over conceptually into the block setup.
- `theme.json` removed earlier as invalid for classic format; featured-products loop wrapper fixed.
- Recommended WooCommerce plugins for JazzCash/Easypaisa/COD.
- Setup sequence: upload/activate theme → install WooCommerce → import CSV → star featured products → publish Q&A page.

## Open questions & assumptions

- WooCommerce product import CSV (products, descriptions, prices, bundles, image links) still not generated — theme's dynamic sections depend on it; awaiting user go-ahead.
- React-app-only features (routine quiz, recently-viewed tracking) not ported; would need a small companion plugin — offered to user, no response yet.
- No live WordPress install used for verification; user asked to report visual issues after activation.
- Logo exact dimensions/responsive sizing and favicon/metadata branding unconfirmed.
- Whether monochrome rule applies to imagery or only UI tokens unconfirmed.
- Supabase schema/auth configuration never documented; Supabase likely superseded by WooCommerce for the WordPress deployment.