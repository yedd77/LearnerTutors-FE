<?php
// This file is part of Moodle - https://moodle.org/
//
// Navigation callbacks for local_ragassistant.

defined('MOODLE_INTERNAL') || die();

/**
 * Extend the navigation for a course with the RAG Assistant link.
 *
 * @param navigation_node $navigation
 * @param stdClass $course
 * @param context_course $context
 */
function local_ragassistant_extend_navigation_course($navigation, $course, $context): void {
    if (!isloggedin() || isguestuser()) {
        return;
    }

    if (!has_capability('local/ragassistant:useassistant', $context)) {
        return;
    }

    // Students only see the link while they can use the AI chat: it is off for new courses
    // until a lecturer turns it on, and can be off site-wide. Lecturers who manage documents
    // always see it, so they can upload course materials and turn the chat on.
    if (!has_capability('local/ragassistant:managedocuments', $context) &&
            !\local_ragassistant\local\course_policy::can_use_chat((int) $course->id, $context)) {
        return;
    }

    $url = new moodle_url('/local/ragassistant/index.php', ['courseid' => $course->id]);
    $navigation->add(
        get_string('pluginname', 'local_ragassistant'),
        $url,
        navigation_node::TYPE_CUSTOM,
        null,
        'local_ragassistant_' . $course->id,
        new pix_icon('i/learning', '')
    );
}

/**
 * Called when the vision provider or model setting is saved with a new value.
 *
 * Image descriptions only apply to documents indexed from now on. Reindexing every
 * document makes one paid request per image, so it is offered on the settings page
 * (see settings.php and vision_reindex.php) instead of being queued automatically.
 * Switching vision off withdraws the offer: old descriptions stay until a reindex.
 *
 * @param string $name Full name of the setting that changed.
 */
function local_ragassistant_vision_updated(string $name = ''): void {
    $vision = \local_ragassistant\local\api_client::vision_configuration();
    set_config('vision_reindex_offer', $vision['vision_provider'] !== '' ? 1 : 0, 'local_ragassistant');
}

/**
 * A changed chat provider or model is a changed vision model while the vision section uses
 * the chat model ("Use the chat model"), so offer the same reindex. Otherwise nothing changes.
 *
 * @param string $name Full name of the setting that changed.
 */
function local_ragassistant_vision_chat_updated(string $name = ''): void {
    if (\local_ragassistant\local\api_client::vision_uses_chat_model()) {
        local_ragassistant_vision_updated($name);
    }
}
