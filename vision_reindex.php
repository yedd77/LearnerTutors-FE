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
 * Answer the "add image descriptions to existing documents?" offer on the settings page.
 *
 * Reindex: queue the existing reindex task, which sends the saved configuration
 * (vision model included) to the backend before it indexes each document again.
 * Dismiss: hide the offer. Either way the administrator returns to the settings.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
require_capability('moodle/site:config', context_system::instance());
require_sesskey();

$dismiss = optional_param('dismiss', 0, PARAM_BOOL);
$returnurl = new moodle_url(
    '/admin/settings.php',
    ['section' => 'local_ragassistant_settings'],
    'admin-vision_provider'
);

set_config('vision_reindex_offer', 0, 'local_ragassistant');

if ($dismiss) {
    redirect($returnurl);
}

// Nothing to describe with vision off (the offer is withdrawn then, but a stale link may remain).
$vision = \local_ragassistant\local\api_client::vision_configuration();
if ($vision['vision_provider'] === '') {
    redirect($returnurl);
}

set_config('reindex_pending', 1, 'local_ragassistant');
try {
    \core\task\manager::queue_adhoc_task(new \local_ragassistant\task\reindex_documents(), true);
} catch (Throwable $exception) {
    set_config('reindex_pending', 0, 'local_ragassistant');
    set_config('vision_reindex_offer', 1, 'local_ragassistant');
    redirect(
        $returnurl,
        get_string('vision_reindex_failed', 'local_ragassistant'),
        null,
        \core\output\notification::NOTIFY_ERROR
    );
}

redirect(
    $returnurl,
    get_string('vision_reindex_queued', 'local_ragassistant'),
    null,
    \core\output\notification::NOTIFY_SUCCESS
);
