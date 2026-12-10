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
 * Synchronize AI settings after the complete plugin settings form is saved.
 *
 * This setting is deliberately placed last in settings.php so all provider,
 * model, embedding and credential settings have already been persisted.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_ragassistant_admin_setting_configcheckbox_sync extends admin_setting_configcheckbox {
    /**
     * Save the checkbox and synchronize the completed AI configuration.
     *
     * @param mixed $data
     * @return string Empty on success, otherwise the setting error.
     */
    public function write_setting($data) {
        $error = parent::write_setting($data);
        if ($error !== '') {
            return $error;
        }

        try {
            $api = new \local_ragassistant\local\api_client();
            $api->sync_configuration();
        } catch (\Throwable $exception) {
            // Keep saved settings even if the backend is temporarily offline. Logged with
            // error_log(), not debugging(): with developer debugging on, debugging() shows a
            // debug notice on the settings page. Never log key values: only the error message.
            // phpcs:ignore moodle.PHP.ForbiddenFunctions.FoundWithAlternative
            error_log('local_ragassistant: AI configuration sync failed, will retry on the next chat or ' .
                'indexing request: ' . $exception->getMessage());
        }

        return '';
    }
}
