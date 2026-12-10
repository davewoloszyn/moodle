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
 * Jest tests for the forum discussion list services module.
 *
 * @module     mod_forum/tests/discussionlist/services/discussions
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getDiscussionList} from '../../../src/discussionlist/services/discussions';
import type {DiscussionListForum, DiscussionListResponse, DiscussionSummary} from '../../../src/discussionlist/types';

const PENDING_KEY = 'mod_forum/discussionlist:getDiscussionList';

const FORUM: DiscussionListForum = {
    state: {groupmode: 0},
    userstate: {tracked: 1, subscribed: 0},
    capabilities: {create: true, selfenrol: false, subscribe: true, grade: false},
    urls: {create: 'https://example.test/mod/forum/post.php?forum=7'},
};

const SUMMARY: DiscussionSummary = {
    id: 11,
    replies: 4,
    unread: 2,
    latestpostid: 52,
    discussion: {
        id: 11,
        forumid: 7,
        name: 'Week 1 questions',
        firstpostid: 50,
        pinned: false,
        locked: false,
        istimelocked: false,
        group: {name: 'Group A', urls: {picture: 'https://example.test/pluginfile.php/group.png'}},
        times: {modified: 1_700_000_300, start: 0, end: 0, locked: 0, created: 1_700_000_000},
        timed: {istimed: false, visible: true},
        userstate: {favourited: false, subscribed: true},
        capabilities: {subscribe: true, move: false, pin: false, post: true, manage: false, favourite: true},
        urls: {
            view: 'https://example.test/mod/forum/discuss.php?d=11',
            viewlatest: 'https://example.test/mod/forum/discuss.php?d=11#p52',
            viewfirstunread: 'https://example.test/mod/forum/discuss.php?d=11#unread',
            markasread: 'https://example.test/mod/forum/markposts.php?d=11',
            subscribe: 'https://example.test/mod/forum/subscribe.php?d=11',
            pin: 'https://example.test/mod/forum/discuss.php?d=11&pin=1',
        },
    },
    firstpostauthor: {
        id: 3,
        fullname: 'Ada Lovelace',
        initials: 'AL',
        isdeleted: false,
        groups: [{
            id: 5,
            name: 'Group A',
            urls: {
                image: 'https://example.test/pluginfile.php/group.png',
                group: 'https://example.test/user/index.php?id=2&group=5',
            },
        }],
        urls: {
            profile: 'https://example.test/user/view.php?id=3&course=2',
            profileimage: 'https://example.test/pluginfile.php/ada.png',
        },
    },
    latestpostauthor: {
        id: 4,
        fullname: 'Grace Hopper',
        initials: 'GH',
        isdeleted: false,
        groups: [{id: 6, name: 'Group B', urls: {image: null, group: null}}],
        urls: {
            profile: 'https://example.test/user/view.php?id=4&course=2',
            profileimage: 'https://example.test/pluginfile.php/grace.png',
        },
    },
};

// No group, no created time, no optional urls, a hidden and a deleted author, to type-check the optional and null fields.
const HIDDEN_SUMMARY: DiscussionSummary = {
    id: 12,
    replies: 0,
    unread: 0,
    latestpostid: 60,
    discussion: {
        id: 12,
        forumid: 7,
        name: 'Announcement',
        firstpostid: 60,
        pinned: true,
        locked: true,
        istimelocked: true,
        times: {modified: 1_700_000_400, start: 0, end: 0, locked: 0},
        timed: {istimed: null, visible: null},
        userstate: {favourited: true, subscribed: false},
        capabilities: {subscribe: true, move: false, pin: false, post: false, manage: false, favourite: true},
        urls: {
            view: 'https://example.test/mod/forum/discuss.php?d=12',
            markasread: 'https://example.test/mod/forum/markposts.php?d=12',
            subscribe: 'https://example.test/mod/forum/subscribe.php?d=12',
        },
    },
    firstpostauthor: {
        id: null,
        fullname: 'Author hidden',
        initials: null,
        isdeleted: null,
        groups: [],
        urls: {profile: null, profileimage: null},
    },
    latestpostauthor: {
        id: 8,
        fullname: 'Deleted user',
        initials: null,
        isdeleted: true,
        groups: [],
        urls: {
            profile: 'https://example.test/user/view.php?id=8&course=2',
            profileimage: 'https://example.test/theme/image.php/boost/core/1/u/f1',
        },
    },
};

