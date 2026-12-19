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
 * Library of interface functions and constants for mod_doc2interact.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Returns the information on whether the module supports a feature.
 *
 * @param string $feature FEATURE_xx constant for requested feature
 * @return mixed True if module supports feature, false if not, null if doesn't know or string for the module purpose.
 */
function doc2interact_supports($feature) {
    switch ($feature) {
        case FEATURE_MOD_INTRO:
        case FEATURE_SHOW_DESCRIPTION:
        case FEATURE_BACKUP_MOODLE2:
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true;
        case FEATURE_GRADE_HAS_GRADE:
        case FEATURE_GRADE_OUTCOMES:
        case FEATURE_GROUPS:
        case FEATURE_GROUPINGS:
            return false;
        case FEATURE_MOD_PURPOSE:
            return MOD_PURPOSE_CONTENT;
        default:
            return null;
    }
}

/**
 * Saves a new instance of the activity into the database.
 *
 * @param stdClass $data Submitted data from the form in mod_form.php
 * @param mod_doc2interact_mod_form|null $mform The form instance itself (if needed)
 * @return int The id of the newly inserted record
 */
function doc2interact_add_instance(stdClass $data, $mform = null): int {
    global $DB;

    $data->timecreated = time();
    $data->timemodified = $data->timecreated;

    return $DB->insert_record('doc2interact', $data);
}

/**
 * Updates an instance of the activity in the database.
 *
 * @param stdClass $data An object from the form in mod_form.php
 * @param mod_doc2interact_mod_form|null $mform The form instance itself (if needed)
 * @return bool True if successful, false otherwise
 */
function doc2interact_update_instance(stdClass $data, $mform = null): bool {
    global $DB;

    $data->timemodified = time();
    $data->id = $data->instance;

    return $DB->update_record('doc2interact', $data);
}

/**
 * Removes an instance of the activity from the database.
 *
 * @param int $id Id of the module instance
 * @return bool True if successful, false on failure
 */
function doc2interact_delete_instance($id): bool {
    global $DB;

    if (!$DB->record_exists('doc2interact', ['id' => $id])) {
        return false;
    }
    $DB->delete_records('doc2interact', ['id' => $id]);

    return true;
}

/**
 * Serves files stored by this plugin.
 *
 * Only the legacy "content" file area is served. Versions before 1.3.0 stored the
 * generated HTML pages here; newer versions store them in each created page activity.
 *
 * @param stdClass $course The course object
 * @param stdClass $cm The course module object
 * @param context $context The context
 * @param string $filearea The name of the file area
 * @param array $args Extra arguments (itemid, path)
 * @param bool $forcedownload Whether or not to force download
 * @param array $options Additional options affecting the file serving
 * @return bool False if the file is not found, does not return if found (sends the file)
 */
function doc2interact_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel != CONTEXT_MODULE) {
        return false;
    }
    if ($filearea !== 'content') {
        return false;
    }

    require_course_login($course, true);

    $itemid = (int) array_shift($args);
    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';

    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'mod_doc2interact', $filearea, $itemid, $filepath, $filename);
    if (!$file || $file->is_directory()) {
        return false;
    }

    send_stored_file($file, 0, 0, $forcedownload, $options);
}

/**
 * Marks the activity as viewed and triggers the course_module_viewed event.
 *
 * @param stdClass $doc2interact The doc2interact instance
 * @param stdClass $course The course object
 * @param cm_info|stdClass $cm The course module object
 * @param context_module $context The module context
 * @return void
 */
function doc2interact_view(stdClass $doc2interact, stdClass $course, $cm, context_module $context): void {
    $event = \mod_doc2interact\event\course_module_viewed::create([
        'objectid' => $doc2interact->id,
        'context' => $context,
    ]);
    $event->add_record_snapshot('course', $course);
    $event->add_record_snapshot('doc2interact', $doc2interact);
    $event->trigger();

    $completion = new completion_info($course);
    $completion->set_module_viewed($cm);
}
