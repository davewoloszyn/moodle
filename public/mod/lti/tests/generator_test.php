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

namespace mod_lti;

/**
 * PHPUnit data generator testcase
 *
 * @package    mod_lti
 * @category   phpunit
 * @copyright  Copyright (c) 2012 Moodlerooms Inc. (http://www.moodlerooms.com)
 * @author     Mark Nielsen
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_lti_generator::class)]
final class generator_test extends \advanced_testcase {
    public function test_generator(): void {
        global $DB;

        $this->resetAfterTest(true);

        $this->assertEquals(0, $DB->count_records('lti'));

        $course = $this->getDataGenerator()->create_course();

        /*
         * @var mod_lti_generator $generator
         */
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_lti');
        $this->assertInstanceOf('mod_lti_generator', $generator);
        $this->assertEquals('lti', $generator->get_modulename());

        $generator->create_instance(array('course' => $course->id));
        $generator->create_instance(array('course' => $course->id));
        $lti = $generator->create_instance(array('course' => $course->id));
        $this->assertEquals(3, $DB->count_records('lti'));

        $cm = get_coursemodule_from_instance('lti', $lti->id);
        $this->assertEquals($lti->id, $cm->instance);
        $this->assertEquals('lti', $cm->modname);
        $this->assertEquals($course->id, $cm->course);

        $context = \context_module::instance($cm->id);
        $this->assertEquals($lti->cmid, $context->instanceid);

        // Test gradebook integration using low level DB access - DO NOT USE IN PLUGIN CODE!
        $lti = $generator->create_instance(array('course' => $course->id, 'assessed' => 1, 'scale' => 100));
        $gitem = $DB->get_record('grade_items', array('courseid' => $course->id, 'itemtype' => 'mod',
            'itemmodule' => 'lti', 'iteminstance' => $lti->id));
        $this->assertNotEmpty($gitem);
        $this->assertEquals(100, $gitem->grademax);
        $this->assertEquals(0, $gitem->grademin);
        $this->assertEquals(GRADE_TYPE_VALUE, $gitem->gradetype);
    }

    /**
     * Test that create_tool_types() keeps the send name and send email options independent.
     */
    public function test_create_tool_types_send_options(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/lti/locallib.php');

        $this->resetAfterTest();
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_lti');

        // Defaults.
        $typeid = $generator->create_tool_types(['baseurl' => 'https://example.com/tool']);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendname']);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendemailaddr']);

        // Different values for each option are both kept.
        $typeid = $generator->create_tool_types([
            'baseurl' => 'https://example.com/tool',
            'lti_sendname' => LTI_SETTING_NEVER,
            'lti_sendemailaddr' => LTI_SETTING_ALWAYS,
        ]);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_NEVER, $config['sendname']);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendemailaddr']);

        // Setting only the name leaves the email option at its default.
        $typeid = $generator->create_tool_types([
            'baseurl' => 'https://example.com/tool',
            'lti_sendname' => LTI_SETTING_NEVER,
        ]);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_NEVER, $config['sendname']);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendemailaddr']);

        // The mirror case: name always shared, email never shared.
        $typeid = $generator->create_tool_types([
            'baseurl' => 'https://example.com/tool',
            'lti_sendname' => LTI_SETTING_ALWAYS,
            'lti_sendemailaddr' => LTI_SETTING_NEVER,
        ]);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendname']);
        $this->assertEquals(LTI_SETTING_NEVER, $config['sendemailaddr']);
    }

    /**
     * Test that create_course_tool_types() keeps the send name and send email options independent.
     */
    public function test_create_course_tool_types_send_options(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/lti/locallib.php');

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_lti');

        // Defaults.
        $typeid = $generator->create_course_tool_types([
            'baseurl' => 'https://example.com/tool',
            'course' => $course->id,
        ]);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendname']);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendemailaddr']);

        // Different values for each option are both kept, in either direction.
        $typeid = $generator->create_course_tool_types([
            'baseurl' => 'https://example.com/tool',
            'course' => $course->id,
            'lti_sendname' => LTI_SETTING_NEVER,
            'lti_sendemailaddr' => LTI_SETTING_ALWAYS,
        ]);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_NEVER, $config['sendname']);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendemailaddr']);

        $typeid = $generator->create_course_tool_types([
            'baseurl' => 'https://example.com/tool',
            'course' => $course->id,
            'lti_sendname' => LTI_SETTING_ALWAYS,
            'lti_sendemailaddr' => LTI_SETTING_NEVER,
        ]);
        $config = lti_get_type_config($typeid);
        $this->assertEquals(LTI_SETTING_ALWAYS, $config['sendname']);
        $this->assertEquals(LTI_SETTING_NEVER, $config['sendemailaddr']);
    }
}
