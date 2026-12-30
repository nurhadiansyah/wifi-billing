# DESIGN.md: DreamNet Indonesia

## Design Read

Reading this as: Indonesian residential and business ISP web platform (landing page, public bill lookup and payment checkout, subscriber portal, admin operations dashboard, and iForte Berita Acara PDF generator) for DreamNet Indonesia (CV Laju Bersama Makmur, Makassar), in an assertive fiber-optic editorial-utilitarian style derived from the official DreamNet logo, dial ENERGY 3 / RHYTHM 3 / MOTION 2.

Dial: ENERGY 3 / RHYTHM 3 / MOTION 2

## Brand Identity & Assets

- **Brand:** DreamNet Indonesia (CV Laju Bersama Makmur)
- **Tagline (from official logo):** Bebaskan Mimpimu
- **Region:** Makassar, Indonesia
- **Real Contact Channels:** WhatsApp `0852-5648-6282` (`https://wa.me/6285256486282`), Email `support@dreamnetindonesia.com`
- **Existing Brand Assets (do not fabricate replacements):**
  - `public/assets1/images/dreamnet.svg` and `public/assets1/images/logo.png` (official DreamNet mark and wordmark)
  - `public/assets1/images/favicon.png` (official DreamNet D-emblem)
  - `public/images/iforte-logo.png` (official iForte mark for Berita Acara document workflow)
- **Identity Motif:** Signal Arc and Fiber Node geometry extracted directly from the DreamNet "D" emblem: clean diagonal fiber traces ending in circular terminal nodes, paired with sharp 1px architectural divider rules and tabular numeric figures (`tabular-nums`) for speeds, Rupiah pricing, and invoice references.

## Color System (R-01, R-25, R-29)

Active palette is capped at 2 core brand colors + 1 deliberate accent, plus neutrals and functional status colors. Every text pair is verified at or above WCAG AA (4.5:1 normal text, 3.0:1 large text and non-text UI boundaries).

### Core Brand & Accent
- **Core 1 (Deep Signal Navy):** `#0A1D3D` (extracted from logo wordmark; anchors headings in light mode, hero/CTA contrast bands, and dark-mode base)
- **Core 2 (DreamNet Cobalt):** `#004CC7` (light primary action, 7.35:1 with `#FFFFFF`) / `#1D63DB` (dark primary action, 5.44:1 with `#FFFFFF`)
- **Deliberate Accent (Fiber Cyan, used sparingly at key focal points):** `#026AA2` on light surfaces (5.86:1 on `#FFFFFF`) and `#38BDF8` on Deep Navy surfaces (7.80:1 on `#0A1D3D`)

### Light Theme (Default)
- Page ground: `#F6F8FB`
- Card / Panel surface: `#FFFFFF`
- Subtle surface: `#EDF2F8`
- Primary ink: `#0A1D3D` (15.71:1 on `#F6F8FB`, 16.72:1 on `#FFFFFF`)
- Muted ink: `#475569` (7.12:1 on `#F6F8FB`, 7.58:1 on `#FFFFFF`)
- Control border (non-text >= 3:1): `#64748B` (4.76:1 on `#FFFFFF`)
- Structural hairline divider: `#CBD5E1`

### Dark Theme (`[data-theme="dark"]`, toggled persistently via `localStorage`)
- Page ground: `#071226`
- Card / Panel surface: `#0D1E3A`
- Subtle surface: `#13294D`
- Primary ink: `#F1F5F9` (17.06:1 on `#071226`, 15.17:1 on `#0D1E3A`)
- Muted ink: `#B4C5DC` (10.65:1 on `#071226`, 9.46:1 on `#0D1E3A`)
- Control border (non-text >= 3:1): `#5B7DB1` (3.97:1 on `#0D1E3A`)
- Structural hairline divider: `#223A61`

