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
 * TypeScript types for the forum discussion list React frontend.
 *
 * @module     mod_forum/discussionlist/types
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** Query of the discussion list route. Unset keys use the server defaults. */
export type GetDiscussionListArgs = {
    /** Forum instance id. */
    forumId: number;
    /** What to sort the discussions by. Defaults to lastpost. */
    sortOrder?: DiscussionSortOrder;
    /** The sort direction. Defaults to desc. */
    sortDirection?: SortDirection;
    /** Page number, starting from 0. Defaults to 0. */
    page?: number;
    /** Number of discussions per page. Defaults to 100. */
    perPage?: number;
    /** Group id to filter the discussions by. */
    groupId?: number;
};

/** The values of the sortOrder parameter of the discussion list route. */
export type DiscussionSortOrder = 'lastpost' | 'created' | 'replies' | 'discussion' | 'starter' | 'group';

/** The values of the sortDirection parameter of the discussion list route. */
export type SortDirection = 'asc' | 'desc';

/** The KIND_* constants of discussion_list_notices. */
export type DiscussionNoticeKind = 'cutoff' | 'throttling' | 'group' | 'qanda' | 'eachuser';

/** The forum settings the discussion list reads. */
export type DiscussionListForum = {
    state: {
        /** The effective group mode: 0 no groups, 1 separate groups, 2 visible groups. */
        groupmode: number;
    };
    userstate: {
        /** 1 when the user has read tracking on for the forum, otherwise 0. */
        tracked: number;
        /** 1 when the user is subscribed to the forum, otherwise 0. */
        subscribed: number;
    };
    capabilities: {
        create: boolean;
        selfenrol: boolean;
        subscribe: boolean;
        grade: boolean;
    };
    urls: {
        create: string;
    };
};

/** A notice shown above the discussion list. */
export type DiscussionListNotice = {
    /** The level of the notice. */
    type: 'info' | 'warning';
    /** What the notice is about. */
    kind: DiscussionNoticeKind;
    /** The notice text, plain text. */
    message: string;
};

/** A group the author of a post belongs to. */
export type DiscussionAuthorGroup = {
    id: number;
    name: string;
    urls: {
        /** Null when the group has no picture. */
        image: string | null;
        /** Null when the user cannot view the course participants. */
        group: string | null;
    };
};

/** The user shown as the author of a post. */
export type DiscussionAuthor = {
    /** Null when the author is hidden. */
    id: number | null;
    fullname: string;
    /** Null when the author is hidden or deleted. */
    initials: string | null;
    /** Null when the author is hidden. */
    isdeleted: boolean | null;
    /** Empty when the author is hidden or deleted. */
    groups: DiscussionAuthorGroup[];
    urls: {
        /** Null when the author is hidden. */
        profile: string | null;
        /** Null when the author is hidden. */
        profileimage: string | null;
    };
};

/** The group of a discussion, only set in a group mode. */
export type DiscussionGroup = {
    name: string;
    urls: {
        picture?: string;
        userlist?: string;
    };
};

/** Discussion details included in each discussion list summary. */
export type SummaryDiscussion = {
    id: number;
    forumid: number;
    name: string;
    firstpostid: number;
    pinned: boolean;
    locked: boolean;
    istimelocked: boolean;
    group?: DiscussionGroup;
    times: {
        modified: number;
        start: number;
        end: number;
        locked: number;
        created?: number;
    };
    /** Null when the user cannot always see timed posts. */
    timed: {
        istimed: boolean | null;
        visible: boolean | null;
    };
    userstate: {
        favourited: boolean;
        subscribed: boolean;
    };
    capabilities: {
        subscribe: boolean;
        move: boolean;
        pin: boolean;
        post: boolean;
        manage: boolean;
        favourite: boolean;
    };
    urls: {
        view: string;
        viewlatest?: string;
        viewfirstunread?: string;
        markasread: string;
        subscribe: string;
        pin?: string;
    };
};

export type DiscussionSummary = {
    id: number;
    replies: number;
    unread: number;
    latestpostid: number;
    discussion: SummaryDiscussion;
    firstpostauthor: DiscussionAuthor;
    latestpostauthor: DiscussionAuthor;
};

/** Response of mod_forum\route\api\forums::get_discussions(). */
export type DiscussionListResponse = {
    forum: DiscussionListForum;
    notices: DiscussionListNotice[];
    summaries: DiscussionSummary[];
    state: {
        hasdiscussions: boolean;
    };
    totalCount: number;
    page: number;
    perPage: number;
    sortOrder: DiscussionSortOrder;
    sortDirection: SortDirection;
};
