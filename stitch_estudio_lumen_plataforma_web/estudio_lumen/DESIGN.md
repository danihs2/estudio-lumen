---
name: Estudio Lumen
colors:
  surface: '#fdf8f6'
  surface-dim: '#ddd9d7'
  surface-bright: '#fdf8f6'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f7f3f0'
  surface-container: '#f2edeb'
  surface-container-high: '#ece7e5'
  surface-container-highest: '#e6e2df'
  on-surface: '#1c1b1a'
  on-surface-variant: '#56423b'
  inverse-surface: '#31302f'
  inverse-on-surface: '#f4f0ee'
  outline: '#89726a'
  outline-variant: '#ddc0b7'
  surface-tint: '#9f411b'
  primary: '#9c3f19'
  on-primary: '#ffffff'
  primary-container: '#bc572f'
  on-primary-container: '#fffbff'
  inverse-primary: '#ffb59b'
  secondary: '#586249'
  on-secondary: '#ffffff'
  secondary-container: '#dce7c7'
  on-secondary-container: '#5e684e'
  tertiary: '#80512e'
  on-tertiary: '#ffffff'
  tertiary-container: '#9c6944'
  on-tertiary-container: '#fffbff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdbcf'
  primary-fixed-dim: '#ffb59b'
  on-primary-fixed: '#380d00'
  on-primary-fixed-variant: '#7f2b04'
  secondary-fixed: '#dce7c7'
  secondary-fixed-dim: '#c0cbac'
  on-secondary-fixed: '#161e0a'
  on-secondary-fixed-variant: '#414a32'
  tertiary-fixed: '#ffdcc5'
  tertiary-fixed-dim: '#f7b98e'
  on-tertiary-fixed: '#301400'
  on-tertiary-fixed-variant: '#673d1b'
  background: '#fdf8f6'
  on-background: '#1c1b1a'
  surface-variant: '#e6e2df'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 56px
    fontWeight: '400'
    lineHeight: 64px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 38px
    fontWeight: '400'
    lineHeight: 44px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 36px
    fontWeight: '400'
    lineHeight: 44px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 28px
    fontWeight: '400'
    lineHeight: 36px
    letterSpacing: 0em
  headline-md:
    fontFamily: Playfair Display
    fontSize: 26px
    fontWeight: '500'
    lineHeight: 34px
  headline-sm:
    fontFamily: Playfair Display
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 15px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 20px
  label-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.04em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 10px
    fontWeight: '600'
    lineHeight: 14px
    letterSpacing: 0.08em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1.5rem
  gutter-mobile: 1rem
  gutter-desktop: 2.5rem
  margin: 2rem
  margin-mobile: 1.25rem
  margin-desktop: 4rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.75rem
  space-xl: 3rem
---

## Brand & Style

This design system embodies the intimacy, quiet luxury, and deliberate craft of Mexico's premier fine-art and auteur photography atelier. The visual language merges modern editorial publication design with warm, cinematic minimalism—favoring silent prestige over digital noise. 

The aesthetic evokes tactile materiality: textured cotton paper, natural linen, soft sunlight filtered through architectural studio blinds, and deep darkroom silver gelatin prints. The experience is tailored for collectors, creative directors, and discerning clients seeking high-end portraiture, editorial features, and fine-art commissions.

Design principles:
- **Cinematic Framing:** Media elements and canvases utilize strict aspect ratio disciplines (3:4, 16:9, 1:1) with museum-grade breathing space, letting imagery command reverence.
- **Warm Editorial Restraint:** Interfaces present content with deliberate quietude. High-density chrome is rejected in favor of atmospheric typography, generous margins, and subtle tonal shifts.
- **Physical Materiality:** Shadows are feather-light and ambient; borders emulate the deckled edge of archival fine-art paper rather than synthetic digital dividers.

## Colors

The color palette is rooted in artisanal darkrooms and sun-bleached Mexican stone:

- **Primary (`#C05A32` - Terracota Quemado):** Expressive warmth used sparingly for focal actions, key active states, interactive focal points, and download triggers.
- **Secondary (`#768065` - Salvia / Olivo Silvestre):** Subdued, natural sage tone reserved for validation, confirmation steps, and serene status indicators.
- **Tertiary (`#8A5A36` - Ámbar Curado):** Deep umber/warm bronze for secondary accents, metadata highlights, and intermediate client phase states.
- **Neutral Base (`#1A1918` - Carbón Suave):** A softened black providing rich, legible contrast for typography and high-tier framing without the harshness of `#000000`.

### Background & Surface Hierarchy
- **Canvas / Background:** `#FBF9F5` (Marfil Natural)
- **Surface Level 1 (Cards, panels):** `#F5F1EB` (Lino Pálido)
- **Surface Level 2 (Hover states, borders, inputs):** `#EAE5DE` (Piedra Arena)
- **Surface Accent / Selected:** `#F3EDE6`

### Operational Status Palette
- **Solicitado:** Background `#F2EDE4`, Text `#6E665B`, Border `#E2D9CC`.
- **En selección:** Background `#FAF1E8`, Text `#9A4C24`, Dot `#C05A32`.
- **Selección confirmada:** Background `#EDF1EC`, Text `#43523B`, Border `#D2DDD0`.
- **Listo:** Background `#F9EDE8`, Text `#8E3E1C`, Action Icon `#C05A32`.

## Typography

