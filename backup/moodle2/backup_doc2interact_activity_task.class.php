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
 * Backup task for mod_doc2interact.
 *
 * @package    mod_doc2interact
 * @category   backup
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/doc2interact/backup/moodle2/backup_doc2interact_stepslib.php');

/**
 * Provides the steps to perform one complete backup of a Doc2Interact instance.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_doc2interact_activity_task extends backup_activity_task {
    /**
     * No particular settings for this activity.
     */
    protected function define_my_settings() {
    }

    /**
     * Defines the backup steps.
     */
    protected function define_my_steps() {
        $this->add_step(new backup_doc2interact_activity_structure_step('doc2interact_structure', 'doc2interact.xml'));
    }

    /**
     * Encodes URLs to the index.php and view.php scripts.
     *
     * @param string $content Some HTML text that eventually contains URLs to the activity instance scripts
     * @return string The content with the URLs encoded
     */
    public static function encode_content_links($content) {
        global $CFG;

        $base = preg_quote($CFG->wwwroot, '/');

        $search = '/(' . $base . '\/mod\/doc2interact\/index.php\?id\=)([0-9]+)/';
        $content = preg_replace($search, '$@DOC2INTERACTINDEX*$2@$', $content);

        $search = '/(' . $base . '\/mod\/doc2interact\/view.php\?id\=)([0-9]+)/';
        $content = preg_replace($search, '$@DOC2INTERACTVIEWBYID*$2@$', $content);

        return $content;
    }
}
