import{useId as a}from"react";import{Card as e}from"@moodle/lms/mod_forum/local/mds/Card";import{jsx as s}from"react/jsx-runtime";/**
 * A single discussion in the forum discussion list.
 *
 * @module     mod_forum/discussionlist/components/DiscussionCard
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */function m({summary:o}){const r=a(),{discussion:i}=o;return s("article",{className:"mod_forum-discussioncard","aria-labelledby":r,children:s(e,{children:s("h2",{className:"mod_forum-discussioncard-title",children:s("a",{id:r,href:i.urls.view,dangerouslySetInnerHTML:{__html:i.name}})})})})}export{m as default};
