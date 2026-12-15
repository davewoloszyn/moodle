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

namespace core_user\route\schema;

use core\param;
use core\router\schema\objects\scalar_type;
use core\router\schema\objects\schema_object;
use core\router\schema\referenced_object;
use core\router\schema\specification;
use core_user\local\credential_options;
use stdClass;

/**
 * The schema of a request to create a user.
 *
 * @package    core_user
 * @copyright  Meirza Arson <meirza.arson@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user_creation extends schema_object implements referenced_object {
    /** @var array The value of each optional field with a default, used when it is omitted */
    public const DEFAULTS = [
        'authenticationMethod' => 'manual',
        'confirmed' => true,
        'suspended' => false,
        'timeZonePreference' => null,
        'generatePassword' => false,
    ];

    /** @var string[] The request field for each user record property, nested fields separated by a slash */
    public const PROPERTIES = [
        'username' => 'username',
        'firstname' => 'firstName',
        'lastname' => 'lastName',
        'email' => 'email',
        'mailformat' => 'mailFormat',
        'maildisplay' => 'mailDisplay',
        'idnumber' => 'idnumber',
        'firstnamephonetic' => 'firstNamePhonetic',
        'lastnamephonetic' => 'lastNamePhonetic',
        'middlename' => 'middleName',
        'alternatename' => 'alternateName',
        'lang' => 'language',
        'calendartype' => 'calendarType',
        'auth' => 'authenticationMethod',
        'confirmed' => 'confirmed',
        'suspended' => 'suspended',
        'imagealt' => 'profileImageAlt',
        'timezone' => 'timeZonePreference',
        'city' => 'profile/city',
        'country' => 'profile/country',
        'institution' => 'profile/institution',
        'department' => 'profile/department',
        'address' => 'profile/address',
        'description' => 'profile/description',
        'phone1' => 'profile/phone',
        'phone2' => 'profile/mobilePhone',
    ];

    /** @var string[] The request field for each user record property and credential option, for error pointers */
    public const FIELD_NAMES = self::PROPERTIES + ['generate' => 'generatePassword', 'sendemail' => 'sendPasswordEmail'];

    /**
     * Constructor.
     *
     * @param mixed[] ...$extra
     */
    public function __construct(...$extra) {
        // An optional field may be left out, but not sent as null.
        $optional = fn (param $type, ?string $description = null): scalar_type => new scalar_type(
            $type,
            nullable: false,
            description: $description,
        );

        $extra['content'] = [
            'username' => new scalar_type(param::USERNAME, required: true),
            'firstName' => new scalar_type(param::NOTAGS, required: true),
            'lastName' => new scalar_type(param::NOTAGS, required: true),
            'email' => new scalar_type(param::EMAIL, required: true),
            'mailFormat' => $optional(param::INT, description: 'Email format preference: 0 for plain text, 1 for HTML.'),
            'mailDisplay' => $optional(
                param::INT,
                description: 'Email visibility preference: 0 for hidden, 1 for everyone, 2 for course members.',
            ),
            'idnumber' => $optional(param::RAW),
            'firstNamePhonetic' => $optional(param::NOTAGS),
            'lastNamePhonetic' => $optional(param::NOTAGS),
            'middleName' => $optional(param::NOTAGS),
            'alternateName' => $optional(param::NOTAGS),
            'language' => $optional(param::LANG),
            'calendarType' => $optional(
                param::PLUGIN,
                description: 'Calendar type preference. An empty value follows the site calendar.',
            ),
            'authenticationMethod' => $optional(param::AUTH),
            'confirmed' => $optional(param::BOOL),
            'suspended' => $optional(param::BOOL),
            'profileImageAlt' => $optional(param::TEXT),
            // Null is allowed here, and follows the server timezone.
            'timeZonePreference' => new scalar_type(param::TIMEZONE),
            'profile' => new schema_object(content: [
                'city' => $optional(param::TEXT),
                'country' => $optional(param::ALPHA),
                'institution' => $optional(param::TEXT),
                'department' => $optional(param::TEXT),
                'address' => $optional(param::TEXT),
                'description' => $optional(param::RAW),
                'phone' => $optional(param::NOTAGS),
                'mobilePhone' => $optional(param::NOTAGS),
            ]),
            'password' => $optional(param::RAW),
            'generatePassword' => $optional(param::BOOL),
            'sendPasswordEmail' => $optional(param::BOOL),
        ];

        parent::__construct(...$extra);
    }

    /**
     * Build the user record from a valid request.
     *
     * @param array $data
     * @return stdClass
     */
    public static function get_user(array $data): stdClass {
        $data += self::DEFAULTS;

        foreach ($data['profile'] ?? [] as $key => $value) {
            $data["profile/{$key}"] = $value;
        }

        $user = new stdClass();
        foreach (self::PROPERTIES as $property => $field) {
            if (array_key_exists($field, $data)) {
                $user->{$property} = $data[$field];
            }
        }
        $user->confirmed = (int) $user->confirmed;
        $user->suspended = (int) $user->suspended;

        return $user;
    }

    /**
     * Get the credentials asked for in a valid request.
     *
     * @param array $data
     * @return credential_options
     */
    public static function get_credential_options(array $data): credential_options {
        return new credential_options(
            password: $data['password'] ?? null,
            generate: $data['generatePassword'] ?? self::DEFAULTS['generatePassword'],
            sendemail: $data['sendPasswordEmail'] ?? null,
        );
    }

    #[\Override]
    public function validate_data(mixed $data) {
        // The values are checked but not changed, for example true is not turned into 1.
        parent::validate_data($data);

        return $data;
    }

    #[\Override]
    public function get_openapi_description(
        specification $api,
        ?string $path = null,
    ): ?\stdClass {
        $data = parent::get_openapi_description($api, $path);
        $data->additionalProperties = false;
        $data->properties->profile->additionalProperties = false;
        $data->properties->password->writeOnly = true;
        foreach (self::DEFAULTS as $field => $default) {
            $data->properties->{$field}->default = $default;
        }
        $data->properties->sendPasswordEmail->default = true;

        return $data;
    }
}
