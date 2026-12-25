# SIMPEC-H Sky Hero Design

## Intent

Reshape the landing-page hero to follow the supplied reference: compact navigation, oversized centered headline, and a wide harvest scene anchored along the bottom. Keep the existing SIMPEC-H identity and make the service actions easy to find.

## Goals and boundaries

- Keep the SIMPEC-H logo, existing Indonesian headline, navigation destinations, and "Ajukan sewa" / "Lihat alur" actions.
- Use the existing `hero-combine.jpg` asset as the lower landscape visual.
- Limit the redesign to the landing header and hero; leave the rest of the landing page and role-specific pages unchanged.
- Retain subtle pointer parallax and scroll motion where supported; honor reduced-motion preferences.
- Add no dependencies or new image assets.

## Approaches considered

1. **Existing field photo (`hero-combine.jpg`) — selected:** naturally supplies the sky/field horizon in the reference and avoids the gray backdrop in the isolated 3D render.
2. **Existing 3D render (`combine-3d.png`):** keeps the isolated product look, but its solid gray backdrop conflicts with a full sky-blue hero.
3. **Photo background plus 3D render overlay:** offers more depth, but combines two existing visuals with different backgrounds and risks a busy, mismatched composition.

## Visual design

- Palette: light sky blue `#c9e2ff`, deep navy `#18365f`, SIMPEC forest green `#3f6048`, and existing cream `#f3eee3` for restrained transitions.
- Typography: keep Plus Jakarta Sans; use a large, tightly tracked, centered headline.
- Layout: small transparent header with SIMPEC-H navigation; centered two-line headline and current CTAs above a full-width lower field image.

```text
[SIMPEC-H logo                            Beranda  Tentang  Layanan  Masuk]

                       Panen lebih cepat.
                     Hasil tercatat jelas.
                      [Ajukan sewa] [Lihat alur]

                 [combine di sawah, memenuhi bawah]
```

## Motion and implementation

Reuse Blade, Tailwind v4, and existing CSS/JavaScript. Keep the image responsive, use restrained pointer/scroll parallax, and disable motion for touch/reduced-motion. Preserve the existing landing navigation links, including role-specific sign-in and registration actions.

## Verification

Check desktop and narrow viewport layout, navigation and CTA links, image loading, pointer exit reset, reduced-motion behavior, frontend build, and the existing test suite. Do not repair unrelated pre-existing failures.
