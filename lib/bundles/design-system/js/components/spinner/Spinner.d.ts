import { HTMLAttributes } from 'react';
/** Size of a Spinner: `sm` (20px, label beside) or `lg` (64px, label beneath). */
export type SpinnerSize = 'sm' | 'lg';
/** Colour treatment of a Spinner: `primary` for light surfaces or `inverse` for dark and filled surfaces. */
export type SpinnerAppearance = 'primary' | 'inverse';
/** Props for Spinner. */
export interface SpinnerProps extends Omit<HTMLAttributes<HTMLSpanElement>, 'children'> {
    /**
     * Pre-translated text saying what is happening, e.g. "Saving changes...".
     * Always required: it is the spinner's accessible name, and is shown on
     * screen only when `showLabel` is true. Prefer this over `aria-label`: an
     * `aria-label` override replaces the accessible name, and with `showLabel`
     * on it must still contain the visible text (WCAG 2.5.3 Label in Name).
     */
    labelText: string;
    /** Shows `labelText` as visible text. When false, the text stays available to screen readers only. */
    showLabel?: boolean;
    /** How much space the spinner takes. Small sits inside or beside a control; large is for a page or main content area. */
    size?: SpinnerSize;
    /** Colours of the ring and label. Use `inverse` on dark or strongly coloured surfaces, such as a filled primary button. */
    appearance?: SpinnerAppearance;
    /**
     * Waits about 300ms before showing the spinner, so loads that finish quickly
     * don't flash. Use it for content loading in a region or on a page. Leave it
     * off for a response to something the person has just done, which should
     * show straight away.
     */
    delay?: boolean;
}
/** Shows that the system is working on something and the person needs to wait, when the wait has no known length. Not interactive. For progress towards a known total use ProgressBar. */
export declare const Spinner: import('react').ForwardRefExoticComponent<SpinnerProps & import('react').RefAttributes<HTMLSpanElement>>;
