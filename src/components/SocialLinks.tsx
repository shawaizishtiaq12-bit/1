import { Facebook, Instagram } from 'lucide-react';

type SocialLinksProps = {
  links: { instagram?: string | null; facebook?: string | null; whatsapp?: string | null; tiktok?: string | null };
  variant?: 'light' | 'dark';
};

function WhatsAppIcon() {
  return (
    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.87 9.87 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.45 9.9-9.91 0-2.65-1.03-5.14-2.9-7.01A9.83 9.83 0 0 0 12.04 2Zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.23 8.25-8.23 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.22-8.23 8.22Zm4.52-6.16c-.25-.13-1.47-.72-1.69-.8-.23-.09-.4-.13-.56.12-.17.25-.64.8-.78.97-.15.17-.29.19-.54.06-.25-.12-1.05-.38-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.41.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.6.12.17 1.78 2.71 4.3 3.8.6.26 1.07.41 1.44.53.6.19 1.16.16 1.59.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.17-.47-.29Z" />
    </svg>
  );
}

function TikTokIcon() {
  return (
    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.4 1.15-2.55 2.56-2.55.28 0 .55.05.8.13V9.75a5.76 5.76 0 0 0-.8-.06c-3.17 0-5.76 2.59-5.76 5.76 0 3.16 2.59 5.74 5.76 5.74 3.16 0 5.74-2.58 5.74-5.74V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.3 4.3 0 0 1-3.46-1.48Z" />
    </svg>
  );
}

export function SocialLinks({ links, variant = 'light' }: SocialLinksProps) {
  const items = [
    { label: 'WhatsApp', href: links.whatsapp, icon: <WhatsAppIcon /> },
    { label: 'Instagram', href: links.instagram, icon: <Instagram size={18} /> },
    { label: 'Facebook', href: links.facebook, icon: <Facebook size={18} /> },
    { label: 'TikTok', href: links.tiktok, icon: <TikTokIcon /> },
  ].filter((s) => s.href);

  if (items.length === 0) return null;

  return (
    <div className="flex gap-3">
      {items.map((s) => (
        <a
          key={s.label}
          href={s.href as string}
          target="_blank"
          rel="noreferrer"
          aria-label={s.label}
          className={`inline-flex h-10 w-10 items-center justify-center rounded-full transition-colors ${
            variant === 'light' ? 'bg-white/10 hover:bg-white/20' : 'bg-ink/5 hover:bg-ink/10'
          }`}
        >
          {s.icon}
        </a>
      ))}
    </div>
  );
}
