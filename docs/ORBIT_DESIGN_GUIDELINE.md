# Moneta / Orbital Minimalism — Design Guideline v1.0
Tagline: **Money in motion.** Symbol: **Orbital Coin**, not the letter M.

## Typography
- Primary interface: **Geist** (400, 500, 600, 700), with system-ui fallback. Self-host with appropriate license when deploying.
- Financial figures: Geist, tabular-nums; large balances 40–48px/600; page titles 32px/600; sections 20px/600; body 14–16px/400–500; captions 12px.
- Wordmark: lowercase **moneta**, custom-tracked geometric sans. Do not simulate the first character using the symbol.

## Color tokens
- Carbon: #141414, Ink: #1d1d1f, Pure: #ffffff, Cloud: #f5f5f7, Silver: #b8bbc1.
- Expressive accents (for card customization only): Lime #ddf58a, Orbit #b4a7f5, Aqua #91dad5, Bloom #f5b4cd.
- Main UI is neutral, not pink or lime. Text contrast must meet WCAG AA.
- Silver finish uses cold brushed-metal gradients; Titanium uses dark metallic gradients.

## Layout
- Spacing scale: 4, 8, 12, 16, 24, 32, 48, 64 px.
- Controls: 10–14px radius; panels: 16–22px; cards: 18–24px. Target hit area >=44px.
- Desktop: 224px sidebar and content grid; mobile/tablet: single-column wallet with bottom navigation.
- Keep primary account and card actions visible; don't expose dummy bank balance as real.

## Card and sticker system
- Card dimensions, physical reference: 85.60 × 53.98 × 0.76 mm.
- Card face: simple typography, top issuer + orbit, bottom nickname + masked 4 digits.
- 10 original Moneta stickers are symbolic abstractions, not bank or Shell logos.
- Reference-inspired holographic effect: chrome edge, rainbow foil bands, embossed gloss, and peel/apply spring.
- Place stickers in percentage coordinates. Persist up to 10 per card in the existing `stickers` JSON column; never store arbitrary markup, URLs, or scripts.
- Card finishes and accent selected in the card editor. Photos remain owner scoped.

## Motion
- Card flip ~600ms, hover tilt <=8 degrees, sticker placement spring ~420ms, animated foil sweep 8–14s.
- Respect `prefers-reduced-motion`, keyboard navigation and touch.
- Progressive enhancement: no 3D requirement for core forms, QR tickets, or saved card access.

## Product boundaries
- Moneta is a catalog of card references and tickets, not a bank or payment processor.
- Never request full PAN, CVV, PIN, or claim real-time bank balance integration without provider APIs.
