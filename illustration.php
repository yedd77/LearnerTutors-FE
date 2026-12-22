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
 * Image proxy for /explain illustrations shown in chat answers.
 *
 * The browser loads illustrations from this page; it fetches the PNG from the backend's
 * signed illustration path. The backend URL never reaches the browser: the signed path is
 * kept only in the user's session chat history, and the host comes from the plugin
 * settings. Access follows the chat page: the user must be logged in and allowed to chat in
 * the course, and the image must be one this user received in this course (its id is in
 * their session chat history for it). The image is streamed straight through and never
 * stored in Moodle.
 *
 * Responses: 200 PNG bytes; otherwise an empty 404 (the chat then hides the image).
 *
 * @package local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_ragassistant\local\illustration;

/**
 * Send an empty "not found" response, and stop. Never includes backend error text.
 */
function local_ragassistant_illustration_not_found(): void {
    http_response_code(404);
    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');
    exit;
}

$courseid = required_param('courseid', PARAM_INT);
$imageid = required_param('id', PARAM_ALPHANUM);
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($course->id);

// Chat permission (course_policy::can_use_chat()), the id format and the user's own
// session history for this course: only an image this user received here is served.
$path = illustration::path_for((int) $course->id, $imageid, $context);
if ($path === null) {
    local_ragassistant_illustration_not_found();
}

// Release the session lock while waiting on the backend.
\core\session\manager::write_close();

try {
    $image = (new \local_ragassistant\local\api_client())->get_illustration($path);
} catch (\Throwable $exception) {
    // Log only the reason, never the backend URL, signature or image bytes.
    // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative
    error_log('local_ragassistant: illustration request failed: ' . get_class($exception));
    local_ragassistant_illustration_not_found();
}

// Only a real PNG is passed on: status, content type and file signature.
if (
    $image['status'] !== 200 || $image['contenttype'] !== 'image/png' ||
        strncmp($image['body'], "\x89PNG\r\n\x1a\n", 8) !== 0
) {
    if ($image['status'] !== 404) {
        // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative
        error_log('local_ragassistant: illustration returned HTTP ' . $image['status']);
    }
    local_ragassistant_illustration_not_found();
}

header('Content-Type: image/png');
header('Content-Length: ' . strlen($image['body']));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="illustration.png"');
echo $image['body'];
exit;
