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

namespace core\router\schema\objects;

use core\param;
use core\router\schema\referenced_object;
use core\router\schema\specification;
use core\tests\router\route_testcase;

/**
 * Tests for the schema_object.
 *
 * @package    core
 * @copyright  2023 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\core\router\schema\objects\schema_object::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\core\router\schema\openapi_base::class)]
final class schema_object_test extends route_testcase {
    public function test_referenced_object(): void {
        $object = new class (
            content: [
                'example' => new schema_object(content: []),
            ],
        ) extends schema_object implements referenced_object {
        };

        $schema = $object->get_openapi_description(new specification());
        $this->assertObjectNotHasProperty('$ref', $schema);
        $this->assertObjectHasProperty('type', $schema);
        $this->assertObjectHasProperty('properties', $schema);
        $this->assertObjectHasProperty('example', $schema->properties);

        $reference = $object->get_openapi_schema(new specification());
        $this->assertObjectNotHasProperty('type', $reference);
        $this->assertObjectHasProperty('$ref', $reference);
    }

    public function test_basics(): void {
        $object = new schema_object(
            content: [
                'example' => new schema_object(content: []),
            ],
        );

        $this->assertFalse($object->has('missing'));
        $this->assertTrue($object->has('example'));

        $this->assertInstanceOf(schema_object::class, $object->get('example'));
    }

    public function test_invalid_content(): void {
        $this->expectException(\coding_exception::class);

        new schema_object(content: ['invalid']);
    }

    public function test_validation(): void {
        $object = new schema_object(
            content: [
                'example' => new schema_object(content: [
                    'somekey' => new schema_object(content: []),
                ]),
            ],
        );

        // Nothing in, nothing out.
        $this->assertEmpty($object->validate_data([]));

        // Valid data is included.
        $data = $object->validate_data(['example' => []]);
        $this->assertArrayHasKey('example', $data);
        $this->assertIsArray($data['example']);

        // Applied to nested values.
        $data = $object->validate_data(['example' => ['somekey' => []]]);
        $this->assertArrayHasKey('example', $data);
        $this->assertIsArray($data['example']);
        $this->assertArrayHasKey('somekey', $data['example']);
    }

    public function test_required_properties_are_described(): void {
        $object = new schema_object(content: [
            'id' => new scalar_type(\core\param::INT, required: true),
            'name' => new scalar_type(\core\param::TEXT),
        ]);

        $this->assertSame(['id'], $object->get_openapi_description(new specification())->required);
    }

    public function test_no_required_properties(): void {
        $object = new schema_object(content: ['name' => new scalar_type(\core\param::TEXT)]);

        $this->assertObjectNotHasProperty('required', $object->get_openapi_description(new specification()));
    }

    /**
     * Get the pointer and code of each problem found when validating the data.
     *
     * @param schema_object $object
     * @param mixed $data
     * @return string[]
     */
    private function get_errors(schema_object $object, mixed $data): array {
        try {
            $object->validate_data($data);
        } catch (\core\exception\unprocessable_entity_exception $e) {
            return array_map(fn (array $error): string => "{$error['pointer']}:{$error['code']}", $e->errors);
        }
        $this->fail('Expected the data to be rejected');
    }

    public function test_validation_reports_every_error(): void {
        $object = new schema_object(
            content: [
                'name' => new scalar_type(param::ALPHA, required: true),
                'level' => new scalar_type(param::TEXT, enum: ['a', 'b']),
                'address' => new schema_object(content: [
                    'city' => new scalar_type(param::TEXT, required: true, maxlength: 3),
                ]),
                'tags' => new array_of_things(param::INT),
            ],
        );

        $this->assertSame(
            [
                '#/name:missingfield',
                '#/level:enum',
                '#/address/city:maxlength',
                '#/tags/1:invalidvalue',
                '#/surplus:unknownfield',
            ],
            $this->get_errors($object, [
                'level' => 'c',
                'address' => ['city' => 'Perth'],
                'tags' => [1, 'two'],
                'surplus' => true,
            ]),
        );

        $this->assertSame(['#/address/city:missingfield'], $this->get_errors($object, [
            'name' => 'Alice',
            'address' => [],
        ]));
        $this->assertSame(['#/address:invalidvalue'], $this->get_errors($object, ['name' => 'Alice', 'address' => 'Perth']));
    }

    public function test_required_in_openapi(): void {
        $object = new schema_object(
            content: [
                'name' => new scalar_type(param::ALPHA, required: true),
                'level' => new scalar_type(param::TEXT),
            ],
        );

        $this->assertSame(['name'], $object->get_openapi_description(new specification())->required);
    }
}
