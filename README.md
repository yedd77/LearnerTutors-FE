# LearnerTutors (`local_ragassistant`)

An AI study assistant for Moodle courses. Lecturers upload course materials; students ask
questions in a course chat and get answers grounded in those materials, plus study tools
(`/notes`, `/quiz`, `/flashcards`, `/explain`, `/studyguide`, `/exam`).

This guide covers installing and setting up the Moodle plugin. For how keys are stored and
rotated, see [SECURITY.md](SECURITY.md).

## Before you start

The plugin talks to a separate **RAG backend** service, which is set up separately and has its
own documentation. From whoever runs it, you need two things:

- **The backend URL**, for example `http://127.0.0.1:8000` (same machine as Moodle) or
  `https://rag.example.edu`.
- **The RAG API key**: the shared secret the backend expects from Moodle (at least 32
  characters). It is not an OpenAI or Gemini key, and students never see it.

Each Moodle site needs **its own backend** and its own RAG API key. Never point two Moodle
sites (for example a live site and a test site) at the same backend: they would overwrite each
other's documents and settings.

## Requirements

- Moodle 5.1 or later (developed on Moodle 5.3).
- **Cron running every minute.** Uploaded documents are indexed by background tasks; without
  cron they stay *Queued*.
- The backend URL must use **HTTPS**, unless the backend runs on the same machine as Moodle
  (`localhost`, `127.0.0.1` or `::1`).

## 1. Install the plugin

1. Copy the plugin to `public/local/ragassistant` in the Moodle code (Moodle 5.x keeps plugins
   under `public/`). Deploy only the plugin files tracked in git; the `claude-work/` folder and
   the local notes files (`CLAUDE.md`, `AGENTS.md`) are not needed.
2. Run the upgrade, either by visiting **Site administration > Notifications** or with:

   ```bash
   php admin/cli/upgrade.php --non-interactive
   ```

3. Moodle then shows a **New settings** page with the **Server API key** field. You can fill it
   in now or on the plugin settings page in the next step.

**Encryption key:** Moodle encrypts the RAG API key and any AI provider keys before saving them.
The encryption key is created automatically the first time a key is saved, in
`<moodledata>/local_ragassistant/encryption.key`. **Back this file up with moodledata**: if it is
lost, the saved keys can't be read and must be entered again. To manage it yourself instead, set
`$CFG->local_ragassistant_encryption_key` in `config.php` (or the
`LOCAL_RAGASSISTANT_ENCRYPTION_KEY` environment variable) to a base64 32-byte value; see
[SECURITY.md](SECURITY.md).

## 2. Configure the plugin

Go to **Site administration > Plugins > Local plugins > LearnerTutors**.

1. **Server API URL:** the backend URL. A fresh install points at `http://127.0.0.1:8000`;
   **change it before saving** if that is not this site's own backend.
2. **Server API key:** paste the RAG API key exactly. It is saved encrypted and the field stays
   blank afterwards; leaving it blank keeps the saved key.
3. **Enable AI chat:** tick it. While it is off, nobody can use LearnerTutors in any course,
   lecturers included, and the AI sections below are hidden.
4. Fill in the AI sections that appear:
   - **LLM configuration:** chat provider (OpenAI, Google Gemini or Ollama), model name, and
     the provider's API key (not needed for Ollama).
   - **Image generation:** provider, model and key, or tick **Reuse chat provider API key**
     when it is the same provider. Without a key, everything except generated illustrations
     still works.
   - **Text embedding:** "Use the server setting" leaves the choice to the backend. Changing the
     embedding model later re-indexes every document, which costs API usage.
   - **Vision model:** optional; describes figures in documents while they are indexed.
   - **Local LLM fallback:** optional Ollama model used when the cloud provider fails.
5. Click **Run Configuration Tests**. Each check says what it found:
   - *Application Server*: the URL is reachable and the RAG API key was accepted.
   - *Background tasks (cron)*: cron has run recently.
   - *LLM, Image, Embedding, Vision, Fallback*: each configured model answers.
6. **Save changes.** Save stays locked while a setting that a test covers has changed and that
   test has not passed. Settings no test covers, such as "Enable AI chat", save freely.

Saving does not contact the backend. Moodle sends the new AI settings to the backend on the next
chat message or document upload.

## 3. Turn it on in a course

New courses start with the chat **off**. For each course, a lecturer (any role with
`local/ragassistant:managedocuments`, by default Teacher and Manager):

1. Opens the course, then **More > LearnerTutors > Manage documents**.
2. Uploads course materials (PDF, DOCX, PPTX, TXT or Markdown, up to 20 MB and 300 pages each).
   The status goes from *Queued* to *Ready* once cron has indexed them.
3. Opens the **Chat settings** tab, ticks **Enable the LearnerTutors in this course**, and
   chooses whether students may use `/exam`. Saves.

Students (`local/ragassistant:useassistant`) then find **LearnerTutors** in the course's More
menu.

## Permissions

| Capability | Default roles | Allows |
|---|---|---|
| `local/ragassistant:useassistant` | Student, Teacher, Non-editing teacher, Manager | Using the course chat (when it is on for the course) |
| `local/ragassistant:managedocuments` | Teacher, Manager | Uploading and managing course materials, course chat settings |
| `local/ragassistant:reindexdocuments` | Manager (and site administrators) | Re-indexing documents |

The plugin settings page needs site administrator access.

## Sharing the plugin with a tester

Give testers the plugin, but **not your RAG API key**. Anyone with your key and backend URL has
full access to your backend: they could read and delete your indexed documents and replace your
AI settings. A tester's Moodle needs its own backend URL and its own RAG API key.

## Troubleshooting

| What you see | Meaning and fix |
|---|---|
| Health check: *The RAG backend rejected the request: Invalid or missing API key.* | The backend was reached but doesn't accept the key. Re-enter the RAG API key (no spaces), and check that the URL points at the backend the key belongs to. |
| Health check: *The RAG backend rejected the request: HTTP 401* (no other text) | Something in front of the backend refused the request before it got there, such as a private tunnel or a login page. Ask whoever runs the backend to make the address publicly reachable. |
| *The FastAPI URL must use HTTPS...* | The backend is on another machine but the URL starts with `http://`. Use the HTTPS address. |
| *Could not connect to the RAG backend...* | The backend is down, or the URL or port is wrong, or a firewall blocks it. |
| *Use an application API key with at least 32 characters.* | The key typed into Moodle is too short; it must be the full RAG API key. |
| Documents stay *Queued* | Cron is not running. Set up cron, or run `php admin/cli/cron.php` once to test. |
| A document shows *Failed* | The reason is shown under the status (for example a page limit). Fix the file and upload it again. |
| Students don't see LearnerTutors | "Enable AI chat" is off site-wide, or the course's Chat settings are off, or the role lacks `local/ragassistant:useassistant`. |
| Chat says *The assistant is not available right now* | Moodle can't reach the backend. Details are in the PHP error log (lines starting `local_ragassistant:`). |
| Saved keys stopped working after a server move | `<moodledata>/local_ragassistant/encryption.key` (or the configured encryption key) changed. Restore it, or re-enter the keys. |

## Updating the plugin

After deploying a new version, run `php admin/cli/upgrade.php --non-interactive` (or visit
Site administration > Notifications). Every release must raise `$plugin->version` in
`version.php`; otherwise Moodle keeps its caches and new texts or scripts may not appear. During
development, `php admin/cli/purge_caches.php` clears the caches after a change.

## Changing the RAG API key

When the backend's RAG API key changes, enter the new key in **Server API key** and save.
Chats and uploads fail until both sides match, so coordinate the change with whoever runs the
backend.
