# Project memory

## Product intent & audience

- Production-grade web app built with Vite + React; intended for a live audience.
- Brand/site name: **VELEURA**.
- Product catalogue of 7 products with descriptions, ingredients, instructions, precautions, prices, plus bundle definitions and uploaded product images.
- Store targets a Pakistani audience; expected payments include Cash on Delivery, JazzCash/Easypaisa; shipping zones configured for Pakistan.

## Brand personality & voice

- Premium, distinctive positioning implied by branded logo and emphasis on non-cookie-cutter design.
- Recently shifted toward a more minimalistic, restrained aesthetic.

## Visual design & UX direction

- **Color scheme:** strict black-and-white / neutral grayscale — black primary actions, white surfaces, neutral placeholders; no colored accents.
- **Minimalism:** gradients softened or removed; rounded controls and shared accent styling simplified for a cleaner look.
- Shared logo component renders consistently across desktop header, mobile menu, and footer; logo asset is a supplied image file stored in the project.

## Decisions, constraints & rationale

- Stack: JSX + Tailwind CSS + React hooks + Lucide React icons; no extra UI/theme/icon packages unless explicitly requested (per `.bolt/prompt`).
- Import alias `@/` → `src/` for all project modules; avoid deep relative paths (per `.bolt/prompt`).
- Color system is centralized in shared tokens, enabling a single-pass theme change without altering layout or functionality.
- **Backend:** Supabase (PostgreSQL + Auth); frontend uses `VITE_SUPABASE_URL` and `VITE_SUPABASE_ANON_KEY`. Row-level security protects data despite public anon key.
- **Deployment target:** Vercel; env vars must be added under Settings → Environment Variables and redeployed.
- **Platform migration consideration (unresolved):** user asked about hosting with WordPress + WooCommerce. Explained that this Bolt-built app cannot be carried over to WordPress — the store would be rebuilt in WooCommerce. Offered alternative of generating a WooCommerce-ready CSV import (products, descriptions, prices, bundles, image links) to ease migration. Migration not yet decided; recommendation given to either stay on current platform with added payments or proceed with WooCommerce.

## Open questions & assumptions

- Whether the user will stay on the current platform or migrate to WordPress/WooCommerce — awaiting decision; if migrating, whether a WooCommerce import CSV should be generated.
- Logo exact dimensions/aspect ratio and responsive sizing behavior not yet specified.
- Favicon and metadata branding may need to match VELEURA logo — not yet confirmed.
- Whether the monochrome theme should also apply to imagery/photos or is limited to UI tokens is unconfirmed.
- Supabase schema, tables, and auth configuration not yet documented.