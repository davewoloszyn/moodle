/**
 * Shared scrim that dims (and blurs) the page behind a layered surface such
 * as Modal, so future overlays (drawer, for example) look the same.
 *
 * It wraps Floating UI's `FloatingOverlay`, which fixes the element over the
 * viewport and can lock page scroll. The dim and blur come from `scrim.css`;
 * the host adds its own layout (centring, z-index) through `className`.
 * Internal: not exported from the package.
 */
export declare const Scrim: import('react').ForwardRefExoticComponent<Omit<Omit<import('react').DetailedHTMLProps<import('react').HTMLAttributes<HTMLDivElement>, HTMLDivElement>, "ref"> & import('@floating-ui/react').FloatingOverlayProps & import('react').RefAttributes<HTMLDivElement>, "ref"> & import('react').RefAttributes<HTMLDivElement>>;
