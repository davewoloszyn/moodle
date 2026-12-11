// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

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

import type {HTMLAttributes, ReactNode} from 'react';

/** Props for Card. */
export type CardProps = HTMLAttributes<HTMLDivElement> & {
    /** The card content. */
    children?: ReactNode;
};

/**
 * A padded surface that groups related content. The border comes from the container it sits in.
 *
 * @param props Any HTML attribute of a div, passed to the root.
 * @param props.className Extra class names, added after mod_forum-card.
 * @param props.children What to show inside the card.
 * @returns A div with the card styles around the children.
 */
export function Card({className, children, ...props}: CardProps) {
    const classes = ['mod_forum-card', className].filter(Boolean).join(' ');

    return (
        <div className={classes} {...props}>
            {children}
        </div>
    );
}
