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

namespace local_ragassistant\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy API implementation for the RAG assistant.
 *
 * Personal data held in Moodle: who uploaded each course document (and the starter
 * suggestions generated from it). Chat history lives only in the user's session.
 * Chat questions and uploaded documents are sent to the external FastAPI backend.
 *
 * Documents are course material shared with the whole course, so a deletion request
 * removes the uploader's identity (userid set to 0) instead of the material itself.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /** File area holding uploaded documents (itemid = document id). */
    private const FILEAREA = 'documents';

    /**
     * Describe the personal data this plugin stores and sends elsewhere.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_ragassistant_documents', [
            'userid' => 'privacy:metadata:documents:userid',
            'courseid' => 'privacy:metadata:documents:courseid',
            'filename' => 'privacy:metadata:documents:filename',
            'lecturernote' => 'privacy:metadata:documents:lecturernote',
            'timecreated' => 'privacy:metadata:documents:timecreated',
            'timemodified' => 'privacy:metadata:documents:timemodified',
        ], 'privacy:metadata:documents');

        $collection->add_database_table('local_ragassistant_suggestions', [
            'userid' => 'privacy:metadata:suggestions:userid',
            'courseid' => 'privacy:metadata:suggestions:courseid',
            'suggestion' => 'privacy:metadata:suggestions:suggestion',
            'timecreated' => 'privacy:metadata:suggestions:timecreated',
        ], 'privacy:metadata:suggestions');

        $collection->add_subsystem_link('core_files', [], 'privacy:metadata:core_files');

        $collection->add_external_location_link('ragbackend', [
            'user_id' => 'privacy:metadata:ragbackend:user_id',
            'course_id' => 'privacy:metadata:ragbackend:course_id',
            'question' => 'privacy:metadata:ragbackend:question',
            'history' => 'privacy:metadata:ragbackend:history',
            'session_id' => 'privacy:metadata:ragbackend:session_id',
            'owner_id' => 'privacy:metadata:ragbackend:owner_id',
            'file' => 'privacy:metadata:ragbackend:file',
        ], 'privacy:metadata:ragbackend');

        return $collection;
    }

    /**
     * Course contexts where the user uploaded documents.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {local_ragassistant_documents} d ON d.courseid = ctx.instanceid AND ctx.contextlevel = :level1
                 WHERE d.userid = :userid1
                 UNION
                SELECT ctx.id
                  FROM {context} ctx
                  JOIN {local_ragassistant_suggestions} s ON s.courseid = ctx.instanceid AND ctx.contextlevel = :level2
                 WHERE s.userid = :userid2";
        $contextlist = new contextlist();
        $contextlist->add_from_sql($sql, [
            'level1' => CONTEXT_COURSE, 'userid1' => $userid,
            'level2' => CONTEXT_COURSE, 'userid2' => $userid,
        ]);
        return $contextlist;
    }

    /**
     * Users with data in a course context.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if (!$context instanceof \context_course) {
            return;
        }
        $params = ['courseid' => $context->instanceid];
        $userlist->add_from_sql(
            'userid',
            "SELECT userid FROM {local_ragassistant_documents} WHERE courseid = :courseid AND userid > 0",
            $params
        );
        $userlist->add_from_sql(
            'userid',
            "SELECT userid FROM {local_ragassistant_suggestions} WHERE courseid = :courseid AND userid > 0",
            $params
        );
    }

    /**
     * Export the documents a user uploaded, with their files.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        $userid = (int) $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof \context_course) {
                continue;
            }
            $documents = $DB->get_records(
                'local_ragassistant_documents',
                ['courseid' => $context->instanceid, 'userid' => $userid],
                'id'
            );
            foreach ($documents as $document) {
                $subcontext = [get_string('pluginname', 'local_ragassistant'),
                    get_string('privacy:path:documents', 'local_ragassistant'), $document->id];
                writer::with_context($context)->export_data($subcontext, (object) [
                    'filename' => $document->filename,
                    'documentrole' => $document->documentrole,
                    'status' => $document->status,
                    'retrievalenabled' => transform::yesno($document->retrievalenabled),
                    'lecturernote' => $document->lecturernote,
                    'timecreated' => transform::datetime($document->timecreated),
                    'timemodified' => transform::datetime($document->timemodified),
                ]);
                writer::with_context($context)->export_area_files(
                    $subcontext,
                    'local_ragassistant',
                    self::FILEAREA,
                    $document->id
                );
            }

            $suggestions = $DB->get_records(
                'local_ragassistant_suggestions',
                ['courseid' => $context->instanceid, 'userid' => $userid],
                'id',
                'id, suggestion, timecreated'
            );
            if ($suggestions) {
                writer::with_context($context)->export_data(
                    [get_string('pluginname', 'local_ragassistant'),
                        get_string('privacy:path:suggestions', 'local_ragassistant')],
                    (object) ['suggestions' => array_map(fn($s) => (object) [
                        'suggestion' => $s->suggestion,
                        'timecreated' => transform::datetime($s->timecreated),
                    ], array_values($suggestions))]
                );
            }
        }
    }

    /**
     * Remove every user's identity from a course's documents and suggestions.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        if (!$context instanceof \context_course) {
            return;
        }
        self::anonymise((int) $context->instanceid);
    }

    /**
     * Remove one user's identity from their documents and suggestions.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = (int) $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context instanceof \context_course) {
                self::anonymise((int) $context->instanceid, [$userid]);
            }
        }
    }

    /**
     * Remove several users' identity from a course's documents and suggestions.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        $context = $userlist->get_context();
        if ($context instanceof \context_course && $userlist->get_userids()) {
            self::anonymise((int) $context->instanceid, $userlist->get_userids());
        }
    }

    /**
     * Set the uploader to 0. The course material stays available to the course; the
     * backend is then sent the site administrator as owner (api_client::index_file()).
     *
     * @param int $courseid
     * @param int[]|null $userids Only these users, or null for everyone.
     */
    private static function anonymise(int $courseid, ?array $userids = null): void {
        global $DB;

        $params = ['courseid' => $courseid];
        $usersql = '';
        if ($userids !== null) {
            [$insql, $inparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
            $usersql = " AND userid $insql";
            $params += $inparams;
        }
        foreach (['local_ragassistant_documents', 'local_ragassistant_suggestions'] as $table) {
            $DB->execute("UPDATE {{$table}} SET userid = 0 WHERE courseid = :courseid$usersql", $params);
        }
    }
}
