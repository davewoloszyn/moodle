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

use core\exception\invalid_parameter_exception;
use core\exception\unprocessable_entity_exception;
use core\param;
use core\router\schema\specification;

/**
 * A schema to describe an array of things. These could be any type, including other schema definitions.
 *
 * See https://spec.openapis.org/oas/v3.0.0#model-with-map-dictionary-properties for relevant documentation.
 *
 * @package    core
 * @copyright  2023 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class array_of_things extends type_base {
    /**
     * An array of things.
     *
     * @param string|type_base|param|null $thingtype The OpenAPI type, or null if any type is allowed.
     * @param mixed[] ...$extra
     */
    public function __construct(
        /** @var string|type_base|param|null The child item type */
        protected string|type_base|param|null $thingtype = null,
        ...$extra,
    ) {
        parent::__construct(...$extra);
    }

    #[\Override]
    public function get_openapi_description(
        specification $api,
        ?string $path = null,
    ): ?\stdClass {
        return $this->get_schema();
    }

    /**
     * Get the OpenAPI schema for this object.
     *
     * @return \stdClass
     */
    public function get_schema(): \stdClass {
        return (object) [
            'type' => 'object',
            'additionalProperties' => $this->get_additional_properties($this->thingtype),
        ];
    }

    #[\Override]
    public function validate_data(mixed $data) {
        if (!is_array($data)) {
            throw new unprocessable_entity_exception([$this->get_invalid_value_error()]);
        }

        if ($this->thingtype === null) {
            return $data;
        }

        $param = null;
        if (!is_a($this->thingtype, type_base::class)) {
            $param = is_string($this->thingtype) ? param::from($this->thingtype) : $this->thingtype;
        }

        $errors = [];
        foreach ($data as $key => $value) {
            $itempath = [(string) $key];
            if ($param === null) {
                $this->validate_child($this->thingtype, $value, $itempath, $errors);
                continue;
            }

            try {
                $param->validate_param($value);
            } catch (invalid_parameter_exception) {
                $errors[] = $this->get_invalid_value_error($itempath);
            }
        }

        if ($errors) {
            throw new unprocessable_entity_exception($errors);
        }

        return $data;
    }
}
