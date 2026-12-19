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

namespace mod_doc2interact\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;

/**
 * Privacy Subsystem implementation for mod_doc2interact.
 *
 * The plugin does not store personal data in its own tables: an activity instance only
 * holds its name and description. The activities created by the generator (pages,
 * forums, assignments, files and H5P activities) belong to their own modules, which
 * report their own data. The plugin does send the document text chosen by the teacher
 * to the external Doc2Interact service, which is declared here.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Returns metadata about the data handled by this plugin.
     *
     * @param collection $collection The initialised collection to add items to.
     * @return collection The updated collection.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('doc2interact_api', [
            'accesskey' => 'privacy:metadata:doc2interact_api:accesskey',
            'textocompleto' => 'privacy:metadata:doc2interact_api:textocompleto',
            'titulo' => 'privacy:metadata:doc2interact_api:titulo',
            'promptextra' => 'privacy:metadata:doc2interact_api:promptextra',
        ], 'privacy:metadata:doc2interact_api');

        return $collection;
    }

    /**
     * Returns the contexts that contain user information for the given user.
     *
     * The plugin stores no user data, so the list is always empty.
     *
     * @param int $userid The user to search.
     * @return contextlist The contextlist containing the list of contexts used in this plugin.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        return new contextlist();
    }

    /**
     * Returns the users who have data within a context.
     *
     * The plugin stores no user data, so no users are added.
     *
     * @param userlist $userlist The userlist containing the list of users who have data in this context/plugin combination.
     */
    public static function get_users_in_context(userlist $userlist) {
    }

    /**
     * Exports all user data for the specified user, in the specified contexts.
     *
     * The plugin stores no user data, so there is nothing to export.
     *
     * @param approved_contextlist $contextlist The approved contexts to export information for.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
    }

    /**
     * Deletes all data for all users in the specified context.
     *
     * The plugin stores no user data, so there is nothing to delete.
     *
     * @param \context $context The specific context to delete data for.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
    }

    /**
     * Deletes all user data for the specified user, in the specified contexts.
     *
     * The plugin stores no user data, so there is nothing to delete.
     *
     * @param approved_contextlist $contextlist The approved contexts and user information to delete information for.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
    }

    /**
     * Deletes multiple users within a single context.
     *
     * The plugin stores no user data, so there is nothing to delete.
     *
     * @param approved_userlist $userlist The approved context and user information to delete information for.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
    }
}
