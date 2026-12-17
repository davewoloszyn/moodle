var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * Placeholder of a discussion card, shown while the discussion list loads.
 *
 * Used by the loading state of the list (MDL-90433). The layout follows the
 * "Discussion list skeleton" in the loading state design: the title (two lines
 * on small screens), the author, then the group and the replies. Every block is the same bar and only its size
 * changes, so the bars can be swapped for a shared placeholder (MDL-89193) later.
 *
 * It is hidden from assistive technology: the loading state announces the loading.
 *
 * @module     mod_forum/discussionlist/components/DiscussionCardSkeleton
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { Card } from "@moodle/lms/mod_forum/local/mds/Card";
const Bar = /* @__PURE__ */ __name(({ size }) => /* @__PURE__ */ jsxDEV("div", { className: `mod_forum-discussioncard-skeleton-bar mod_forum-discussioncard-skeleton-${size} bg-pulse-grey` }, void 0, false, {
  fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
  lineNumber: 44,
  columnNumber: 5
}), "Bar");
function DiscussionCardSkeleton() {
  return /* @__PURE__ */ jsxDEV("div", { className: "mod_forum-discussioncard-skeleton", "aria-hidden": "true", children: /* @__PURE__ */ jsxDEV(Card, { children: [
    /* @__PURE__ */ jsxDEV("div", { className: "mod_forum-discussioncard-skeleton-row mod_forum-discussioncard-skeleton-titlelines", children: [
      /* @__PURE__ */ jsxDEV(Bar, { size: "title" }, void 0, false, {
        fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
        lineNumber: 58,
        columnNumber: 21
      }, this),
      /* @__PURE__ */ jsxDEV(Bar, { size: "title-second" }, void 0, false, {
        fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
        lineNumber: 59,
        columnNumber: 21
      }, this)
    ] }, void 0, true, {
      fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
      lineNumber: 57,
      columnNumber: 17
    }, this),
    /* @__PURE__ */ jsxDEV("div", { className: "mod_forum-discussioncard-skeleton-row", children: [
      /* @__PURE__ */ jsxDEV(Bar, { size: "avatar" }, void 0, false, {
        fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
        lineNumber: 62,
        columnNumber: 21
      }, this),
      /* @__PURE__ */ jsxDEV(Bar, { size: "author" }, void 0, false, {
        fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
        lineNumber: 63,
        columnNumber: 21
      }, this)
    ] }, void 0, true, {
      fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
      lineNumber: 61,
      columnNumber: 17
    }, this),
    /* @__PURE__ */ jsxDEV("div", { className: "mod_forum-discussioncard-skeleton-row mod_forum-discussioncard-skeleton-footer", children: [
      /* @__PURE__ */ jsxDEV(Bar, { size: "group" }, void 0, false, {
        fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
        lineNumber: 66,
        columnNumber: 21
      }, this),
      /* @__PURE__ */ jsxDEV(Bar, { size: "replies" }, void 0, false, {
        fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
        lineNumber: 67,
        columnNumber: 21
      }, this)
    ] }, void 0, true, {
      fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
      lineNumber: 65,
      columnNumber: 17
    }, this)
  ] }, void 0, true, {
    fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
    lineNumber: 55,
    columnNumber: 13
  }, this) }, void 0, false, {
    fileName: "public/mod/forum/js/esm/src/discussionlist/components/DiscussionCardSkeleton.tsx",
    lineNumber: 54,
    columnNumber: 9
  }, this);
}
__name(DiscussionCardSkeleton, "DiscussionCardSkeleton");
export {
  DiscussionCardSkeleton as default
};
//# sourceMappingURL=DiscussionCardSkeleton.dev.js.map
