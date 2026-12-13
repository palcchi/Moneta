# Moneta Orbit implementation — 2026-12-13

Lihat [rilis Orbital Studio dan hasil QA terbaru](SPATIAL_STUDIO.md). Bagian di bawah mendokumentasikan iterasi sebelumnya.

## Committed directly to main
- `asset/img/moneta-orbit.svg`: original abstract Orbital Coin mark, replacing the literal M in header and cards.
- `asset/css/orbit.css`: neutral premium brand palette, silver / titanium materials, foil effects, sticker shapes and attachment motion.
- `application/views/kartu/v_kartu_form.php`: material finish, reflection tint, 10 original foil stickers.
- `application/views/kartu/v_kartu_visual.php`: renders the saved sticker coordinates on card faces.
- `asset/js/card-editor.js`: add, position, remove via pointer and keyboard; auto-update preview.
- `application/controllers/Kartu.php`: whitelist sticker IDs and validate count and coordinates, persist in existing columns.
- `preview/orbit-studio.html`: standalone HTML/CSS preview with interactive stickers, card finish and tilt.
- `docs/ORBIT_DESIGN_GUIDELINE.md`: design tokens, type and motion guidelines.

## Design source
A provided image of a rainbow holographic foil sticker served as a material and edge-light reference. The implemented symbols are original abstract forms and do not reproduce the Shell logo or its trademark silhouette.

## Data compatibility
Existing `kartu_wallet.finish`, `kartu_wallet.accent`, `kartu_wallet.stickers` fields are reused. No schema change required, assuming the current repository database schema has been installed. Existing card photo behavior remains enabled.

## QA coverage and limitations
- Verified repository paths and the latest main commit by GitHub API.
- Checked integration references and corrected a stylesheet newline + header image path.
- Static preview is committed; no browser/WebGL end-to-end or MySQL integration tests were performed in this session.
- This implementation is CSS dimensional card styling. The earlier GLB models have **not** been committed to the repository or wired into Three.js, and are not represented as production-integrated real-time meshes.
- InfinityFree deployment is not automatically implied by writing to GitHub. Hosting must be synced and production QA performed separately.
- Existing open PR #8 alters some overlapping visual identity / card styles. Review conflicts and expectations before merging it.

## Next tests
Run `php -l` on edited PHP files; test create/edit/reload with 0, 1 and 10 stickers, invalid sticker POST, photo upload, card detail, dashboard, tablet and desktop. Verify real hosting is updated only after deployment.
