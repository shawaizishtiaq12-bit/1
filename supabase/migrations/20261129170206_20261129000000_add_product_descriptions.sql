/*
# Add owner-supplied descriptions to the seven VELEURA products

1. What changed (data only, no schema changes)
- `products`: fills in description, ingredients, how_to_use, and details
  (precautions) for all 7 products, matched by slug. Existing rows are updated,
  nothing inserted or deleted.
2. Notes
- Precautions are stored as JSON array items shown under "Product Details".
- The owner-supplied copy for Retinol 0.5% and Glutathione serum carries
  labelling discrepancies to verify with the manufacturer; those notes are
  surfaced to the owner, not published to shoppers.
3. Security
- No changes to RLS, policies, or grants.
*/

UPDATE products SET
  description = 'A facial toner formulated with salicylic acid and neem extract, complemented by vegetable glycerin and other skin-conditioning ingredients. Designed to complement a skincare routine and help maintain a refreshed, clearer-looking complexion.',
  ingredients = 'Salicylic Acid, Neem Extract, Vegetable Glycerin, other skin-conditioning ingredients.',
  how_to_use = '1. Cleanse your face thoroughly. 2. Apply the toner using a cotton pad. 3. Gently sweep it across your face, avoiding the eye area. 4. Use once daily, preferably at night. 5. Follow with a moisturizer.',
  details = '["Discontinue use if redness or itching occurs.", "Do not apply during sunlight or heat."]'::jsonb
WHERE slug = 'salicylic-acid-toner';

UPDATE products SET
  description = 'A hydrating facial toner formulated with hyaluronic acid, aloe vera, vegetable glycerin and sodium PCA. Helps support skin hydration and leaves the skin feeling refreshed and comfortable.',
  ingredients = 'Hyaluronic Acid, Aloe Vera, Vegetable Glycerin, Sodium PCA.',
  how_to_use = '1. Cleanse your face thoroughly. 2. Apply the toner using a cotton pad. 3. Gently sweep it across your face, avoiding the eye area. 4. Use once daily, preferably at night. 5. Follow with a moisturizer.',
  details = '["Discontinue use if itching or redness occurs."]'::jsonb
WHERE slug = 'hydrating-face-toner';

UPDATE products SET
  description = 'A facial serum formulated with niacinamide, Zinc PCA and hyaluronic acid, alongside moisture-supporting ingredients. Designed to complement a daily skincare routine and help maintain a balanced-looking, hydrated complexion.',
  ingredients = 'Niacinamide, Zinc PCA, Hyaluronic Acid, moisture-supporting ingredients.',
  how_to_use = '1. Cleanse your face. 2. Apply a few drops using your fingertips. 3. Gently massage into the skin. 4. Allow the serum to absorb before applying moisturizer. 5. Use daily.',
  details = '["Stop using if an adverse reaction occurs."]'::jsonb
WHERE slug = 'niacinamide-serum';

UPDATE products SET
  description = 'A retinol-based facial serum containing retinol liposome, alongside allantoin, collagen peptide, vitamin E, vitamin B5 and hyaluronic acid. Formulated with a combination of skin-conditioning ingredients.',
  ingredients = 'Retinol Liposome, Allantoin, Collagen Peptide, Vitamin E, Vitamin B5, Hyaluronic Acid.',
  how_to_use = '1. Cleanse your face. 2. Apply a pea-sized amount. 3. Follow with moisturizer. 4. Use sunscreen daily, as directed on the packaging. 5. Start twice weekly at night and gradually adjust as the skin adapts.',
  details = '["Not for use during pregnancy, as stated on the packaging.", "Do not apply during sunlight."]'::jsonb
WHERE slug = 'retinol-05-serum';

UPDATE products SET
  description = 'A facial serum formulated with vitamin C, niacinamide, hyaluronic acid and vitamin E. Combines antioxidant and skin-conditioning ingredients with hydration-supporting components to complement a skincare routine.',
  ingredients = 'Vitamin C, Niacinamide, Hyaluronic Acid, Vitamin E.',
  how_to_use = '1. Cleanse your face. 2. Apply a few drops using your fingertips. 3. Gently massage into the skin. 4. Follow with moisturizer and sunscreen. 5. Store the serum in a cool, dark place.',
  details = '["Do not apply during sunlight or heat, as stated on the packaging."]'::jsonb
WHERE slug = 'vitamin-c-serum';

UPDATE products SET
  description = 'A facial serum presented as a glutathione serum. The packaging lists allantoin, collagen peptide, vitamin E, vitamin B5 and hyaluronic acid among its ingredients.',
  ingredients = 'Allantoin, Collagen Peptide, Vitamin E, Vitamin B5, Hyaluronic Acid (as listed on packaging).',
  how_to_use = '1. Cleanse your face. 2. Apply a small amount onto your fingertips or directly onto the skin. 3. Gently massage until absorbed. 4. Use regularly as part of your skincare routine.',
  details = '["Do not apply if redness or irritation occurs."]'::jsonb
WHERE slug = 'glutathione-serum';

UPDATE products SET
  description = 'A hydrating facial serum formulated with hyaluronic acid, sodium PCA, glycerin and allantoin. Helps support skin hydration and leaves the skin feeling soft, refreshed and moisturized.',
  ingredients = 'Hyaluronic Acid, Sodium PCA, Glycerin, Allantoin.',
  how_to_use = '1. Cleanse your face. 2. Apply a few drops onto damp skin. 3. Gently pat into the skin. 4. Follow with moisturizer to help seal in hydration. 5. Use daily.',
  details = '["Do not apply if redness or irritation occurs."]'::jsonb
WHERE slug = 'hyaluronic-acid-serum';
