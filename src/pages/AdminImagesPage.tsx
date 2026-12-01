import { useCallback, useRef, useState } from 'react';
import { Upload, Check, Loader2, ImageIcon } from 'lucide-react';
import { useStore } from '@/lib/store';
import { supabase } from '@/lib/supabase';

interface UploadState {
  status: 'idle' | 'uploading' | 'done' | 'error';
  url?: string;
  message?: string;
}

const ACCEPTED = 'image/jpeg,image/png,image/webp,image/avif';

export function AdminImagesPage() {
  const { products, bundles, productBySlug, bundleBySlug } = useStore();
  const [uploads, setUploads] = useState<Record<string, UploadState>>({});
  const [assigning, setAssigning] = useState<string | null>(null);
  const inputRefs = useRef<Record<string, HTMLInputElement | null>>({});

  const items = [
    ...products.map((p) => ({ slug: p.slug, name: p.name, kind: 'Product' as const, current: p.images?.[0] ?? null })),
    ...bundles.map((b) => ({ slug: b.slug, name: b.name, kind: 'Bundle' as const, current: b.images?.[0] ?? null })),
  ];

  const uploadFile = useCallback(
    async (slug: string, file: File) => {
      setUploads((prev) => ({ ...prev, [slug]: { status: 'uploading' } }));
      try {
        const apiUrl = `${import.meta.env.VITE_SUPABASE_URL}/functions/v1/admin-upload`;
        const headers: Record<string, string> = {
          Authorization: `Bearer ${import.meta.env.VITE_SUPABASE_ANON_KEY}`,
        };
        const body = new FormData();
        body.append('file', file);
        body.append('slug', slug);
        const response = await fetch(apiUrl, { method: 'POST', headers, body });
        if (!response.ok) {
          const payload = (await response.json().catch(() => null)) as { error?: string } | null;
          throw new Error(payload?.error ?? `Upload failed (${response.status})`);
        }
        const payload = (await response.json()) as { url?: string };
        if (!payload?.url) throw new Error('Upload response was missing the image address');
        setUploads((prev) => ({ ...prev, [slug]: { status: 'done', url: payload.url } }));
      } catch (cause) {
        console.error('image upload failed', cause);
        setUploads((prev) => ({
          ...prev,
          [slug]: { status: 'error', message: 'Could not upload that image. Please try again.' },
        }));
      }
    },
    [],
  );

  const assignImage = useCallback(
    async (slug: string, kind: 'Product' | 'Bundle', url: string) => {
      setAssigning(slug);
      try {
        const table = kind === 'Product' ? 'products' : 'bundles';
        const { error } = await supabase.from(table).update({ images: [url] }).eq('slug', slug);
        if (error) throw error;
        // Refresh the in-memory catalogue so the storefront reflects it immediately
        window.location.reload();
      } catch (cause) {
        console.error('image assign failed', cause);
        setAssigning(null);
        setUploads((prev) => ({
          ...prev,
          [slug]: { status: 'error', message: 'The image uploaded but could not be linked. Please try again.' },
        }));
      }
    },
    [],
  );

  return (
    <div className="bg-white">
      <div className="wrap section-pad max-w-4xl">
        <h1 className="text-3xl font-bold text-ink">Product Images</h1>
        <p className="mt-2 max-w-xl text-[14px] leading-[150%] text-muted">
          Upload one main photo for each product and bundle. Images up to 10 MB in JPG, PNG, WebP or AVIF.
          Uploading again for the same item replaces the previous photo.
        </p>

        <div className="mt-10 flex flex-col gap-4">
          {items.map((item) => {
            const state = uploads[item.slug] ?? { status: 'idle' as const };
            const preview = state.status === 'done' && state.url ? state.url : item.current;
            return (
              <div
                key={item.slug}
                className="flex flex-col gap-4 rounded-3xl border border-ink/5 bg-surface-grey p-5 sm:flex-row sm:items-center"
              >
                <div className="h-24 w-24 shrink-0 overflow-hidden rounded-2xl bg-surface-cyan">
                  {preview ? (
                    <img src={preview} alt={`${item.name} photo`} className="h-full w-full object-cover" />
                  ) : (
                    <div className="flex h-full w-full items-center justify-center text-primary-400/60">
                      <ImageIcon size={28} />
                    </div>
                  )}
                </div>

                <div className="min-w-0 flex-1">
                  <p className="text-[11px] font-semibold uppercase tracking-nav text-muted">
                    {item.kind}
                  </p>
                  <p className="truncate text-[15px] font-semibold text-ink">{item.name}</p>
                  {state.status === 'error' && state.message ? (
                    <p className="mt-1 text-[13px] text-warning-600">{state.message}</p>
                  ) : null}
                  {state.status === 'done' ? (
                    <p className="mt-1 flex items-center gap-1 text-[13px] text-ink">
                      <Check size={14} /> Uploaded — link it below to save
                    </p>
                  ) : null}
                </div>

                <div className="flex shrink-0 flex-col items-stretch gap-2 sm:flex-row sm:items-center">
                  <input
                    ref={(el) => {
                      inputRefs.current[item.slug] = el;
                    }}
                    type="file"
                    accept={ACCEPTED}
                    className="hidden"
                    onChange={(e) => {
                      const file = e.target.files?.[0];
                      e.target.value = '';
                      if (file) void uploadFile(item.slug, file);
                    }}
                  />
                  <button
                    type="button"
                    onClick={() => inputRefs.current[item.slug]?.click()}
                    disabled={state.status === 'uploading'}
                    className="inline-flex items-center justify-center gap-2 rounded-full bg-ink px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-ink/85 disabled:opacity-50"
                  >
                    {state.status === 'uploading' ? (
                      <Loader2 size={15} className="animate-spin" />
                    ) : (
                      <Upload size={15} />
                    )}
                    {state.status === 'uploading' ? 'Uploading…' : 'Upload'}
                  </button>
                  {state.status === 'done' && state.url ? (
                    <button
                      type="button"
                      onClick={() => void assignImage(item.slug, item.kind, state.url as string)}
                      disabled={assigning === item.slug}
                      className="inline-flex items-center justify-center gap-2 rounded-full border border-ink/15 bg-white px-5 py-2.5 text-[13px] font-semibold text-ink transition hover:border-ink disabled:opacity-50"
                    >
                      {assigning === item.slug ? <Loader2 size={15} className="animate-spin" /> : <Check size={15} />}
                      Save
                    </button>
                  ) : null}
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </div>
  );
}
