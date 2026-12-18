/**
 * Configuration health checks
 *
 * Values are submitted to Moodle's server-side endpoint
 * Provider credentials are not sent to the client-side.
 *
 * @module local_ragassistant/configuration_health
 */

// Icon, badge and message style for each state of a test row. "primary" is the theme's
// brand colour in Moodle, so the running state follows the site's accent colour. The
// spinner is 1rem wide; mx-1 keeps it in the same 1.5rem column as the fs-4 icons.
const STATES = {
    'idle': {icon: 'fa-regular fa-circle fs-4 text-muted mt-1', badge: 'text-bg-light border', text: 'text-muted'},
    'pending': {icon: 'spinner-border spinner-border-sm text-primary mx-1 mt-2', badge: 'text-bg-primary', text: 'text-primary'},
    'pass': {icon: 'fa-solid fa-circle-check fs-4 text-success mt-1', badge: 'text-bg-success', text: 'text-muted'},
    'fail': {icon: 'fa-solid fa-circle-xmark fs-4 text-danger mt-1', badge: 'text-bg-danger', text: 'text-danger'},
    'skipped': {icon: 'fa-solid fa-circle-minus fs-4 text-muted mt-1', badge: 'text-bg-secondary', text: 'text-muted'},
};


// Each "Reuse chat provider API key" tick and the provider it compares with the chat provider.
const REUSE_OPTIONS = [
    {reuse: 'reuse_chat_api_key', provider: 'image_provider'},
    {reuse: 'embedding_reuse_chat_api_key', provider: 'embedding_provider'},
];

// Every check must pass before changed settings can be saved. The local fallback is not
// required while chat itself uses Ollama, because the fallback is then hidden and unused.
// The embedding check is not required while "Use the server setting" is selected, because
// Moodle then sends no embedding override. The vision check is not required while
// "Enable image understanding" is unticked.
// Each structured output check tests the same model as the check before it, so it follows
// that check: same values, same "not needed" rules.
const ALL_TESTS = ['server', 'cron', 'llm', 'llm_structured', 'image', 'embedding', 'vision', 'fallback',
    'fallback_structured'];

// Checks that the backend runs. The backend always tests the LLM in the same request, and
// its structured output with it.
const AI_TESTS = ['llm', 'llm_structured', 'image', 'embedding', 'vision', 'fallback', 'fallback_structured'];

// Admin setting inputs are named s_<plugin>_<setting>.
const field = (name) => document.querySelector(`[name="s_local_ragassistant_${name}"]`);

// The checks that apply to the settings currently shown: all of them with AI chat on, and
// none with it off, because every AI section is hidden then (settings.php). The panel, the
// run and the save lock all follow this.
const testsInScope = () => {
    const chat = document.querySelector('input[type="checkbox"][name="s_local_ragassistant_enable_chat"]');
    return (!chat || chat.checked) ? ALL_TESTS.slice() : [];
};

// Moodle renders a hidden "0" input before each checkbox, so find the checkbox itself.
const checkbox = (name) => document.querySelector(`input[type="checkbox"][name="s_local_ragassistant_${name}"]`);

// Tell Moodle's own scripts (hide_if, change tracking) about a value set from code.
const notify = (element, type) => element.dispatchEvent(new Event(type, {bubbles: true}));

// settings.php uses hide_if() for the setting rows, but hide_if() cannot reach the section
// headings or this panel because they have no form field. Follow the rows Moodle shows and
// hides instead, so the hide_if() rules in settings.php stay the single source of truth.
const initSectionVisibility = () => {
    const chat = checkbox('enable_chat');
    const panel = document.getElementById('admin-configuration_health');
    // The first setting row of each section that has a heading. The panel's own row
    // anchors the "Configuration Health Checks" heading.
    const anchors = ['admin-llm_provider', 'admin-image_enabled', 'admin-embedding_provider', 'admin-vision_enabled',
        'admin-fallback_enabled', 'admin-configuration_health']
        .map((id) => document.getElementById(id))
        .filter((row) => row);

    if (!chat || !anchors.length) {
        return;
    }

    const isHidden = (element) => element.hidden || element.classList.contains('d-none') ||
        window.getComputedStyle(element).display === 'none';

    // Only write when the value changes, so the observer below does not loop.
    const setHidden = (element, hidden) => {
        if (element.hidden !== hidden) {
            element.hidden = hidden;
        }
    };

    // A heading and its description sit directly before the first setting row of the section.
    const headingParts = (row) => {
        const parts = [];
        let element = row.previousElementSibling;
        while (element && !element.classList.contains('form-item')) {
            parts.push(element);
            element = element.previousElementSibling;
        }
        return parts;
    };

    const sync = () => {
        // Update the panel first so its heading follows in the same pass. It is shown while
        // any check applies, that is with AI chat on (see testsInScope()).
        if (panel) {
            setHidden(panel, testsInScope().length === 0);
        }
        anchors.forEach((row) => {
            const hidden = isHidden(row);
            headingParts(row).forEach((part) => setHidden(part, hidden));
        });
    };

    new MutationObserver(sync).observe(chat.form || document.body, {
        attributes: true,
        subtree: true,
        attributeFilter: ['class', 'style', 'hidden'],
    });
    chat.addEventListener('change', sync);
    sync();
};

