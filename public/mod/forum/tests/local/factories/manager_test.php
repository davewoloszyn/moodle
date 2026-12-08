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

namespace mod_forum\local\factories;

use mod_forum\local\container;
use mod_forum\local\managers\discussion_list_notices;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the managers factory.
 *
 * @package    mod_forum
 * @category   test
 * @copyright  2026 Moodle Pty Ltd
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(manager::class)]
final class manager_test extends \advanced_testcase {
    /**
     * The discussion list notices manager is built for the given forum.
     */
    public function test_get_discussion_list_notices_manager(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $user = $generator->create_and_enrol($course, 'student');
        $eachuser = $generator->create_module('forum', ['course' => $course->id, 'type' => 'eachuser']);
        $general = $generator->create_module('forum', ['course' => $course->id]);
        $this->setUser($user);
        $factory = container::get_manager_factory();
        $vault = container::get_vault_factory()->get_forum_vault();

        $eachusermanager = $factory->get_discussion_list_notices_manager($vault->get_from_id($eachuser->id));
        $generalmanager = $factory->get_discussion_list_notices_manager($vault->get_from_id($general->id));

        $this->assertInstanceOf(discussion_list_notices::class, $eachusermanager);
        $this->assertSame(['eachuser'], array_column($eachusermanager->get_notices($user), 'kind'));
        $this->assertSame([], $generalmanager->get_notices($user));
    }
}
