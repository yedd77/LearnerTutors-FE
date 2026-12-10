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

namespace local_ragassistant\hook_callbacks;

use core\hook\output\before_footer_html_generation as before_footer_hook;

/**
 * Registers the MathJax requirements for the RAG Assistant chat.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class before_footer_html_generation {
    /**
     * Add the MathJax configuration and library to the page requirements.
     *
     * @param before_footer_hook $hook
     * @return void
     */
    public static function handle(before_footer_hook $hook): void {
        // MathJax is configured and loaded by Moodle's filter_mathjaxloader.
        // Registering another CDN instance here overwrites that configuration.
    }
}
