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
// Form to upload past exam papers, separate from the course material upload.

namespace local_ragassistant\form;

use html_writer;

/**
 * Upload card for past exam papers.
 *
 * Only the structure of a past paper is kept (sections, question types, marks), so that
 * /exam practice papers follow the lecturer's format. A past paper is never searchable in
 * the chat. This is its own form class, so Moodle tells the two upload forms on
 * documents.php apart; it reuses the course material form's file checks.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class past_exam_upload_form extends document_upload_form
{
    /**
     * Form element definitions.
     */
    public function definition(): void {
        $mform = $this->_form;
        $courseid = (int) $this->_customdata['courseid'];
        $inuse = (int) ($this->_customdata['pastexamsinuse'] ?? 0);

        // Whether /exam currently follows any past paper, so the lecturer knows what
        // students get today before uploading more.
        $usage = $inuse > 0
            ? html_writer::tag(
                'p',
                get_string('pastexamsinuse', 'local_ragassistant', $inuse),
                ['class' => 'ragassistant-exam-usage ragassistant-exam-usage-active']
            )
            : html_writer::tag(
                'p',
                get_string('pastexamsnone', 'local_ragassistant'),
                ['class' => 'ragassistant-exam-usage']
            );

        $mform->addElement(
            'html',
            html_writer::tag(
                'div',
                html_writer::tag(
                    'h4',
                    get_string('pastexamupload', 'local_ragassistant'),
                    ['class' => 'ragassistant-card-title']
                ) .
                html_writer::tag(
                    'p',
                    get_string('pastexamuploaddesc', 'local_ragassistant'),
                    ['class' => 'ragassistant-card-description']
                ) .
                $usage,
                [
                    'id' => 'ragassistant-exam-upload-heading',
                    'class' => 'ragassistant-card-heading',
                ]
            )
        );

        $mform->addElement(
            'filemanager',
            'exampapers',
            get_string('pastexamfile', 'local_ragassistant'),
            null,
            [
                'subdirs' => 0,
                'maxfiles' => 20,
                'maxbytes' => 20 * 1024 * 1024,
                'accepted_types' => ['.pdf', '.docx', '.pptx', '.txt', '.md'],
            ]
        );
        $mform->addHelpButton('exampapers', 'pastexamfile', 'local_ragassistant');

        // Review step, as on the course material card: once papers are picked they are
        // listed one card each (with Remove) until the lecturer uploads them.
        $mform->addElement(
            'html',
            html_writer::tag(
                'div',
                html_writer::tag(
                    'h4',
                    get_string('pastexamreviewtitle', 'local_ragassistant'),
                    ['class' => 'ragassistant-card-title']
                ) .
                html_writer::tag(
                    'p',
                    get_string('pastexamreviewdesc', 'local_ragassistant'),
                    ['class' => 'ragassistant-card-description']
                ),
                [
                    'id' => 'ragassistant-exam-review-heading',
                    'class' => 'ragassistant-card-heading',
                    'style' => 'display:none;',
                ]
            )
        );
        $mform->addElement(
            'html',
            '<div id="ragassistant-exam-file-review" class="ragassistant-review-grid" style="display:none;"></div>'
        );

        $mform->addElement('hidden', 'courseid', $courseid);
        $mform->setType('courseid', PARAM_INT);
        $mform->addElement('html', '
    <div class="ragassistant-actions d-flex justify-content-end gap-2 mt-3">
        <input type="submit" name="submitbutton" id="id_examsubmitbutton"
               class="btn btn-primary"
               value="' . s(get_string('pastexamuploadbutton', 'local_ragassistant')) . '"
               title="' . s(get_string('pastexamuploadbutton_tooltip', 'local_ragassistant')) . '">
    </div>
');

        // Same upload-to-review script as the course material card; past papers have no notes.
        $this->add_review_javascript([
            'field' => 'exampapers',
            'uploadHeadingId' => 'ragassistant-exam-upload-heading',
            'reviewHeadingId' => 'ragassistant-exam-review-heading',
            'reviewId' => 'ragassistant-exam-file-review',
            'notesInputName' => null,
            'itemLabel' => get_string('pastexamreviewitem', 'local_ragassistant'),
        ]);
    }

    /**
     * Validate every file in the draft area, with the same checks as course material.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files): array {
        $errors = \moodleform::validation($data, $files);
        return $this->check_upload_files($errors, $data, 'exampapers');
    }
}
