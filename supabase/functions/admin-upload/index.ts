import { createClient } from 'npm:@supabase/supabase-js@2';

const corsHeaders = {
  'Access-Control-Allow-Origin': '*',
  'Access-Control-Allow-Methods': 'POST, OPTIONS',
  'Access-Control-Allow-Headers': 'Content-Type, Authorization, X-Client-Info, Apikey',
};

const BUCKET = 'product-images';
const MAX_BYTES = 10 * 1024 * 1024; // 10 MB per image
const ALLOWED_TYPES: Record<string, string> = {
  'image/jpeg': 'jpg',
  'image/png': 'png',
  'image/webp': 'webp',
  'image/avif': 'avif',
};

function json(body: unknown, status = 200) {
  return new Response(JSON.stringify(body), {
    status,
    headers: { ...corsHeaders, 'Content-Type': 'application/json' },
  });
}

Deno.serve(async (req: Request) => {
  if (req.method === 'OPTIONS') {
    return new Response(null, { status: 200, headers: corsHeaders });
  }

  try {
    const authHeader = req.headers.get('Authorization') ?? '';
    const anonKey = Deno.env.get('SUPABASE_ANON_KEY') ?? '';
    if (!authHeader.startsWith('Bearer ') || authHeader.slice(7) !== anonKey) {
      return json({ error: 'Unauthorized' }, 401);
    }

    const form = await req.formData();
    const file = form.get('file');
    const slug = String(form.get('slug') ?? '').trim();

    if (!(file instanceof File)) {
      return json({ error: 'No file provided' }, 400);
    }
    if (!/^[a-z0-9-]+$/.test(slug)) {
      return json({ error: 'Invalid product reference' }, 400);
    }
    if (file.size > MAX_BYTES) {
      return json({ error: 'Image is larger than 10 MB' }, 400);
    }
    const ext = ALLOWED_TYPES[file.type];
    if (!ext) {
      return json({ error: 'Only JPG, PNG, WebP or AVIF images are allowed' }, 400);
    }

    const serviceClient = createClient(
      Deno.env.get('SUPABASE_URL') ?? '',
      Deno.env.get('SUPABASE_SERVICE_ROLE_KEY') ?? '',
    );

    // Overwrite any previous image for this slot instead of accumulating files
    const path = `public/${slug}/main.${ext}`;
    const { error: uploadError } = await serviceClient.storage
      .from(BUCKET)
      .upload(path, file, { contentType: file.type, upsert: true });
    if (uploadError) throw uploadError;

    const { data } = serviceClient.storage.from(BUCKET).getPublicUrl(path);
    return json({ ok: true, path, url: data.publicUrl });
  } catch (err) {
    console.error('admin-upload failed', err);
    return json({ error: 'Upload failed. Please try again.' }, 500);
  }
});
