var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * Requests for the forum discussion list.
 *
 * @module     mod_forum/discussionlist/services/discussions
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Fetch from "@moodle/lms/core/fetch";
import Pending from "@moodle/lms/core/pending";
const getDiscussionList = /* @__PURE__ */ __name(async ({ forumId, ...query }) => {
  const pending = new Pending("mod_forum/discussionlist:getDiscussionList");
  const params = {};
  for (const [name, value] of Object.entries(query)) {
    if (value !== void 0) {
      params[name] = String(value);
    }
  }
  try {
    const response = await Fetch.performGet("mod_forum", `/forums/${forumId}/discussions`, { params });
    return await response.json();
  } finally {
    pending.resolve();
  }
}, "getDiscussionList");
export {
  getDiscussionList
};
//# sourceMappingURL=discussions.dev.js.map
