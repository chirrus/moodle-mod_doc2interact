<?php
// This file is part of Moodle - https://moodle.org/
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

/**
 * Restore task for mod_doc2interact.
 *
 * @package    mod_doc2interact
 * @category   backup
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/doc2interact/backup/moodle2/restore_doc2interact_stepslib.php');

/**
 * Provides the steps to perform one complete restore of a Doc2Interact instance.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_doc2interact_activity_task extends restore_activity_task {
    /**
     * No particular settings for this activity.
     */
    protected function define_my_settings() {
    }

    /**
     * Defines the restore steps.
     */
    protected function define_my_steps() {
        $this->add_step(new restore_doc2interact_activity_structure_step('doc2interact_structure', 'doc2interact.xml'));
    }

    /**
     * Defines the contents in the activity that must be processed by the link decoder.
     *
     * @return array
     */
    public static function define_decode_contents() {
        return [
            new restore_decode_content('doc2interact', ['intro'], 'doc2interact'),
        ];
    }

    /**
     * Defines the decoding rules for links belonging to the activity.
     *
     * @return array
     */
    public static function define_decode_rules() {
        return [
            new restore_decode_rule('DOC2INTERACTVIEWBYID', '/mod/doc2interact/view.php?id=$1', 'course_module'),
            new restore_decode_rule('DOC2INTERACTINDEX', '/mod/doc2interact/index.php?id=$1', 'course'),
        ];
    }

    /**
     * Defines the restore log rules applied when restoring course logs.
     *
     * @return array
     */
    public static function define_restore_log_rules() {
        return [
            new restore_log_rule('doc2interact', 'add', 'view.php?id={course_module}', '{doc2interact}'),
            new restore_log_rule('doc2interact', 'update', 'view.php?id={course_module}', '{doc2interact}'),
            new restore_log_rule('doc2interact', 'view', 'view.php?id={course_module}', '{doc2interact}'),
        ];
    }

    /**
     * Defines the restore log rules applied when restoring course logs at course level.
     *
     * @return array
     */
    public static function define_restore_log_rules_for_course() {
        return [
            new restore_log_rule('doc2interact', 'view all', 'index.php?id={course}', null),
        ];
    }
}