### Functional Status (always paired with text or icon, never color alone)
- Success: `#0F6B43` on `#E6F6EE` (5.86:1 light) / `#6EE7B7` on `#0A3024` (9.43:1 dark)
- Warning: `#854D0E` on `#FEF3C7` (6.15:1 light) / `#FCD34D` on `#3B2809` (9.75:1 dark)
- Danger: `#B91C1C` on `#FEE2E2` (5.30:1 light) / `#FCA5A5` on `#3B1014` (8.71:1 dark)
- Info: `#075985` on `#E0F2FE` (6.59:1 light) / `#7DD3FC` on `#0C2D48` (8.48:1 dark)

## Typography (R-06, R-31)

- **Display / Headings:** `Bricolage Grotesque` (weights 600, 700, 800). Chosen for its crisp optical contrast and architectural character that fits an assertive fiber-network brand without defaulting to AI-standard fonts (Inter, Space Grotesk, Geist).
- **Body / Interface:** `Plus Jakarta Sans` (weights 400, 500, 600, 700). Indonesian-designed geometric sans with high legibility for Bahasa Indonesia copy and native tabular numerals (`font-variant-numeric: tabular-nums`) for prices, speeds, dates, and invoice codes.
- **Fluid Scale:** Headings use `clamp()` so desktop authority scales down cleanly on narrow viewports without overflow or fixed-px rigidity.

## Surfaces, Radius, Shadows & Motion (R-10 to R-13, R-19, R-39)

- **Radius hierarchy (R-11):** Inputs `6px`, buttons `8px`, cards/panels `12px`, modals `14px`, compact status badges `4px` (no pill-everything default).
- **Glassmorphism (R-10):** Not stacked across components. Solid high-contrast surfaces throughout; sticky header uses solid translucent tint without multi-layer blur stacks.
- **Shadows (R-12) & Glow (R-13):** Flat crisp borders by default. Subtle elevation shadow reserved strictly for floating overlays (modals, dropdowns, mobile navigation drawer) and the hero interactive bill-lookup card. Zero ambient neon glow.
- **Motion (MOTION 2, R-19, R-39):** Purposeful scroll-reveal choreography (`IntersectionObserver`, single-run `18px` vertical settle and opacity fade) to pace asymmetric sections on the public site, crisp interactive hover/active feedback, zero endless pulsing/floating loops, and full shutdown under `@media (prefers-reduced-motion: reduce)`.

## Surface Composition & Decision Architecture

1. **Public Landing (`/`):** Asymmetric 7/5 hero pairing the value headline with the live Cek Tagihan form immediately above the fold, followed by an asymmetric 4/8 editorial capability ledger (flagship Unlimited Tanpa FUP row + 3 structural pillars), a 4-tier real package comparison grid (10/15/20/30 Mbps with 15 Mbps highlighted for household value), an asymmetric direct-contact band, and an honest 3-column footer with only real working links.
2. **Info & Public Payment (`/tentang-kami`, `/kebijakan-privasi`, `/syarat-ketentuan`, `/cek-tagihan`, `/pay/{invoice}`):** Unified shared header/footer, single editorial column for reading comfort, crisp invoice summary + payment checkout with actionable states.
3. **Authentication (`/login`, `/register`, password views):** Asymmetric 2-panel desktop split (DreamNet brand panel + accessible form card) collapsing cleanly on mobile, native show/hide password `<button>`, no emojis, no zoom-blocking meta tags.
4. **Admin & Client Portal (`layouts/admin_master`):** Designed navigation shell with grouped destinations, left accent bar + weight active marker surviving mobile drawer and desktop collapse, working Light/Dark toggle, accessible focus rings, and decision-first dashboards built from real database metrics.
5. **Berita Acara Generator (`/beritaacara`):** Light-first document workbench matching the live A4 paper preview, working Light/Dark toggle, clean empty-by-default fields with explicit placeholder guidance (no fake prefilled real-company customer data), accessible native `<button>` controls, and Escape-closable PDF preview modal.