// When a provider changes, empty its key field. Text typed for a provider is kept in this
// page only and restored on switching back; saved keys are never sent to the browser, so
// a status line says whether a key is saved for the selected provider instead.
const initProviderKeys = (savedkeys, strings) => {
    [
        ['llm_provider', 'provider_api_key'],
        ['image_provider', 'image_provider_api_key'],
        ['embedding_provider', 'embedding_provider_api_key'],
        ['vision_provider', 'vision_provider_api_key'],
    ].forEach(([providername, keyname]) => {
        const provider = field(providername);
        const key = field(keyname);
        if (!provider || !key) {
            return;
        }

        const typed = {};
        let current = provider.value;
        let status = null;

        provider.addEventListener('change', () => {
            typed[current] = key.value;
            current = provider.value;
            key.value = typed[current] || '';

            // The status badge rendered with the page describes the previous provider.
            const row = key.closest('.form-item');
            const pagebadge = row ? row.querySelector('.local-ragassistant-credential-status') : null;
            if (pagebadge) {
                pagebadge.hidden = true;
            }
            if (!status) {
                status = document.createElement('div');
                status.className = 'form-text';
                status.dataset.role = 'keystatus';
                key.insertAdjacentElement('afterend', status);
            }
            const saved = (savedkeys[keyname] || {})[current];
            status.textContent = saved === undefined ? '' : (saved ? strings.keysaved : strings.keynone);
            notify(key, 'input');
        });
    });
};

// "Reuse chat provider API key" (image and text embedding) needs the same provider as chat,
// and it silently follows the chat key. Untick it when the chat provider or key changes, or
// when its own provider no longer matches, so the administrator chooses that key again.
const initReuseRules = () => {
    const chatprovider = field('llm_provider');
    const chatkey = field('provider_api_key');

    REUSE_OPTIONS.forEach((option) => {
        const reuse = checkbox(option.reuse);
        const provider = field(option.provider);
        if (!reuse) {
            return;
        }

        const untick = () => {
            if (reuse.checked) {
                reuse.checked = false;
                notify(reuse, 'change');
            }
        };

        if (chatprovider) {
            chatprovider.addEventListener('change', untick);
        }
        if (provider) {
            provider.addEventListener('change', () => {
                if (!chatprovider || provider.value !== chatprovider.value) {
                    untick();
                }
            });
        }
        if (chatkey) {
            chatkey.addEventListener('input', () => {
                if (chatkey.value.trim() !== '') {
                    untick();
                }
            });
        }
    });
};

// Show each "Reuse chat provider API key" tick only while its provider matches the chat
// provider. hide_if() in settings.php cannot compare two fields, so this adds a separate
// class; the hide_if() rules (chat off, Ollama, no key needed) still apply on top of it.
const initReuseVisibility = () => {
    const chatprovider = field('llm_provider');
    if (!chatprovider) {
        return;
    }

    const sync = () => {
        REUSE_OPTIONS.forEach((option) => {
            const reuse = checkbox(option.reuse);
            const provider = field(option.provider);
            const row = document.getElementById(`admin-${option.reuse}`);
            if (!reuse || !provider || !row) {
                return;
            }
            const mismatch = provider.value !== chatprovider.value;
            row.classList.toggle('ragassistant-reuse-mismatch', mismatch);
            // A hidden tick must not stay ticked, or it would hide the key field below it.
            if (mismatch && reuse.checked) {
                reuse.checked = false;
                notify(reuse, 'change');
            }
        });
    };

    chatprovider.addEventListener('change', sync);
    REUSE_OPTIONS.forEach((option) => {
        const provider = field(option.provider);
        if (provider) {
            provider.addEventListener('change', sync);
        }
    });
    sync();
};

