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

use core\context\module as context_module;
use core\tests\router\route_testcase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Http\Message\ResponseInterface;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/forum/lib.php');

/**
 * Tests for the mod_forum forums REST API route.
 *
 * @package    mod_forum
 * @category   test
 * @copyright  2026 Danrave Keh
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(forums::class)]
final class forums_test extends route_testcase {
    /**
     * Create a course with a forum and a student enrolled in it, and log the student in.
     *
     * @param array $forumrecord Extra settings for the forum.
     * @return array The course, the forum and the student.
     */
    private function create_forum_with_student(array $forumrecord = []): array {
        $course = self::getDataGenerator()->create_course();
        $forum = self::getDataGenerator()->create_module('forum', ['course' => $course->id] + $forumrecord);
        $student = self::getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($student);
        return [$course, $forum, $student];
    }

    /**
     * Send a GET request to the discussions of a forum.
     *
     * @param int $forumid
     * @param array $query Query parameters.
     * @return ResponseInterface
     */
    private function get_discussions(int $forumid, array $query = []): ResponseInterface {
        $this->add_class_routes_to_route_loader(forums::class, \core\router\route_loader_interface::ROUTE_GROUP_API);
        $path = "/forums/{$forumid}/discussions";
        if ($query) {
            $path .= '?' . http_build_query($query);
        }
        return $this->process_api_request('GET', $path);
    }

    /**
     * An enrolled student of a forum without discussions gets an empty list, with the given values.
     */
    public function test_get_discussions(): void {
        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();

        $response = $this->get_discussions($forum->id, [
            'sortOrder' => 'group',
            'sortDirection' => 'asc',
            'page' => 2,
            'perPage' => 10,
        ]);

        $this->assert_valid_response($response);
        $result = $this->decode_response($response);
        // The forum block and the notices are tested in test_get_discussions_forum_and_notices.
        unset($result->forum, $result->notices);
        $this->assertEquals((object) [
            'summaries' => [],
            'state' => (object) ['hasdiscussions' => false],
            'totalCount' => 0,
            'page' => 2,
            'perPage' => 10,
            'sortOrder' => 'group',
            'sortDirection' => 'asc',
        ], $result);
    }

    /**
     * The defaults are used when only the forum id is given.
     */
    public function test_get_discussions_defaults(): void {
        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();

        $response = $this->get_discussions($forum->id);

        $this->assert_valid_response($response);
        $result = $this->decode_response($response);
        unset($result->forum, $result->notices);
        $this->assertEquals((object) [
            'summaries' => [],
            'state' => (object) ['hasdiscussions' => false],
            'totalCount' => 0,
            'page' => 0,
            'perPage' => forums::DEFAULT_PERPAGE,
            'sortOrder' => 'lastpost',
            'sortDirection' => 'desc',
        ], $result);
    }

    /**
     * The response has the forum block and the notices the user should see, for each forum type and role.
     *
     * @param array $forumoptions Extra options for the forum generator
     * @param string $role The role the user has in the course
     * @param int $groupmode The expected group mode of the forum
     * @param bool $create Whether the user can start a discussion
     * @param bool $grade Whether the user can grade
     * @param string[] $kinds The kinds of the expected notices
     */
    #[DataProvider('get_discussions_forum_and_notices_provider')]
    public function test_get_discussions_forum_and_notices(
        array $forumoptions,
        string $role,
        int $groupmode,
        bool $create,
        bool $grade,
        array $kinds,
    ): void {
        $this->resetAfterTest();
        $course = self::getDataGenerator()->create_course();
        $forum = self::getDataGenerator()->create_module('forum', ['course' => $course->id] + $forumoptions);
        $this->setUser(self::getDataGenerator()->create_and_enrol($course, $role));

        $response = $this->get_discussions($forum->id);

        $this->assert_valid_response($response);
        $result = $this->decode_response($response);
        $this->assertSame(['state', 'userstate', 'capabilities', 'urls'], array_keys((array) $result->forum));
        $this->assertSame($groupmode, $result->forum->state->groupmode);
        $this->assertEquals((object) [
            'create' => $create,
            'subscribe' => true,
            'grade' => $grade,
        ], $result->forum->capabilities);
        $this->assertSame(['create'], array_keys((array) $result->forum->urls));
        $this->assertSame($kinds, array_column($result->notices, 'kind'));
    }

    /**
     * Data provider for test_get_discussions_forum_and_notices.
     *
     * Each type has a role that gets a notice and can't start a discussion, or gets none, so that both outcomes are tested.
     *
     * @return array
     */
    public static function get_discussions_forum_and_notices_provider(): array {
        return [
            'General forum, student' => [[], 'student', NOGROUPS, true, false, []],
            'General forum, teacher' => [[], 'editingteacher', NOGROUPS, true, true, []],
            'Each person posts one discussion, student' => [['type' => 'eachuser'], 'student', NOGROUPS, true, false, ['eachuser']],
            'Each person posts one discussion, teacher' => [
                ['type' => 'eachuser'], 'editingteacher', NOGROUPS, true, true, ['eachuser'],
            ],
            'Q and A forum, student' => [['type' => 'qanda'], 'student', NOGROUPS, false, false, ['qanda']],
            'Q and A forum, teacher' => [['type' => 'qanda'], 'editingteacher', NOGROUPS, true, true, []],
            'News forum, student' => [['type' => 'news'], 'student', NOGROUPS, false, false, []],
            'News forum, teacher' => [['type' => 'news'], 'editingteacher', NOGROUPS, true, true, []],
            'Separate groups, student without a group' => [
                ['groupmode' => SEPARATEGROUPS], 'student', SEPARATEGROUPS, false, false, ['group'],
            ],
            'Separate groups, teacher' => [['groupmode' => SEPARATEGROUPS], 'editingteacher', SEPARATEGROUPS, true, true, []],
        ];
    }

    /**
     * The tracked and subscribed flags follow the forum tracking type and the user's subscription.
     *
     * @param int $trackingtype The forum tracking type
     * @param bool $subscribe Whether the user is subscribed to the forum
     * @param int $tracked The expected tracked flag
     * @param int $subscribed The expected subscribed flag
     */
    #[DataProvider('get_discussions_user_state_provider')]
    public function test_get_discussions_user_state(int $trackingtype, bool $subscribe, int $tracked, int $subscribed): void {
        global $DB;
        $this->resetAfterTest();
        // The subscriptions cache is static, and ids repeat between data sets.
        \mod_forum\subscriptions::reset_forum_cache();
        set_config('forum_trackreadposts', 1);
        $course = self::getDataGenerator()->create_course();
        $forum = self::getDataGenerator()->create_module('forum', ['course' => $course->id, 'trackingtype' => $trackingtype]);
        $student = self::getDataGenerator()->create_and_enrol($course, 'student');
        $DB->set_field('user', 'trackforums', 1, ['id' => $student->id]);
        $this->setUser(\core_user::get_user($student->id));
        if ($subscribe) {
            \mod_forum\subscriptions::subscribe_user($student->id, $forum);
        }

        $response = $this->get_discussions($forum->id);

        $this->assert_valid_response($response);
        $this->assertEquals(
            (object) ['tracked' => $tracked, 'subscribed' => $subscribed],
            $this->decode_response($response)->forum->userstate,
        );
    }

    /**
     * Data provider for test_get_discussions_user_state.
     *
     * @return array
     */
    public static function get_discussions_user_state_provider(): array {
        return [
            'Tracking optional, subscribed' => [FORUM_TRACKING_OPTIONAL, true, 1, 1],
            'Tracking optional, not subscribed' => [FORUM_TRACKING_OPTIONAL, false, 1, 0],
            'Tracking off, subscribed' => [FORUM_TRACKING_OFF, true, 0, 1],
            'Tracking off, not subscribed' => [FORUM_TRACKING_OFF, false, 0, 0],
        ];
    }

    /**
     * The discussions are sorted with the given sort order and direction, and split into pages.
     */
    public function test_get_discussions_sorted_pages(): void {
        $this->resetAfterTest();
        [$course, $forum, $student] = $this->create_forum_with_student();
        $generator = self::getDataGenerator()->get_plugin_generator('mod_forum');
        $record = ['course' => $course->id, 'forum' => $forum->id, 'userid' => $student->id];
        $bravo = $generator->create_discussion($record + ['name' => 'Bravo']);
        $charlie = $generator->create_discussion($record + ['name' => 'Charlie']);
        $alpha = $generator->create_discussion($record + ['name' => 'Alpha']);
        $query = ['sortOrder' => 'discussion', 'sortDirection' => 'asc', 'perPage' => 2];

        $response = $this->get_discussions($forum->id, $query + ['page' => 0]);
        $this->assert_valid_response($response);
        $firstpage = $this->decode_response($response);
        $this->assertSame([$alpha->id, $bravo->id], array_column($firstpage->summaries, 'id'));
        $this->assertTrue($firstpage->state->hasdiscussions);
        $this->assertSame(3, $firstpage->totalCount);
        $this->assertSame('discussion', $firstpage->sortOrder);
        $this->assertSame('asc', $firstpage->sortDirection);

        $secondpage = $this->decode_response($this->get_discussions($forum->id, $query + ['page' => 1]));
        $this->assertSame([$charlie->id], array_column($secondpage->summaries, 'id'));
        $this->assertSame(3, $secondpage->totalCount);
        $this->assertSame(1, $secondpage->page);
        $this->assertSame(2, $secondpage->perPage);

        $descending = $this->decode_response($this->get_discussions($forum->id, ['sortDirection' => 'desc'] + $query));
        $this->assertSame([$charlie->id, $bravo->id], array_column($descending->summaries, 'id'));
    }

    /**
     * A page past the last one returns no discussions, but still returns the total count.
     */
    public function test_get_discussions_page_out_of_range(): void {
        $this->resetAfterTest();
        [$course, $forum, $student] = $this->create_forum_with_student();
        $generator = self::getDataGenerator()->get_plugin_generator('mod_forum');
        $record = ['course' => $course->id, 'forum' => $forum->id, 'userid' => $student->id];
        $generator->create_discussion($record);
        $generator->create_discussion($record);
        $generator->create_discussion($record);

        foreach ([2, PHP_INT_MAX] as $page) {
            $response = $this->get_discussions($forum->id, ['page' => $page, 'perPage' => 2]);

            $this->assert_valid_response($response);
            $result = $this->decode_response($response);
            $this->assertSame([], $result->summaries);
            $this->assertFalse($result->state->hasdiscussions);
            $this->assertSame(3, $result->totalCount);
            $this->assertSame($page, $result->page);
        }
    }

    /**
     * An unknown forum id is not found.
     */
    public function test_unknown_forum(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $this->assert_not_found_response($this->get_discussions(-1));
    }

    /**
     * A user who is not enrolled in the course cannot get the list.
     */
    public function test_not_enrolled(): void {
        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();
        $this->setUser(self::getDataGenerator()->create_user());

        $this->assert_access_denied_response($this->get_discussions($forum->id));
    }

    /**
     * A student cannot get the list of a hidden forum, but a teacher can.
     */
    public function test_hidden_forum(): void {
        $this->resetAfterTest();
        [$course, $forum, $student] = $this->create_forum_with_student(['visible' => 0]);
        $teacher = self::getDataGenerator()->create_and_enrol($course, 'editingteacher');

        $this->setUser($teacher);
        $this->assert_valid_response($this->get_discussions($forum->id));

        $this->setUser($student);
        $this->assert_access_denied_response($this->get_discussions($forum->id));
    }

    /**
     * Who can get the list of a site home forum without logging in, as in view.php.
     *
     * @param string $user 'none' for a visitor who is not logged in, or 'guest' for the guest user.
     * @param bool $forcelogin Whether "Force users to log in" is on.
     * @param bool $visible Whether the forum is visible.
     * @param bool $allowed Whether the visitor can get the list.
     */
    #[DataProvider('site_home_visitor_provider')]
    public function test_site_home_visitor(string $user, bool $forcelogin, bool $visible, bool $allowed): void {
        $this->resetAfterTest();
        $forum = self::getDataGenerator()->create_module('forum', ['course' => SITEID, 'visible' => (int) $visible]);
        $discussion = self::getDataGenerator()->get_plugin_generator('mod_forum')->create_discussion([
            'course' => SITEID,
            'forum' => $forum->id,
            'userid' => get_admin()->id,
        ]);
        set_config('forcelogin', (int) $forcelogin);
        if ($user === 'guest') {
            $this->setGuestUser();
        } else {
            $this->setUser(0);
        }

        $response = $this->get_discussions($forum->id);

        if ($allowed) {
            $this->assert_valid_response($response);
            $result = $this->decode_response($response);
            $this->assertSame(1, $result->totalCount);
            $this->assertSame([$discussion->id], array_column($result->summaries, 'id'));
        } else {
            $this->assert_access_denied_response($response);
        }
    }

    /**
     * Provides the site home visitor cases.
     *
     * @return array
     */
    public static function site_home_visitor_provider(): array {
        return [
            'Not logged in, visible forum' => ['none', false, true, true],
            'Guest, visible forum' => ['guest', false, true, true],
            'Not logged in, force login on' => ['none', true, true, false],
            'Not logged in, hidden forum' => ['none', false, false, false],
            'Guest, hidden forum' => ['guest', false, false, false],
        ];
    }

    /**
     * A visitor who is not logged in cannot get the list of a forum in a course.
     */
    public function test_course_forum_not_logged_in(): void {
        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();
        set_config('forcelogin', 0);
        $this->setUser(0);

        $this->assert_access_denied_response($this->get_discussions($forum->id));
    }

    /**
     * A visitor who is not logged in needs the capability to view discussions.
     */
    public function test_site_home_not_logged_in_without_capability(): void {
        global $CFG;

        $this->resetAfterTest();
        $forum = self::getDataGenerator()->create_module('forum', ['course' => SITEID]);
        assign_capability(
            'mod/forum:viewdiscussion',
            CAP_PROHIBIT,
            $CFG->notloggedinroleid,
            context_module::instance($forum->cmid),
        );
        set_config('forcelogin', 0);
        $this->setUser(0);

        $this->assert_access_denied_response($this->get_discussions($forum->id));
    }

    /**
     * A user without the capability to view discussions is rejected.
     */
    public function test_without_capability(): void {
        global $DB;

        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();
        $studentrole = $DB->get_field('role', 'id', ['shortname' => 'student']);
        assign_capability('mod/forum:viewdiscussion', CAP_PROHIBIT, $studentrole, context_module::instance($forum->cmid));

        $this->assert_access_denied_response($this->get_discussions($forum->id));
    }

    /**
     * Invalid values are rejected.
     *
     * @param array $query The query parameters.
     */
    #[DataProvider('invalid_values_provider')]
    public function test_invalid_values(array $query): void {
        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();

        $this->assert_invalid_parameter_response($this->get_discussions($forum->id, $query));
    }

    /**
     * Provides invalid sort orders, pages and page sizes.
     *
     * @return array
     */
    public static function invalid_values_provider(): array {
        return [
            'Unknown sort order' => [['sortOrder' => 'unknown']],
            'Sort order in upper case' => [['sortOrder' => 'GROUP']],
            'Numeric sort order' => [['sortOrder' => 1]],
            'Unknown sort direction' => [['sortDirection' => 'up']],
            'Negative page' => [['page' => -1]],
            'Negative page size' => [['perPage' => -1]],
            'Page size 0' => [['perPage' => 0]],
            'Page size above the maximum' => [['perPage' => forums::MAX_PERPAGE + 1]],
        ];
    }

    /**
     * The page size limits, including a site setting larger than the default maximum.
     */
    public function test_perpage_limits(): void {
        $this->resetAfterTest();
        [, $forum] = $this->create_forum_with_student();

        set_config('forum_manydiscussions', 20);
        $response = $this->get_discussions($forum->id, ['perPage' => 1]);
        $this->assertEquals(1, $this->decode_response($response)->perPage);
        $response = $this->get_discussions($forum->id, ['perPage' => forums::MAX_PERPAGE]);
        $this->assertEquals(forums::MAX_PERPAGE, $this->decode_response($response)->perPage);

        // A site that shows more discussions per page can also request them.
        set_config('forum_manydiscussions', 150);
        $response = $this->get_discussions($forum->id, ['perPage' => 150]);
        $this->assertEquals(150, $this->decode_response($response)->perPage);
        $this->assert_invalid_parameter_response($this->get_discussions($forum->id, ['perPage' => 151]));
    }

    /**
     * The route requires the discussion read scope.
     */
    public function test_route_scopes(): void {
        $this->resetAfterTest();
        $this->assert_route_required_scopes(
            [['mod_forum:discussion:read']],
            [forums::class, 'get_discussions'],
        );
    }
}
