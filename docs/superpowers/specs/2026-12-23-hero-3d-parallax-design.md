# Hero 3D Cursor Parallax Design

## Intent

Bring the landing-page hero closer to the supplied SIMPEC-H reference: a clean cream canvas, clear headline, and fully visible combine harvester. Add subtle cursor-responsive 3D depth so the machine feels interactive without distracting from the rental service.

## Goals and constraints

- Keep the work limited to the landing-page hero and its existing motion behavior.
- Reuse the current Blade, CSS, and JavaScript setup; add no dependencies.
- Keep the existing scroll parallax and idle float, adding gentle pointer tilt and smooth reset on pointer exit.
- Disable pointer motion for touch input and honor `prefers-reduced-motion`.
- Preserve responsive layout, readable Indonesian content, and keyboard-accessible links.
- Do not alter unrelated uncommitted work in the worktree.

## Approaches

1. **CSS/JavaScript pointer tilt (selected):** use the existing hero image and layered transforms for lightweight cursor parallax. It satisfies the requested interaction and avoids extra dependencies.
2. **Automatic-only motion:** retain scroll/float motion without reacting to cursor. Simpler, but misses the requested cursor animation.
3. **WebGL/Three.js:** can create richer 3D scenes, but is disproportionate for the existing static image and adds runtime weight/dependency.

## Design and implementation calls

Retain the cream-and-green visual language already in the landing page. Adjust the image presentation so the combine is fully visible and balanced with the headline rather than clipped by its frame. Apply a restrained perspective tilt to the visual on fine-pointer movement, with layered parallax and eased return to neutral; do not change the page cursor globally. Keep reduced-motion and touch fallbacks static.

## Verification

Build the frontend and verify the hero layout and pointer behavior at desktop and mobile widths, plus reduced-motion behavior. Run focused existing tests if available; do not alter unrelated failing tests or worktree changes.
