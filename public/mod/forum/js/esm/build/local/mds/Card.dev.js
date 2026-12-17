var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Local placeholder for the Moodle Design System Card.
 *
 * The MDS package does not ship a Card yet. This component follows the MDS
 * conventions (HTML attributes pass through to the root, className is merged)
 * so it can be replaced by the MDS Card by changing the import only.
 *
 * Replace with the MDS Card once the design system package ships it.
 *
 * @module     mod_forum/local/mds/Card
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
function Card({ className, children, ...props }) {
  const classes = ["mod_forum-card", className].filter(Boolean).join(" ");
  return /* @__PURE__ */ jsxDEV("div", { className: classes, ...props, children }, void 0, false, {
    fileName: "public/mod/forum/js/esm/src/local/mds/Card.tsx",
    lineNumber: 50,
    columnNumber: 9
  }, this);
}
__name(Card, "Card");
export {
  Card
};
//# sourceMappingURL=Card.dev.js.map
