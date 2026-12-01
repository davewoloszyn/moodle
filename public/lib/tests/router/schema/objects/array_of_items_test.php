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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace core\router\schema\objects;

use core\exception\field_errors_exception;
use core\exception\invalid_parameter_exception;
use core\exception\unprocessable_entity_exception;
use core\param;

/**
 * Tests for the array_of_items schema and how type_base merges the problems of a child type.
 *
 * @package    core
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(array_of_items::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(type_base::class)]
final class array_of_items_test extends \advanced_testcase {
    public function test_valid_items_are_returned(): void {
        $object = new array_of_items(new scalar_type(param::INT));

        $this->assertSame([1, 2], $object->validate_data([1, 2]));
    }

    public function test_each_invalid_item_is_reported(): void {
        $object = new array_of_items(new scalar_type(param::INT));

        try {
            $object->validate_data([1, 'two', 3, 'four']);
            $this->fail('Expected the data to be rejected');
        } catch (unprocessable_entity_exception $e) {
            $this->assertSame(['#/1', '#/3'], array_column($e->errors, 'pointer'));
        }
    }

    public function test_items_which_are_objects_report_nested_paths(): void {
        $object = new array_of_items(new schema_object(content: ['name' => new scalar_type(param::ALPHA, required: true)]));

        try {
            $object->validate_data([['name' => 'a'], []]);
            $this->fail('Expected the data to be rejected');
        } catch (unprocessable_entity_exception $e) {
            $this->assertSame(['#/1/name'], array_column($e->errors, 'pointer'));
        }
    }

    public function test_not_a_list_is_invalid(): void {
        $this->expectException(unprocessable_entity_exception::class);
        (new array_of_items(new scalar_type(param::INT)))->validate_data('text');
    }

    /**
     * A type which throws an exception has its problems moved to the path of the value.
     */
    public function test_problems_of_a_child_type_are_moved_to_its_path(): void {
        $type = new class extends type_base {
            #[\Override]
            public function validate_data(mixed $data) {
                return match ($data) {
                    'invalid' => throw new invalid_parameter_exception(),
                    'fields' => throw new unprocessable_entity_exception([
                        field_errors_exception::error('invalidvalue', 'detail', 'inner'),
                    ]),
                    default => $data,
                };
            }
        };

        try {
            (new array_of_items($type))->validate_data(['ok', 'invalid', 'fields']);
            $this->fail('Expected the data to be rejected');
        } catch (unprocessable_entity_exception $e) {
            $this->assertSame(['#/1', '#/2/inner'], array_column($e->errors, 'pointer'));
        }
    }
}
