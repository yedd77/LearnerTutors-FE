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

/**
 * Admin setting that shows the configuration health checks on the settings page.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Displays configuration health checks inside the existing settings page.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_ragassistant_admin_setting_configuration_health extends admin_setting {
    /**
     * Create the setting. It is a UI component only and stores no value.
     */
    public function __construct() {
        parent::__construct(
            'local_ragassistant/configuration_health',
            get_string('configurationhealth', 'local_ragassistant'),
            get_string('configurationhealth_desc', component: 'local_ragassistant'),
            ''
        );
    }

    /**
     * There is no stored value: always empty.
     *
     * @return string
     */
    public function get_setting() {
        // Empty rather than null: null means "never saved" to Moodle, which would list this
        // panel as a new setting forever and keep sending admins to the "New settings" page.
        return '';
    }

    /**
     * Nothing is saved for this setting.
     *
     * @param mixed $data Submitted value (ignored).
     * @return string Empty string: no error.
     */
    public function write_setting($data) {
        // This setting is only a UI component. It stores nothing.
        return '';
    }

    /**
     * Render the health check panel and load its JavaScript.
     *
     * @param mixed $data Setting value (unused).
     * @param string $query Admin search query, for highlighting.
     * @return string HTML.
     */
    public function output_html($data, $query = '') {
        global $OUTPUT;

        // Each test is one row. The JavaScript module fills in the result and message.
        // Order: application server, background tasks, then the AI checks in the order of
        // the settings sections, with the local fallback last. Each structured output check
        // follows the model check it belongs to.
        $tests = [];
        foreach (
            ['server', 'cron', 'llm', 'llm_structured', 'image', 'embedding', 'vision', 'fallback',
                'fallback_structured'] as $key
        ) {
            $label = get_string('healthcheck_test_' . $key, 'local_ragassistant');
            $tests[] = [
                'key' => $key,
                'label' => $label,
                'testing' => get_string('healthcheck_testing_row', 'local_ragassistant', $label),
            ];
        }

        // The module's settings go on the panel as data attributes: passed through
        // js_call_amd() they exceed its 1024-character limit and Moodle warns.
        $html = $OUTPUT->render_from_template('local_ragassistant/configuration_health', [
            'endpoint' => (new moodle_url('/local/ragassistant/ajax/test_configuration.php'))->out(false),
            'strings' => json_encode($this->js_strings()),
            'keys' => json_encode($this->saved_keys()),
            'buttonlabel' => get_string('runconfigurationtests', 'local_ragassistant'),
            'idlelabel' => get_string('healthcheck_status_idle', 'local_ragassistant'),
            'tests' => $tests,
        ]);

        $this->register();
        return format_admin_setting(
            $this,
            $this->visiblename,
            $html,
            $this->description,
            false,
            '',
            null,
            $query
        );
    }

    /**
     * Load the JavaScript module. It reads its endpoint, strings and saved-key flags from
     * the panel's data attributes (see output_html()).
     */
    private function register() {
        global $PAGE;

        $PAGE->requires->js_call_amd('local_ragassistant/configuration_health', 'init');
    }

    /**
     * Strings used by the JavaScript module.
     *
     * @return array String key => text.
     */
    private function js_strings(): array {
        return [
            'running' => get_string('healthcheck_running', 'local_ragassistant'),
            // The JS replaces {seconds} with the time elapsed.
            'elapsed' => get_string('healthcheck_elapsed', 'local_ragassistant', '{seconds}'),
            'idle' => get_string('healthcheck_status_idle', 'local_ragassistant'),
            'testing' => get_string('healthcheck_status_testing', 'local_ragassistant'),
            'pass' => get_string('healthcheck_status_pass', 'local_ragassistant'),
            'fail' => get_string('healthcheck_status_fail', 'local_ragassistant'),
            'skipped' => get_string('healthcheck_status_skipped', 'local_ragassistant'),
            'keysaved' => get_string('healthcheck_keysaved', 'local_ragassistant'),
            'keynone' => get_string('healthcheck_keynone', 'local_ragassistant'),
            'stale' => get_string('healthcheck_stale', 'local_ragassistant'),
            'notneeded' => get_string('healthcheck_notneeded', 'local_ragassistant'),
            'embeddingnotneeded' => get_string('healthcheck_embedding_notneeded', 'local_ragassistant'),
            'visionnotneeded' => get_string('healthcheck_vision_notneeded', 'local_ragassistant'),
            'imagenotneeded' => get_string('healthcheck_image_notneeded', 'local_ragassistant'),
            'fallbacknotneeded' => get_string('healthcheck_fallback_notneeded', 'local_ragassistant'),
            'imageoff' => get_string('healthcheck_image_off', 'local_ragassistant'),
            'fallbackoff' => get_string('healthcheck_fallback_off', 'local_ragassistant'),
            // The JS fills in {pass}, {fail} and {skipped} for all rows together.
            'summary' => get_string(
                'healthcheck_summary',
                'local_ragassistant',
                (object) ['pass' => '{pass}', 'fail' => '{fail}', 'skipped' => '{skipped}']
            ),
        ];
    }

    /**
     * Which providers have a saved key, as booleans only. Key values never reach the page.
     *
     * @return array Field name => provider => whether a key is saved.
     */
    private function saved_keys(): array {
        $saved = fn(string $name): bool => (string) get_config('local_ragassistant', $name) !== '';
        return [
            'provider_api_key' => [
                'openai' => $saved('openai_api_key'),
                'gemini' => $saved('gemini_api_key'),
            ],
            'image_provider_api_key' => [
                'openai' => $saved('image_openai_api_key'),
                'gemini' => $saved('image_gemini_api_key'),
            ],
            'embedding_provider_api_key' => [
                'openai' => $saved('embedding_openai_api_key'),
                'gemini' => $saved('embedding_gemini_api_key'),
            ],
            'vision_provider_api_key' => [
                'openai' => $saved('vision_openai_api_key'),
                'gemini' => $saved('vision_gemini_api_key'),
            ],
        ];
    }
}
