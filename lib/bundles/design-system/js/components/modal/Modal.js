import { FloatingFocusManager, FloatingPortal, useDismiss, useFloating, useInteractions, useMergeRefs, useRole } from "@floating-ui/react";
import { forwardRef, useEffect, useId, useLayoutEffect, useState } from "react";
import { Scrim } from "../_internal/Scrim.js";
import { Button } from "../button/Button.js";
import { Checkbox } from "../checkbox/Checkbox.js";
import { CloseButton } from "../close-button/CloseButton.js";
import { Link } from "../link/Link.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// components/modal/Modal.tsx
var allowedRoles = ["dialog", "alertdialog"];
var allowedPrimaryVariants = ["primary", "danger"];
var INPUT_SELECTOR = "input:not([type=\"hidden\"]), select, textarea, [contenteditable]:not([contenteditable=\"false\"])";
var withoutKind = (value) => {
	const rest = { ...value };
	delete rest.kind;
	return rest;
};
var renderFooterContent = (footerContent) => {
	switch (footerContent.kind) {
		case "supporting-text": return /* @__PURE__ */ jsx("p", {
			className: "mds-modal__supporting-text",
			children: footerContent.text
		});
		case "button": {
			const buttonProps = withoutKind(footerContent);
			return /* @__PURE__ */ jsx(Button, {
				...buttonProps,
				variant: "ghost",
				size: "lg"
			});
		}
		case "link": {
			const linkProps = withoutKind(footerContent);
			return /* @__PURE__ */ jsx(Link, {
				variant: "primary",
				...linkProps
			});
		}
		case "checkbox": {
			const checkboxProps = withoutKind(footerContent);
			return /* @__PURE__ */ jsx(Checkbox, { ...checkboxProps });
		}
		default: return null;
	}
};
/** Dialog that sits on top of the page for one short, focused task and asks people to respond before they carry on. Not for passive feedback (toast), short help (popover), a task that needs the page usable (drawer) or multi-step work (full page). Render Modal outside table and list markup (`<table>`, `<tbody>`, `<ul>`, `<ol>`): it renders a hidden `<span>` where it is declared, which is invalid there. */
var Modal = forwardRef(function Modal({ open, onClose, title, closeAriaLabel, children, primaryAction, secondaryAction, footerContent, role, initialFocusRef, className, ...props }, ref) {
	const titleId = useId();
	const [bodyEl, setBodyEl] = useState(null);
	const [contentEl, setContentEl] = useState(null);
	const [isBodyScrollable, setIsBodyScrollable] = useState(false);
	const [anchorEl, setAnchorEl] = useState(null);
	const [direction, setDirection] = useState("ltr");
	useEffect(() => {}, [role]);
	const describedBy = props["aria-describedby"];
	useEffect(() => {}, [role, describedBy]);
	useEffect(() => {}, [primaryAction.variant]);
	const resolvedRole = role && allowedRoles.includes(role) ? role : "dialog";
	useLayoutEffect(() => {
		if (!bodyEl) return;
		const measure = () => setIsBodyScrollable(bodyEl.scrollHeight > bodyEl.clientHeight);
		measure();
		if (typeof ResizeObserver === "undefined") return;
		const observer = new ResizeObserver(measure);
		observer.observe(bodyEl);
		if (contentEl) observer.observe(contentEl);
		return () => observer.disconnect();
	}, [bodyEl, contentEl]);
	useLayoutEffect(() => {
		if (anchorEl) setDirection(getComputedStyle(anchorEl).direction === "rtl" ? "rtl" : "ltr");
	}, [anchorEl]);
	const { refs, context } = useFloating({
		open,
		onOpenChange: (nextOpen) => {
			if (!nextOpen) onClose();
		}
	});
	const dismiss = useDismiss(context, { outsidePress: () => resolvedRole !== "alertdialog" && footerContent?.kind !== "checkbox" && (!bodyEl || !bodyEl.querySelector(INPUT_SELECTOR)) });
	const floatingRole = useRole(context, { role: resolvedRole });
	const { getFloatingProps } = useInteractions([dismiss, floatingRole]);
	const mergedRef = useMergeRefs([refs.setFloating, ref]);
	if (!open) return null;
	const classes = ["mds-modal"];
	if (className) classes.push(className);
	const { variant: requestedVariant, ...primaryProps } = primaryAction;
	const primaryVariant = requestedVariant && allowedPrimaryVariants.includes(requestedVariant) ? requestedVariant : "primary";
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("span", {
		ref: setAnchorEl,
		hidden: true,
		"aria-hidden": "true"
	}), /* @__PURE__ */ jsx(FloatingPortal, { children: /* @__PURE__ */ jsx(Scrim, {
		lockScroll: true,
		className: "mds-modal__overlay",
		dir: direction,
		children: /* @__PURE__ */ jsx(FloatingFocusManager, {
			context,
			modal: true,
			outsideElementsInert: true,
			initialFocus: initialFocusRef ?? 0,
			returnFocus: true,
			children: /* @__PURE__ */ jsxs("div", {
				ref: mergedRef,
				className: classes.join(" "),
				"aria-labelledby": titleId,
				...getFloatingProps(props),
				"aria-modal": "true",
				children: [
					/* @__PURE__ */ jsxs("div", {
						className: "mds-modal__header",
						children: [/* @__PURE__ */ jsx("h2", {
							id: titleId,
							className: "mds-modal__title",
							children: title
						}), /* @__PURE__ */ jsx(CloseButton, {
							className: "mds-modal__close",
							"aria-label": closeAriaLabel,
							onClick: onClose
						})]
					}),
					/* @__PURE__ */ jsx("div", {
						ref: setBodyEl,
						className: "mds-modal__body",
						tabIndex: isBodyScrollable ? 0 : void 0,
						children: /* @__PURE__ */ jsx("div", {
							ref: setContentEl,
							children
						})
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "mds-modal__footer",
						children: [footerContent && /* @__PURE__ */ jsx("div", {
							className: "mds-modal__footer-content",
							children: renderFooterContent(footerContent)
						}), /* @__PURE__ */ jsxs("div", {
							className: "mds-modal__actions",
							children: [secondaryAction && /* @__PURE__ */ jsx(Button, {
								...secondaryAction,
								variant: "outline-secondary",
								size: "lg"
							}), /* @__PURE__ */ jsx(Button, {
								...primaryProps,
								variant: primaryVariant,
								size: "lg"
							})]
						})]
					})
				]
			})
		})
	}) })] });
});
Modal.displayName = "Modal";
export { Modal };

//# sourceMappingURL=Modal.js.map