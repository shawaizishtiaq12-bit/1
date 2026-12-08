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
- **Platform migration resolved → WordPress:** classic theme (`wordpress-theme/veleura-theme.zip`) with homepage templates, WooCommerce shop/product integration (products, bundles as grouped products, PKR prices, cart, checkout, reviews), and social shortcuts via Customizer ("VELEURA Social & Contact").
- **Key user requirement — everything editable, nothing permanent; site populates from product import.** Implemented as:
  - Homepage sections react to what exists in WooCommerce: empty sections (featured, bundles) simply don't render until products are imported; Featured section auto-fills from products "starred" in WooCommerce.
  - Q&A moved out of code into a "Homepage Q&A" page auto-created as draft on theme activation; format is one `Question? | Answer.` per line; homepage accordion reflects page edits.
  - Hero headline/subheading, section titles, newsletter heading editable under **Customize → VELEURA Homepage** with live preview.
  - Newsletter form auto-switches to a newsletter plugin's form (e.g. MailPoet) when installed.
- `theme.json` removed as invalid for classic theme format; featured-products loop wrapper fixed.
- Recommended WooCommerce plugins for JazzCash/Easypaisa/COD.
- Setup sequence communicated to user: upload/activate theme → install WooCommerce → import CSV → star featured products → publish Q&A page.

## Open questions & assumptions

- WooCommerce product import CSV (products, descriptions, prices, bundles, image links) still planned, not yet generated — the theme's dynamic sections depend on it.
- React-app-only features (routine quiz, recently-viewed tracking) not ported to the theme; follow-up if requested.
- Logo exact dimensions/responsive sizing unspecified; favicon/metadata branding unconfirmed.
- Whether monochrome theme applies to imagery or only UI tokens is unconfirmed.
- Supabase schema/auth configuration not documented.