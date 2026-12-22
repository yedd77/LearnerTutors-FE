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
 * Server-to-server client for the trusted local FastAPI service.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api_client
{
    /** @var string|null Backend URL typed in the settings form, used only for a configuration test. */
    private ?string $baseurloverride;

    /** @var string|null Application API key typed in the settings form, used only for a configuration test. */
    private ?string $apikeyoverride;

    /**
     * Normal use passes nothing and reads the saved settings. The configuration health
     * check passes values typed into the settings form so they can be tested before saving.
     *
     * @param string|null $baseurl Unsaved backend URL, or null for the saved one.
     * @param string|null $apikey Unsaved application API key, or null for the saved one.
     */
    public function __construct(?string $baseurl = null, ?string $apikey = null) {
        $this->baseurloverride = ($baseurl !== null && trim($baseurl) !== '') ? trim($baseurl) : null;
        $this->apikeyoverride = ($apikey !== null && trim($apikey) !== '') ? trim($apikey) : null;
    }

    /**
     * Return configured backend base URL.
     */
    public function get_base_url(): string {
        $url = $this->baseurloverride ?? get_config('local_ragassistant', 'api_base_url');

        $url = rtrim((string) ($url ?: 'http://127.0.0.1:8000'), '/');
        $parts = parse_url($url);

        if (
            !is_array($parts) || empty($parts['scheme']) || empty($parts['host'])
                || isset($parts['user']) || isset($parts['pass'])
                || isset($parts['query']) || isset($parts['fragment'])
        ) {
            throw new \moodle_exception('backendconnectionfailed', 'local_ragassistant');
        }

        // parse_url() keeps the brackets of an IPv6 host ("[::1]"), so remove them before comparing.
        $host = trim(strtolower($parts['host']), '[]');
        $isloopback = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
        if (strtolower($parts['scheme']) !== 'https' && !$isloopback) {
            throw new \moodle_exception('backendhttpsrequired', 'local_ragassistant');
        }

        return $url;
    }

    /**
     * Return the shared secret, decrypting it only inside Moodle PHP.
     */
    private function get_api_key(): string {
        return $this->apikeyoverride ?? secret_store::get_api_key();
    }

    /**
     * Verify that FastAPI is reachable and accepts the configured shared key.
     */
    public function test_connection(): array {
        // A short limit: this tiny authenticated request answers at once when the backend
        // is up. A proxy or port forward can accept the connection while the backend is
        // down, which would otherwise hold the health check for the full default timeout.
        return $this->post_json('/api/v1/admin/connection-test', [], 10);
    }

    /**
     * Whether the vision model is the chat model ("Use the chat model").
     *
     * Only while AI chat is on: with chat off the chat settings are hidden, so the vision
     * section's own provider and model apply. The settings page unticks it then as well.
     *
     * @param array $overrides Unsaved form values from the configuration tests, if any.
     * @return bool
     */
    public static function vision_uses_chat_model(array $overrides = []): bool {
        if (array_key_exists('vision_use_chat_model', $overrides)) {
            return (bool) $overrides['vision_use_chat_model'];
        }
        return get_config('local_ragassistant', 'enable_chat')
            && get_config('local_ragassistant', 'vision_use_chat_model');
    }

    /**
     * The vision model as the backend expects it: both values, or both blank (off).
     *
     * Off when "Enable image understanding" is unticked, and also when the provider or the
     * model is missing. With "Use the chat model" the chat provider and model are sent.
     *
     * @param array $overrides Unsaved form values from the configuration tests, if any:
     *     vision_enabled, vision_use_chat_model, vision_provider, vision_model,
     *     llm_provider and llm_model. Missing values are read from the saved settings.
     * @return array ['vision_enabled' => bool, 'vision_provider' => string, 'vision_model' => string]
     */
    public static function vision_configuration(array $overrides = []): array {
        $enabled = $overrides['vision_enabled'] ?? (bool) get_config('local_ragassistant', 'vision_enabled');
        if (self::vision_uses_chat_model($overrides)) {
            $provider = $overrides['llm_provider'] ?? (string) get_config('local_ragassistant', 'llm_provider');
            $model = $overrides['llm_model'] ?? (string) get_config('local_ragassistant', 'chat_model');
        } else {
            $provider = $overrides['vision_provider'] ?? (string) get_config('local_ragassistant', 'vision_provider');
            $model = $overrides['vision_model'] ?? (string) get_config('local_ragassistant', 'vision_model');
        }
        $provider = trim($provider);
        $model = \core_text::substr(trim($model), 0, 160);
        if (!$enabled || !in_array($provider, ['openai', 'gemini', 'ollama'], true) || $model === '') {
            return ['vision_enabled' => false, 'vision_provider' => '', 'vision_model' => ''];
        }
        return ['vision_enabled' => true, 'vision_provider' => $provider, 'vision_model' => $model];
    }

    /**
     * Whether an on/off setting of an optional feature is on.
     *
     * A setting never saved counts as on: sites upgraded from before the setting existed
     * keep the feature they had (it was on whenever a model was set).
     *
     * @param string $name Setting name, for example image_enabled.
     * @param array $overrides Unsaved form values from the configuration tests, if any.
     * @return bool
     */
    private static function feature_enabled(string $name, array $overrides): bool {
        if (array_key_exists($name, $overrides)) {
            return (bool) $overrides[$name];
        }
        $value = get_config('local_ragassistant', $name);
        return $value === false || (bool) $value;
    }

    /**
     * The image generation model to send: blank while "Enable image generation" is off.
     *
     * The backend treats a blank model as image generation off (/explain answers without an
     * illustration, and its health check is skipped). The saved model is kept for later.
     *
     * @param array $overrides Unsaved form values from the configuration tests, if any:
     *     image_enabled and image_model. Missing values are read from the saved settings.
     * @return string
     */
    public static function image_model(array $overrides = []): string {
        if (!self::feature_enabled('image_enabled', $overrides)) {
            return '';
        }
        return $overrides['image_model'] ?? trim((string) get_config('local_ragassistant', 'image_model'));
    }

    /**
     * The local Ollama fallback model to send: blank while "Enable local LLM fallback" is off.
     *
     * A blank model means no fallback: chat requests then carry neither fallback field, and
     * the backend skips the fallback health check. The saved model is kept for later.
     *
     * @param array $overrides Unsaved form values from the configuration tests, if any:
     *     fallback_enabled and fallback_model. Missing values are read from the saved settings.
     * @return string
     */
    public static function fallback_model(array $overrides = []): string {
        if (!self::feature_enabled('fallback_enabled', $overrides)) {
            return '';
        }
        return $overrides['fallback_model'] ?? trim((string) get_config('local_ragassistant', 'fallback_model'));
    }

    /**
     * The earlier settings sections whose provider matches $provider, in page order.
     *
     * Image generation counts only while "Enable image generation" is on: while it is off
     * its provider and key are hidden, so its key is not offered for reuse.
     *
     * @param string $provider openai or gemini
     * @param array $overrides Unsaved form values (llm_provider, image_provider, embedding_provider,
     *     image_enabled).
     * @return string[] Any of 'chat', 'image', 'embedding'.
     */
    public static function vision_reuse_sources(string $provider, array $overrides = []): array {
        $value = fn(string $name): string => (string) ($overrides[$name]
            ?? trim((string) get_config('local_ragassistant', $name)));
        $sources = [];
        foreach (['chat' => 'llm_provider', 'image' => 'image_provider', 'embedding' => 'embedding_provider'] as $source => $name) {
            if ($source === 'image' && !self::feature_enabled('image_enabled', $overrides)) {
                continue;
            }
            if ($value($name) === $provider) {
                $sources[] = $source;
            }
        }
        return $sources;
    }

    /**
     * The key the vision model uses: its own key, or with "Use the same API key as an
     * earlier setting" the first key found for the same provider in the chat, image and
     * embedding sections (each following its own "Reuse chat provider API key" tick).
     *
     * Moodle resolves the key, so the backend always receives the vision key itself.
     * Decrypted only here, for the server-to-server request. Never sent to a page.
     *
     * @param array $overrides Unsaved form values from the configuration tests, if any.
     * @return array ['openai_vision_api_key' => string, 'gemini_vision_api_key' => string]
     */
    public static function vision_api_keys(array $overrides = []): array {
        $keys = [
            'openai_vision_api_key' => secret_store::get_vision_provider_api_key('openai'),
            'gemini_vision_api_key' => secret_store::get_vision_provider_api_key('gemini'),
        ];
        $vision = self::vision_configuration($overrides);
        $provider = $vision['vision_provider'];
        if (!in_array($provider, ['openai', 'gemini'], true)) {
            return $keys;
        }
        $field = $provider . '_vision_api_key';

        // The chat model also needs the chat key, whatever the vision key settings say.
        if (self::vision_uses_chat_model($overrides)) {
            $keys[$field] = !empty($overrides['provider_api_key'])
                ? $overrides['provider_api_key']
                : secret_store::get_provider_api_key($provider);
            return $keys;
        }

        $reuse = $overrides['vision_reuse_api_key'] ?? (bool) get_config('local_ragassistant', 'vision_reuse_api_key');
        if (!$reuse) {
            // A key typed but not saved yet applies to the selected provider.
            if (!empty($overrides['vision_provider_api_key'])) {
                $keys[$field] = $overrides['vision_provider_api_key'];
            }
            return $keys;
        }

        $setting = fn(string $name): bool => (bool) ($overrides[$name]
            ?? get_config('local_ragassistant', $name));
        $chatkey = fn(): string => !empty($overrides['provider_api_key'])
            ? $overrides['provider_api_key']
            : secret_store::get_provider_api_key($provider);

        $key = '';
        foreach (self::vision_reuse_sources($provider, $overrides) as $source) {
            if ($source === 'chat') {
                $key = $chatkey();
            } else if ($source === 'image') {
                $key = $setting('reuse_chat_api_key') ? $chatkey()
                    : ($overrides['image_provider_api_key'] ?? secret_store::get_image_provider_api_key($provider));
            } else {
                $key = $setting('embedding_reuse_chat_api_key') ? $chatkey()
                    : ($overrides['embedding_provider_api_key'] ?? secret_store::get_embedding_provider_api_key($provider));
            }
            if ($key !== '') {
                break;
            }
        }
        $keys[$field] = $key;
        return $keys;
    }

    /**
     * Run the backend's live configuration tests without saving anything.
     *
     * Saved settings are used unless an administrator supplied unsaved form
     * values in $overrides. Provider keys default to the keys saved in Moodle;
     * they are decrypted only here and sent over this authenticated
     * server-to-server request, never to browsers.
     *
     * @param array $overrides Validated unsaved values: llm_provider, llm_model,
     *     fallback_model, image_provider, image_model, reuse_chat_api_key,
     *     provider_api_key, image_provider_api_key, embedding_provider,
     *     embedding_model, embedding_reuse_chat_api_key, embedding_provider_api_key,
     *     vision_enabled, vision_use_chat_model, vision_provider, vision_model, vision_reuse_api_key,
     *     vision_provider_api_key and test_embedding.
     */
    public function test_configuration(array $overrides = []): array {
        $llmprovider = $overrides['llm_provider']
            ?? trim((string) get_config('local_ragassistant', 'llm_provider'));
        $imageprovider = $overrides['image_provider']
            ?? (trim((string) get_config('local_ragassistant', 'image_provider')) ?: 'openai');
        $embeddingprovider = $overrides['embedding_provider']
            ?? trim((string) get_config('local_ragassistant', 'embedding_provider'));

        $payload = [
            'llm_provider' => $llmprovider,
            'llm_model' => $overrides['llm_model']
                ?? trim((string) get_config('local_ragassistant', 'chat_model')),
            // Blank while the feature is switched off, which makes the backend skip that check.
            'fallback_model' => self::fallback_model($overrides),
            'image_provider' => $imageprovider,
            'image_model' => self::image_model($overrides),
            'reuse_chat_api_key' => $overrides['reuse_chat_api_key']
                ?? (bool) get_config('local_ragassistant', 'reuse_chat_api_key'),
            'openai_api_key' => secret_store::get_provider_api_key('openai'),
            'gemini_api_key' => secret_store::get_provider_api_key('gemini'),
            'openai_image_api_key' => secret_store::get_image_provider_api_key('openai'),
            'gemini_image_api_key' => secret_store::get_image_provider_api_key('gemini'),
            // Blank provider means "use the server's own embedding setting".
            'embedding_provider' => $embeddingprovider,
            'embedding_model' => $overrides['embedding_model']
                ?? trim((string) get_config('local_ragassistant', 'embedding_model')),
            'embedding_reuse_chat_api_key' => $overrides['embedding_reuse_chat_api_key']
                ?? (bool) get_config('local_ragassistant', 'embedding_reuse_chat_api_key'),
            'openai_embedding_api_key' => secret_store::get_embedding_provider_api_key('openai'),
            'gemini_embedding_api_key' => secret_store::get_embedding_provider_api_key('gemini'),
            // The embedding check runs only when asked, so a check that already passed is not repeated.
            'test_embedding' => !empty($overrides['test_embedding']),
        ];
        // Blank values (or vision_enabled false) make the backend skip the vision check.
        // The vision key is resolved here, including a reused key typed but not saved yet.
        $payload += self::vision_configuration($overrides);
        $payload['vision_reuse_api_key'] = $overrides['vision_reuse_api_key']
            ?? (bool) get_config('local_ragassistant', 'vision_reuse_api_key');
        $payload += self::vision_api_keys($overrides);

        // A key typed into the settings form but not saved yet applies to the
        // provider currently selected, matching how the setting saves it.
        if (!empty($overrides['provider_api_key']) && in_array($llmprovider, ['openai', 'gemini'], true)) {
            $payload[$llmprovider . '_api_key'] = $overrides['provider_api_key'];
        }
        if (!empty($overrides['image_provider_api_key']) && in_array($imageprovider, ['openai', 'gemini'], true)) {
            $payload[$imageprovider . '_image_api_key'] = $overrides['image_provider_api_key'];
        }
        if (!empty($overrides['embedding_provider_api_key']) && in_array($embeddingprovider, ['openai', 'gemini'], true)) {
            $payload[$embeddingprovider . '_embedding_api_key'] = $overrides['embedding_provider_api_key'];
        }

        return $this->post_json('/api/v1/admin/test-configuration', $payload);
    }

    /**
     * Synchronize configuration only when administrator-selected values change.
     *
     * The backend persists its runtime configuration, so repeating this
     * network round-trip for every student message is unnecessary.
     */
    public function sync_configuration_if_changed(): array {
        $configuration = [
            'llm_provider' => trim((string) get_config('local_ragassistant', 'llm_provider')),
            'llm_model' => trim((string) get_config('local_ragassistant', 'chat_model')),
            'fallback_provider' => 'ollama',
            'fallback_model' => self::fallback_model(),
            'image_provider' => trim((string) get_config('local_ragassistant', 'image_provider')) ?: 'openai',
            'image_model' => self::image_model(),
            'reuse_chat_api_key' => (bool) get_config('local_ragassistant', 'reuse_chat_api_key'),
            'embedding_provider' => trim((string) get_config('local_ragassistant', 'embedding_provider')),
            'embedding_model' => trim((string) get_config('local_ragassistant', 'embedding_model')),
            'embedding_reuse_chat_api_key' => (bool) get_config('local_ragassistant', 'embedding_reuse_chat_api_key'),
            'vision_reuse_api_key' => (bool) get_config('local_ragassistant', 'vision_reuse_api_key'),
        ] + self::vision_configuration();

        // Provider keys are included only in the server-to-server sync payload.
        // Fingerprint their hashes, never store plaintext credentials as sync metadata.
        $providerkeys = [
            'openai_api_key' => secret_store::get_provider_api_key('openai'),
            'gemini_api_key' => secret_store::get_provider_api_key('gemini'),
        ];
        $imageproviderkeys = [
            'openai_image_api_key' => secret_store::get_image_provider_api_key('openai'),
            'gemini_image_api_key' => secret_store::get_image_provider_api_key('gemini'),
        ];
        $embeddingproviderkeys = [
            'openai_embedding_api_key' => secret_store::get_embedding_provider_api_key('openai'),
            'gemini_embedding_api_key' => secret_store::get_embedding_provider_api_key('gemini'),
        ];
        $visionkeys = self::vision_api_keys();
        $fingerprintdata = $configuration + [
            'openai_vision_api_key_fingerprint' => hash('sha256', $visionkeys['openai_vision_api_key']),
            'gemini_vision_api_key_fingerprint' => hash('sha256', $visionkeys['gemini_vision_api_key']),
            'openai_api_key_fingerprint' => hash('sha256', $providerkeys['openai_api_key']),
            'gemini_api_key_fingerprint' => hash('sha256', $providerkeys['gemini_api_key']),
            'openai_image_api_key_fingerprint' => hash('sha256', $imageproviderkeys['openai_image_api_key']),
            'gemini_image_api_key_fingerprint' => hash('sha256', $imageproviderkeys['gemini_image_api_key']),
            'openai_embedding_api_key_fingerprint' => hash('sha256', $embeddingproviderkeys['openai_embedding_api_key']),
            'gemini_embedding_api_key_fingerprint' => hash('sha256', $embeddingproviderkeys['gemini_embedding_api_key']),
        ];
        $fingerprint = hash(
            'sha256',
            json_encode($fingerprintdata, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );
        $lastfingerprint = (string) get_config(
            'local_ragassistant',
            'synced_config_fingerprint'
        );

        if ($lastfingerprint !== '' && hash_equals($lastfingerprint, $fingerprint)) {
            return [
                'synchronized' => false,
                'reindex_required' => false,
            ];
        }

        $result = $this->sync_configuration();
        set_config('synced_config_fingerprint', $fingerprint, 'local_ragassistant');

        return $result;
    }

    /**
     * Synchronize the administrator-selected AI configuration with FastAPI.
     * Provider credentials are decrypted only in PHP and sent only over this
     * authenticated server-to-server request; they are never sent to browsers.
     */
    public function sync_configuration(): array {
        $payload = [
            'llm_provider' => trim((string) get_config('local_ragassistant', 'llm_provider')),
            'llm_model' => trim((string) get_config('local_ragassistant', 'chat_model')),
            'fallback_provider' => 'ollama',
            'fallback_model' => self::fallback_model(),
            'image_provider' => trim((string) get_config('local_ragassistant', 'image_provider')) ?: 'openai',
            // Blank while "Enable image generation" is off: the backend then generates no images.
            'image_model' => self::image_model(),
            'reuse_chat_api_key' => (bool) get_config('local_ragassistant', 'reuse_chat_api_key'),
            // Credentials are decrypted only in PHP and transmitted over the authenticated
            // Moodle-to-FastAPI connection. FastAPI encrypts them before persistence.
            'openai_api_key' => secret_store::get_provider_api_key('openai'),
            'gemini_api_key' => secret_store::get_provider_api_key('gemini'),
            'openai_image_api_key' => secret_store::get_image_provider_api_key('openai'),
            'gemini_image_api_key' => secret_store::get_image_provider_api_key('gemini'),
            // Text embeddings. A blank provider tells the backend to use its own .env
            // setting. A changed provider or model makes it report reindex_required below.
            'embedding_provider' => trim((string) get_config('local_ragassistant', 'embedding_provider')),
            'embedding_model' => trim((string) get_config('local_ragassistant', 'embedding_model')),
            // Like reuse_chat_api_key for images: embeddings use the chat key (same provider only).
            'embedding_reuse_chat_api_key' => (bool) get_config('local_ragassistant', 'embedding_reuse_chat_api_key'),
            'openai_embedding_api_key' => secret_store::get_embedding_provider_api_key('openai'),
            'gemini_embedding_api_key' => secret_store::get_embedding_provider_api_key('gemini'),
        ];
        // Always sent: the backend replaces its whole stored configuration on every save,
        // so leaving these out would switch image descriptions off. The vision key is the
        // resolved one: its own key, or the earlier key it reuses.
        $payload += self::vision_configuration();
        $payload['vision_reuse_api_key'] = (bool) get_config('local_ragassistant', 'vision_reuse_api_key');
        $payload += self::vision_api_keys();

        // A blank key keeps the backend's stored copy, so keys deleted in Moodle are
        // removed there with an explicit clear flag. A key saved again since then wins.
        $pendingclears = secret_store::get_pending_key_clears();
        foreach ($pendingclears as $field) {
            if ($payload[$field] === '') {
                $payload['clear_' . $field] = true;
            }
        }

        $result = $this->post_json('/api/v1/admin/config', $payload);
        if ($pendingclears) {
            secret_store::forget_pending_key_clears();
        }

        // The response's vision_changed is not acted on here. Moodle syncs lazily (often
        // from inside the reindex an administrator just queued), so the reindex offer is
        // decided when the setting is saved instead: local_ragassistant_vision_updated().
        // A vision change never sets reindex_required.

        // The backend reports when stored document vectors need rebuilding.
        if (!empty($result['reindex_required'])) {
            // This flag is informational only; it must never block chat requests
            // or prevent a later configuration change from queueing its own rebuild.
            set_config('reindex_pending', 1, 'local_ragassistant');
            try {
                \core\task\manager::queue_adhoc_task(
                    new \local_ragassistant\task\reindex_documents()
                );
            } catch (\Throwable $exception) {
                set_config('reindex_pending', 0, 'local_ragassistant');
                throw $exception;
            }
        }

        return $result;
    }

    /**
     * Send a JSON POST request.
     *
     * @param string $path Backend path, for example /api/v1/chat.
     * @param array $payload Request body.
     * @param int $timeout Maximum seconds for the whole request.
     */
    public function post_json(string $path, array $payload, int $timeout = 420): array {
        $handle = curl_init($this->get_base_url() . $path);

        if ($handle === false) {
            throw new \moodle_exception(
                'backendconnectionfailed',
                'local_ragassistant'
            );
        }

        try {
            $json = json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            throw new \moodle_exception(
                'backendinvalidresponse',
                'local_ragassistant',
                '',
                null,
                $e->getMessage()
            );
        }

        curl_setopt_array($handle, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-RAG-API-Key: ' . $this->get_api_key(),
            ],
            CURLOPT_POSTFIELDS => $json,
        ]);

        $body = curl_exec($handle);
        $error = curl_error($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);

        return $this->decode_response($body, $error, $status);
    }

    /**
     * Send a JSON PATCH request.
     */
    public function patch_json(string $path, array $payload): array {
        $handle = curl_init($this->get_base_url() . $path);

        if ($handle === false) {
            throw new \moodle_exception(
                'backendconnectionfailed',
                'local_ragassistant'
            );
        }

        try {
            $json = json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            throw new \moodle_exception(
                'backendinvalidresponse',
                'local_ragassistant',
                '',
                null,
                $e->getMessage()
            );
        }

        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => 'PATCH',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-RAG-API-Key: ' . $this->get_api_key(),
            ],
            CURLOPT_POSTFIELDS => $json,
        ]);

        $body = curl_exec($handle);
        $error = curl_error($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);

        return $this->decode_response($body, $error, $status);
    }

    /**
     * Upload a Moodle stored file for indexing.
     *
     * $documentrole must always be the document's saved role (documentrole column), also
     * when reindexing: a past exam paper sent without 'past_exam' is indexed as course
     * material, and its questions become searchable in chat.
     *
     * @param string $documentrole 'course_material' or 'past_exam' (only the paper's structure is kept, for /exam).
     */
    public function index_file(
        \stored_file $file,
        int $documentid,
        int $courseid,
        int $ownerid,
        string $visibility,
        bool $retrievalenabled = true,
        bool $generatesuggestions = false,
        string $documentrole = 'course_material'
    ): array {
        if (!in_array($documentrole, ['course_material', 'past_exam'], true)) {
            throw new \coding_exception('Invalid document role: ' . $documentrole);
        }
        // Keep backend indexing and query embedding settings synchronized.
        $this->sync_configuration_if_changed();
        $temp = $file->copy_content_to_temp();

        if (!$temp || !is_file($temp)) {
            throw new \moodle_exception(
                'filetempfailed',
                'local_ragassistant'
            );
        }

        try {
            $handle = curl_init(
                $this->get_base_url() . '/api/v1/documents/index'
            );

            if ($handle === false) {
                throw new \moodle_exception(
                    'backendconnectionfailed',
                    'local_ragassistant'
                );
            }

            $mime = function_exists('mime_content_type')
                ? (mime_content_type($temp) ?: 'application/octet-stream')
                : 'application/octet-stream';

            $post = [
                'file' => new \CURLFile(
                    $temp,
                    $mime,
                    $file->get_filename()
                ),
                'document_id' => (string) $documentid,
                'course_id' => (string) $courseid,
                // The backend needs an owner (> 0). A document whose uploader was removed
                // by a privacy request (userid 0) is course material: send the site admin.
                'owner_id' => (string) ($ownerid > 0 ? $ownerid : get_admin()->id),
                'visibility' => $visibility,
                'retrieval_enabled' => $retrievalenabled ? '1' : '0',
                'generate_suggestions' => $generatesuggestions ? '1' : '0',
                'document_role' => $documentrole,
            ];

            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                // Large documents (hundreds of pages) take minutes to parse and embed.
                CURLOPT_TIMEOUT => 900,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'X-RAG-API-Key: ' . $this->get_api_key(),
                ],
                CURLOPT_POSTFIELDS => $post,
            ]);

            $body = curl_exec($handle);
            $error = curl_error($handle);
            $status = (int) curl_getinfo(
                $handle,
                CURLINFO_HTTP_CODE
            );
            curl_close($handle);

            return $this->decode_response($body, $error, $status);
        } finally {
            if (is_file($temp)) {
                @unlink($temp);
            }
        }
    }

    /**
     * Regenerate document-grounded suggestions without reindexing vectors.
     */
    public function generate_document_suggestions(\stored_file $file, int $documentid): array {
        $this->sync_configuration_if_changed();
        $temp = $file->copy_content_to_temp();
        if (!$temp || !is_file($temp)) {
            throw new \moodle_exception('filetempfailed', 'local_ragassistant');
        }

        try {
            $handle = curl_init($this->get_base_url() . '/api/v1/documents/suggestions');
            if ($handle === false) {
                throw new \moodle_exception('backendconnectionfailed', 'local_ragassistant');
            }
            $mime = function_exists('mime_content_type')
                ? (mime_content_type($temp) ?: 'application/octet-stream')
                : 'application/octet-stream';
            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 240,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'X-RAG-API-Key: ' . $this->get_api_key(),
                ],
                CURLOPT_POSTFIELDS => [
                    'file' => new \CURLFile($temp, $mime, $file->get_filename()),
                    'document_id' => (string) $documentid,
                ],
            ]);
            $body = curl_exec($handle);
            $error = curl_error($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
            curl_close($handle);
            return $this->decode_response($body, $error, $status);
        } finally {
            if (is_file($temp)) {
                @unlink($temp);
            }
        }
    }

    /**
     * Generate one suggestion for a document without re-indexing its vectors.
     */
    public function generate_document_suggestion(\stored_file $file, int $documentid, int $slot, array $existing): array {
        $this->sync_configuration_if_changed();
        $temp = $file->copy_content_to_temp();
        if (!$temp || !is_file($temp)) {
            throw new \moodle_exception('filetempfailed', 'local_ragassistant');
        }
        try {
            $handle = curl_init(
                $this->get_base_url() . '/api/v1/documents/' .
                rawurlencode((string) $documentid) . '/suggestions/' . $slot
            );
            if ($handle === false) {
                throw new \moodle_exception('backendconnectionfailed', 'local_ragassistant');
            }
            $mime = function_exists('mime_content_type')
                ? (mime_content_type($temp) ?: 'application/octet-stream')
                : 'application/octet-stream';
            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 240,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'X-RAG-API-Key: ' . $this->get_api_key(),
                ],
                CURLOPT_POSTFIELDS => [
                    'file' => new \CURLFile($temp, $mime, $file->get_filename()),
                    'existing_suggestions' => json_encode($existing, JSON_UNESCAPED_UNICODE),
                ],
            ]);
            $body = curl_exec($handle);
            $error = curl_error($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
            curl_close($handle);
            return $this->decode_response($body, $error, $status);
        } finally {
            if (is_file($temp)) {
                @unlink($temp);
            }
        }
    }

    /**
     * Enable or disable retrieval for a document.
     *
     * The backend scopes the change to the course and requires course_id as a query parameter.
     */
    public function set_document_retrieval(int $documentid, int $courseid, bool $enabled): array {
        return $this->patch_json(
            '/api/v1/documents/' . rawurlencode((string) $documentid) . '/retrieval?' .
                http_build_query(['course_id' => $courseid], '', '&', PHP_QUERY_RFC3986),
            ['enabled' => $enabled]
        );
    }

    /**
     * Remove a document's vectors from the backend.
     */
    public function delete_document(int $documentid, int $courseid): array {
        $handle = curl_init(
            $this->get_base_url() .
            '/api/v1/documents/' .
            rawurlencode((string) $documentid) .
            '?' .
            http_build_query(['course_id' => $courseid], '', '&', PHP_QUERY_RFC3986)
        );

        if ($handle === false) {
            throw new \moodle_exception(
                'backendconnectionfailed',
                'local_ragassistant'
            );
        }

        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'X-RAG-API-Key: ' . $this->get_api_key(),
            ],
        ]);

        $body = curl_exec($handle);
        $error = curl_error($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);

        // The backend answers 404 "Document not found in this course." when it holds no
        // chunks for the document, e.g. one whose indexing failed. There is nothing to
        // delete, which is what was asked. Other 404s (a wrong base URL gives FastAPI's
        // generic "Not Found") still fail.
        if ($status === 404 && $error === '' && $body !== false) {
            $data = json_decode((string) $body, true);
            $detail = is_array($data) && is_string($data['detail'] ?? null) ? $data['detail'] : '';
            if (stripos($detail, 'not found in this course') !== false) {
                return ['document_id' => (string) $documentid, 'deleted_chunks' => 0, 'status' => 'not_indexed'];
            }
        }

        return $this->decode_response($body, $error, $status);
    }

    /**
     * Fetch a temporary generated file (a /notes study sheet PDF) from the backend.
     *
     * Unlike the JSON helpers this returns the raw status and body, so the caller can
     * tell "not found" (404) from "expired" (410). The body is never logged.
     *
     * @param string $fileid 32 lowercase hex characters (validated here as well).
     * @param int $courseid Course the file was generated in.
     * @param int $userid Must be the logged-in user's id; the backend only serves the owner.
     * @return array{status:int, body:string, filename:string, contenttype:string}
     */
    public function get_generated_file(string $fileid, int $courseid, int $userid): array {
        if (!preg_match('/^[0-9a-f]{32}$/', $fileid)) {
            throw new \moodle_exception('backendinvalidresponse', 'local_ragassistant');
        }

        $result = $this->get_binary(
            '/api/v1/generated-files/' . $fileid . '?' .
                http_build_query(['course_id' => $courseid, 'user_id' => $userid], '', '&', PHP_QUERY_RFC3986),
            'application/pdf',
            60
        );

        // Filename from Content-Disposition (filename*=UTF-8''... or filename="...").
        $filename = '';
        $disposition = $result['headers']['content-disposition'] ?? '';
        if (preg_match("/filename\\*=UTF-8''([^;]+)/i", $disposition, $m)) {
            $filename = rawurldecode(trim($m[1], '"'));
        } else if (preg_match('/filename="?([^";]+)"?/i', $disposition, $m)) {
            $filename = $m[1];
        }

        return [
            'status' => $result['status'],
            'body' => $result['body'],
            'filename' => $filename,
            'contenttype' => $result['contenttype'],
        ];
    }

    /**
     * Fetch a figure extracted from a course document (a PNG) from the backend.
     *
     * The backend serves it only when the image belongs to that course's document and the
     * document is still searchable; otherwise 404. Returns the raw status and body, which
     * is never logged.
     *
     * @param string $imageid 32 lowercase hex characters (validated here as well).
     * @param int $courseid Course the document belongs to.
     * @param int $documentid Moodle document id (local_ragassistant_documents.id).
     * @return array{status:int, body:string, contenttype:string}
     */
    public function get_document_image(string $imageid, int $courseid, int $documentid): array {
        if (!preg_match('/^[0-9a-f]{32}$/', $imageid) || $courseid <= 0 || $documentid <= 0) {
            throw new \moodle_exception('backendinvalidresponse', 'local_ragassistant');
        }

        $result = $this->get_binary(
            '/api/v1/document-images/' . $imageid . '?' .
                http_build_query(
                    ['course_id' => $courseid, 'document_id' => (string) $documentid],
                    '',
                    '&',
                    PHP_QUERY_RFC3986
                ),
            'image/png',
            30
        );

        return [
            'status' => $result['status'],
            'body' => $result['body'],
            'contenttype' => $result['contenttype'],
        ];
    }

    /**
     * Fetch an /explain illustration PNG from its signed backend path.
     *
     * The path is checked again here (illustration::PATH_PATTERN), and the host always
     * comes from the plugin settings, never from the browser. Returns the raw status and
     * body, which are never logged.
     *
     * @param string $path /api/v1/illustrations/{id}?expires=…&signature=….
     * @return array{status:int, body:string, contenttype:string}
     */
    public function get_illustration(string $path): array {
        if (!preg_match(illustration::PATH_PATTERN, $path)) {
            throw new \moodle_exception('backendinvalidresponse', 'local_ragassistant');
        }

        $result = $this->get_binary($path, 'image/png', 30);

        return [
            'status' => $result['status'],
            'body' => $result['body'],
            'contenttype' => $result['contenttype'],
        ];
    }

    /**
     * GET a binary response from the backend with the API key.
     *
     * @param string $path Path and query, starting with /api/v1/.
     * @param string $accept Accept header value.
     * @param int $timeout Total timeout in seconds.
     * @return array{status:int, body:string, contenttype:string, headers:array}
     */
    private function get_binary(string $path, string $accept, int $timeout): array {
        $handle = curl_init($this->get_base_url() . $path);

        if ($handle === false) {
            throw new \moodle_exception('backendconnectionfailed', 'local_ragassistant');
        }

        $headers = [];
        curl_setopt_array($handle, [
            CURLOPT_HTTPGET => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPHEADER => [
                'Accept: ' . $accept,
                'X-RAG-API-Key: ' . $this->get_api_key(),
            ],
            CURLOPT_HEADERFUNCTION => function ($curl, $line) use (&$headers) {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return strlen($line);
            },
        ]);

        $body = curl_exec($handle);
        $error = curl_error($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);

        if ($body === false || $error !== '') {
            throw new \moodle_exception('backendconnectionfailed', 'local_ragassistant', '', null, $error);
        }

        return [
            'status' => $status,
            'body' => (string) $body,
            'contenttype' => strtolower(trim(explode(';', $headers['content-type'] ?? '')[0])),
            'headers' => $headers,
        ];
    }

    /**
     * Validate HTTP status and decode the backend response.
     */
    private function decode_response($body, string $error, int $status): array {
        if ($body === false || $error !== '') {
            throw new \moodle_exception(
                'backendconnectionfailed',
                'local_ragassistant',
                '',
                null,
                $error
            );
        }

        $data = json_decode((string) $body, true);

        if ($status < 200 || $status >= 300) {
            $detail = 'HTTP ' . $status;

            if (is_array($data) && array_key_exists('detail', $data)) {
                $rawdetail = $data['detail'];

                if (is_string($rawdetail) || is_numeric($rawdetail)) {
                    $detail = (string) $rawdetail;
                } else {
                    $encoded = json_encode(
                        $rawdetail,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    );

                    $detail = $encoded !== false
                        ? $encoded
                        : 'Backend returned a non-string error detail.';
                }
            }

            throw new \moodle_exception(
                'backendrequestfailed',
                'local_ragassistant',
                '',
                $detail
            );
        }

        if (!is_array($data)) {
            throw new \moodle_exception(
                'backendinvalidresponse',
                'local_ragassistant'
            );
        }

        return $data;
    }
}