// "Use the same API key as an earlier setting" (vision) is shown only while an earlier
// section on the page uses the same provider: chat or image generation (while AI chat is
// on) or text embedding. Ollama needs no key, so it never matches. hide_if() cannot compare
// fields, so this uses the same class as initReuseVisibility, and unticks a hidden tick so
// the vision key field below it shows again. Which earlier key is used is decided on the
// server (api_client::vision_api_keys()), in the order chat, image, embedding.
const initVisionReuse = () => {
    const reuse = checkbox('vision_reuse_api_key');
    const provider = field('vision_provider');
    const row = document.getElementById('admin-vision_reuse_api_key');
    if (!reuse || !provider || !row) {
        return;
    }
    const chat = checkbox('enable_chat');
    const value = (name) => {
        const element = field(name);
        return element ? element.value : '';
    };

    const matches = () => {
        const selected = provider.value;
        if (selected !== 'openai' && selected !== 'gemini') {
            return false;
        }
        const chaton = !chat || chat.checked;
        // Image generation counts only while it is on (api_client::vision_reuse_sources()).
        const image = checkbox('image_enabled');
        const imageon = !image || image.checked;
        return (chaton && (value('llm_provider') === selected || (imageon && value('image_provider') === selected))) ||
            value('embedding_provider') === selected;
    };

    const sync = () => {
        // With AI chat off the whole vision section is hidden: leave its saved values alone.
        if (chat && !chat.checked) {
            return;
        }
        const mismatch = !matches();
        row.classList.toggle('ragassistant-reuse-mismatch', mismatch);
        if (mismatch && reuse.checked) {
            reuse.checked = false;
            notify(reuse, 'change');
        }
    };

    ['vision_provider', 'llm_provider', 'image_provider', 'embedding_provider', 'image_enabled'].forEach((name) => {
        // Checkbox first: field() would find the checkbox's hidden companion input.
        const element = checkbox(name) || field(name);
        if (element) {
            element.addEventListener('change', sync);
        }
    });
    if (chat) {
        chat.addEventListener('change', sync);
    }
    sync();
};

// "Save changes" is locked while a changed setting still needs its check (isSatisfied): a
// check is needed only when a value it tests has changed since the page opened, and it then
// has to pass for the current values. Other changes, such as "Enable AI chat", save freely.
// Which checks can be needed follows the settings shown (testsInScope()).
const initSaveGate = (isSatisfied) => {
    const chat = checkbox('enable_chat');
    const form = chat ? chat.form : null;
    if (!form) {
        return {update: () => null};
    }

    const buttons = [...form.querySelectorAll('button[type="submit"], input[type="submit"]')];

    // Locked only while a check whose values were changed has not passed for them. Checks
    // that are not needed for these values (for example the fallback when chat uses Ollama)
    // do not count.
    const locked = () => !isSatisfied();

    const update = () => {
        const islocked = locked();
        buttons.forEach((button) => {
            button.disabled = islocked;
        });
    };

    form.addEventListener('input', update);
    form.addEventListener('change', update);
    form.addEventListener('submit', (event) => {
        if (locked()) {
            event.preventDefault();
            update();
        }
    });
    update();

    return {update};
};

// Read a JSON data attribute of the panel; an object either way.
const readJson = (element, name) => {
    try {
        return JSON.parse((element && element.dataset[name]) || '{}') || {};
    } catch (error) {
        return {};
    }
};

