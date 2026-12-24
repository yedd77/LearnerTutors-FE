# LearnerTutors for Moodle
LearnerTutors adds an AI study assistant to your Moodle courses.

- **Lecturers** upload their course materials (lecture notes, slides, handouts).
- **Students** open the course's LearnerTutors page and ask questions in a chat. The answers
  are based on the uploaded materials and show which document they came from.
- Students also get study tools, typed as commands in the chat:

  | Command | What it does |
  |---|---|
  | `/notes` | Makes study notes on a topic |
  | `/quiz` | Creates a practice quiz |
  | `/flashcards` | Creates flashcards |
  | `/explain` | Explains a concept step by step, with an illustration when image generation is set up |
  | `/exam` | Generates exam-style questions (lecturers can turn this off per course) |

This guide explains how to install and set up the plugin. For how API keys are protected, see
[SECURITY.md](SECURITY.md).

## What you need

**To use the plugin fully, you need a [LearnerTutors backend server](https://github.com/yedd77/LearnerTutors) and its RAG API key.** The
plugin is the Moodle side only: the backend server is a separate application that reads the
uploaded documents, searches them and talks to the AI models. Without it you can install the
plugin, but the chat and document indexing will not work.

Before you start, make sure you have:

1. **A Moodle site**, version 5.1 or later, where you are a site administrator.
2. **Moodle's cron running every minute.** Documents are processed in the background by cron.
   Most production sites already have this; see Moodle's documentation on cron if yours does not.
3. A [**LearnerTutors backend server**](https://github.com/yedd77/LearnerTutors) set up for this Moodle site, and from whoever runs it:
   - **its address (URL)**, for example `https://rag.example.edu`. If the backend runs on the
     same machine as Moodle, this can be `http://127.0.0.1:8000`. Any other address must start
     with `https://`.
   - **its RAG API key**: a long secret (at least 32 characters) that lets Moodle connect to
     the backend. Keep it private; it is not shown to students or teachers.
4. **An account with an AI provider** for the chat: an API key for **OpenAI** or **Google
   Gemini**, or an **Ollama** server (which needs no key).

Each Moodle site needs its own backend server and its own RAG API key. Do not connect two Moodle
sites (for example a live site and a test site) to the same backend, because they would
overwrite each other's documents and settings.

## Step 1: Install the plugin
1. Download LearnerTutors plugin from the [release](https://github.com/yedd77/LearnerTutors-FE/releases/tag/23122026).
2. Log in to Moodle as an administrator and go to **Site administrator > Plugins > Install Plugins
2. Drop the download the file and install the plugins.
2. Go to **Site administration > Notifications**.
   Moodle detects the new plugin; click **Upgrade Moodle database now**.

   You can also run the upgrade from the command line, in the Moodle folder:

   ```bash
   php admin/cli/upgrade.php --non-interactive
   ```

3. Moodle then shows a **New settings** page asking for the **Server API key**. You can enter
   the RAG API key there, or leave it for Step 2.

## Step 2: Connect Moodle to the backend

Go to **Site administration > Plugins > Local plugins > LearnerTutors**.

1. **Server API URL:** enter the backend address you were given.
2. **Server API key:** paste the RAG API key exactly as you received it. After saving, the
   field appears empty again; that is normal. The key is stored encrypted, and leaving the
   field empty keeps the saved key.
3. **Enable AI chat:** tick this box. While it is unticked, LearnerTutors is switched off for
   the whole site and nobody can use it, including lecturers. Ticking it shows the AI settings
   described in Step 3.

## Step 3: Choose the AI models

After ticking **Enable AI chat**, these sections appear on the same page:

| Section | Required? | What to enter | Description |
|---|---|---|---|
| **LLM configuration** | **Required** | The chat provider (OpenAI, Google Gemini or Ollama), the model name (for example `gpt-4o-mini`, `gemini-2.5-flash` or `qwen2.5:7b-instruct`), and the provider's API key. Ollama needs no key. | Main model that will proccess the retrieval and response to user
| **LLM for Image generation** | Optional | Used for the illustrations that `/explain` adds. Enter a provider, a model (for example `gpt-image-1`) and its key, or tick **Reuse chat provider API key** if it is the same provider as the chat. **Leave the model empty to turn image generation off**; `/explain` then answers without an illustration. | Model used to generate informative figure to explain user question better   |
| **Text embedding model** | Optional | How documents are made searchable. "Use the server setting" lets the backend decide, which is the simplest choice. Changing this later re-processes every document, which uses AI credits. | Model required to index extracted documents.|
| **Vision model** | Optional, off by default | Describes figures, charts and diagrams inside documents so the chat can use them. Uses more AI credits and makes processing slower. | Model used to analyzed uncaptioned image extracted from documents, uses a lot of input token thus making it quite costly. Disabling it might slightly reduce the response performance|
| **Local LLM fallback** | Optional | An Ollama model used when the main AI provider is temporarily unavailable. Leave it empty for no fallback. | Model used as a fallback if cloud provider fails or unavailable. Disabling it will return error message to user when  cloud provider is unavailable. |

## Step 4: Test and save

1. Click **Run Configuration Tests** near the bottom of the page. Each line shows a result:
   - **Application Server:** Moodle reached the backend and the RAG API key was accepted.
   - **Background tasks (cron):** Moodle's cron is running.
   - **LLM, Image, Embedding, Vision, Fallback:** each AI model you set up answered.
     Optional sections you left empty show *Not needed*.
2. Fix anything marked **Failed** (see Troubleshooting below), then run the tests again.
3. Click **Save changes**.

The **Save changes** button stays disabled while you have changed a tested setting and its test
has not passed yet. This prevents saving a configuration that would not work. Settings that are
not tested, such as **Enable AI chat**, can be saved at any time.

> Reads more details on [Model Selection](https://github.com/yedd77/LearnerTutors/blob/main/README.md#models-selection )

## Step 5: Turn it on in a course

LearnerTutors is **off in every new course** until a lecturer turns it on. For each course, a
lecturer (by default, the Teacher role):

1. Opens the course and chooses **More > LearnerTutors**, then **Manage documents**.
2. Uploads the course materials: PDF, Word (DOCX), PowerPoint (PPTX), text (TXT) or Markdown
   files, up to 20 MB and 300 pages each. Each file shows *Queued*, then *Ready* once it has
   been processed (usually within a few minutes, when cron runs).
3. Opens the **Chat settings** tab, ticks **Enable the LearnerTutors in this course**, chooses
   whether students may use `/exam`, and clicks **Save changes**.

Students then find **LearnerTutors** under **More** in the course menu.

## Who can do what

| Permission | Given by default to | Allows |
|---|---|---|
| `local/ragassistant:useassistant` | Students, teachers, managers | Using the chat in courses where it is on |
| `local/ragassistant:managedocuments` | Teachers, managers | Uploading and managing course materials, and the course's chat settings |
| `local/ragassistant:reindexdocuments` | Managers | Re-processing documents |

The plugin's site settings (Steps 2 to 4) need a site administrator. You can change these
permissions in **Site administration > Users > Permissions > Define roles**.

## Troubleshooting

| What you see | What it means and what to do |
|---|---|
| *The RAG backend rejected the request: Invalid or missing API key.* | The backend was reached but did not accept the key. Paste the RAG API key again, without spaces, and check that the URL is the backend this key belongs to. |
| *The RAG backend rejected the request: HTTP 401* (with no other text) | Something in front of the backend blocked the request before it arrived, for example a login page or a private network tunnel. Ask whoever runs the backend to make the address reachable from your Moodle server. |
| *The FastAPI URL must use HTTPS...* | The address starts with `http://` but the backend is not on the same machine as Moodle. Use the `https://` address. |
| *Could not connect to the RAG backend...* | The backend is not running, the address or port is wrong, or a firewall blocks the connection. |
| *Use an application API key with at least 32 characters.* | The key you entered is too short. Paste the complete RAG API key. |
| Documents stay *Queued* | Moodle's cron is not running. Ask your server administrator to set it up. |
| A document shows *Failed* | The reason is shown under the status, for example a page limit. Fix the file and upload it again. |
| Students do not see LearnerTutors | Check that **Enable AI chat** is ticked in the site settings, that the course's **Chat settings** are on, and that the student role has `local/ragassistant:useassistant`. |
| The chat says *The assistant is not available right now* | Moodle cannot reach the backend. Your server administrator can find details in the PHP error log, in lines starting with `local_ragassistant:`. |
| Saved keys stop working after moving Moodle to another server | Moodle's encryption key was not moved with the site (see below). Restore it, or enter the keys again. |

## Good to know

- **Encryption key:** Moodle encrypts the RAG API key and AI provider keys before saving them,
  with a key created automatically in `<moodledata>/local_ragassistant/encryption.key`.
  Include this file in your moodledata backups and copy it when you move the site; without it
  the saved keys cannot be read and must be entered again. Administrators who prefer to manage
  this key in `config.php` can do so; see [SECURITY.md](SECURITY.md).
- **Settings reach the backend on first use:** saving the settings page does not contact the
  backend. Moodle sends the new AI settings with the next chat message or document upload.
- **Changing the RAG API key:** when the backend's key changes, enter the new key in
  **Server API key** and save. Chats and uploads fail until both sides use the same key, so
  agree a time with whoever runs the backend.
- **Updating the plugin:** replace the plugin files with the new version and go to
  **Site administration > Notifications** to run the upgrade.
