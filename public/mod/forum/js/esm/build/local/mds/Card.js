import{jsx as a}from"react/jsx-runtime";/**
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
 */function d({className:e,children:t,...r}){const o=["mod_forum-card",e].filter(Boolean).join(" ");return a("div",{className:o,...r,children:t})}export{d as Card};
