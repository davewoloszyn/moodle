import r from"@moodle/lms/core/fetch";import c from"@moodle/lms/core/pending";/**
 * Requests for the forum discussion list.
 *
 * @module     mod_forum/discussionlist/services/discussions
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const p=async({forumId:e,...n})=>{const t=new c("mod_forum/discussionlist:getDiscussionList"),s={};for(const[i,o]of Object.entries(n))o!==void 0&&(s[i]=String(o));try{return await(await r.performGet("mod_forum",`/forums/${e}/discussions`,{params:s})).json()}finally{t.resolve()}};export{p as getDiscussionList};
