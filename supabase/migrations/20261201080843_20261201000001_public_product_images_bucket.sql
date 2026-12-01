/*
# Make product-images bucket publicly readable

1. Storage
- Switch `product-images` from private to public. These are owner-uploaded
  product photos for the storefront; a public bucket lets the site display
  them with plain URLs (no expiring links).
2. Security (unchanged posture for writes)
- INSERT/UPDATE/DELETE stay restricted to service_role only.
- No anon or authenticated write access to the bucket.
*/

UPDATE storage.buckets SET public = true WHERE id = 'product-images';