The typographical pairing reflects a dialogue between literary grace and gallery curatorial precision:

- **Display & Headlines (`Playfair Display`):** Elegant, high-contrast transitional serifs that lend poetic gravity to editorial titles, client names, project series titles, and narrative introductions. Italics are reserved for auteur notes, medium descriptions, and emotional emphasis.
- **Body & Functional UI (`Plus Jakarta Sans`):** Clean, warm geometric sans-serif ensuring effortless legibility in gallery metrics, contract details, proofing selection counts, metadata, and interactive states.
- **Micro-Labels & Metadata (`label-sm`):** Rendered in uppercase with generous letter spacing (`0.08em`) to mirror luxury catalog formatting and fine-art numbering.

## Layout & Spacing

The layout is built upon an architectural grid with deliberate, spacious pacing reminiscent of a physical art monograph:

- **Grid Architecture:** 12-column responsive fluid grid on desktop (`margin-desktop: 4rem`, `gutter-desktop: 2.5rem`), transitioning to 8 columns on tablet and 4 columns on mobile devices (`margin-mobile: 1.25rem`, `gutter-mobile: 1rem`).
- **Whitespace Philosophy:** Whitespace is treated as active material. Large gaps (`space-xl`) isolate visual stories, preventing visual contamination between neighboring photo collections.
- **Exhibition Columns:** Photo spreads avoid cramped tiling. Full-width views alternate with 2-column asymmetric arrangements (e.g., 7 columns for a portrait, 5 columns for accompanying curatorial notes).

## Elevation & Depth

This design system avoids artificial drop shadows and skeuomorphic gradients. Elevation is achieved through tone, layering, and tactile physical proximity:

- **Tonal Stepping:** Surfaces elevate by shifting from `#FBF9F5` (base background) to `#F5F1EB` (containers and cards) and `#EAE5DE` (interactive items or selected cards).
- **Feathered Sun Shadows:** When depth is strictly necessary (e.g., floating image inspector, persistent action docks, lightboxes), shadows emulate soft warm sunlight:
  - Ambient: `0 8px 30px -4px rgba(44, 42, 41, 0.05), 0 2px 8px -2px rgba(44, 42, 41, 0.03)`
  - Floating Overlays: `0 24px 48px -12px rgba(26, 25, 24, 0.08)`
- **Deckled Edge Dividers:** Outlines use ultra-subtle warm borders (`1px solid #EAE5DE` or `rgba(26, 25, 24, 0.06)`), never high-contrast industrial lines.

## Shapes

The geometry balances structured architectural framing with organic warmth:

- Standard components (buttons, input fields, interactive chips) use `0.5rem` (8px) corners.
- Photographic containers and proofing cards employ `rounded-lg` (`1rem` / 16px) or `rounded-xl` (`1.5rem` / 24px) for full-width featured galleries, softening the digital border.
- Media elements maintain rigorous fixed aspect ratios (`3:4` for editorial portraiture, `16:9` for cinematic narrative frames, and `1:1` for architectural and composition details).

## Components

### Buttons & Interactive Triggers
- **Primary Action (Call to Action / Approval):** Background `#C05A32`, text `#FBF9F5`, border-radius `0.5rem`, padding `0.875rem 1.75rem`. Typography `label-lg`. Microinteraction: subtle opacity fade to `0.9` and `translateY(-1px)` over 200ms ease.
- **Secondary (Editorial Ghost):** Background transparent, border `1px solid #2C2A29`, text `#1A1918`. Hover: background `#F5F1EB`.
- **Text Link / Curatorial Action:** Typography `label-md`, underline with 3px offset, color `#1A1918`, hover color `#C05A32` with transition.

### Workflow Status Badges
Pill-shaped badges (`roundedness: 3`, padding `0.375rem 0.875rem`, typography `label-sm` uppercase):
- **«Solicitado»:** Background `#F2EDE4`, text `#6E665B`, subtle border `1px solid #E2D9CC`.
- **«En selección»:** Background `#FAF1E8`, text `#9A4C24`, incorporates a 6px glowing indicator dot in `#C05A32` aligned left.
- **«Selección confirmada»:** Background `#EDF1EC`, text `#43523B`, border `1px solid #D2DDD0`.
- **«Listo»:** Background `#F9EDE8`, text `#8E3E1C`, accompanies an inline icon for asset download and proof review.

### Photography Gallery Cards
- **Card Shell:** Background `#F5F1EB`, border `1px solid #EAE5DE`, border-radius `1rem`, overflow hidden.
- **Image Container:** Strict aspect ratio containers (`aspect-[3/4]`, `aspect-[16/9]`, `aspect-square`). Image features gentle 400ms transition on hover (`scale(1.02)`).
- **Metadata Tray:** Embedded beneath or overlaid with a gentle bottom scrim (`linear-gradient(transparent, rgba(26,25,24,0.6))`). Contains shot numbering in `label-sm`, title in `headline-sm`, and quick-selection triggers.

### Selection Controls & Inputs
- **Checkboxes & Proofing Selectors:** Circular 24px discs. Unchecked: `1.5px solid #2C2A29` on `#FBF9F5`. Checked: background `#C05A32`, border `#C05A32` with an ivory tick.
- **Input Fields:** Background `#F5F1EB`, border `1px solid #EAE5DE`, active focus border `1px solid #C05A32`, text `#1A1918`, padding `0.875rem 1.25rem`. No harsh dropshadows.