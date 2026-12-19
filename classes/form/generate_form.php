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

namespace mod_doc2interact\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Teacher form to generate course content from a document.
 *
 * The document is read in the browser (see the mod_doc2interact/extractor AMD module):
 * only the extracted plain text is submitted, the file itself never reaches the server.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generate_form extends \moodleform {
    /** @var string[] H5P activity types offered by the service. */
    public const H5P_TYPES = ['questionset', 'crucigrama', 'singlechoice'];

    /**
     * Defines the form fields.
     */
    protected function definition() {
        global $OUTPUT;

        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('text', 'title', get_string('contenttitle', 'mod_doc2interact'), ['size' => '64']);
        $mform->setType('title', PARAM_TEXT);
        $mform->addRule('title', null, 'required', null, 'client');
        $mform->addRule('title', get_string('maximumchars', '', 200), 'maxlength', 200, 'client');

        $options = [];
        foreach (self::H5P_TYPES as $type) {
            $options[$type] = get_string('h5ptype_' . $type, 'mod_doc2interact');
        }
        $mform->addElement('select', 'h5ptype', get_string('h5ptype', 'mod_doc2interact'), $options);
        $mform->setType('h5ptype', PARAM_ALPHA);

        $mform->addElement('html', $OUTPUT->render_from_template('mod_doc2interact/file_picker', []));

        $mform->addElement(
            'textarea',
            'documenttext',
            get_string('documenttext', 'mod_doc2interact'),
            ['rows' => 8, 'cols' => 60, 'placeholder' => get_string('documenttext_placeholder', 'mod_doc2interact')]
        );
        $mform->setType('documenttext', PARAM_TEXT);
        $mform->addRule('documenttext', get_string('error_notext', 'mod_doc2interact'), 'required', null, 'client');

        $mform->addElement(
            'textarea',
            'instructions',
            get_string('extrainstructions', 'mod_doc2interact'),
            ['rows' => 3, 'cols' => 60]
        );
        $mform->setType('instructions', PARAM_TEXT);
        $mform->addHelpButton('instructions', 'extrainstructions', 'mod_doc2interact');

        $this->add_action_buttons(false, get_string('generate', 'mod_doc2interact'));
    }

    /**
     * Validates the submitted data.
     *
     * @param array $data Submitted data
     * @param array $files Submitted files
     * @return array Errors keyed by field name
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (trim($data['documenttext'] ?? '') === '') {
            $errors['documenttext'] = get_string('error_notext', 'mod_doc2interact');
        }
        if (!in_array($data['h5ptype'] ?? '', self::H5P_TYPES, true)) {
            $errors['h5ptype'] = get_string('invaliddata', 'error');
        }

        return $errors;
    }
}
