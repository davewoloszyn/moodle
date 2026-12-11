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
 * A single discussion in the forum discussion list.
 *
 * @module     mod_forum/discussionlist/components/DiscussionCard
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {useId} from 'react';
import type {DiscussionSummary} from '../types';
import {Card} from '@moodle/lms/mod_forum/local/mds/Card';

export type DiscussionCardProps = {
    /** The discussion summary from the discussion list route. */
    summary: DiscussionSummary;
};

/**
 * Render a discussion as an article labelled by its title link.
 *
 * Only the title is a link, so the other controls of the card can stay
 * separately reachable by keyboard.
 *
 * @param props What the card shows.
 * @param props.summary One item of the summaries returned by the discussion list route.
 * @returns An article holding the card, named by the title link.
 */
export default function DiscussionCard({summary}: DiscussionCardProps) {
    const titleId = useId();
    const {discussion} = summary;

    // The article wraps the card, so the semantics stay here when the MDS Card replaces the local one.
    return (
        <article className='mod_forum-discussioncard' aria-labelledby={titleId}>
            <Card>
                <h2 className='mod_forum-discussioncard-title'>
                    {/* The name comes from format_string() and is already escaped HTML. */}
                    <a id={titleId} href={discussion.urls.view} dangerouslySetInnerHTML={{__html: discussion.name}} />
                </h2>
            </Card>
        </article>
    );
}
