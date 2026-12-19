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
 * Plugin administration settings for mod_doc2interact.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext(
        'mod_doc2interact/apiurl',
        get_string('apiurl', 'mod_doc2interact'),
        get_string('apiurl_desc', 'mod_doc2interact'),
        \mod_doc2interact\local\api_client::DEFAULT_URL,
        PARAM_URL
    ));

    $settings->add(new admin_setting_configpasswordunmask(
        'mod_doc2interact/apikey',
        get_string('apikey', 'mod_doc2interact'),
        get_string('apikey_desc', 'mod_doc2interact'),
        \mod_doc2interact\local\api_client::DEMO_KEY
    ));
}
