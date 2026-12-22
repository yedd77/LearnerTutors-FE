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

namespace local_ragassistant\local;

/**
 * /explain illustrations, served to the browser through Moodle (illustration.php).
 *
 * The backend returns a signed path, /api/v1/illustrations/{id}?expires=…&signature=….
 * That path is kept only in the user's session chat history and never reaches the
 * browser; the browser gets a Moodle URL with the course and the 32-character id, and
 * illustration.php serves only an id found in this user's history for that course.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class illustration {
    /** @var string The only backend path accepted (D: "$" does not match a trailing newline). */
    public const PATH_PATTERN =
        '~^/api/v1/illustrations/([0-9a-f]{32})\?expires=\d+&signature=[0-9a-f]{64}$~D';

    /** @var string An illustration id: 32 lowercase hex characters. */
    public const ID_PATTERN = '/^[0-9a-f]{32}$/D';

    /**
     * Validate the backend's illustration_url and return its path and id.
     *
     * An absolute URL is accepted only when it starts with the configured backend base URL,
     * which is removed first. Anything else (other hosts or paths, "..", a missing or
     * malformed expires or signature, extra query parameters) is rejected.
     *
     * @param mixed $value The backend's illustration_url.
     * @param string $baseurl The configured backend base URL.
     * @return array{path:string, id:string}|null
     */
    public static function clean_path($value, string $baseurl): ?array {
        if (!is_string($value)) {
            return null;
        }
        $path = trim($value);
        if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $path) || str_starts_with($path, '//')) {
            $base = rtrim($baseurl, '/');
            if ($base === '' || !str_starts_with($path, $base . '/')) {
                return null;
            }
            $path = substr($path, strlen($base));
        }
        if (!preg_match(self::PATH_PATTERN, $path, $matches)) {
            return null;
        }
        return ['path' => $path, 'id' => $matches[1]];
    }

    /**
     * The Moodle URL the browser loads an illustration from.
     *
     * @param int $courseid
     * @param string $id 32 lowercase hex characters.
     * @return \moodle_url
     */
    public static function url(int $courseid, string $id): \moodle_url {
        return new \moodle_url('/local/ragassistant/illustration.php', ['courseid' => $courseid, 'id' => $id]);
    }

    /**
     * The URL to show for one saved chat turn, or null when it has no servable illustration.
     *
     * Turns saved before illustrations went through Moodle hold only an absolute backend
     * URL; their image is dropped.
     *
     * @param array $turn One entry of the session chat history.
     * @param int $courseid
     * @return \moodle_url|null
     */
    public static function url_for_turn(array $turn, int $courseid): ?\moodle_url {
        $id = (string) ($turn['illustration_id'] ?? '');
        $path = (string) ($turn['illustration_path'] ?? '');
        $clean = self::clean_path($path, '');
        if (!$clean || $clean['id'] !== $id) {
            return null;
        }
        return self::url($courseid, $id);
    }

    /**
     * The backend path of an illustration this user may load in this course, or null.
     *
     * The user must be allowed to chat in the course, and the id must be in their own
     * session chat history for that course (an image they received there).
     *
     * @param int $courseid
     * @param string $id
     * @param \context $context The course context.
     * @param array|null $history The course's session chat history; null reads $SESSION.
     * @return string|null
     */
    public static function path_for(int $courseid, string $id, \context $context, ?array $history = null): ?string {
        global $SESSION;

        if (!preg_match(self::ID_PATTERN, $id) || !course_policy::can_use_chat($courseid, $context)) {
            return null;
        }
        if ($history === null) {
            $history = $SESSION->local_ragassistant_history[$courseid] ?? [];
        }
        if (!is_array($history)) {
            return null;
        }
        foreach ($history as $turn) {
            if (!is_array($turn) || ($turn['illustration_id'] ?? null) !== $id) {
                continue;
            }
            $clean = self::clean_path($turn['illustration_path'] ?? null, '');
            if ($clean && $clean['id'] === $id) {
                return $clean['path'];
            }
        }
        return null;
    }
}
