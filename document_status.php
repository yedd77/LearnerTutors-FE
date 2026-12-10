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
 * Lightweight polling endpoint for document background-job progress.
 *
 * @package local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('courseid', PARAM_INT);
$course = get_course($courseid);
require_login($course);
require_sesskey();
$context = context_course::instance($courseid);
// Only the course material management page polls this endpoint, so it shares that
// page's educator-only access.
// Answer with a plain JSON 403 instead of an exception page.
if (
    !has_capability('local/ragassistant:managedocuments', $context) ||
        !\local_ragassistant\local\course_policy::site_enabled()
) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'forbidden']);
    exit;
}

global $DB, $USER;
$canmanage = has_capability('local/ragassistant:managedocuments', $context);
$documents = $DB->get_records('local_ragassistant_documents', ['courseid' => $courseid], 'id ASC');
$result = [];
$documentids = [];

foreach ($documents as $document) {
    $isowner = (int) $document->userid === (int) $USER->id;
    if (!$canmanage && $document->visibility !== 'course' && !$isowner) {
        continue;
    }
    if (!$canmanage && !$isowner && empty($document->retrievalenabled)) {
        continue;
    }
    $documentids[] = (int) $document->id;
    $result[] = [
        'id' => (int) $document->id,
        'status' => (string) $document->status,
        'progress' => max(0, min(100, (int) ($document->progress ?? 0))),
        'stage' => (string) ($document->stage ?? ''),
        'retrievalenabled' => !empty($document->retrievalenabled),
    ];
}

// Suggestions are exposed only to lecturers who can manage course documents.
$suggestions = [];
if ($canmanage && $documentids) {
    [$insql, $params] = $DB->get_in_or_equal($documentids, SQL_PARAMS_NAMED, 'docid');
    $records = $DB->get_records_select(
        'local_ragassistant_suggestions',
        'documentid ' . $insql,
        $params,
        'documentid ASC, slot ASC'
    );
    foreach ($records as $record) {
        $suggestions[] = [
            'documentid' => (int) $record->documentid,
            'slot' => (int) $record->slot,
            'suggestion' => (string) $record->suggestion,
            'status' => (string) $record->status,
            'timemodified' => (int) ($record->timemodified ?? 0),
        ];
    }
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
echo json_encode([
    'documents' => $result,
    'suggestions' => $suggestions,
], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
