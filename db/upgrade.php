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
 * Upgrade steps for local_ragassistant.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Run the upgrade steps newer than the installed version.
 *
 * @param int $oldversion The version being upgraded from.
 * @return bool
 */
function xmldb_local_ragassistant_upgrade(int $oldversion): bool {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026101403) {
        $table = new xmldb_table('local_ragassistant_documents');
        $field = new xmldb_field('lecturernote', XMLDB_TYPE_TEXT, null, null, null, null, null, 'visibility');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $table = new xmldb_table('local_ragassistant_coursecfg');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('allowstudentchat', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1');
            $table->add_field('allowstudentupload', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_index('courseid_uix', XMLDB_INDEX_UNIQUE, ['courseid']);
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026101403, 'local', 'ragassistant');
    }

    if ($oldversion < 2026101500) {
        $table = new xmldb_table('local_ragassistant_documents');
        $field = new xmldb_field(
            'retrievalenabled',
            XMLDB_TYPE_INTEGER,
            '1',
            null,
            XMLDB_NOTNULL,
            null,
            '1',
            'status'
        );

        if (
            $dbman->table_exists($table) &&
            !$dbman->field_exists($table, $field)
        ) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026101500, 'local', 'ragassistant');
    }

    if ($oldversion < 2026110600) {
        $table = new xmldb_table('local_ragassistant_suggestions');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('documentid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('suggestion', XMLDB_TYPE_CHAR, '500', null, XMLDB_NOTNULL, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('courseid_fk', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
            $table->add_key('documentid_fk', XMLDB_KEY_FOREIGN, ['documentid'], 'local_ragassistant_documents', ['id']);
            $table->add_key('userid_fk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
            $table->add_index('course_doc_idx', XMLDB_INDEX_NOTUNIQUE, ['courseid', 'documentid']);
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026110600, 'local', 'ragassistant');
    }

    if ($oldversion < 2026111200) {
        $table = new xmldb_table('local_ragassistant_documents');
        $fields = [
            new xmldb_field('progress', XMLDB_TYPE_INTEGER, '3', null, XMLDB_NOTNULL, null, '0', 'status'),
            new xmldb_field('stage', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, '', 'progress'),
            new xmldb_field('jobtype', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, '', 'stage'),
        ];
        foreach ($fields as $field) {
            if ($dbman->table_exists($table) && !$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026111200, 'local', 'ragassistant');
    }

    if ($oldversion < 2026111600) {
        $table = new xmldb_table('local_ragassistant_suggestions');
        $slotfield = new xmldb_field('slot', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '1', 'userid');
        $statusfield = new xmldb_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'ready', 'suggestion');
        $modifiedfield = new xmldb_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'timecreated');

        if ($dbman->table_exists($table) && !$dbman->field_exists($table, $slotfield)) {
            $dbman->add_field($table, $slotfield);
        }
        if ($dbman->table_exists($table) && !$dbman->field_exists($table, $statusfield)) {
            $dbman->add_field($table, $statusfield);
        }
        if ($dbman->table_exists($table) && !$dbman->field_exists($table, $modifiedfield)) {
            $dbman->add_field($table, $modifiedfield);
        }

        if ($dbman->table_exists($table)) {
            $records = $DB->get_records('local_ragassistant_suggestions', null, 'documentid ASC, id ASC');
            $slots = [];
            foreach ($records as $record) {
                $documentid = (int) $record->documentid;
                $slots[$documentid] = ($slots[$documentid] ?? 0) + 1;
                $DB->set_field('local_ragassistant_suggestions', 'slot', min($slots[$documentid], 3), ['id' => $record->id]);
                $DB->set_field('local_ragassistant_suggestions', 'status', 'ready', ['id' => $record->id]);
                $DB->set_field('local_ragassistant_suggestions', 'timemodified', (int) $record->timecreated, ['id' => $record->id]);
            }
            $index = new xmldb_index('document_slot_uix', XMLDB_INDEX_UNIQUE, ['documentid', 'slot']);
            if (!$dbman->index_exists($table, $index)) {
                $dbman->add_index($table, $index);
            }
        }
        upgrade_plugin_savepoint(true, 2026111600, 'local', 'ragassistant');
    }

    if ($oldversion < 2026112300) {
        // New capability local/ragassistant:reindexdocuments (manager only). Moodle
        // installs capabilities from db/access.php automatically during the upgrade.
        upgrade_plugin_savepoint(true, 2026112300, 'local', 'ragassistant');
    }

    if ($oldversion < 2026112400) {
        // Why the last indexing failed (for example the backend's page limit), shown to lecturers.
        $table = new xmldb_table('local_ragassistant_documents');
        $field = new xmldb_field('errormessage', XMLDB_TYPE_TEXT, null, null, null, null, null, 'jobtype');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026112400, 'local', 'ragassistant');
    }

    if ($oldversion < 2026112600) {
        // Past exam papers: the document's role, and the exam structure the backend detected.
        // Existing documents are all course material.
        $table = new xmldb_table('local_ragassistant_documents');
        $rolefield = new xmldb_field(
            'documentrole',
            XMLDB_TYPE_CHAR,
            '20',
            null,
            XMLDB_NOTNULL,
            null,
            'course_material',
            'visibility'
        );
        $structurefield = new xmldb_field(
            'examstructure',
            XMLDB_TYPE_TEXT,
            null,
            null,
            null,
            null,
            null,
            'documentrole'
        );
        if (!$dbman->field_exists($table, $rolefield)) {
            $dbman->add_field($table, $rolefield);
        }
        if (!$dbman->field_exists($table, $structurefield)) {
            $dbman->add_field($table, $structurefield);
        }
        upgrade_plugin_savepoint(true, 2026112600, 'local', 'ragassistant');
    }

    if ($oldversion < 2026112601) {
        // Per-course switch for the /exam command (students only). On by default.
        $table = new xmldb_table('local_ragassistant_coursecfg');
        $field = new xmldb_field(
            'allowstudentexam',
            XMLDB_TYPE_INTEGER,
            '1',
            null,
            XMLDB_NOTNULL,
            null,
            '1',
            'allowstudentchat'
        );
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026112601, 'local', 'ragassistant');
    }

    if ($oldversion < 2026112602) {
        // New courses now start with the AI chat off for students (course_policy::get()
        // returns allowstudentchat = 0 when no policy is saved). Courses that already exist
        // relied on the old default (on), so save that for each of them to keep their behaviour.
        $existing = $DB->get_fieldset_sql(
            "SELECT c.id
               FROM {course} c
          LEFT JOIN {local_ragassistant_coursecfg} cfg ON cfg.courseid = c.id
              WHERE c.id <> :siteid AND cfg.id IS NULL",
            ['siteid' => SITEID]
        );
        $now = time();
        $records = [];
        foreach ($existing as $courseid) {
            $records[] = (object) [
                'courseid' => (int) $courseid,
                'allowstudentchat' => 1,
                'allowstudentexam' => 1,
                'allowstudentupload' => 0,
                'timemodified' => $now,
            ];
        }
        if ($records) {
            $DB->insert_records('local_ragassistant_coursecfg', $records);
        }

        // Match the column default to the new course default.
        $table = new xmldb_table('local_ragassistant_coursecfg');
        $field = new xmldb_field('allowstudentchat', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_default($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026112602, 'local', 'ragassistant');
    }

    if ($oldversion < 2026120200) {
        // Vision model (image descriptions). Existing sites start with it off, so indexing
        // behaves exactly as before until an administrator chooses a model.
        foreach (['vision_provider', 'vision_model'] as $name) {
            if (get_config('local_ragassistant', $name) === false) {
                set_config($name, '', 'local_ragassistant');
            }
        }
        set_config('vision_reindex_offer', 0, 'local_ragassistant');
        upgrade_plugin_savepoint(true, 2026120200, 'local', 'ragassistant');
    }

    if ($oldversion < 2026120300) {
        // Image understanding now has its own "Enable" tick and its own key. A site that had
        // a vision provider chosen keeps it on, and keeps using an existing key of that provider
        // (chat, image or embedding section) through "Use the same API key as an earlier
        // setting". The "Off" provider option is
        // gone, so a blank provider becomes the new default (OpenAI) with the tick off.
        $provider = (string) get_config('local_ragassistant', 'vision_provider');
        $wason = in_array($provider, ['openai', 'gemini', 'ollama'], true);
        set_config('vision_enabled', $wason ? 1 : 0, 'local_ragassistant');
        if (!$wason) {
            set_config('vision_provider', 'openai', 'local_ragassistant');
        }
        $reuse = in_array($provider, ['openai', 'gemini'], true)
            && \local_ragassistant\local\api_client::vision_reuse_sources($provider);
        set_config('vision_reuse_api_key', $reuse ? 1 : 0, 'local_ragassistant');
        upgrade_plugin_savepoint(true, 2026120300, 'local', 'ragassistant');
    }

    if ($oldversion < 2026120301) {
        // The "Use the chat model" setting for image understanding. Off, so the vision provider and
        // model chosen so far stay in use.
        if (get_config('local_ragassistant', 'vision_use_chat_model') === false) {
            set_config('vision_use_chat_model', 0, 'local_ragassistant');
        }
        upgrade_plugin_savepoint(true, 2026120301, 'local', 'ragassistant');
    }

    return true;
}
