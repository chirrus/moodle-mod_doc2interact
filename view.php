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
 * Displays a Doc2Interact activity: the content generator for teachers.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$id = required_param('id', PARAM_INT);

[$course, $cm] = get_course_and_cm_from_cmid($id, 'doc2interact');
$instance = $DB->get_record('doc2interact', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/doc2interact:view', $context);

$PAGE->set_url('/mod/doc2interact/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($instance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

doc2interact_view($instance, $course, $cm, $context);

$cangenerate = has_capability('mod/doc2interact:generate', $context);
$result = null;
$form = null;

if ($cangenerate) {
    $form = new \mod_doc2interact\form\generate_form($PAGE->url);
    $form->set_data(['id' => $cm->id, 'title' => format_string($instance->name, true, ['context' => $context])]);

    if ($data = $form->get_data()) {
        // Generation can take up to a few minutes.
        core_php_time_limit::raise(300);

        $result = ['courseurl' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false)];
        try {
            $client = new \mod_doc2interact\local\api_client();
            $response = $client->generate($data->documenttext, $data->title, $data->h5ptype, $data->instructions ?? '');

            $builder = new \mod_doc2interact\local\resource_builder($course, $cm, $data->title);
            $builder->build_all($response);

            $result['created'] = $builder->get_created();
            $result['errors'] = $builder->get_errors();
            $result['hascreated'] = !empty($result['created']);
            $result['haserrors'] = !empty($result['errors']);

            \mod_doc2interact\event\content_generated::create([
                'objectid' => $instance->id,
                'context' => $context,
                'other' => ['created' => count($result['created']), 'failed' => count($result['errors'])],
            ])->trigger();
        } catch (moodle_exception $e) {
            $result['apierror'] = $e->getMessage();
        }
    }
}

echo $OUTPUT->header();

if (!$cangenerate) {
    echo $OUTPUT->notification(get_string('teacheronly', 'mod_doc2interact'), \core\output\notification::NOTIFY_INFO);
} else if ($result !== null) {
    echo $OUTPUT->render_from_template('mod_doc2interact/result', $result);
} else {
    echo $OUTPUT->render_from_template('mod_doc2interact/intro', []);
    $form->display();
    $PAGE->requires->js_call_amd('mod_doc2interact/extractor', 'init');
}

echo $OUTPUT->footer();
