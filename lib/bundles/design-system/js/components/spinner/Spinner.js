import { forwardRef, useEffect, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// components/spinner/Spinner.tsx
var SPINNER_SHOW_DELAY_MS = 300;
var allowedSizes = ["sm", "lg"];
var allowedAppearances = ["primary", "inverse"];
var ringGeometry = {
	sm: {
		box: 20,
		radius: 9
	},
	lg: {
		box: 64,
		radius: 30
	}
};
/** Shows that the system is working on something and the person needs to wait, when the wait has no known length. Not interactive. For progress towards a known total use ProgressBar. */
var Spinner = forwardRef(function Spinner({ labelText, showLabel = false, size = "sm", appearance = "primary", delay = false, className, ...props }, ref) {
	const [hasShown, setHasShown] = useState(!delay);
	if (!delay && !hasShown) setHasShown(true);
	useEffect(() => {
		if (hasShown) return;
		const timer = setTimeout(() => setHasShown(true), SPINNER_SHOW_DELAY_MS);
		return () => clearTimeout(timer);
	}, [hasShown]);
	const isWaiting = !hasShown;
	const isAllowedSize = allowedSizes.includes(size);
	const isAllowedAppearance = allowedAppearances.includes(appearance);
	const resolvedSize = isAllowedSize ? size : "sm";
	const resolvedAppearance = isAllowedAppearance ? appearance : "primary";
	const { box, radius } = ringGeometry[resolvedSize];
	const centre = box / 2;
	const classes = [
		"mds-spinner",
		`mds-spinner--${resolvedSize}`,
		`mds-spinner--${resolvedAppearance}`
	];
	if (className) classes.push(className);
	const labelClasses = ["mds-spinner-label"];
	if (!showLabel) labelClasses.push("visually-hidden");
	return /* @__PURE__ */ jsx("span", {
		ref,
		className: classes.join(" "),
		role: "status",
		...props,
		children: !isWaiting && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs("svg", {
			className: "mds-spinner-glyph",
			viewBox: `0 0 ${box} ${box}`,
			"aria-hidden": "true",
			focusable: "false",
			children: [/* @__PURE__ */ jsx("circle", {
				className: "mds-spinner-track",
				cx: centre,
				cy: centre,
				r: radius,
				pathLength: 360
			}), /* @__PURE__ */ jsx("circle", {
				className: "mds-spinner-indicator",
				cx: centre,
				cy: centre,
				r: radius,
				pathLength: 360
			})]
		}), /* @__PURE__ */ jsx("span", {
			className: labelClasses.join(" "),
			children: labelText
		})] })
	});
});
Spinner.displayName = "Spinner";
export { Spinner };

//# sourceMappingURL=Spinner.js.map