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

namespace mod_doc2interact\local;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/filelib.php');

/**
 * Client for the external Doc2Interact content generation service.
 *
 * @package    mod_doc2interact
 * @copyright  2026 Sergio Alejandro Pilar
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api_client {
    /** @var string Default service URL. */
    public const DEFAULT_URL = 'https://doc2interact.com';

    /** @var string Free demo access key with limited credits. */
    public const DEMO_KEY = 'demo1937';

    /** @var int Request timeout in seconds. AI generation can take a while. */
    protected const TIMEOUT = 180;

    /** @var string Service base URL. */
    protected $apiurl;

    /** @var string Institutional access key. */
    protected $apikey;

    /**
     * Constructor. Reads the plugin settings.
     */
    public function __construct() {
        $apiurl = get_config('mod_doc2interact', 'apiurl');
        $apikey = get_config('mod_doc2interact', 'apikey');
        $this->apiurl = rtrim($apiurl ?: self::DEFAULT_URL, '/');
        $this->apikey = $apikey ?: self::DEMO_KEY;
    }

    /**
     * Sends the document text to the service and returns the generated resources.
     *
     * @param string $text Plain text extracted from the teacher's document
     * @param string $title Title for the generated content
     * @param string $h5ptype H5P activity type (questionset, crucigrama or singlechoice)
     * @param string $instructions Optional extra instructions for the AI
     * @return array Decoded response with keys such as htmlContenido, htmlEvaluacion, foro, tarea, giftTexto, h5pBase64
     * @throws \moodle_exception When the service cannot be reached or returns an error
     */
    public function generate(string $text, string $title, string $h5ptype, string $instructions = ''): array {
        $payload = json_encode([
            'accessKey' => $this->apikey,
            'textoCompleto' => $text,
            'titulo' => $title,
            'tipoH5p' => $h5ptype,
            'promptExtra' => $instructions,
            'nombreBase' => preg_replace('/[^a-z0-9_]/i', '_', $title),
            'logo' => '',
            'colores' => '',
            'moodlePlugin' => true,
        ]);

        $curl = new \curl();
        $curl->setHeader(['Content-Type: application/json']);
        $response = $curl->post($this->apiurl . '/generar', $payload, [
            'CURLOPT_TIMEOUT' => self::TIMEOUT,
            'CURLOPT_CONNECTTIMEOUT' => 20,
        ]);

        $errno = $curl->get_errno();
        $info = $curl->get_info();
        $httpcode = (int) ($info['http_code'] ?? 0);

        if ($errno) {
            throw new \moodle_exception('error_api', 'mod_doc2interact', '', $curl->error);
        }

        $data = json_decode((string) $response, true);

        if ($httpcode !== 200) {
            $message = is_array($data) && !empty($data['error']) ? $data['error'] : 'HTTP ' . $httpcode;
            throw new \moodle_exception('error_api', 'mod_doc2interact', '', s($message));
        }
        if (!is_array($data)) {
            $message = get_string('error_invalidresponse', 'mod_doc2interact');
            throw new \moodle_exception('error_api', 'mod_doc2interact', '', $message);
        }
        if (!empty($data['error'])) {
            throw new \moodle_exception('error_api', 'mod_doc2interact', '', s($data['error']));
        }

        return $data;
    }
}
