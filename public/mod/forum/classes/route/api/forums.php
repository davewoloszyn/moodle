<?php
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

namespace mod_forum\route\api;

use core\exception\access_denied_exception;
use core\exception\invalid_parameter_exception;
use core\exception\require_login_exception;
use core\param;
use core\router\response\access_denied_response;
use core\router\require_login;
use core\router\route;
use core\router\schema\example;
use core\router\schema\objects\array_of_things;
use core\router\schema\objects\schema_object;
use core\router\schema\objects\scalar_type;
use core\router\schema\parameters\query_parameter;
use core\router\schema\response\content\json_media_type;
use core\router\schema\response\payload_response;
use core\router\schema\response\response;
use core\router\scope\scopeset;
use mod_forum\local\container;
use mod_forum\local\entities\forum;
use mod_forum\local\factories\manager;
use mod_forum\local\vaults\discussion_list;
use mod_forum\route\parameters\path_forum;
use mod_forum\route\scope\discussion\read as discussion_read;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * REST API handlers for the discussions of a forum.
 *
 * Resolves to /api/rest/v2/mod_forum/forums/{forumId}/discussions.
 *
 * @package   mod_forum
 * @copyright 2026 Danrave Keh
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[route(
    path: '/forums/{forumId}',
    pathtypes: [
        new path_forum(),
    ],
)]
class forums {
    /** @var int The largest page size allowed, unless the site's "forum_manydiscussions" setting is larger. */
    public const MAX_PERPAGE = 100;

    /** @var int The page size used when the perPage parameter is not sent. */
    public const DEFAULT_PERPAGE = 100;

    /**
     * @var array[] The sort orders the discussion list supports, by the value of the sortOrder parameter,
     *              with the discussion list vault sort order of each sortDirection.
     */
    private const SORT_ORDERS = [
        'lastpost' => [
            'asc' => discussion_list::SORTORDER_LASTPOST_ASC,
            'desc' => discussion_list::SORTORDER_LASTPOST_DESC,
        ],
        'created' => [
            'asc' => discussion_list::SORTORDER_CREATED_ASC,
            'desc' => discussion_list::SORTORDER_CREATED_DESC,
        ],
        'replies' => [
            'asc' => discussion_list::SORTORDER_REPLIES_ASC,
            'desc' => discussion_list::SORTORDER_REPLIES_DESC,
        ],
        'discussion' => [
            'asc' => discussion_list::SORTORDER_DISCUSSION_ASC,
            'desc' => discussion_list::SORTORDER_DISCUSSION_DESC,
        ],
        'starter' => [
            'asc' => discussion_list::SORTORDER_STARTER_ASC,
            'desc' => discussion_list::SORTORDER_STARTER_DESC,
        ],
        'group' => [
            'asc' => discussion_list::SORTORDER_GROUP_ASC,
            'desc' => discussion_list::SORTORDER_GROUP_DESC,
        ],
    ];

