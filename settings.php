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
 * Site administration settings.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/classes/admin_setting_configuration_health.php');
require_once(__DIR__ . '/classes/admin_setting_configencryptedpassword.php');
require_once(__DIR__ . '/lib.php');

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'local_ragassistant_settings',
        get_string('pluginname', 'local_ragassistant')
    );

    $settings->add(new admin_setting_heading(
        'local_ragassistant/heading',
        get_string('settingsheading', 'local_ragassistant'),
        get_string('settingsintro', 'local_ragassistant')
    ));

    $settings->add(new admin_setting_configtext(
        'local_ragassistant/api_base_url',
        get_string('apibaseurl', 'local_ragassistant'),
        get_string('apibaseurl_desc', 'local_ragassistant'),
        'http://127.0.0.1:8000',
        PARAM_URL
    ));

    // This setting stores AES-256-GCM ciphertext in Moodle's config_plugins table.
    // The encryption key itself must be configured outside the database.
    $settings->add(new local_ragassistant_admin_setting_configencryptedpassword(
        'local_ragassistant/api_key',
        get_string('apikey', 'local_ragassistant'),
        get_string('apikey_desc', 'local_ragassistant'),
        ''
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_ragassistant/enable_chat',
        get_string('enablechat', 'local_ragassistant'),
        get_string('enablechat_desc', 'local_ragassistant'),
        0
    ));

    $settings->add(new admin_setting_heading(
        'local_ragassistant/llm_heading',
        get_string('llm_heading', 'local_ragassistant'),
        get_string('llm_heading_desc', 'local_ragassistant')
    ));

    // Chat provider/model and provider credentials are managed by site administrators.
    // Provider keys are encrypted in Moodle and sent server-to-server to FastAPI only
    // when the saved settings change; they are never rendered back into the browser.
    $llmproviderselect = new admin_setting_configselect(
        'local_ragassistant/llm_provider',
        get_string('llmprovider', 'local_ragassistant'),
        get_string('llmprovider_desc', 'local_ragassistant'),
        'openai',
        [
            'openai' => 'OpenAI',
            'gemini' => 'Google Gemini',
            'ollama' => 'Ollama',
        ]
    );
    // With "Use the chat model" for images, a new chat model is a new vision model.
    $llmproviderselect->set_updatedcallback('local_ragassistant_vision_chat_updated');
    $settings->add($llmproviderselect);

    $chatmodeltext = new admin_setting_configtext(
        'local_ragassistant/chat_model',
        get_string('llm_model', 'local_ragassistant'),
        get_string('llm_model_desc', 'local_ragassistant'),
        '',
        PARAM_TEXT
    );
    $chatmodeltext->set_updatedcallback('local_ragassistant_vision_chat_updated');
    $settings->add($chatmodeltext);

    // One credential field follows the provider selector. The setting class
    // stores the submitted key against the selected provider while retaining
    // previously saved credentials for the other provider.
    $settings->add(new local_ragassistant_admin_setting_configencryptedpassword(
        'local_ragassistant/provider_api_key',
        get_string('provider_api_key', 'local_ragassistant'),
        get_string('provider_api_key_desc', 'local_ragassistant'),
        ''
    ));

    // Image generation has an independent provider and model.
    $settings->add(new admin_setting_heading(
        'local_ragassistant/image_heading',
        get_string('image_heading', 'local_ragassistant'),
        get_string('image_heading_desc', 'local_ragassistant')
    ));

    // Off: Moodle sends a blank image model (api_client::image_model()), so /explain answers
    // without an illustration. The provider, model and key below are kept for later.
    $settings->add(new admin_setting_configcheckbox(
        'local_ragassistant/image_enabled',
        get_string('image_enabled', 'local_ragassistant'),
        get_string('image_enabled_desc', 'local_ragassistant'),
        1
    ));

    $settings->add(new admin_setting_configselect(
        'local_ragassistant/image_provider',
        get_string('image_provider', 'local_ragassistant'),
        get_string('image_provider_desc', 'local_ragassistant'),
        'openai',
        [
            'openai' => 'OpenAI',
            'gemini' => 'Google Gemini',
        ]
    ));

    $settings->add(new admin_setting_configtext(
        'local_ragassistant/image_model',
        get_string('image_model', 'local_ragassistant'),
        get_string('image_model_desc', 'local_ragassistant'),
        '',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_ragassistant/reuse_chat_api_key',
        get_string('reuse_chat_api_key', 'local_ragassistant'),
        get_string('reuse_chat_api_key_desc', 'local_ragassistant'),
        0
    ));

    // Separate encrypted credential used only when the image key is not reused.
    $settings->add(new local_ragassistant_admin_setting_configencryptedpassword(
        'local_ragassistant/image_provider_api_key',
        get_string('image_provider_api_key', 'local_ragassistant'),
        get_string('image_provider_api_key_desc', 'local_ragassistant'),
        ''
    ));

    // Text embeddings are used for document indexing and retrieval. Like every AI section it
    // is hidden while AI chat is off; the saved values still apply to indexing then.
    // "Use the server setting" (the default) sends no override
    // and the backend keeps its own .env choice. Changing the provider or model makes the
    // backend report reindex_required, and api_client::sync_configuration() then queues a
    // reindex of every document, because vectors from different models are not comparable.
    // Once an embedding provider has been saved, warn that changing it costs a full reindex.
    // Heading descriptions are rendered as Markdown, so the blank line starts a new paragraph.
    $embeddingdesc = get_string('embedding_heading_desc', 'local_ragassistant');
    if ((string) get_config('local_ragassistant', 'embedding_provider') !== '') {
        $embeddingdesc .= "\n" . get_string('embedding_change_warning', 'local_ragassistant');
    }
    $settings->add(new admin_setting_heading(
        'local_ragassistant/embedding_heading',
        get_string('embedding_heading', 'local_ragassistant'),
        $embeddingdesc
    ));

    $settings->add(new admin_setting_configselect(
        'local_ragassistant/embedding_provider',
        get_string('embedding_provider', 'local_ragassistant'),
        get_string('embedding_provider_desc', 'local_ragassistant'),
        'openai',
        [
            '' => get_string('embedding_provider_server', 'local_ragassistant'),
            'openai' => 'OpenAI',
            'gemini' => 'Google Gemini',
            'ollama' => 'Ollama',
        ]
    ));

    $settings->add(new admin_setting_configtext(
        'local_ragassistant/embedding_model',
        get_string('embedding_model', 'local_ragassistant'),
        get_string('embedding_model_desc', 'local_ragassistant'),
        'text-embedding-3-small',
        PARAM_TEXT
    ));

    // Same as the image section: with the same provider as chat, the chat key can be reused.
    $settings->add(new admin_setting_configcheckbox(
        'local_ragassistant/embedding_reuse_chat_api_key',
        get_string('embedding_reuse_chat_api_key', 'local_ragassistant'),
        get_string('embedding_reuse_chat_api_key_desc', 'local_ragassistant'),
        0
    ));

    // Embedding keys are stored separately from the chat and image keys, per provider,
    // in the same way as the image key (see the encrypted setting class).
    $settings->add(new local_ragassistant_admin_setting_configencryptedpassword(
        'local_ragassistant/embedding_provider_api_key',
        get_string('embedding_provider_api_key', 'local_ragassistant'),
        get_string('embedding_provider_api_key_desc', 'local_ragassistant'),
        ''
    ));

    // Vision model: extracts the images in uploaded documents while they are indexed, checks
    // that each one is relevant to the document, and describes the relevant ones so they are
    // searchable. Off by default ("Enable image understanding"). The key is its own, or with
    // "Use the same API key as an earlier setting" the key of an earlier section that uses
    // the same provider (resolved by api_client::vision_api_keys()).
    // Hidden with AI chat off, like the other AI sections; its saved values still apply to
    // indexing then (without "Use the chat model", see api_client::vision_uses_chat_model()).
    // A change is not a reindex the backend requires, so api_client::sync_configuration()
    // only records an offer; the heading then shows it with a button (vision_reindex.php).
    $visiondesc = get_string('vision_heading_desc', 'local_ragassistant');
    $visionprovider = \local_ragassistant\local\api_client::vision_configuration()['vision_provider'];
    // Only whether a key would be found, never the key itself.
    if (in_array($visionprovider, ['openai', 'gemini'], true)) {
        try {
            $visionkeys = \local_ragassistant\local\api_client::vision_api_keys();
            $visionkeymissing = $visionkeys[$visionprovider . '_vision_api_key'] === '';
        } catch (\Throwable $exception) {
            // An unreadable key is reported by the key field's own status badge.
            $visionkeymissing = false;
        }
        if ($visionkeymissing) {
            $visiondesc .= "\n\n" . get_string(
                'vision_keymissing',
                'local_ragassistant',
                $visionprovider === 'openai' ? 'OpenAI' : 'Google Gemini'
            );
        }
    }
    if ($visionprovider !== '' && get_config('local_ragassistant', 'vision_reindex_offer')) {
        $reindexurl = new moodle_url('/local/ragassistant/vision_reindex.php', ['sesskey' => sesskey()]);
        $dismissurl = new moodle_url(
            '/local/ragassistant/vision_reindex.php',
            ['sesskey' => sesskey(), 'dismiss' => 1]
        );
        $visiondesc .= "\n\n" . get_string('vision_reindex_offer', 'local_ragassistant', (object) [
            'reindexurl' => $reindexurl->out(false),
            'dismissurl' => $dismissurl->out(false),
        ]);
    }
    $settings->add(new admin_setting_heading(
        'local_ragassistant/vision_heading',
        get_string('vision_heading', 'local_ragassistant'),
        $visiondesc
    ));

    $visionenabled = new admin_setting_configcheckbox(
        'local_ragassistant/vision_enabled',
        get_string('vision_enabled', 'local_ragassistant'),
        get_string('vision_enabled_desc', 'local_ragassistant'),
        0
    );
    $visionenabled->set_updatedcallback('local_ragassistant_vision_updated');
    $settings->add($visionenabled);

    // The chat model describes the images itself when it accepts image input. Then the
    // provider, model and key below are not used (api_client::vision_configuration()).
    // Needs AI chat: with chat off it is ignored (the whole section is hidden then).
    $visionusechat = new admin_setting_configcheckbox(
        'local_ragassistant/vision_use_chat_model',
        get_string('vision_use_chat_model', 'local_ragassistant'),
        get_string('vision_use_chat_model_desc', 'local_ragassistant'),
        0
    );
    $visionusechat->set_updatedcallback('local_ragassistant_vision_updated');
    $settings->add($visionusechat);

    $visionproviderselect = new admin_setting_configselect(
        'local_ragassistant/vision_provider',
        get_string('vision_provider', 'local_ragassistant'),
        get_string('vision_provider_desc', 'local_ragassistant'),
        'openai',
        [
            'openai' => 'OpenAI',
            'gemini' => 'Google Gemini',
            'ollama' => 'Ollama',
        ]
    );
    $visionproviderselect->set_updatedcallback('local_ragassistant_vision_updated');
    $settings->add($visionproviderselect);

    $visionmodeltext = new admin_setting_configtext_with_maxlength(
        'local_ragassistant/vision_model',
        get_string('vision_model', 'local_ragassistant'),
        get_string('vision_model_desc', 'local_ragassistant'),
        '',
        PARAM_TEXT,
        30, 
        160
    );
    $visionmodeltext->set_updatedcallback('local_ragassistant_vision_updated');
    $settings->add($visionmodeltext);

    // Shown only while an earlier section (chat, image generation or text embedding) uses
    // the same provider; configuration_health.js decides that (initVisionReuse).
    $settings->add(new admin_setting_configcheckbox(
        'local_ragassistant/vision_reuse_api_key',
        get_string('vision_reuse_api_key', 'local_ragassistant'),
        get_string('vision_reuse_api_key_desc', 'local_ragassistant'),
        0
    ));

    // The vision model's own key, per provider, stored like the image and embedding keys.
    $settings->add(new local_ragassistant_admin_setting_configencryptedpassword(
        'local_ragassistant/vision_provider_api_key',
        get_string('vision_provider_api_key', 'local_ragassistant'),
        get_string('vision_provider_api_key_desc', 'local_ragassistant'),
        ''
    ));

     // Local Ollama is used by FastAPI only when the primary cloud model fails.
    $settings->add(new admin_setting_heading(
        'local_ragassistant/fallback_heading',
        get_string('fallback_heading', 'local_ragassistant'),
        get_string('fallback_heading_desc', 'local_ragassistant')
    ));

    // Off: chat requests carry no fallback fields (api_client::fallback_model()), so a failed
    // cloud call is not retried on Ollama. The fallback model below is kept for later.
    $settings->add(new admin_setting_configcheckbox(
        'local_ragassistant/fallback_enabled',
        get_string('fallback_enabled', 'local_ragassistant'),
        get_string('fallback_enabled_desc', 'local_ragassistant'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'local_ragassistant/fallback_model',
        get_string('fallback_model', 'local_ragassistant'),
        get_string('fallback_model_desc', 'local_ragassistant'),
        '',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_heading(
        'local_ragassistant/health_heading',
        get_string('configurationhealth_heading', 'local_ragassistant'),
        get_string('configurationhealth_heading_desc', 'local_ragassistant')
    ));

    $settings->add(new local_ragassistant_admin_setting_configuration_health());

    // Show only the settings that apply. Hidden values are still saved and kept.
    // Several hide_if() calls on one setting hide it when any condition matches.
    // Chat off: hide every AI model section (chat, image generation, text embedding and
    // vision) and, through configuration_health.js, the health checks. Indexing keeps using
    // the saved embedding and vision values. The backend URL and application API key stay
    // visible because indexing and the connection test use them.
    $chatonly = [
        'llm_provider', 'chat_model', 'provider_api_key', 'fallback_enabled', 'fallback_model',
        'image_enabled', 'image_provider', 'image_model', 'reuse_chat_api_key', 'image_provider_api_key',
        'embedding_provider', 'embedding_model', 'embedding_reuse_chat_api_key', 'embedding_provider_api_key',
        'vision_enabled', 'vision_use_chat_model', 'vision_provider', 'vision_model',
        'vision_reuse_api_key', 'vision_provider_api_key',
    ];
    foreach ($chatonly as $name) {
        $settings->hide_if('local_ragassistant/' . $name, 'local_ragassistant/enable_chat', 'notchecked');
    }
    // Ollama runs locally: no provider key, no Ollama fallback, and no chat key to reuse.
    $settings->hide_if('local_ragassistant/provider_api_key', 'local_ragassistant/llm_provider', 'eq', 'ollama');
    $settings->hide_if('local_ragassistant/fallback_enabled', 'local_ragassistant/llm_provider', 'eq', 'ollama');
    $settings->hide_if('local_ragassistant/fallback_model', 'local_ragassistant/llm_provider', 'eq', 'ollama');
    $settings->hide_if('local_ragassistant/reuse_chat_api_key', 'local_ragassistant/llm_provider', 'eq', 'ollama');
    // A switched-off feature needs none of its settings. Their saved values are kept.
    $settings->hide_if('local_ragassistant/fallback_model', 'local_ragassistant/fallback_enabled', 'notchecked');
    foreach (['image_provider', 'image_model', 'reuse_chat_api_key', 'image_provider_api_key'] as $name) {
        $settings->hide_if('local_ragassistant/' . $name, 'local_ragassistant/image_enabled', 'notchecked');
    }
    // A reused chat key replaces the separate image key.
    $settings->hide_if('local_ragassistant/image_provider_api_key', 'local_ragassistant/reuse_chat_api_key', 'checked');
    // Embeddings: "Use the server setting" needs no model or key here, and Ollama needs no key.
    $settings->hide_if('local_ragassistant/embedding_model', 'local_ragassistant/embedding_provider', 'eq', '');
    $settings->hide_if('local_ragassistant/embedding_provider_api_key', 'local_ragassistant/embedding_provider', 'eq', '');
    $settings->hide_if('local_ragassistant/embedding_provider_api_key', 'local_ragassistant/embedding_provider', 'eq', 'ollama');
    // A reused chat key replaces the separate embedding key. The reuse option needs a chat
    // key to reuse, so it is hidden for Ollama chat and when embeddings need no key. Each
    // "Reuse chat provider API key" tick is also hidden while its provider differs
    // from the chat provider; hide_if() cannot compare two fields, so configuration_health.js
    // does that part (initReuseVisibility).
    $settings->hide_if(
        'local_ragassistant/embedding_provider_api_key',
        'local_ragassistant/embedding_reuse_chat_api_key',
        'checked'
    );
    $settings->hide_if('local_ragassistant/embedding_reuse_chat_api_key', 'local_ragassistant/llm_provider', 'eq', 'ollama');
    $settings->hide_if('local_ragassistant/embedding_reuse_chat_api_key', 'local_ragassistant/embedding_provider', 'eq', '');
    $settings->hide_if('local_ragassistant/embedding_reuse_chat_api_key', 'local_ragassistant/embedding_provider', 'eq', 'ollama');
    // Vision: nothing to choose while image understanding is off, and Ollama needs no key.
    // With "Use the chat model" the chat settings above apply instead of these.
    $settings->hide_if('local_ragassistant/vision_use_chat_model', 'local_ragassistant/vision_enabled', 'notchecked');
    foreach (['vision_provider', 'vision_model', 'vision_reuse_api_key', 'vision_provider_api_key'] as $name) {
        $settings->hide_if('local_ragassistant/' . $name, 'local_ragassistant/vision_enabled', 'notchecked');
        $settings->hide_if('local_ragassistant/' . $name, 'local_ragassistant/vision_use_chat_model', 'checked');
    }
    $settings->hide_if('local_ragassistant/vision_reuse_api_key', 'local_ragassistant/vision_provider', 'eq', 'ollama');
    $settings->hide_if('local_ragassistant/vision_provider_api_key', 'local_ragassistant/vision_provider', 'eq', 'ollama');
    $settings->hide_if('local_ragassistant/vision_provider_api_key', 'local_ragassistant/vision_reuse_api_key', 'checked');

    $ADMIN->add('localplugins', $settings);
}