// The endpoint, strings and saved-key flags come from the panel's data attributes
// (admin_setting_configuration_health::output_html()), not from js_call_amd arguments,
// which Moodle limits to 1024 characters.
export const init = () => {
    const panelroot = document.getElementById('ragassistant-healthcheck');
    const option = {
        endpoint: panelroot ? panelroot.dataset.endpoint : '',
        strings: readJson(panelroot, 'strings'),
        keys: readJson(panelroot, 'keys'),
    };
    const strings = option.strings;

    initSectionVisibility();
    initProviderKeys(option.keys || {}, strings);
    initReuseRules();
    initReuseVisibility();
    initVisionReuse();

    const button = document.getElementById('ragassistant-run-healthcheck');

    if (!button) {
        // Without the panel nothing can be tested, so do not lock saving.
        initSaveGate(() => true);
        return;
    }

    const rows = document.querySelectorAll('#ragassistant-healthcheck [data-test]');
    const summary = document.getElementById('ragassistant-healthcheck-summary');
    const results = document.querySelector('#ragassistant-healthcheck [data-role="results"]');

    const getValue = (name) => {
        const element = field(name);
        return element ? element.value.trim() : '';
    };

    const isChecked = (name) => {
        const element = checkbox(name);
        return element ? element.checked : false;
    };

    // Collect the form values to test, keyed as ajax/test_configuration.php expects. Key
    // fields are blank unless the administrator has just typed a new key; blank means the
    // server uses the saved key. The backend URL and application key are sent so new
    // values can be tested before they are saved; testing never saves anything.
    const collectConfiguration = () => ({
        'api_base_url': getValue('api_base_url'),
        'api_key': getValue('api_key'),
        'llm_provider': getValue('llm_provider'),
        'llm_model': getValue('chat_model'),
        'fallback_enabled': isChecked('fallback_enabled'),
        'fallback_model': getValue('fallback_model'),
        'image_enabled': isChecked('image_enabled'),
        'image_provider': getValue('image_provider'),
        'image_model': getValue('image_model'),
        'reuse_chat_api_key': isChecked('reuse_chat_api_key'),
        'provider_api_key': getValue('provider_api_key'),
        'image_provider_api_key': getValue('image_provider_api_key'),
        'embedding_provider': getValue('embedding_provider'),
        'embedding_model': getValue('embedding_model'),
        'embedding_reuse_chat_api_key': isChecked('embedding_reuse_chat_api_key'),
        'embedding_provider_api_key': getValue('embedding_provider_api_key'),
        'vision_enabled': isChecked('vision_enabled'),
        'vision_use_chat_model': isChecked('vision_use_chat_model'),
        'vision_provider': getValue('vision_provider'),
        'vision_model': getValue('vision_model'),
        'vision_reuse_api_key': isChecked('vision_reuse_api_key'),
        'vision_provider_api_key': getValue('vision_provider_api_key'),
    });

    // Show one test's state. Text is set with textContent, so backend text is never parsed as HTML.
    const setRow = (row, status, message) => {
        const state = STATES[status] || STATES.idle;
        const icon = row.querySelector('[data-role="icon"]');
        const badge = row.querySelector('[data-role="badge"]');
        const text = row.querySelector('[data-role="message"]');

        row.dataset.status = status;
        icon.className = `${state.icon} me-3 flex-shrink-0`;
        badge.className = `badge ${state.badge} ms-3`;
        badge.textContent = status === 'pending' ? strings.testing : (strings[status] || strings.idle);
        // No badge until a test has started.
        badge.hidden = status === 'idle';
        text.textContent = message || strings.idle;
        text.className = `small ${state.text}`;
    };

    // Running line under the list: elapsed seconds, so a long AI check never looks frozen.
    const running = document.querySelector('#ragassistant-healthcheck [data-role="running"]');
    const elapsed = running ? running.querySelector('[data-role="elapsed"]') : null;
    let timer = null;
    const startRunning = () => {
        const started = Date.now();
        const tick = () => {
            const seconds = Math.round((Date.now() - started) / 1000);
            elapsed.textContent = (strings.elapsed || '').replace('{seconds}', seconds);
        };
        if (running && elapsed) {
            tick();
            running.hidden = false;
            timer = setInterval(tick, 1000);
        }
    };
    const stopRunning = () => {
        clearInterval(timer);
        timer = null;
        if (running) {
            running.hidden = true;
        }
    };

    const setSummary = (text, isError) => {
        if (!summary) {
            return;
        }
        summary.textContent = text;
        summary.className = isError ? 'mt-3 fw-bold text-danger' : 'mt-3 fw-bold';
    };

    const rowFor = (test) => [...rows].find((row) => row.dataset.test === test);

    // The form values each check depends on. A result only counts while these are unchanged.
    const signature = (test) => {
        const server = [getValue('api_base_url'), getValue('api_key')];
        const reuse = isChecked('reuse_chat_api_key');
        const embeddingreuse = isChecked('embedding_reuse_chat_api_key');
        const visionreuse = isChecked('vision_reuse_api_key');
        const visionchat = isChecked('vision_use_chat_model');
        const llm = [...server, getValue('llm_provider'), getValue('chat_model'), getValue('provider_api_key')];
        const fallback = [...server, isChecked('fallback_enabled'), getValue('fallback_model')];
        const values = {
            server,
            cron: [],
            llm,
            // A structured output check tests the same model as its plain check.
            'llm_structured': llm,
            // The on/off switches count, so switching a feature back on needs its check again.
            image: [...server, isChecked('image_enabled'), getValue('image_provider'), getValue('image_model'),
                getValue('image_provider_api_key'), reuse,
                ...(reuse ? [getValue('llm_provider'), getValue('provider_api_key')] : [])],
            embedding: [...server, getValue('embedding_provider'), getValue('embedding_model'),
                getValue('embedding_provider_api_key'), embeddingreuse,
                ...(embeddingreuse ? [getValue('llm_provider'), getValue('provider_api_key')] : [])],
            // A reused vision key follows the earlier sections, so their providers and keys count.
            vision: visionchat ? [...server, isChecked('vision_enabled'), visionchat, getValue('llm_provider'),
                getValue('chat_model'), getValue('provider_api_key')] : [...server, isChecked('vision_enabled'),
                getValue('vision_provider'), getValue('vision_model'), getValue('vision_provider_api_key'), visionreuse,
                ...(visionreuse ? [getValue('llm_provider'), getValue('provider_api_key'), isChecked('image_enabled'),
                    getValue('image_provider'), getValue('image_provider_api_key'), reuse, getValue('embedding_provider'),
                    getValue('embedding_provider_api_key'), embeddingreuse] : [])],
            fallback,
            'fallback_structured': fallback,
        };
        return JSON.stringify(values[test]);
    };

    // Checks that are not required for the current values, with the message their row shows.
    const notNeeded = () => {
        const skipped = {};
        if (getValue('llm_provider') === 'ollama') {
            skipped.fallback = strings.notneeded;
        } else if (!isChecked('fallback_enabled')) {
            skipped.fallback = strings.fallbackoff;
        } else if (String(getValue('fallback_model') || '').trim() === '') {
            // No fallback model: there is no fallback to test.
            skipped.fallback = strings.fallbacknotneeded;
        }
        // The fallback's structured output check needs the fallback, for the same reasons.
        if (skipped.fallback) {
            Object.assign(skipped, {'fallback_structured': skipped.fallback});
        }
        if (!isChecked('image_enabled')) {
            // Switched off: Moodle sends a blank image model (api_client::image_model()).
            skipped.image = strings.imageoff;
        } else if (String(getValue('image_model') || '').trim() === '') {
            // No image model turns image generation off: /explain answers without an
            // illustration (the backend treats illustrations as best effort).
            skipped.image = strings.imagenotneeded;
        }
        if (getValue('embedding_provider') === '') {
            skipped.embedding = strings.embeddingnotneeded;
        }
        if (!isChecked('vision_enabled')) {
            skipped.vision = strings.visionnotneeded;
        }
        return skipped;
    };

    const requiredTests = () => {
        const skipped = notNeeded();
        return testsInScope().filter((test) => !(test in skipped));
    };

    // Rows for checks that do not apply to the settings shown (AI chat off) are hidden.
    const syncRows = () => {
        const scope = testsInScope();
        rows.forEach((row) => {
            const hidden = !scope.includes(row.dataset.test);
            row.hidden = hidden;
            // The row's Bootstrap d-flex class is display:flex !important, which overrides
            // the hidden attribute, so hide it with an inline !important as well.
            if (hidden) {
                row.style.setProperty('display', 'none', 'important');
            } else {
                row.style.removeProperty('display');
            }
        });
    };

    const passedNow = (test) => {
        const row = rowFor(test);
        return !!row && row.dataset.status === 'pass' && row.dataset.sig === signature(test);
    };

    // One summary for all rows, including results kept from an earlier run.
    const showSummary = () => {
        const counts = {pass: 0, fail: 0, skipped: 0};
        rows.forEach((row) => {
            if (!row.hidden && counts[row.dataset.status] !== undefined) {
                counts[row.dataset.status]++;
            }
        });
        const text = (strings.summary || '').replace('{pass}', counts.pass).replace('{fail}', counts.fail)
            .replace('{skipped}', counts.skipped);
        setSummary(text, counts.fail > 0);
    };

    // The values each check was last saved with: the form as it opened. The page has already
    // applied its own corrections (for example unticking a reuse option that cannot apply).
    const savedsignatures = {};
    ALL_TESTS.forEach((test) => {
        savedsignatures[test] = signature(test);
    });
    const changedSinceLoad = (test) => signature(test) !== savedsignatures[test];

    // Saving waits only for checks whose values changed; they must pass for the new values.
    const gate = initSaveGate(() => requiredTests().filter(changedSinceLoad).every(passedNow));

    // Follow AI chat and the embedding and vision providers: they decide which rows apply and which
    // checks saving waits for.
    const showSummaryIfRun = () => {
        if (results && !results.hidden) {
            showSummary();
        }
    };
    const scopeSync = () => {
        syncRows();
        showSummaryIfRun();
        gate.update();
    };
    ['enable_chat', 'embedding_provider', 'vision_provider'].forEach((name) => {
        const element = checkbox(name) || field(name);
        if (element) {
            element.addEventListener('change', scopeSync);
        }
    });
    syncRows();

    // A result for values that have since changed no longer counts: show that it needs a re-run.
    const form = button.closest('form');
    const markChanged = () => {
        let changed = false;
        rows.forEach((row) => {
            if (['pass', 'fail', 'skipped'].includes(row.dataset.status) && row.dataset.sig !== signature(row.dataset.test)) {
                setRow(row, 'idle', strings.stale);
                changed = true;
            }
        });
        if (changed) {
            showSummary();
        }
    };
    if (form) {
        form.addEventListener('input', markChanged);
        form.addEventListener('change', markChanged);
    }

    button.addEventListener('click', async() => {
        const originalLabel = button.textContent;

        // Run only what has not passed for the current values; if everything has, re-check
        // all. Any AI check needs the server check. With AI chat on the LLM is reported too
        // (the backend always tests it); with it off only the embedding check is shown.
        const required = requiredTests();
        let torun = required.filter((test) => !passedNow(test));
        if (!torun.length) {
            torun = required.slice();
        }
        if (torun.some((test) => AI_TESTS.includes(test))) {
            // The backend runs the LLM's structured output check with every LLM check.
            const companions = testsInScope().includes('llm') ? ['server', 'llm', 'llm_structured'] : ['server'];
            torun = [...new Set([...companions, ...torun])];
        }
        torun = ALL_TESTS.filter((test) => torun.includes(test));
        // The values this run tests, per check; edits made while it runs need another run.
        const sigs = {};
        torun.forEach((test) => {
            sigs[test] = signature(test);
        });

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        const spinner = document.createElement('span');
        spinner.className = 'spinner-border spinner-border-sm me-2';
        spinner.setAttribute('aria-hidden', 'true');
        button.replaceChildren(spinner, document.createTextNode(strings.running));
        // Announced once by screen readers but not shown: the button and the elapsed line
        // already say it. The result summary replaces it.
        if (summary) {
            summary.textContent = strings.running;
            summary.className = 'visually-hidden';
        }

        // The rows stay hidden until the first run.
        if (results) {
            results.hidden = false;
            results.setAttribute('aria-busy', 'true');
        }
        torun.forEach((test) => setRow(rowFor(test), 'pending', rowFor(test).dataset.testing));
        Object.entries(notNeeded()).forEach(([test, message]) => {
            const row = rowFor(test);
            if (row) {
                setRow(row, 'skipped', message);
                row.dataset.sig = '';
            }
        });
        startRunning();

        try {
            const formData = new URLSearchParams();
            formData.append('sesskey', M.cfg.sesskey);
            formData.append('config', JSON.stringify(collectConfiguration()));
            formData.append('tests', torun.join(','));

            const response = await fetch(option.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData,
            });

            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message);
            }

            // Rows that were not run keep their earlier result.
            torun.forEach((test) => {
                const row = rowFor(test);
                const outcome = result.results[test];
                if (outcome) {
                    setRow(row, outcome.status, outcome.message);
                    row.dataset.sig = sigs[test];
                } else {
                    setRow(row, 'idle', '');
                }
            });
            showSummary();
        } catch (error) {
            // The request itself failed, so this run's results are unknown: put those rows back.
            torun.forEach((test) => setRow(rowFor(test), 'idle', ''));
            setSummary(error.message, true);
        } finally {
            gate.update();
            stopRunning();
            if (results) {
                results.removeAttribute('aria-busy');
            }
            button.disabled = false;
            button.removeAttribute('aria-busy');
            button.textContent = originalLabel;
        }
    });
};
