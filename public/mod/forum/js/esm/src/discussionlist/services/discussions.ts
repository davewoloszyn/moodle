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
 * Requests for the forum discussion list.
 *
 * @module     mod_forum/discussionlist/services/discussions
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import type {DiscussionListResponse, GetDiscussionListArgs} from '../types';
import Fetch from '@moodle/lms/core/fetch';
import Pending from '@moodle/lms/core/pending';

/**
 * Get one page of the discussion list of a forum.
 *
 * @param args The forum id and the query.
 * @returns The forum, notices and discussion summaries.
 * @throws {Response} When the request fails.
 */
export const getDiscussionList = async ({forumId, ...query}: GetDiscussionListArgs): Promise<DiscussionListResponse> => {
    const pending = new Pending('mod_forum/discussionlist:getDiscussionList');
    const params: Record<string, string> = {};
    for (const [name, value] of Object.entries(query)) {
        if (value !== undefined) {
            params[name] = String(value);
        }
    }

    try {
        const response = await Fetch.performGet('mod_forum', `/forums/${forumId}/discussions`, {params});
        return await response.json() as DiscussionListResponse;
    } finally {
        pending.resolve();
    }
};
