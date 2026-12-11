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

import {Card} from '@moodle/lms/mod_forum/local/mds/Card';

/** The parts of the card a bar can stand for. Each has a size class in styles.css. */
type BarSize = 'title' | 'title-second' | 'avatar' | 'author' | 'group' | 'replies';

/**
 * Render one placeholder bar. Every bar shares this markup; the size comes from its class.
 *
 * @param props The bar to render.
 * @param props.size The part of the card the bar stands for, such as title or replies.
 * @returns A grey, pulsing block.
 */
const Bar = ({size}: {size: BarSize}) => (
    <div className={`mod_forum-discussioncard-skeleton-bar mod_forum-discussioncard-skeleton-${size} bg-pulse-grey`} />
);

/**
 * Render the placeholder of a discussion card.
 *
 * @returns A card of grey blocks, hidden from assistive technology.
 */
export default function DiscussionCardSkeleton() {
    return (
        <div className='mod_forum-discussioncard-skeleton' aria-hidden='true'>
            <Card>
                {/* A title wraps on small screens, so a second title bar shows there only. */}
                <div className='mod_forum-discussioncard-skeleton-row mod_forum-discussioncard-skeleton-titlelines'>
                    <Bar size='title' />
                    <Bar size='title-second' />
                </div>
                <div className='mod_forum-discussioncard-skeleton-row'>
                    <Bar size='avatar' />
                    <Bar size='author' />
                </div>
                <div className='mod_forum-discussioncard-skeleton-row mod_forum-discussioncard-skeleton-footer'>
                    <Bar size='group' />
                    <Bar size='replies' />
                </div>
            </Card>
        </div>
    );
}
