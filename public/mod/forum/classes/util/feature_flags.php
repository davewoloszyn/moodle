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

namespace mod_forum\util;

/**
 * Feature flags for mod_forum, defined in config.php.
 *
 * @package    mod_forum
 * @copyright  2026 Huong Nguyen <huongnv13@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_flags {
    /**
     * Whether the React discussion list should be used instead of the legacy one.
     *
     * Controlled by $CFG->forum_react_discussionlist in config.php (off by default).
     *
     * The forum discussion list is being rebuilt with React. This feature flag allows switching between the old and
     * the new one for development purposes only. It will be removed by the end of the development cycle, before 6.0.
     *
     * Please do not use this method for any other purpose, and do not reference it from any other code.
     *
     * @return bool
     * @todo MDL-90470 Remove this class and all of its references (including the flag check in view.php), then
     *       remove the legacy discussion list once the React list is complete.
     */
    public static function is_react_discussion_list_enabled(): bool {
        global $CFG;

        return !empty($CFG->forum_react_discussionlist);
    }
}
