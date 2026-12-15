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

use core\exception\field_errors_exception;
use core\exception\invalid_parameter_exception;
use core\exception\unprocessable_entity_exception;
use core\router\schema\openapi_base;
use core\router\schema\specification;

/**
 * Part of the OpenAPI Schema.
 *
 * @package    core
 * @copyright  2023 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class type_base extends openapi_base {
    /**
     * Note: We do not implement the $example, because it has been deprecated in OpenApi 3.0.
     *
     * @param array $examples
     * @param string|null $description The description of the schema object
     * @param mixed[] ...$extra
     */
    public function __construct(
        /** @var array Any examples that may be present for the type */
        protected array $examples = [],
        /** @var string|null The description of the type */
        protected ?string $description = null,
        ...$extra,
    ) {
        parent::__construct(...$extra);
    }

    #[\Override]
    public function get_openapi_description(
        specification $api,
        ?string $path = null,
    ): ?\stdClass {
        $data = (object) [];
        if (!empty($this->description)) {
            $data->description = $this->description;
        }

        if (count($this->examples)) {
            $data->examples = [];
            foreach ($this->examples as $example) {
                $data->examples[] = $example->get_openapi_schema(
                    api: $api,
                );
            }
        }

        return $data;
    }

    /**
     * Get the additional OpenAPI properties if relevant.
     *
     * @param string|null|type_base $type
     * @return bool|array
     */
    protected function get_additional_properties(string|null|type_base $type): bool|array {
        // The additionalProperties are described here:
        // https://spec.openapis.org/oas/v3.1.0#schema-object-examples.
        if ($type === null) {
            return true;
        }

        if (is_a($type, self::class)) {
            // This type is a reference to another schema object.
            return [
                '$ref' => $type->get_reference(),
            ];
        }

        // TODO MDL-82243: Validate against supported OpenAPI types.
        return [
            'type' => $type,
        ];
    }

    /**
     * Whether a value is required for this type.
     *
     * @return bool
     */
    public function is_required(): bool {
        return false;
    }

    /**
     * Validate the data against the type.
     *
     * @param mixed $data
     * @return mixed The validated data
     * @throws unprocessable_entity_exception If the data is not valid, listing every problem found
     */
    abstract public function validate_data(mixed $data);

    /**
     * Validate a value which sits at a path in a larger request, adding every problem found to the list.
     *
     * @param type_base $type The type of the value
     * @param mixed $data
     * @param string[] $path The names leading to the value in the request, for example ['profile', 'city']
     * @param array $errors The problem entries found so far, see field_errors_exception::error()
     * @return mixed The validated data, or null if it was not valid
     */
    protected function validate_child(type_base $type, mixed $data, array $path, array &$errors): mixed {
        try {
            return $type->validate_data($data);
        } catch (field_errors_exception $e) {
            array_push($errors, ...field_errors_exception::prefix_errors($e->errors, $path));
        } catch (invalid_parameter_exception) {
            $errors[] = field_errors_exception::error('invalidvalue', get_string('invalidvalue', 'error'), ...$path);
        }

        return null;
    }

    /**
     * Build the problem entry for a value of the wrong kind.
     *
     * @param string[] $path The names leading to the value, relative to the value being validated
     * @return array{pointer: string, code: string, detail: string}
     */
    protected function get_invalid_value_error(array $path = []): array {
        return field_errors_exception::error('invalidvalue', get_string('invalidvalue', 'error'), ...$path);
    }
}
