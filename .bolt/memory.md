# Project memory

## Product intent & audience

- E-commerce store **VELEURA**: 7 products with descriptions, ingredients, instructions, precautions, prices, plus bundles and product images.
- Targets a Pakistani audience; payments expected: Cash on Delivery, JazzCash/Easypaisa; PKR pricing; Pakistan shipping zones.

## Brand personality & voice

- Premium, distinctive positioning; minimalistic, restrained aesthetic.

## Visual design & UX direction

- **Color scheme:** strict black-and-white / neutral grayscale — black primary actions, white surfaces; no colored accents.
- Typography: Montserrat. Black header with dropdown menus, mobile drawer, minimal black-and-white product grids, hero, featured products, bundles section, newsletter band, four-column footer.
- Shared logo component used across desktop header, mobile menu, and footer; logo is a supplied image file.

## Decisions, constraints & rationale

- Stack: JSX + Tailwind CSS + React hooks + Lucide React icons; no extra UI/theme/icon packages unless explicitly requested (per `.bolt/prompt`). Import alias `@/` → `src/`.
- Color system centralized in shared tokens for single-pass theme changes.
- **Backend:** Supabase (PostgreSQL + Auth) via `VITE_SUPABASE_URL` / `VITE_SUPABASE_ANON_KEY`; RLS protects data.
- **Deployment:** Vercel; env vars under Settings → Environment Variables, then redeploy.
- **Platform migration resolved → WordPress:** a classic WordPress theme (`wordpress-theme/veleura-theme.zip`) was built as the migration path. It includes homepage templates, WooCommerce shop/product integration (products, bundles as grouped products, PKR prices, cart, checkout, reviews from WooCommerce machinery), a Q&A accordion on the homepage (editable in one marked theme spot), and social shortcuts (WhatsApp/Instagram/Facebook/TikTok) via Customizer settings ("VELEURA Social & Contact"), shown in mobile menu and footer brand column.
- `theme.json` was removed as invalid for classic theme format; featured-products loop wrapper fixed.
- WooCommerce plugins recommended for JazzCash/Easypaisa/COD.

## Open questions & assumptions

- A WooCommerce product import CSV (products, descriptions, prices, bundles, image links) is planned as the next step — not yet generated.
- React-app-only features (routine quiz, recently-viewed tracking) not ported to the theme; follow-up if requested.
- Logo exact dimensions/responsive sizing unspecified; favicon/metadata branding unconfirmed.
- Whether monochrome theme applies to imagery or only UI tokens is unconfirmed.
- Supabase schema/auth configuration not documented.