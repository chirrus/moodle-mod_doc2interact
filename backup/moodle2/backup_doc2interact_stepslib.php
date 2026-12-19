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
 * Backup steps for mod_doc2interact.
 *
 * @package    mod_doc2interact
 * @category   backup
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Defines the complete structure for the backup of a Doc2Interact instance.
 *
 * The instance holds no user data. The activities created by the generator are
 * independent course modules and are backed up by their own modules.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_doc2interact_activity_structure_step extends backup_activity_structure_step {
    /**
     * Defines the backup structure.
     *
     * @return backup_nested_element
     */
    protected function define_structure() {
        $doc2interact = new backup_nested_element('doc2interact', ['id'], [
            'name', 'intro', 'introformat', 'tipocont', 'timecreated', 'timemodified',
        ]);

        $doc2interact->set_source_table('doc2interact', ['id' => backup::VAR_ACTIVITYID]);

        $doc2interact->annotate_files('mod_doc2interact', 'intro', null);
        $doc2interact->annotate_files('mod_doc2interact', 'content', null);

        return $this->prepare_activity_structure($doc2interact);
    }
}