    /**
     * Get the list of discussions of a forum.
     *
     * The access checks match view.php. When "Force users to log in" is off, visitors who are not logged in
     * and the guest user can get the list of a visible site home forum, if they can view discussions.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @param forum $forum The forum, loaded from the path parameter.
     * @param manager $managerfactory Injected dependency.
     * @return payload_response
     */
    #[route(
        path: '/discussions',
        method: ['GET'],
        title: 'List the discussions of a forum',
        description: 'Get a page of the discussions of a forum.',
        queryparams: [
            new query_parameter(
                name: 'sortOrder',
                type: param::ALPHA,
                description: 'What to sort the discussions by: lastpost, created, replies, discussion (title), '
                    . 'starter (name of the user who started it) or group. Defaults to lastpost.',
                default: 'lastpost',
            ),
            new query_parameter(
                name: 'sortDirection',
                type: param::ALPHA,
                description: 'The sort direction: asc or desc. Defaults to desc.',
                default: 'desc',
            ),
            new query_parameter(
                name: 'page',
                type: param::INT,
                description: 'The page number, starting from 0. Must be 0 or greater.',
                default: 0,
            ),
            new query_parameter(
                name: 'perPage',
                type: param::INT,
                description: 'The number of discussions per page, from 1 to ' . self::MAX_PERPAGE . ', or to the site '
                    . '"forum_manydiscussions" setting if that is larger. Defaults to ' . self::DEFAULT_PERPAGE . '.',
                default: self::DEFAULT_PERPAGE,
            ),
            new query_parameter(
                name: 'groupId',
                type: param::INT,
                description: 'The group id to filter the discussions by, when the forum is in group mode. No value '
                    . 'uses the current group of the user in the activity, and 0 requests all participants. A group '
                    . 'the user cannot access, or all participants when the user cannot see them, is rejected. '
                    . 'Discussions for all participants are always included.',
            ),
        ],
        responses: [
            new response(
                content: [
                    new json_media_type(
                        schema: new schema_object(
                            content: [
                                // The forum settings and what the user can do in it.
                                'forum' => new schema_object(
                                    content: [
                                        'state' => new schema_object(
                                            content: [
                                                'groupmode' => new scalar_type(param::INT),
                                            ],
                                        ),
                                        'userstate' => new schema_object(
                                            content: [
                                                'tracked' => new scalar_type(param::INT),
                                                'subscribed' => new scalar_type(param::INT),
                                            ],
                                        ),
                                        'capabilities' => new schema_object(
                                            content: [
                                                'create' => new scalar_type(param::BOOL),
                                                'selfenrol' => new scalar_type(param::BOOL),
                                                'subscribe' => new scalar_type(param::BOOL),
                                                'grade' => new scalar_type(param::BOOL),
                                            ],
                                        ),
                                        'urls' => new schema_object(
                                            content: [
                                                'create' => new scalar_type(param::URL),
                                            ],
                                        ),
                                    ],
                                ),
                                // Each item has a type (info or warning), a kind and a plain text message.
                                'notices' => new array_of_things(),
                                // Each item is a discussion summary from the discussion_summary exporter.
                                'summaries' => new array_of_things(),
                                'state' => new schema_object(
                                    content: [
                                        'hasdiscussions' => new scalar_type(param::BOOL),
                                    ],
                                ),
                                'totalCount' => new scalar_type(param::INT),
                                'page' => new scalar_type(param::INT),
                                'perPage' => new scalar_type(param::INT),
                                'sortOrder' => new scalar_type(param::ALPHA),
                                'sortDirection' => new scalar_type(param::ALPHA),
                                // Only returned when the forum is in group mode.
                                'groups' => new schema_object(
                                    content: [
                                        // The group the discussions are filtered by, or 0 for all participants.
                                        'current' => new scalar_type(param::INT),
                                        'options' => new array_of_things(
                                            thingtype: new schema_object(
                                                content: [
                                                    'id' => new scalar_type(param::INT),
                                                    'name' => new scalar_type(param::TEXT),
                                                ],
                                            ),
                                        ),
                                    ],
                                ),
                            ],
                        ),
                        example: new example(
                            name: 'Discussion list',
                            summary: 'The first page of the discussions of a forum',
                            value: [
                                'forum' => [
                                    'state' => [
                                        'groupmode' => 0,
                                    ],
                                    'userstate' => [
                                        'tracked' => 1,
                                        'subscribed' => 0,
                                    ],
                                    'capabilities' => [
                                        'create' => true,
                                        'selfenrol' => false,
                                        'subscribe' => true,
                                        'grade' => false,
                                    ],
                                    'urls' => [
                                        'create' => 'https://example.com/mod/forum/post.php?forum=3',
                                    ],
                                ],
                                'notices' => [
                                    [
                                        'type' => 'info',
                                        'kind' => 'eachuser',
                                        'message' => 'Each person posts one discussion',
                                    ],
                                ],
                                'summaries' => [
                                    [
                                        'id' => 12,
                                        'discussion' => [
                                            'id' => 12,
                                            'name' => 'Exam format',
                                            'pinned' => false,
                                            'locked' => false,
                                            'times' => [
                                                'modified' => 1764547200,
                                                'created' => 1764460800,
                                            ],
                                        ],
                                        'replies' => 3,
                                        'unread' => 1,
                                        'latestpostid' => 40,
                                    ],
                                ],
                                'state' => [
                                    'hasdiscussions' => true,
                                ],
                                'totalCount' => 1,
                                'page' => 0,
                                'perPage' => self::DEFAULT_PERPAGE,
                                'sortOrder' => 'lastpost',
                                'sortDirection' => 'desc',
                                'groups' => [
                                    'current' => 3,
                                    'options' => [
                                        ['id' => 0, 'name' => 'All participants'],
                                        ['id' => 3, 'name' => 'Group A'],
                                        ['id' => 4, 'name' => 'Group B'],
                                    ],
                                ],
                            ],
                        ),
                    ),
                ],
            ),
            new access_denied_response(),
        ],
        // The login checks are done in the method, because the path parameters are not resolved yet when the
        // authentication middleware runs, and visitors can view a site home forum like in view.php.
        requirelogin: new require_login(requirelogin: false),
    )]
    #[scopeset(
        new discussion_read(),
    )]
    public function get_discussions(
        ServerRequestInterface $request,
        ResponseInterface $response,
        forum $forum,
        manager $managerfactory,
    ): payload_response {
        global $CFG, $PAGE, $USER;

        // Same checks as view.php: the activity must be visible, and the course login is required, except for
        // a visible site home forum when "Force users to log in" is off.
        $course = $forum->get_course_record();
        $cm = get_fast_modinfo($course)->get_cm($forum->get_course_module_record()->id);
        if (!$cm->uservisible) {
            throw new access_denied_exception('noviewdiscussionspermission', 'forum');
        }
        try {
            require_course_login($course, true, $cm, false, true);
        } catch (require_login_exception $e) {
            // Includes the session timeout exception. Without this the router would answer with a 500.
            throw new access_denied_exception('noviewdiscussionspermission', 'forum', '', null, $e->getMessage(), $e);
        }

        $capabilitymanager = $managerfactory->get_capability_manager($forum);
        if (!$capabilitymanager->can_view_discussions($USER)) {
            throw new access_denied_exception('noviewdiscussionspermission', 'forum');
        }

        $query = $request->getQueryParams();
        $sortorder = $query['sortOrder'];
        $sortdirection = $query['sortDirection'];
        $page = (int) $query['page'];
        $perpage = (int) $query['perPage'];

        if (!array_key_exists($sortorder, self::SORT_ORDERS)) {
            throw new invalid_parameter_exception('Invalid value for sortOrder parameter: ' . $sortorder);
        }
        if (!in_array($sortdirection, ['asc', 'desc'], true)) {
            throw new invalid_parameter_exception('Invalid value for sortDirection parameter: ' . $sortdirection);
        }
        if ($page < 0) {
            throw new invalid_parameter_exception('Invalid value for page parameter: ' . $page);
        }
        if ($perpage < 1 || $perpage > self::get_max_perpage()) {
            throw new invalid_parameter_exception('Invalid value for perPage parameter: ' . $perpage);
        }
        $requestedgroupid = $query['groupId'] === null ? null : (int) $query['groupId'];
        if ($requestedgroupid !== null && $requestedgroupid < 0) {
            throw new invalid_parameter_exception('Invalid value for groupId parameter: ' . $requestedgroupid);
        }

        require_once($CFG->dirroot . '/mod/forum/lib.php');

        $groupid = null;
        $groups = null;
        if ($forum->is_in_group_mode()) {
            $groups = self::get_groups($forum, $cm, $capabilitymanager->can_access_all_groups($USER), $requestedgroupid);
            // 0 means all participants, which the discussion functions expect as null, like in view.php.
            $groupid = $groups['current'] ?: null;
        }

        $totalcount = mod_forum_count_all_discussions($forum, $USER, $groupid);
        $exported = [
            'summaries' => [],
            'state' => ['hasdiscussions' => false],
        ];

        // Check the page first, so that a page past the end does not need a query, and a large page number
        // does not overflow the query offset.
        if ($totalcount > 0 && $page <= intdiv($totalcount - 1, $perpage)) {
            $discussions = mod_forum_get_discussion_summaries(
                $forum,
                $USER,
                $groupid,
                self::SORT_ORDERS[$sortorder][$sortdirection],
                $page,
                $perpage,
            );
            if ($discussions) {
                $builder = container::get_builder_factory()->get_exported_discussion_summaries_builder();
                $exported = $builder->build($USER, $forum, $discussions);
                unset($exported['state']['sortorder']);
            }
        }

        $forumexport = container::get_exporter_factory()
            ->get_forum_exporter($USER, $forum, $groupid)
            ->export($PAGE->get_renderer('mod_forum'));
        $notices = $managerfactory->get_discussion_list_notices_manager($forum)->get_notices($USER, $groupid);

        $payload = $exported + [
            'totalCount' => $totalcount,
            'page' => $page,
            'perPage' => $perpage,
            'sortOrder' => $sortorder,
            'sortDirection' => $sortdirection,
        ];
        $payload['forum'] = [
            'state' => ['groupmode' => $forumexport->state['groupmode']],
            'userstate' => $forumexport->userstate,
            'capabilities' => array_intersect_key(
                $forumexport->capabilities,
                array_flip(['create', 'selfenrol', 'subscribe', 'grade']),
            ),
            'urls' => array_intersect_key($forumexport->urls, array_flip(['create'])),
        ];
        $payload['notices'] = $notices;
        if ($groups !== null) {
            $payload['groups'] = $groups;
        }

        return new payload_response(
            payload: $payload,
            request: $request,
            response: $response,
        );
    }

    /**
     * Get the group to filter the discussions by, and the groups the user can choose from.
     *
     * The groups match the group menu of view.php. Unlike mod_forum_get_groups_from_groupid(), which uses the given
     * group as it is, a requested group must be one of the group options of the user.
     *
     * @param forum $forum The forum, in group mode.
     * @param \cm_info $cm The course module of the forum.
     * @param bool $canaccessallgroups Whether the user can access all groups.
     * @param int|null $requestedgroupid The requested group, 0 for all participants, or null for the current group
     *     of the user.
     * @return array The current group id, 0 for all participants, and the group options with their id and name.
     * @throws access_denied_exception If the requested group is not one of the group options of the user.
     */
    private static function get_groups(
        forum $forum,
        \cm_info $cm,
        bool $canaccessallgroups,
        ?int $requestedgroupid,
    ): array {
        $allowedgroups = groups_get_activity_allowed_groups($cm) ?: [];
        // Same condition as the "All participants" option of groups_print_activity_menu(). It decides both whether
        // the option is listed and whether it can be requested, so that every listed option can be requested.
        $canviewallparticipants = !$allowedgroups || $canaccessallgroups
            || $forum->get_effective_group_mode() == VISIBLEGROUPS;

        if ($requestedgroupid === null) {
            // Read the current group without changing it. view.php changes it from the "group" URL parameter.
            $current = (int) groups_get_activity_group($cm, false, $allowedgroups);
        } else if ($requestedgroupid === 0 && $canviewallparticipants) {
            $current = 0;
        } else if ($requestedgroupid !== 0 && array_key_exists($requestedgroupid, $allowedgroups)) {
            $current = $requestedgroupid;
        } else {
            throw new access_denied_exception('invalidgroupid', 'error');
        }

        $options = [];
        if ($canviewallparticipants) {
            $options[] = ['id' => 0, 'name' => clean_string(get_string('allparticipants'))];
        }
        $context = $forum->get_context();
        foreach ($allowedgroups as $group) {
            $options[] = [
                'id' => (int) $group->id,
                // Encoded like the group names of the discussion exporter, so both match in the response.
                'name' => clean_string(format_string($group->name, true, ['context' => $context])),
            ];
        }

        return [
            'current' => $current,
            'options' => $options,
        ];
    }

    /**
     * The largest page size allowed, so that one request cannot load every discussion of a large forum.
     *
     * @return int
     */
    private static function get_max_perpage(): int {
        global $CFG;
        return max(self::MAX_PERPAGE, (int) ($CFG->forum_manydiscussions ?? 0));
    }
}
