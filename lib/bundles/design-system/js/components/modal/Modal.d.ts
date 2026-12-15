import { HTMLAttributes, ReactNode, Ref, RefObject } from 'react';
import { ButtonProps } from '../button/index.js';
import { CheckboxProps } from '../checkbox/index.js';
import { LinkProps } from '../link/index.js';
/** ARIA role of the modal: `dialog`, or `alertdialog` when it needs an immediate answer. */
export type ModalRole = 'dialog' | 'alertdialog';
/** Action button in the modal footer. The label is required and has no default. */
export interface ModalAction extends Omit<ButtonProps, 'label' | 'variant' | 'size' | 'startIcon' | 'endIcon'> {
    /** Visible button text. Use a specific verb that matches the title. */
    label: string;
    /**
     * Ref to the button. Pass the same ref as `initialFocusRef` to focus the least
     * destructive action when a confirmation opens.
     */
    ref?: Ref<HTMLButtonElement>;
}
/**
 * The secondary action. `onClick` is required: the Modal never closes itself,
 * so the consumer decides what the action does (usually calling the same
 * handler as `onClose`).
 */
export interface ModalSecondaryAction extends ModalAction {
    /** Called when the action is clicked. Close the modal here if the action is a way back. */
    onClick: NonNullable<ButtonProps['onClick']>;
}
/** The primary action. Use `danger` only when the action is destructive and hard to undo. */
export interface ModalPrimaryAction extends ModalAction {
    /** Visual style of the primary action: `primary` or `danger`. Defaults to `primary`. */
    variant?: 'primary' | 'danger';
}
/**
 * The one optional footer element: plain `supporting-text`, a low-prominence
 * `button`, a `link` or a `checkbox`. Pick it with `kind`. It is not a slot.
 */
export type ModalFooterContent = {
    /** Short note or status about the task. Plain text only. */
    kind: 'supporting-text';
    /** Pre-translated text shown in the footer. */
    text: string;
} | ({
    kind: 'button';
} & ModalAction) | ({
    kind: 'link';
} & Omit<LinkProps, 'variant'>) | ({
    kind: 'checkbox';
} & CheckboxProps);
interface ModalBaseProps extends Omit<HTMLAttributes<HTMLDivElement>, 'role' | 'aria-describedby'> {
    /** Whether the modal is open. The modal is controlled: update it from `onClose`. */
    open: boolean;
    /** Called when people close the modal with the Close button, Esc or an outside click. */
    onClose: () => void;
    /** Pre-translated title. Rendered as an `h2` and used as the modal's accessible name. */
    title: string;
    /** Pre-translated accessible name for the Close button. */
    closeAriaLabel: string;
    /** Content slot for the body. Start any headings at level 3. */
    children?: ReactNode;
    /** The action that completes the task the title names. Always shown. */
    primaryAction: ModalPrimaryAction;
    /**
     * The other answer to the title's question. Leave out when there is no other
     * answer. It never closes the modal on its own: `onClick` is required, so
     * call `onClose` (or your own close handler) from it when it is a way back.
     */
    secondaryAction?: ModalSecondaryAction;
    /** One optional footer element, shown beside the actions (above them on small screens). */
    footerContent?: ModalFooterContent;
    /** Element to focus on open instead of the first interactive control, such as the least destructive action. */
    initialFocusRef?: RefObject<HTMLElement | null>;
}
/**
 * A plain dialog. `aria-describedby` is optional here.
 */
interface ModalDialogProps {
    /** ARIA role. Defaults to `dialog`. Use `alertdialog` for a confirmation that needs an immediate answer. */
    role?: 'dialog';
    /** Id of the element that describes the modal. Optional for a `dialog`. */
    'aria-describedby'?: string;
}
/**
 * A confirmation that needs an immediate answer. The message must be linked to
 * the modal so a screen reader reads it with the title, so `aria-describedby`
 * is required. An outside click never closes it.
 */
interface ModalAlertDialogProps {
    /** Use `alertdialog` for a confirmation that needs an immediate answer. */
    role: 'alertdialog';
    /** Id of the confirmation's message, rendered in the body. Required so the message is read with the title. */
    'aria-describedby': string;
}
/** Props for Modal. `aria-describedby` is required when `role` is `alertdialog`. */
export type ModalProps = ModalBaseProps & (ModalDialogProps | ModalAlertDialogProps);
/** Dialog that sits on top of the page for one short, focused task and asks people to respond before they carry on. Not for passive feedback (toast), short help (popover), a task that needs the page usable (drawer) or multi-step work (full page). Render Modal outside table and list markup (`<table>`, `<tbody>`, `<ul>`, `<ol>`): it renders a hidden `<span>` where it is declared, which is invalid there. */
export declare const Modal: import('react').ForwardRefExoticComponent<ModalProps & import('react').RefAttributes<HTMLDivElement>>;
export {};
