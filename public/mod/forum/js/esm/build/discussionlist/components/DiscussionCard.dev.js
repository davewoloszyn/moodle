var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * A single discussion in the forum discussion list.
 *
 * @module     mod_forum/discussionlist/components/DiscussionCard
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useId } from "react";
import { Card } from "@moodle/lms/mod_forum/local/mds/Card";
function DiscussionCard({ summary }) {
  const titleId = useId();
  const { discussion } = summary;
  return /* @__PURE__ */ jsxDEV("article", { className: "mod_forum-discussioncard", "aria-labelledby": titleId, children: /* @__PURE__ */ jsxDEV(Card, { children: /* @__PURE__ */ jsxDEV("h2", { className: "mod_forum-discussioncard-title", children: /* @__PURE__ */ jsxDEV("a", { id: titleId, href: discussion.urls.view, dangerouslySetInnerHTML: { __html: discussion.name } }, void 0, false, {
    fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCard.tsx",
    lineNumber: 53,
    columnNumber: 21
  }, this) }, void 0, false, {
    fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCard.tsx",
    lineNumber: 51,
    columnNumber: 17
  }, this) }, void 0, false, {
    fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCard.tsx",
    lineNumber: 50,
    columnNumber: 13
  }, this) }, void 0, false, {
    fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCard.tsx",
    lineNumber: 49,
    columnNumber: 9
  }, this);
}
__name(DiscussionCard, "DiscussionCard");
export {
  DiscussionCard as default
};
//# sourceMappingURL=DiscussionCard.dev.js.map