const DEFAULT_RESPONSE: DiscussionListResponse = {
    forum: FORUM,
    notices: [
        {type: 'info', kind: 'qanda', message: 'Post your question before you reply to others.'},
    ],
    summaries: [SUMMARY, HIDDEN_SUMMARY],
    state: {hasdiscussions: true},
    totalCount: 2,
    page: 0,
    perPage: 100,
    sortOrder: 'lastpost',
    sortDirection: 'desc',
};

const EMPTY_RESPONSE: DiscussionListResponse = {
    forum: FORUM,
    notices: [],
    summaries: [],
    state: {hasdiscussions: false},
    totalCount: 0,
    page: 0,
    perPage: 100,
    sortOrder: 'lastpost',
    sortDirection: 'desc',
};

const mockPerformGet = jest.fn();
jest.mock('@moodle/lms/core/fetch', () => ({
    __esModule: true,
    default: {
        performGet: (...args: unknown[]) => mockPerformGet(...args),
    },
}));

/**
 * Build a successful response.
 *
 * @param body The response payload.
 * @returns The response.
 */
const jsonResponse = (body: DiscussionListResponse): Response => ({
    json: () => Promise.resolve(body),
}) as Response;

describe('discussions service', () => {
    describe('getDiscussionList', () => {
        it('requests the discussions route of the forum with every query parameter the caller sets', async() => {
            mockPerformGet.mockResolvedValue(jsonResponse(DEFAULT_RESPONSE));

            await getDiscussionList({
                forumId: 7,
                sortOrder: 'created',
                sortDirection: 'asc',
                page: 2,
                perPage: 20,
                groupId: 5,
            });

            expect(mockPerformGet).toHaveBeenCalledTimes(1);
            expect(mockPerformGet).toHaveBeenCalledWith('mod_forum', '/forums/7/discussions', {
                params: {sortOrder: 'created', sortDirection: 'asc', page: '2', perPage: '20', groupId: '5'},
            });
        });

        it('omits the query parameters the caller does not set', async() => {
            mockPerformGet.mockResolvedValue(jsonResponse(DEFAULT_RESPONSE));

            await getDiscussionList({forumId: 7});

            expect(mockPerformGet).toHaveBeenCalledWith('mod_forum', '/forums/7/discussions', {params: {}});
        });

        it('omits the query parameters the caller sets to undefined', async() => {
            mockPerformGet.mockResolvedValue(jsonResponse(DEFAULT_RESPONSE));

            await getDiscussionList({forumId: 7, sortOrder: 'created', groupId: undefined, page: undefined});

            expect(mockPerformGet.mock.calls[0][2]).toEqual({params: {sortOrder: 'created'}});
        });

        it('sends page 0 instead of dropping it', async() => {
            mockPerformGet.mockResolvedValue(jsonResponse(DEFAULT_RESPONSE));

            await getDiscussionList({forumId: 7, page: 0});

            expect(mockPerformGet.mock.calls[0][2]).toEqual({params: {page: '0'}});
        });

        it('returns the decoded response body', async() => {
            mockPerformGet.mockResolvedValue(jsonResponse(DEFAULT_RESPONSE));

            const result = await getDiscussionList({forumId: 7});

            expect(result).toEqual(DEFAULT_RESPONSE);
        });

        it('returns the empty list the route sends for a forum without discussions', async() => {
            mockPerformGet.mockResolvedValue(jsonResponse(EMPTY_RESPONSE));

            const result = await getDiscussionList({forumId: 7});

            expect(result).toEqual(EMPTY_RESPONSE);
        });

        it('registers Pending while the request is in flight and completes it afterwards', async() => {
            let resolveRequest!: (value: Response) => void;
            mockPerformGet.mockReturnValue(new Promise<Response>(resolve => {
                resolveRequest = resolve;
            }));

            const promise = getDiscussionList({forumId: 7});

            expect(pendingStack).toContain(PENDING_KEY);
            expect(completeStack).not.toContain(PENDING_KEY);

            resolveRequest(jsonResponse(DEFAULT_RESPONSE));
            await promise;
            // Pending marks the operation complete in a `.then` on its inner promise, one microtask after resolve().
            await Promise.resolve();

            expect(completeStack).toContain(PENDING_KEY);
        });

        it('completes Pending when the request rejects and still rejects the caller', async() => {
            const failure = {ok: false, status: 400} as Response;
            mockPerformGet.mockRejectedValue(failure);

            await expect(getDiscussionList({forumId: 7, perPage: 0})).rejects.toBe(failure);
            await Promise.resolve();

            expect(pendingStack).toContain(PENDING_KEY);
            expect(completeStack).toContain(PENDING_KEY);
        });
    });
});
