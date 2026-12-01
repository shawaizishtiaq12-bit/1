/*
# Product image storage bucket + owner upload flow

1. Storage
- Creates a PRIVATE bucket `product-images` (product photos are site assets,
  but we serve them through signed URLs so paths cannot be hot-linked or
  guessed forever).
- Storage policies: only the project owner (service role, used via the
  owner upload page) can insert/update/delete objects. Public read is
  granted ONLY for objects placed under the `public/` folder prefix, so the
  storefront can display product images while anything else stays private.
2. Security
- RLS is on the bucket objects; INSERT/UPDATE/DELETE limited to service_role.
- SELECT (read/download) allowed for all storefront visitors restricted to
  the `public/` folder prefix; service_role has full access.
3. Notes
- Images will be uploaded under `public/<product-slug>/<filename>` and
  referenced by the products.images / bundles.images jsonb columns.
*/

INSERT INTO storage.buckets (id, name, public)
VALUES ('product-images', 'product-images', false)
ON CONFLICT (id) DO NOTHING;

-- Owner-side (service role) full control of the bucket
DROP POLICY IF EXISTS "service manage product images" ON storage.objects;
CREATE POLICY "service manage product images" ON storage.objects
FOR ALL TO service_role
USING (bucket_id = 'product-images')
WITH CHECK (bucket_id = 'product-images');

-- Storefront read limited to the public/ prefix
DROP POLICY IF EXISTS "public read product images" ON storage.objects;
CREATE POLICY "public read product images" ON storage.objects
FOR SELECT TO anon, authenticated
USING (bucket_id = 'product-images' AND (storage.foldername(name))[1] = 'public');
