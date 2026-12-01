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
use core\param;
use core\router\schema\specification;

/**
 * A scalar type.
 *
 * @package    core
 * @copyright  2023 Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class scalar_type extends type_base implements requirable_object {
    /**
     * Instantiate a new Scalar Type
     *
     * @param param $type The Moodle PARAM_ type
     * @param bool $required Whether the value is required or not
     * @param mixed $default The value used if none was supplied (request bodies only)
     * @param array|null $enum The allowed values
     * @param bool|null $nullable Whether null is a valid value. When not set, null is valid if the value is not required.
     * @param int|null $maxlength The maximum length of a string value
     * @param mixed[] ...$extra
     */
    public function __construct(
        /** @var param The type of the parameter content */
        protected param $type,
        /** @var bool Whether the value is required or not */
        protected bool $required = false,
        /** @var mixed $default The value used if none was supplied (request bodies only) */
        protected mixed $default = null,
        /** @var array|null The allowed values */
        protected ?array $enum = null,
        /** @var bool|null Whether null is a valid value, or null to derive it from $required */
        protected ?bool $nullable = null,
        /** @var int|null The maximum length of a string value */
        protected ?int $maxlength = null,
        ...$extra,
    ) {
        parent::__construct(...$extra);
    }

    #[\Override]
    public function get_openapi_description(
        specification $api,
        ?string $path = null,
    ): ?\stdClass {
        $data = $this->get_schema_from_type($this->type);
        if (!empty($this->description)) {
            $data->description = $this->description;
    }
        if ($this->is_nullable()) {
            $data->type = [$data->type, 'null'];
        }

        if ($this->maxlength !== null) {
            $data->maxLength = $this->maxlength;
        }

        if ($this->enum) {
            // A nullable value must list null too, or the enum rejects it.
            $data->enum = $this->is_nullable() ? [...$this->enum, null] : $this->enum;
        }

        return $data;
    }

    /**
     * Whether null is a valid value.
     *
     * A value which is not required is nullable unless this was set explicitly, which also allows a required value to be null.
     *
     * @return bool
     */
    public function is_nullable(): bool {
        return $this->nullable ?? !$this->required;
    }

    #[\Override]
    public function is_required(): bool {
        return $this->required;
    }

    #[\Override]
    public function validate_data(mixed $data) {
        if ($data === null && !$this->is_nullable()) {
            throw new unprocessable_entity_exception([
                $this->required
                    ? field_errors_exception::error('missingfield', get_string('missingvalue', 'error'))
                    : $this->get_invalid_value_error(),
            ]);
        }

        try {
            $value = $this->type->validate_param(param: $data, allownull: NULL_ALLOWED);
        } catch (invalid_parameter_exception) {
            throw new unprocessable_entity_exception([$this->get_invalid_value_error()]);
        }

        if ($value !== null && $this->is_too_long($value)) {
            throw new unprocessable_entity_exception([
                field_errors_exception::error('maxlength', get_string('invalidvaluelength', 'error', $this->maxlength)),
            ]);
        }

        if ($value !== null && !$this->is_allowed_value($value)) {
            throw new unprocessable_entity_exception([
                field_errors_exception::error('enum', get_string('invalidvalueoption', 'error', implode(', ', $this->enum))),
            ]);
        }

        return $value;
    }

    /**
     * Whether a value is one of the allowed values, if there are any.
     *
     * @param mixed $value
     * @return bool
     */
    private function is_allowed_value(mixed $value): bool {
        return !$this->enum || in_array($value, $this->enum, true);
    }

    /**
     * Whether a value is longer than the maximum length, if there is one.
     *
     * @param mixed $value
     * @return bool
     */
    private function is_too_long(mixed $value): bool {
        return $this->maxlength !== null && is_scalar($value) && mb_strlen((string) $value) > $this->maxlength;
    }
}
