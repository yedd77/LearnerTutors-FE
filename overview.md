# LearnersTutors full details

## Contents

- [LearnersTutors full details](#learnerstutors-full-details)
  - [Contents](#contents)
- [System Architecture](#system-architecture)
  - [1. Complete System Architecture Diagram](#1-complete-system-architecture-diagram)
    - [1.1 Overview](#11-overview)
    - [1.2 C4 level 1 — System context](#12-c4-level-1--system-context)
    - [1.3 C4 level 2 — Containers](#13-c4-level-2--containers)
    - [1.4 C4 level 3 — Backend components](#14-c4-level-3--backend-components)
    - [1.5 C4 level 3 — Moodle plugin components](#15-c4-level-3--moodle-plugin-components)
  - [2. Communication and Data Flow](#2-communication-and-data-flow)
    - [2.1 Connection inventory](#21-connection-inventory)
    - [2.2 Network path today](#22-network-path-today)
    - [2.3 Trust boundaries](#23-trust-boundaries)
    - [2.4 Data flow — a student sends a chat message](#24-data-flow--a-student-sends-a-chat-message)
    - [2.5 Data flow — document upload and indexing](#25-data-flow--document-upload-and-indexing)
    - [2.6 Data flow — end-to-end RAG pipeline](#26-data-flow--end-to-end-rag-pipeline)
    - [2.7 Data flow — document deletion](#27-data-flow--document-deletion)
  - [3. Components and Hosting Locations](#3-components-and-hosting-locations)
    - [3.1 Component list](#31-component-list)
    - [3.2 Main libraries](#32-main-libraries)
    - [3.3 What a target deployment must keep together](#33-what-a-target-deployment-must-keep-together)
  - [4. External Services and API Dependencies](#4-external-services-and-api-dependencies)
    - [4.1 AI providers](#41-ai-providers)
    - [4.2 Infrastructure services](#42-infrastructure-services)
    - [4.3 Internal API: Moodle → backend](#43-internal-api-moodle--backend)
  - [5. Database, Vector Database and Document Storage](#5-database-vector-database-and-document-storage)
    - [5.1 Where each kind of data lives](#51-where-each-kind-of-data-lives)
    - [5.2 Entity-relationship diagram](#52-entity-relationship-diagram)
    - [5.3 Moodle plugin tables (exact definitions from `db/install.xml`)](#53-moodle-plugin-tables-exact-definitions-from-dbinstallxml)
    - [5.4 Vector database (ChromaDB)](#54-vector-database-chromadb)
    - [5.5 Backend file stores](#55-backend-file-stores)
    - [5.6 Document storage lifecycle](#56-document-storage-lifecycle)
- [Source Code](#source-code)
  - [1. Source Code](#1-source-code)
  - [2. Moodle Plugin ZIP](#2-moodle-plugin-zip)
- [Infrastructure Requirement](#infrastructure-requirement)
  - [1. Server Specification](#1-server-specification)
  - [2. Operating system and software versions](#2-operating-system-and-software-versions)
    - [Backend servers: Azure and local Windows](#backend-servers-azure-and-local-windows)
  - [3. Python and PHP dependencies](#3-python-and-php-dependencies)
    - [Backend: Python](#backend-python)
    - [Backend: direct Python dependencies (`requirements.txt`)](#backend-direct-python-dependencies-requirementstxt)
    - [Moodle plugin: PHP](#moodle-plugin-php)
  - [4. Network ports and firewall rules](#4-network-ports-and-firewall-rules)
    - [Connections](#connections)
    - [What listens on each server](#what-listens-on-each-server)
    - [Firewall rules](#firewall-rules)
  - [5. Concurrent-user capacity](#5-concurrent-user-capacity)
    - [Summary](#summary)
    - [Load test on the Azure server (measured 24 December 2026)](#load-test-on-the-azure-server-measured-24-december-2026)
    - [What limits capacity in practice](#what-limits-capacity-in-practice)
    - [Not yet tested](#not-yet-tested)
- [LearnerTutors — Installation and Configuration](#learnertutors--installation-and-configuration)
  - [1. Installation guide for a fresh Ubuntu server](#1-installation-guide-for-a-fresh-ubuntu-server)
    - [What you need first](#what-you-need-first)
    - [Step 1 — Log in](#step-1--log-in)
    - [Step 2 — Copy and run the setup script](#step-2--copy-and-run-the-setup-script)
    - [Step 3 — Turn on HTTPS](#step-3--turn-on-https)
    - [Step 4 — Check from outside](#step-4--check-from-outside)
    - [Step 5 — Get the API key for Moodle](#step-5--get-the-api-key-for-moodle)
  - [2. Backend deployment and service configuration](#2-backend-deployment-and-service-configuration)
    - [Where things are](#where-things-are)
    - [systemd service (`/etc/systemd/system/learnertutors.service`)](#systemd-service-etcsystemdsystemlearnertutorsservice)
    - [nginx site (`/etc/nginx/sites-available/learnertutors`)](#nginx-site-etcnginxsites-availablelearnertutors)
    - [Managing the service](#managing-the-service)
    - [Updating to a new backend version](#updating-to-a-new-backend-version)
  - [3. Environment variable template (.env)](#3-environment-variable-template-env)
    - [The repository's template (`.env.example`)](#the-repositorys-template-envexample)
    - [Recommended production `.env` (as on the Azure server)](#recommended-production-env-as-on-the-azure-server)
    - [Variables in the template](#variables-in-the-template)
    - [What does *not* go in `.env`](#what-does-not-go-in-env)
  - [4. Moodle plugin configuration guide](#4-moodle-plugin-configuration-guide)
    - [Requirements](#requirements)
    - [Install the plugin](#install-the-plugin)
    - [Configure it](#configure-it)
  - [5. API endpoints and authentication](#5-api-endpoints-and-authentication)
    - [Authentication](#authentication)
    - [Endpoint index](#endpoint-index)
- [LearnerTutors — AI Models and RAG Configuration](#learnertutors--ai-models-and-rag-configuration)
  - [1. Ollama installation and configuration](#1-ollama-installation-and-configuration)
    - [Install](#install)
    - [Download and test a model](#download-and-test-a-model)
    - [No `.env` changes needed](#no-env-changes-needed)
    - [How the fallback works](#how-the-fallback-works)
  - [2. Text embedding model configuration](#2-text-embedding-model-configuration)
    - [Where it is set](#where-it-is-set)
    - [Supported providers and defaults](#supported-providers-and-defaults)
    - [Changing the embedding model](#changing-the-embedding-model)
  - [3. Vision and image generation configuration](#3-vision-and-image-generation-configuration)
    - [Image understanding (vision)](#image-understanding-vision)
    - [Image generation](#image-generation)
  - [4. Vector database configuration](#4-vector-database-configuration)
  - [5. Document indexing and retrieval process](#5-document-indexing-and-retrieval-process)
    - [Indexing (upload to searchable)](#indexing-upload-to-searchable)
    - [Retrieval (question to answer)](#retrieval-question-to-answer)
- [LearnerTutors — Security and Data Privacy](#learnertutors--security-and-data-privacy)
  - [1. API authentication and credential management](#1-api-authentication-and-credential-management)
    - [Moodle to backend](#moodle-to-backend)
    - [Where credentials are stored](#where-credentials-are-stored)
    - [Changing a credential](#changing-a-credential)
  - [2. Course-level and Moodle-site-level data isolation](#2-course-level-and-moodle-site-level-data-isolation)
    - [Course level](#course-level)
  - [3. User roles and access permissions](#3-user-roles-and-access-permissions)
    - [Capabilities (`db/access.php`)](#capabilities-dbaccessphp)
    - [Other conditions](#other-conditions)
  - [4. Data storage and retention policy](#4-data-storage-and-retention-policy)
    - [Where data is kept](#where-data-is-kept)
    - [Logs](#logs)
    - [Moodle privacy API (`classes/privacy/provider.php`)](#moodle-privacy-api-classesprivacyproviderphp)
  - [5. External AI provider data transmission details](#5-external-ai-provider-data-transmission-details)
  - [6. Document and embedding deletion mechanism](#6-document-and-embedding-deletion-mechanism)
    - [Deleting a document (teacher, **Manage Course Materials → Delete**)](#deleting-a-document-teacher-manage-course-materials--delete)
    - [Other removals](#other-removals)
    - [Not implemented](#not-implemented)
  - [7. Known security risks and limitations](#7-known-security-risks-and-limitations)

# System Architecture

## 1. Complete System Architecture Diagram

### 1.1 Overview

![Figure 1](figure/figure-1.png)

*Figure 1. High-level structure. Each connection shows the request (solid) and the response (dashed). People use only Moodle; the plugin calls the backend server-to-server; only the backend calls AI providers.*

LearnerTutors is two deployable parts plus external AI services:

1.  **Moodle plugin `local_ragassistant`** (PHP, version 0.7.0, build `2026120301`). It owns the user interface, logins, permissions, uploaded files, the document list and the chat history. It is the only part people use.
2.  **LearnerTutors backend** (Python, FastAPI). It indexes documents, searches them and calls the AI models. It has no users of its own; it trusts whoever holds the shared API key, which is Moodle.
3.  **AI providers.** OpenAI, Google Gemini and a self-hosted Ollama. Which ones are used is chosen in the Moodle admin settings.

### 1.2 C4 level 1 — System context

![Figure 2](figure/figure-2.png)

*Figure 2. C4 level 1: system context.*

| Actor | What they do | Where |
|---|---|---|
| Student | Chats with the assistant, uses `/notes`, `/quiz`, `/flashcards`, `/exam`, `/explain` | Chat page `local/ragassistant/index.php?courseid=N` |
| Lecturer | Uploads course materials and past exam papers, turns the course chat on or off, controls `/exam` usage for students | Materials page `local/ragassistant/documents.php?courseid=N` |
| Site administrator | Chooses providers and models, enters API keys, runs the Configuration Health Checks, assigns capabilities | Site administration → Plugins → Local plugins → LearnerTutors |

### 1.3 C4 level 2 — Containers

![Figure 3](figure/figure-3.png)

*Figure 3. C4 level 2: containers. Arrows show the request direction; all backend calls come from Moodle's PHP code, never from the browser.*

| Container | Technology | Stores |
|---|---|---|
| Browser UI | Moodle theme + `chat.js` (plain JavaScript) + 2 AMD modules | Nothing persistent |
| Moodle web app + plugin | PHP 8.3, Moodle 5.3, `local_ragassistant` 0.7.0 | MySQL tables `mdl_local_ragassistant_*`; files in the Moodle File API; chat history in the PHP session |
| Moodle cron | `admin/cli/cron.php` running adhoc tasks (`index_document`, `reindex_documents`) | Adhoc task queue `mdl_task_adhoc` |
| LearnerTutors backend | Python, FastAPI, uvicorn, LangGraph; **one process only** | `storage/` folder |
| Vector store | ChromaDB `PersistentClient`, embedded in the backend process | `storage/chroma/` |
| File stores | Plain files written by the backend | `storage/document_images`, `generated`, `illustrations`, `index_jobs`, `exam_blueprints`, `runtime_config.json` |

### 1.4 C4 level 3 — Backend components

![Figure 4](figure/figure-4.png)

*Figure 4. C4 level 3: backend components.*

| Package | Responsibility |
|---|---|
| `app/main.py` | Application start-up, request-ID logging middleware, `/health`, `/ready` |
| `app/security.py` | Checks the shared API key (`X-RAG-API-Key`) on every `/api/v1` route |
| `app/config.py` | Settings from environment and `.env`, plus the encrypted runtime settings pushed by Moodle |
| `app/api/` | The HTTP endpoints: `admin`, `chat`, `documents`, `document_images`, `downloads`, `illustrations` |
| `app/rag_graph/` | The LangGraph workflow that answers a chat message |
| `app/retrieval/` | ChromaDB access, hybrid (vector + keyword) search, context building |
| `app/ingestion/` | Parsing PDF/DOCX/PPTX/TXT/MD, chunking, figure extraction, vision descriptions, index jobs |
| `app/providers/` | Calls to the chat, embedding and vision models; error mapping; the Ollama fallback; configuration tests |
| `app/tools/` | Feature logic for notes, quiz, flashcards, exam papers, suggestions, illustrations |
| `app/prompts/` | Tool registry, router, prompt templates |
| `app/pdf/` | ReportLab rendering of notes and exam-paper PDFs |
| `app/common/` | Signed pending-action tokens, temporary files, maths text repair |

### 1.5 C4 level 3 — Moodle plugin components

![Figure 5](figure/figure-5.png)

*Figure 5. C4 level 3: Moodle plugin components. Every backend call goes through api_client.*

| Component | Responsibility |
|---|---|
| `index.php` + `chat.js` | Chat page and its AJAX endpoint; renders answers, sources, figures, quizzes and flashcards |
| `documents.php` | Course materials page: upload, reindex, suggestions, retrieval toggle, delete, course policy |
| `document_image.php`, `download_sheet.php`, `illustration.php` | Proxies that fetch figures, generated PDFs and `/explain` illustrations from the backend, so the browser never needs the backend URL or key. `illustration.php` serves only an image found in the user's own chat history for that course |
| `classes/local/api_client.php` | **The only HTTP client to the backend** (PHP curl) |
| `classes/local/secret_store.php` | AES-256-GCM encryption of every stored API key |
| `classes/local/course_policy.php` | Site and course switches for chat and `/exam` |
| `classes/task/index_document.php`, `reindex_documents.php` | Background (cron) tasks that send documents to the backend |
| `settings.php`, `ajax/test_configuration.php` | Admin settings and the Configuration Health Checks |
| `db/` | Tables, upgrade steps, capabilities |
| `classes/privacy/provider.php` | GDPR metadata, export and deletion |

## 2. Communication and Data Flow

### 2.1 Connection inventory

Every network connection in the system. "Direction" is who opens the connection; the reply always comes back on the same connection.

| # | From → To | Protocol and port | Authentication | Carries (request → response) | Timeout |
|---|---|---|---|---|---|
| C1 | Browser → Moodle | HTTPS, Moodle's port (local test site: `http://moodle.test`, port 80) | Moodle login session + `sesskey` | Page requests, chat questions (AJAX POST), uploads → HTML, JSON answers, figure PNGs, illustrations, PDFs | Browser default |
| C2 | Moodle (PHP) → backend | **HTTPS** (required unless the backend is loopback): Azure server on 443 (nginx → backend port 8030); local server over Tailscale | Header `X-RAG-API-Key` (≥ 32 characters); illustrations by signed link | Chat requests, document uploads (multipart), configuration sync incl. provider keys, deletes, figure/PDF/illustration downloads → JSON, PNG, PDF | Connect 5 s; chat 420 s; indexing 900 s; suggestions 240 s; connection test 10 s; PATCH 30 s |
| C3 | Moodle → MySQL | MySQL protocol, local | Moodle DB credentials (`config.php`) | Plugin tables and Moodle core tables | — |
| C4 | Moodle → moodledata | Local filesystem | OS permissions | Uploaded originals, plugin encryption key | — |
| C5 | Backend → ChromaDB | In-process (no network) | — | Vectors and metadata, reads and writes | — |
| C6 | Backend → `storage/` | Local filesystem | OS permissions | Figures, generated PDFs, illustrations, jobs, encrypted runtime config | — |
| C7 | Backend → OpenAI | HTTPS 443, `OPENAI_BASE_URL` (default `https://api.openai.com/v1`) | `Authorization: Bearer <key>` | Prompts with course excerpts, texts to embed, images → answers, vectors, descriptions, generated images | 120 s (`OPENAI_TIMEOUT_SECONDS`); image generation ≥ 180 s |
| C8 | Backend → Google Gemini | HTTPS 443 (google-genai / LangChain) | API key | Same roles as C7 | 120 s for chat (`GEMINI_TIMEOUT_SECONDS`) |
| C9 | Backend → Ollama | HTTP, `OLLAMA_BASE_URL` (default `http://127.0.0.1:11434`), same machine | None as for now | Chat, embeddings, vision; the one-time fallback for temporary cloud failures | 180 s (`OLLAMA_TIMEOUT_SECONDS`) |

### 2.2 Network path today

1. The browser loads the Moodle chat page, for example `local/ragassistant/index.php?courseid=N`.
2. Moodle's PHP code (`api_client`) opens HTTPS to the backend:
   - **Azure server:** `https://learnertutors.indonesiacentral.cloudapp.azure.com` on port 443. nginx ends HTTPS and forwards to the backend on `127.0.0.1:8030`.
   - **Local Windows server:** over the Tailscale private network to the backend on port 8030.
3. The backend handles the request and calls OpenAI (or Gemini; Ollama only on the local server).
4. The response returns along the same path, and Moodle renders it for the browser.

### 2.3 Trust boundaries

![Figure 6](figure/figure-7.png)

*Figure 6. Trust and network boundaries.*

| Boundary | What crosses it | Protection |
|---|---|---|
| Browser → Moodle | Questions, uploads, admin settings | Moodle login, capabilities, `sesskey`, parameter cleaning |
| Moodle → backend | Course and user IDs, questions, history, document bytes, **all provider API keys** (on config sync) | Shared key; HTTPS enforced by the plugin for non-loopback URLs |
| Backend → providers | Prompts containing course content, images, texts to embed | Provider keys; HTTPS for the cloud providers |

**Key consequence:** the backend has no notion of end users. It trusts the `course_id` that Moodle sends, so course isolation depends on Moodle and on keeping `RAG_API_KEY` secret.

### 2.4 Data flow — a student sends a chat message

```mermaid
sequenceDiagram
participant B as Browser<br/>chat.js
participant I as index.php<br/>(Moodle)
participant A as api_client
participant F as FastAPI<br/>app/api/chat.py
participant R as rag_graph
participant V as vector_store<br/>+ ChromaDB
participant P as providers<br/>LLM / embeddings

B->>I: 1. POST ajax=1 (question, tool_id, sesskey)
I->>I: 2. Check login, capability, course policy, tool, length
I->>A: 3. Sync settings if changed, then chat request
A->>F: 4. HTTPS POST /api/v1/chat + X-RAG-API-Key
F->>F: 5. Check key and request, build course scope
F->>R: 6. Run the chat workflow
R->>P: 7. Classify and rewrite the question
R->>V: 8. Hybrid search, filtered by course_id
V->>P: 9. Embed the query
V-->>R: 10. Candidates (vector + BM25, fused)
R->>P: 11. Grade, re-rank, generate the answer
P-->>R: 12. Answer text
R-->>F: 13. Answer, sources, figures
F-->>A: 14. JSON response
A-->>I: 15. Decoded response
I->>I: 16. Clean fields, store turn in the session, render HTML
I-->>B: 17. JSON (answer HTML, sources, figures)
B->>B: 18. Show answer, figures, maths
```

**Legend:** solid line = request / call; dashed line = response / data returned

*Figure 7. A student sends a chat message, as a sequence diagram.*

| Step | Where | What happens |
|---|---|---|
| 1 | `chat.js` | The submit handler sends `question`, `tool_id` and `sesskey` to `index.php?ajax=1` |
| 2 | `index.php` | Checks login, capability, course policy, tool whitelist, length; releases the session lock |
| 3 | `api_client` | Pushes the settings to `/api/v1/admin/config` if they changed, then posts to `/api/v1/chat` with the last 6 turns of history |
| 4 | `app/api/chat.py` | Checks the API key and request, picks the route, builds the immutable course scope (`RagContext`) |
| 5 | `app/rag_graph/` | Classify → rewrite → hybrid search limited to the course → grade → rerank → generate |
| 6 | `app/providers/` | Embeds the query, calls the chat model (one Ollama fallback on temporary failures, if configured) |
| 7 | `index.php` | Cleans every field, stores the turn in the session (max 20), renders the answer HTML |
| 8 | `chat.js` | Shows the answer, sources, figures and maths |

### 2.5 Data flow — document upload and indexing

![Figure 8](figure/figure-9.png)

*Figure 8. Document indexing pipeline: `app/api/documents.py`, `_run_index_impl` and `_index_past_exam`.*

| Step | Where | What happens |
|---|---|---|
| 1 | `documents.php` | The lecturer uploads; a row with `status = pending` is created and the file is stored in the File API |
| 2 | Moodle cron | Runs the adhoc task `index_document` |
| 3 | `api_client::index_file` | Sends the file (multipart) to `POST /api/v1/documents/index`, timeout 900 s |
| 4 | Backend | Extract text → chunk (900 characters, 150 overlap) → figures and vision descriptions (if enabled) → embeddings → ChromaDB |
| 5 | Moodle task | Writes `status = ready` and the chunk count, or `failed` with `errormessage` |

Past exam papers follow the red branch: the backend analyses their structure into a blueprint and then **deletes their chunks**, so they are never searchable.

### 2.6 Data flow — end-to-end RAG pipeline

![Figure 9](figure/figure-10.png)

*Figure 9. End-to-end RAG pipeline.*

### 2.7 Data flow — document deletion

| Step | Where | What happens |
|---|---|---|
| 1 | `documents.php` (`delete` action) | Lecturer confirms; `api_client::delete_document` sends `DELETE /api/v1/documents/{id}?course_id=N` |
| 2 | Backend `remove_document` | Cancels any running index job, then deletes the document's chunks from ChromaDB, its figures from `storage/document_images`, and any exam blueprint |
| 3 | Moodle | Deletes the stored file, the document's suggestions and the document row |

Generated PDFs and illustrations expire after 60 minutes.

## 3. Components and Hosting Locations

### 3.1 Component list

| # | Component | Technology and version | Role | Hosted | Must run with |
|---|---|---|---|---|---|
| 1 | Moodle LMS | Moodle 5.3 (Build 20261005); plugin requires 5.1+ | Users, courses, permissions, UI | Moodle's own server (the test site runs on Laragon, `http://moodle.test`) | — |
| 2 | `local_ragassistant` plugin | PHP 8.3.33; plugin 0.7.0 (`2026120301`) | Chat page, materials page, admin settings, backend client | Inside Moodle: `local/ragassistant` | Moodle |
| 3 | Moodle cron | `admin/cli/cron.php` | Runs indexing tasks | Same host as Moodle | Moodle |
| 4 | Moodle database | MySQL 8.4.3 (`mysqli`, prefix `mdl_`) | Plugin and core tables | Same host as Moodle | Moodle |
| 5 | moodledata | Filesystem | Uploaded originals, `local_ragassistant/encryption.key` | Same host as Moodle | Moodle |
| 6 | LearnerTutors backend | Python 3.12; FastAPI, uvicorn, LangGraph (versions per server in Infrastructure Requirements §2) | Indexing, retrieval, AI orchestration | **Azure VM** (Ubuntu 24.04, Indonesia Central) and a **local Windows server** | Its own `storage/` |
| 7 | ChromaDB | 1.5.9, embedded | Vector store | Inside the backend process | Backend (same process, single worker) |
| 8 | Backend file stores | Files under `storage/` | Figures, PDFs, jobs, runtime config | Backend host | Backend |
| 9 | Network access to the backend | nginx 1.24 + Let's Encrypt (Azure); Tailscale (local server) | Publishes the backend to Moodle over HTTPS / a private network | Backend host | Backend |
| 10 | Ollama | 0.40.25 | Optional local models and the fallback | Local Windows server only, `127.0.0.1:11434`; not on Azure | Backend on the same machine |
| 11 | OpenAI API | Cloud | Chat, embeddings, vision, image generation (configured today) | OpenAI cloud | — |
| 12 | Google Gemini API | Cloud | Alternative for the same roles | Google cloud | — |

### 3.2 Main libraries

Versions as installed on the Azure server.

| Library | Version | Used for |
|---|---|---|
| FastAPI / uvicorn | 0.168.4 / 0.58.0 | HTTP API |
| pydantic-settings | 2.16.4 | Validation and settings |
| LangGraph / langchain-core | 1.3.5 / 1.9.6 | Chat workflow, model clients |
| langchain-openai / -google-genai / -ollama | 1.8.11 / 4.3.7 / 1.2.0 | Provider clients |
| google-genai | 1.75.0 | Gemini embeddings and images |
| ChromaDB | 1.5.9 | Vector store |
| PyMuPDF / python-docx / python-pptx | 1.28.2 / 1.2.0 / 1.0.2 | Document parsing |
| ReportLab | 4.5.1 | PDF generation |
| cryptography | 45.0.7 | Fernet encryption of stored keys |
| PHP extensions `curl`, `openssl` | PHP 8.3 | Backend calls; key encryption in the plugin |

### 3.3 What a target deployment must keep together

- The backend, ChromaDB and `storage/` must be on **one host, as one process**. Several workers or processes on the same `storage/` are unsafe (in-memory locks, embedded Chroma).
- Moodle and the backend can be on different hosts. The backend URL must then be **HTTPS**, because the plugin refuses plain HTTP except for loopback.
- Ollama, if used, must be reachable **from the backend host**.
- One backend per Moodle site: document IDs from two sites would collide.

## 4. External Services and API Dependencies

### 4.1 AI providers

| Provider | Used for | How it is called | Configured today | Required? |
|---|---|---|---|---|
| OpenAI | Chat, embeddings, vision, image generation | LangChain `ChatOpenAI`; REST `/embeddings`; `/images/generations` at `OPENAI_BASE_URL` | Chat `gpt-6-sol`; embeddings `text-embedding-3-small`; vision `gpt-6-luna`; images `gpt-image-2.5-flare` | One of OpenAI, Gemini or Ollama is required for chat and embeddings |
| Google Gemini | Same roles | LangChain `ChatGoogleGenerativeAI`; `google-genai` embeddings (768 dims) and images | Not configured | Optional |
| Ollama | Chat, embeddings, vision; the local fallback | LangChain `ChatOllama`; REST `/api/embed` at `OLLAMA_BASE_URL` | Fallback disabled; model `qwen2.5:7b-instruct` saved | Optional; no image generation |

The model names are passed through as typed; the code has no list of allowed models. The Configuration Health Checks check whether they exist.

**Data sent to providers:** the student's question, the last 6 chat turns, retrieved course excerpts, document text when indexing (embeddings), figures when vision is on, and image prompts for `/explain`. Moodle sends the user ID to the backend (for logs and per-session caches), but the provider calls carry no user ID, name or email: nothing in `app/providers/` passes user identity to a provider.

**Keys:** entered in Moodle, encrypted there (AES-256-GCM), pushed to the backend on config sync and stored encrypted (Fernet) in `storage/runtime_config.json`.

**Retries and fallback:** no automatic retries (`max_retries=0`). Temporary failures (timeouts, connection errors, 408, 429, 5xx) trigger **one** retry on the Ollama fallback model, if a fallback model is configured. Wrong keys or models do not.

### 4.2 Infrastructure services

| Service | Purpose | Dependency | Risk |
|---|---|---|---|
| Microsoft Azure | VM, network security group and DNS name for the Azure backend | Azure for Students subscription | Stops when the credit runs out or the VM is deallocated |
| Let's Encrypt | HTTPS certificate for the Azure backend | Renewed automatically by certbot | Renewal needs port 80 open |
| Tailscale | Private network to the local Windows backend | Tailscale account and client on the backend machine | Unreachable when the PC or the Tailscale client is off |
| GitHub | Source repositories `yedd77/LearnerTutors`, `yedd77/LearnerTutors-FE` | Development and installs | Access must be transferred |

### 4.3 Internal API: Moodle → backend

Moodle depends on these backend endpoints. All under `/api/v1` need the `X-RAG-API-Key` header, except illustrations (signed link); `/health` and `/ready` need nothing.

| Method | Path | Auth | Purpose |
|---|---|---|---|
| GET | `/health` | None | Process is up |
| GET | `/ready` | None | ChromaDB opens; returns the indexed chunk count, or 503 |
| POST | `/api/v1/admin/connection-test` | Key | Moodle's connection test |
| POST | `/api/v1/admin/test-configuration` | Key | Configuration Health Checks: tests providers and models |
| GET | `/api/v1/admin/config` | Key | Read the active provider and model selection, and which keys are set (not the keys themselves) |
| POST | `/api/v1/admin/config` | Key | Save the provider settings and keys sent by Moodle |
| GET | `/api/v1/chat/tools` | Key | List the slash commands Moodle shows in its chat menu |
| POST | `/api/v1/chat` | Key | Answer a chat message or run a tool |
| POST | `/api/v1/documents/index` | Key | Index a document and wait for the result |
| POST | `/api/v1/documents/index-jobs` | Key | Start indexing in the background (202) |
| GET | `/api/v1/documents/index-jobs/{job_id}` | Key | Indexing job status |
| POST | `/api/v1/documents/suggestions` | Key | Generate suggested questions |
| POST | `/api/v1/documents/{document_id}/suggestions/{slot}` | Key | Regenerate one suggested question |
| DELETE | `/api/v1/documents/{document_id}` | Key | Delete a document's chunks and embeddings |
| PATCH | `/api/v1/documents/{document_id}/retrieval` | Key | Turn a document's use in chat on or off |
| GET | `/api/v1/document-images/diagnostics` | Key | Figure-indexing diagnostics |
| GET | `/api/v1/document-images/metrics` | Key | Figure-indexing metrics |
| POST | `/api/v1/document-images/refresh` | Key | Re-describe figures in the background (202) |
| GET | `/api/v1/document-images/{image_id}` | Key | Download a figure (Moodle proxies it to the browser) |
| GET | `/api/v1/generated-files/{file_id}` | Key | Download a generated PDF (`/notes`, `/exam`); Moodle proxies it |
| GET | `/api/v1/illustrations/{image_id}` | Signed link | `/explain` illustration; fetched by Moodle's `illustration.php` |

**21 endpoints** in total (19 under `/api/v1`, plus `/health` and `/ready`). Full schemas are in the API reference PDF and `LearnerTutors_openapi.json`.

## 5. Database, Vector Database and Document Storage

### 5.1 Where each kind of data lives

| Data | Location | Owner |
|---|---|---|
| Users, courses, enrolments, roles | Moodle core tables | Moodle |
| Uploaded originals | Moodle File API: component `local_ragassistant`, filearea `documents`, itemid = document id | Plugin |
| Document metadata and status | `mdl_local_ragassistant_documents` | Plugin |
| Course policy | `mdl_local_ragassistant_coursecfg` | Plugin |
| Starter suggestions | `mdl_local_ragassistant_suggestions` | Plugin |
| Chat history | PHP session, at most 20 turns per course; **lost at logout** | Plugin |
| Plugin secrets | `mdl_config_plugins` (`enc:v1:` values) + key file in moodledata | Plugin |
| Chunks and embeddings | `storage/chroma`, one collection per embedding model | Backend |
| Figures | `storage/document_images/<hash>/` (manifest + PNGs) | Backend |
| Generated PDFs | `storage/generated/`, 60-minute lifetime | Backend |
| Illustrations | `storage/illustrations/`, 60-minute lifetime | Backend |
| Exam blueprints | `storage/exam_blueprints/<hash>.json` | Backend |
| Index jobs | `storage/index_jobs/`, 24-hour lifetime | Backend |
| Provider settings and keys | `storage/runtime_config.json`, keys encrypted | Backend |

Moodle and the backend share **no database**. They are linked only by IDs that Moodle sends: `document_id` = `mdl_local_ragassistant_documents.id`, `course_id` = `mdl_course.id`.

### 5.2 Entity-relationship diagram

![Figure 10](figure/figure-11.png)

*Figure 10. Entity-relationship diagram: the three plugin tables (exact columns from db/install.xml) and the logical link to the backend's vector store.*

### 5.3 Moodle plugin tables (exact definitions from `db/install.xml`)

All integer IDs are `int(10)`; every column is NOT NULL unless marked "null".

**`local_ragassistant_documents`** — one row per uploaded document

| Column | Type | Default | Notes |
|---|---|---|---|
| `id` | int(10) | auto | Primary key; sent to the backend as `document_id` |
| `courseid` | int(10) | 0 | FK → `course.id` |
| `userid` | int(10) | 0 | FK → `user.id` (uploader) |
| `contextid` | int(10) | 0 | FK → `context.id` |
| `filename` | char(255) | `''` | |
| `filepath` | char(255) | `/` | |
| `fileitemid` | int(10) | 0 | File API item ID |
| `status` | char(20) | `pending` | `pending`, `processing`, `ready`, `failed` |
| `progress` | int(3) | 0 | Percent |
| `stage` | char(40) | `''` | Current indexing stage |
| `jobtype` | char(20) | `''` | |
| `errormessage` | text | null | Set when indexing fails |
| `retrievalenabled` | int(1) | 1 | "Use in chat" |
| `visibility` | char(20) | `personal` | |
| `documentrole` | char(20) | `course_material` | Or past exam paper |
| `examstructure` | text | null | Past-paper structure |
| `lecturernote` | text | null | |
| `timecreated`, `timemodified` | int(10) | 0 | |

Indexes: `course_status_idx` (courseid, status), `owner_idx` (userid), `visibility_idx` (courseid, visibility).

**`local_ragassistant_coursecfg`** — one row per course

| Column | Type | Default | Notes |
|---|---|---|---|
| `id` | int(10) | auto | Primary key |
| `courseid` | int(10) | 0 | FK → `course.id`; **unique** (`courseid_uix`) |
| `allowstudentchat` | int(1) | 0 | "Enable the AI chat in this course" (applies to everyone) |
| `allowstudentexam` | int(1) | 1 | Students may use `/exam` |
| `allowstudentupload` | int(1) | 0 | |
| `timemodified` | int(10) | 0 | |

**`local_ragassistant_suggestions`** — suggested questions per document

| Column | Type | Default | Notes |
|---|---|---|---|
| `id` | int(10) | auto | Primary key |
| `courseid` | int(10) | 0 | FK → `course.id` |
| `documentid` | int(10) | 0 | FK → `local_ragassistant_documents.id` |
| `userid` | int(10) | 0 | FK → `user.id` |
| `slot` | int(1) | 1 | Position of the suggestion |
| `suggestion` | char(500) | — | The question text |
| `status` | char(20) | `ready` | |
| `timemodified`, `timecreated` | int(10) | 0 | |

Indexes: `course_doc_idx` (courseid, documentid); `document_slot_uix` (documentid, slot), **unique**.

Local contents on 2026-12-21 (read-only query): 49 documents *ready* (48 course materials, 1 past exam) in 8 courses, 145 suggestions.

### 5.4 Vector database (ChromaDB)

| Aspect | Implementation |
|---|---|
| Mode | Embedded `PersistentClient` at `CHROMA_PATH` (default `./storage/chroma`); no separate server |
| Collections | One per embedding identity: `<prefix>_<provider>_<model>_<hash>`, cosine distance (HNSW). Figures in a companion collection with the suffix `_img` |
| Changing the embedding model | Switches to a new, empty collection. Moodle queues a reindex of all documents. Old collections stay on disk |
| Chunk record | Text, vector, and metadata `document_id`, `filename`, `course_id`, `owner_id`, `visibility`, `retrieval_enabled`, `page`, `heading`, `chunk_index` |
| Chunking | 900 characters, 150 overlap, sentence-aligned; max 2000 chunks, 300 pages, 20 MB per document |
| Search | Vector search + BM25 keyword search fused with reciprocal rank fusion (k = 60), always filtered by course |

### 5.5 Backend file stores

| Path | Content | Lifetime | Cleaned by |
|---|---|---|---|
| `storage/document_images/<hash>/` | Figure PNGs + manifest | Until the document is deleted or reindexed | Document delete / reindex |
| `storage/generated/` | Notes and exam-paper PDFs + owner record | 60 minutes | Sweeper every 300 s |
| `storage/illustrations/` | `/explain` images | 60 minutes | Sweeper every 300 s |
| `storage/exam_blueprints/` | Past-paper structure | Until the document is deleted | Document delete |
| `storage/index_jobs/` | Job records | 24 hours after finishing | Sweeper |
| `storage/runtime_config.json` | Provider settings, encrypted keys | Permanent | Overwritten on each config sync |

### 5.6 Document storage lifecycle

| Event | Moodle | Backend |
|---|---|---|
| Upload | File stored in the File API; row `status = pending`; adhoc task queued | — |
| Index | Task sets `processing`, then `ready` or `failed` | Chunks and vectors written to Chroma; figures to `storage/document_images` |
| Reindex | Same as index | Unchanged chunks reuse their old vectors; **if reindexing fails, the old vectors are gone and the document must be reindexed** |
| Disable "Use in chat" | Sets `retrievalenabled` | Sets `retrieval_enabled` on every chunk |
| Delete | File, suggestions and row deleted | Chunks, figures and blueprint deleted |
| Course restored into a new course | New course ID | Backend data does not follow; documents must be reindexed |

# Source Code

## 1. Source Code

**FE (Plugin Code)** - [Repository](https://github.com/yedd77/LearnerTutors-FE)

**BE (Server code)** - [Repository](https://github.com/yedd77/LearnerTutors)

## 2. Moodle Plugin ZIP

Zip files can be downloaded from the [release page](https://github.com/yedd77/LearnerTutors-FE/releases) on GitHub.

# Infrastructure Requirement

## 1. Server Specification

The specifications are for the LearnerTutors backend server. Moodle runs on its own server and has no extra requirements beyond a normal Moodle site.

| Resource | Minimum (tested) | Recommended for production | Notes |
|---|---|---|---|
| CPU | 2 vCPU, burstable (Azure B2als_v2, AMD EPYC 7763) | 2 vCPU, not burstable (e.g. Azure D2as_v5) | Burstable VMs guarantee only 30% of their CPUs; a long busy day can use up the CPU credits |
| RAM | 4 GB, plus 2 GB swap | 8 GB | The backend used about 0.8 GB with one course indexed; indexing large PDFs and more courses need headroom |
| GPU | **None** | None | All AI runs at OpenAI or Gemini. Needed only if Ollama is added (then an NVIDIA GPU with 12–16 GB of video memory) |
| Storage | 30 GB SSD | 64 GB SSD | Used now: 5.6 GB in total (Python packages 0.7 GB, backend data 34 MB). ChromaDB needs an SSD |
| Network | Outbound HTTPS to the AI provider, inbound HTTPS from Moodle | Same | About 600–900 small API calls a minute at 80 active students |

-  **Minimum** - The configuration passed the load test.
-  **Recommended** - Estimated specification based on the load test, with margin added for heavy use (indexing during busy periods, `/notes` and `/exam`).

## 2. Operating system and software versions

### Backend servers: Azure and local Windows

| Component | Azure server | Local Windows server |
|---|---|---|
| Operating system | Ubuntu Server 24.04.5 LTS (kernel 7.0.0-1020-azure) | Windows 11 Pro (10.0.26300) |
| CPU | 2 vCPU, burstable (AMD EPYC 7763) | Intel Core i3-12100F, 4 cores |
| RAM | 4 GB, plus 2 GB swap | 31.8 GB |
| GPU | None | NVIDIA GeForce RTX 5060 Ti |
| Storage | 30 GB SSD (5.6 GB used) | 476 GB (255 GB used, 221 GB free) |
| Backend code | Git commit `aabc3ca` (22 Dec 2026) | Git commit `6c26386` (23 Dec 2026) |
| Python | 3.12.3 (Ubuntu package) | 3.12.8 (python.org), in `C:\laragon\www\LearnerTutors\.venv` |
| Application server | uvicorn 0.58.0, 1 worker | uvicorn 0.54.0, 1 worker |
| Listens on | `127.0.0.1:8030` (local only) | `0.0.0.0:8030` (every network the PC is on) |
| Web framework | FastAPI 0.168.4 | FastAPI 0.162.0 |
| Vector database | ChromaDB 1.5.9, embedded | ChromaDB 1.5.9, embedded |
| HTTPS in front | nginx 1.24.0 with a Let's Encrypt certificate (certbot 2.9.0) | None; plain HTTP to the backend (Laragon's Apache on 80/443 is not in front of it) |
| How it starts | systemd 255 service `learnertutors`: at boot, restarts on failure, memory capped at 3 GB | By hand in a terminal; no service or scheduled task |
| Mode (`APP_ENV`) | `production` (`/docs` hidden) | `development` (`/docs` visible) |
| Retrieval threads | 8 | 64 (code default) |
| Max upload | 20 MB | 20 MB |
| Ollama (local LLM) | Not installed | 0.40.25 on `127.0.0.1:11434`, uses the GPU |
| Reached from Moodle by | Public HTTPS address (`*.cloudapp.azure.com`) | Tailscale private network |

## 3. Python and PHP dependencies

### Backend: Python

| Requirement | Azure server | Local Windows server |
|---|---|---|
| Python | 3.12.3 | 3.12.8 |
| Supported Python | 3.12 (tested); backend tests also pass on 3.13 | |
| Virtual environment | `/opt/learnertutors/venv` | `C:\laragon\www\LearnerTutors\.venv` |
| Installed packages in total | 128 | Not collected |

**Install** (from the backend folder, inside the virtual environment):

```bash
pip install -r requirements.txt
```

### Backend: direct Python dependencies (`requirements.txt`)

"—" means the version wasn't collected on that machine.

| Package | Required range | Azure | Local | Licence | Used for |
|---|---|---|---|---|---|
| fastapi | ≥0.115, <1.0 | 0.168.4 | 0.162.0 | MIT | HTTP API |
| uvicorn[standard] | ≥0.30, <1.0 | 0.58.0 | 0.54.0 | BSD-3-Clause | Application server |
| python-multipart | ≥0.0.12, <1.0 | 0.0.37 | — | Apache-2.0 | File uploads |
| pydantic-settings | ≥2.6, <3.0 | 2.16.4 | — | MIT | Settings from `.env` |
| python-dotenv | ≥1.0, <2.0 | 1.2.4 | — | BSD-3-Clause | Reading `.env` |
| chromadb | ≥0.6, <2.0 | 1.5.9 | 1.5.9 | Apache-2.0 | Vector database |
| langgraph | ≥1.2, <2.0 | 1.3.5 | 1.2.19 | MIT | Chat workflow |
| langchain-core | ≥1.7, <2.0 | 1.9.6 | — | MIT | AI model interface |
| langchain-openai | ≥1.1, <2.0 | 1.8.11 | — | MIT | OpenAI client |
| langchain-google-genai | ≥4.3, <5.0 | 4.3.7 | — | MIT | Gemini client |
| langchain-ollama | ≥1.1, <2.0 | 1.2.0 | — | MIT | Ollama client (optional provider) |
| google-genai | ≥1.0, <2.0 | 1.75.0 | — | Apache-2.0 | Gemini embeddings and images |
| requests | ≥2.32, <3.0 | 2.34.2 | — | Apache-2.0 | HTTP calls (embeddings) |
| httpx | ≥0.27, <1.0 | 0.29.0 | — | BSD-3-Clause | HTTP calls |
| cryptography | ≥42.0, <46.0 | 45.0.7 | — | Apache-2.0 or BSD-3-Clause | Encrypting stored API keys |
| pymupdf | ≥1.24, <2.0 | 1.28.2 | 1.28.2 | **AGPL-3.0 or commercial** | Reading PDFs, extracting figures |
| python-docx | ≥1.1, <2.0 | 1.2.0 | — | MIT | Reading Word files |
| python-pptx | ≥1.0, <2.0 | 1.0.2 | — | MIT | Reading PowerPoint files |
| reportlab | ≥4.2, <5.0 | 4.5.1 | — | BSD | Creating `/notes` and `/exam` PDFs |

**Indirect packages:** these 19 pull in further packages (128 installed on Azure in total). They include `onnxruntime` 1.32.0, which ChromaDB installs; it is the CPU version and doesn't need a GPU.

**Licence note:** PyMuPDF is AGPL-3.0 unless a commercial licence is bought from Artifex. If the backend is offered as a network service and kept closed-source, IMU should check this with its legal or IT team. All other direct dependencies use permissive licences (MIT, BSD, Apache-2.0).

### Moodle plugin: PHP

| Requirement | Needed | Tested with | Used for |
|---|---|---|---|
| Moodle | 5.1 or later (`requires = 2025100600`) | 5.3 (Build 20261005) | Host platform |
| PHP | Whatever the Moodle version requires | 8.3.33 | |
| PHP extension **curl** | Yes | Loaded | All calls from Moodle to the backend (`classes/local/api_client.php`) |
| PHP extension **openssl** | Yes | Loaded | AES-256-GCM encryption of stored API keys (`classes/local/secret_store.php`) |
| PHP extension **json** | Yes | Built into PHP 8 | Request and response bodies |
| Database | Any database Moodle supports | MySQL 8.4.3 | Plugin tables, through Moodle's database API |

The plugin bundles **no third-party PHP or JavaScript libraries** (no `vendor/`, `composer.json`, `package.json` or `thirdpartylibs.xml`). Nothing needs installing with Composer or npm.

## 4. Network ports and firewall rules

### Connections

| From | To | Azure server | Local Windows server | Purpose |
|---|---|---|---|---|
| Users' browsers | Moodle | 443 HTTPS | 443 HTTPS | Normal Moodle use. Browsers never contact the backend: figures, PDFs and illustrations come through Moodle |
| Moodle server | Backend | 443 HTTPS, public address `*.cloudapp.azure.com` | Tailscale private network | All API calls, with the `X-RAG-API-Key` header. The plugin refuses plain HTTP except to localhost |
| Backend | `api.openai.com` | 443 HTTPS outbound | 443 HTTPS outbound | Chat, embeddings, vision, images (if OpenAI is used) |
| Backend | `generativelanguage.googleapis.com` | 443 HTTPS outbound | 443 HTTPS outbound | Same roles (if Gemini is used) |
| Backend | Ollama | Not used | `127.0.0.1:11434`, same machine | Local models. Ollama has no authentication, so it must stay local |
| Backend | Let's Encrypt | 443 outbound (certbot) | Not used | Certificate renewal |
| Backend | GitHub and package mirrors | 443 outbound | 443 outbound | Installs and updates |
| Administrator | Backend | 22 SSH, from the administrator's IP only | Local login on the PC | Administration |

### What listens on each server

| Port | Azure server | Local Windows server |
|---|---|---|
| 22 | SSH (`0.0.0.0`), allowed only from the administrator's IP | — |
| 80 | nginx: redirects to HTTPS, certificate checks | Apache (Laragon), for the local Moodle |
| 443 | nginx: HTTPS, forwards to the backend | Apache (Laragon), for the local Moodle; **and** Tailscale on the Tailscale address only |
| 8030 | uvicorn (backend) on **`127.0.0.1` only** | uvicorn (backend) on **`0.0.0.0`**: every network the PC is connected to, plain HTTP |
| 11434 | — | Ollama on `127.0.0.1` only |

ChromaDB has no port on either server: it runs inside the backend process.

### Firewall rules

**Azure server** (Azure network security group):

| Direction | Port | Source | Action |
|---|---|---|---|
| Inbound | 22 (SSH) | The administrator's public IP only | Allow |
| Inbound | 443 (HTTPS) | Any (restrict to Moodle's outgoing IP once known) | Allow |
| Inbound | 80 (HTTP) | Any | Allow (redirect and certificate renewal) |
| Inbound | everything else | Any | Deny (Azure default) |
| Outbound | all | — | Allow (Azure default) |

**Local Windows server:** the Windows Firewall rules weren't collected. Port 8030 should be allowed only on the Tailscale interface, and port 11434 never opened.

## 5. Concurrent-user capacity

### Summary

| | Azure server | Local Windows server |
|---|---|---|
| Hardware | 2 vCPU burstable, 4 GB, no GPU | 4 cores (i3-12100F), 31.8 GB, RTX 5060 Ti |
| Load-tested? | **Yes**, 24 December 2026 | **No** |
| Capacity with OpenAI or Gemini | **At least 80 active students** (measured; maximum not reached) | Estimated **at least the same as Azure**: more CPU and memory, and the waiting is on the AI provider either way |
| Capacity with Ollama (local model) | Not available | Estimated **a few simultaneous answers** at most: the GPU answers one request at a time, so others queue. Suitable as a fallback, not for a whole class |
| Main limit | AI provider rate limits and cost; CPU credits on long busy days | AI provider rate limits and cost; availability of a single PC (power, restarts, network) |

"Estimated" means it follows from the hardware and from the Azure test, not from a test on that machine.

### Load test on the Azure server (measured 24 December 2026)

| Setting | Value |
|---|---|
| Server | Azure B2als_v2 (2 vCPU, 4 GB), Indonesia Central |
| AI provider and model | OpenAI, chat model `gpt-6-luna`, embeddings `text-embedding-3-small` |
| Course | One course with 6 indexed documents (223 text chunks) |
| Simulated behaviour | Each student asks a question, reads for 30–90 s, asks again; mostly normal questions with chat history, some `/quiz` and `/flashcards`; `/notes` and `/exam` off |
| Method | Binary search starting at 80 students: 90 s warm-up, then 3 measured minutes. Pass = median ≤ 20 s, 95% ≤ 40 s, failures ≤ 2% |

| Result at 80 active students | Value |
|---|---|
| Typical (median) answer time | 11 s |
| 95% of answers within | 18 s |
| Slowest answer | 28 s |
| Failures | 0 of 196 |
| Questions arriving | about 1 per second |
| Questions being answered at the same moment | about 12–15 |
| Server CPU load | peak 0.57 of 2 CPUs |
| Server memory | about 1.3 GB used of 4 GB; no swap used |
| OpenAI calls | 2,685 for 295 answers, about **9 per question** (1 answer, about 6 relevance checks, 2 embeddings); no failed calls |

**"80 active students" doesn't mean 80 people pressing Send in the same second.** It means 80 people using the chat at once, each reading for 30–90 seconds between questions. At any moment, about 12–15 questions were being answered.

**Conclusion:** the minimum server supports **at least 80 students actively chatting at the same time**. The server was far from its limits: almost all of the answer time is spent waiting for OpenAI.

### What limits capacity in practice

1.  **The AI provider account.** About 9 API calls per question means roughly 600–900 calls a minute at 80 active students. The account's rate limits and budget will likely set the limit before the server does.
2.  **CPU credits** on a burstable VM during long busy periods (Azure only).
3.  **Heavier use:** `/notes` and `/exam` make several model calls and build a PDF; indexing large documents during class uses the CPU.
4.  **The Moodle server's** own limits (PHP workers, database), which the test didn't include.
5.  **On the local server, Ollama:** if the cloud provider fails and the fallback switches to Ollama, every answer goes through one GPU, and answers slow down sharply.

### Not yet tested

- The actual maximum above 80 students.
- Any load test on the local Windows server, with OpenAI or with Ollama.
- 80 students all sending a question in the same second (burst).
- Chat while a large document is being indexed.
- `/notes`, `/exam` and `/explain` under load.
- Several hours of continuous use.
- The whole path through Moodle.

# LearnerTutors — Installation and Configuration

## 1. Installation guide for a fresh Ubuntu server

### What you need first

| Item | Value used on the test server |
|---|---|
| Server | Ubuntu Server 24.04 LTS, 64-bit; at least 2 vCPU, 4 GB RAM, 30 GB SSD (see Infrastructure Requirement) |
| A DNS name pointing at the server's public IP | `learnertutors.indonesiacentral.cloudapp.azure.com` (Azure's free DNS label) |
| Firewall | Inbound 22 from the administrator's IP only; inbound 80 and 443 from anywhere (or 443 from Moodle's IP only) |
| SSH access | A user with `sudo` (Azure: `azureuser` with an SSH key) |
| An email address | For Let's Encrypt certificate expiry warnings |
| An AI provider API key | OpenAI or Gemini. Entered later **in Moodle**, not on the server |

### Step 1 — Log in

From the administrator's PC (Windows PowerShell):

```powershell
ssh -i "C:\path\to\server_key.pem" azureuser@<server-ip>
```

### Step 2 — Copy and run the setup script

The script `setup_backend.sh` does steps 2a–2h below in one go and is safe to run again. Copy it to the server and run it:

```powershell
scp -i "C:\path\to\server_key.pem" setup_backend.sh azureuser@<server-ip>:~/
```

```bash
sudo bash ~/setup_backend.sh
```

Before running it on a new server, edit the variables at the top: `DOMAIN` (your DNS name), and if needed `APP_USER`, `APP_DIR`, `REPO` and `PORT`.

What it does, in order:

| Step | What happens | Commands (as in the script) |
|---|---|---|
| 2a. System packages | Updates Ubuntu and installs Python, build tools, git, nginx and certbot | `apt-get update -y`, `apt-get upgrade -y`, `apt-get install -y python3-venv python3-dev build-essential git nginx certbot python3-certbot-nginx` |
| 2b. Swap | Adds a 2 GB swap file as a memory safety margin, and makes it permanent in `/etc/fstab` | `fallocate -l 2G /swapfile`, `mkswap`, `swapon` |
| 2c. Service user | Creates a system user `learnertutors` with no login shell, home `/opt/learnertutors` | `useradd --system --create-home --home-dir /opt/learnertutors --shell /usr/sbin/nologin learnertutors` |
| 2d. Code | Clones the backend repository to `/opt/learnertutors/app` (or pulls if it is already there) | `git clone https://github.com/yedd77/LearnerTutors.git /opt/learnertutors/app` |
| 2e. Python | Creates a virtual environment at `/opt/learnertutors/venv` and installs the dependencies | `python3 -m venv /opt/learnertutors/venv`, `pip install -r requirements.txt` |
| 2f. `.env` | Writes `/opt/learnertutors/app/.env` with two newly generated secrets, readable only by the service user (`chmod 600`). Never overwrites an existing `.env` | See [section 3](#3-environment-variable-template-env) |
| 2g. Service | Installs and starts the systemd service `learnertutors` | See [section 2](#2-backend-deployment-and-service-configuration) |
| 2h. nginx | Sets up nginx on port 80 forwarding to the backend, removes the default site, checks and reloads nginx | See [section 2](#2-backend-deployment-and-service-configuration) |

At the end it checks the backend. The last lines should be:

```
active
{"status":"ok","service":"RAG Assistant API","environment":"production"}
{"status":"ok","service":"RAG Assistant API","environment":"production"}
Done. Next: HTTPS with certbot (asks you to accept Let's Encrypt terms).
```

### Step 3 — Turn on HTTPS

```bash
sudo certbot --nginx -d <your-dns-name> --redirect
```

Certbot asks for an email address and for acceptance of the Let's Encrypt terms. It gets a free certificate, adds HTTPS (port 443) to the nginx site, makes port 80 redirect to HTTPS, and installs a timer that renews the certificate automatically.

### Step 4 — Check from outside

Open in a browser:

```
https://<your-dns-name>/health
```

Expected: `{"status":"ok","service":"RAG Assistant API","environment":"production"}` with a valid padlock.

### Step 5 — Get the API key for Moodle

```bash
sudo grep RAG_API_KEY /opt/learnertutors/app/.env
```

Copy the value after `RAG_API_KEY=` straight into Moodle (section 4). Don't paste it into email, chat or documents.

---

## 2. Backend deployment and service configuration

### Where things are

| What | Location |
|---|---|
| Code (Git checkout) | `/opt/learnertutors/app` |
| Python virtual environment | `/opt/learnertutors/venv` |
| Settings and secrets | `/opt/learnertutors/app/.env` (owner `learnertutors`, mode 600) |
| Data: ChromaDB, figures, generated PDFs, runtime configuration | `/opt/learnertutors/app/storage/` — **this is what to back up** |
| Provider keys sent by Moodle (encrypted) | `/opt/learnertutors/app/storage/runtime_config.json` |
| systemd service | `/etc/systemd/system/learnertutors.service` |
| nginx site | `/etc/nginx/sites-available/learnertutors` (linked from `sites-enabled`) |

### systemd service (`/etc/systemd/system/learnertutors.service`)

```ini
[Unit]
Description=LearnerTutors RAG backend (FastAPI/uvicorn)
After=network-online.target
Wants=network-online.target

[Service]
User=learnertutors
Group=learnertutors
WorkingDirectory=/opt/learnertutors/app
# One worker only: ChromaDB is embedded and the backend keeps locks and jobs in memory.
ExecStart=/opt/learnertutors/venv/bin/uvicorn app.main:app --host 127.0.0.1 --port 8030 --workers 1 --proxy-headers --forwarded-allow-ips 127.0.0.1 --timeout-keep-alive 75
Restart=always
RestartSec=5
MemoryMax=3G
NoNewPrivileges=true
PrivateTmp=true
ProtectSystem=full
ProtectHome=true

[Install]
WantedBy=multi-user.target
```

| Setting | Why |
|---|---|
| `--host 127.0.0.1` | The backend is reachable only from the server itself; nginx is the only way in |
| `--workers 1` | **Required.** ChromaDB is opened directly from disk and indexing jobs, locks and caches live in process memory. More workers would corrupt data. The backend README says the same |
| `--proxy-headers --forwarded-allow-ips 127.0.0.1` | Trust the client address that nginx passes on, so logs show real IPs |
| `Restart=always`, `RestartSec=5` | Restart automatically 5 s after a crash |
| `MemoryMax=3G` | Stop the backend from using all memory on a 4 GB server |
| `NoNewPrivileges`, `PrivateTmp`, `ProtectSystem=full`, `ProtectHome` | Standard systemd hardening |

### nginx site (`/etc/nginx/sites-available/learnertutors`)

As written by the setup script; certbot then adds the `listen 443 ssl` and certificate lines and the HTTP-to-HTTPS redirect.

```nginx
server {
    listen 80;
    server_name <your-dns-name>;

    client_max_body_size 25m;          # MAX_UPLOAD_MB=20 plus form overhead

    location / {
        proxy_pass http://127.0.0.1:8030;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_connect_timeout 10s;
        proxy_send_timeout 900s;       # indexing a large document can take up to ~15 minutes
        proxy_read_timeout 900s;
        proxy_request_buffering off;
    }
}
```

If `MAX_UPLOAD_MB` is raised in `.env`, raise `client_max_body_size` to match.

### Managing the service

| Task | Command |
|---|---|
| Status | `systemctl status learnertutors` |
| Start / stop / restart | `sudo systemctl start learnertutors` / `stop` / `restart` |
| Apply an nginx change | `sudo nginx -t`, then `sudo systemctl reload nginx` |

### Updating to a new backend version

```bash
sudo -u learnertutors git -C /opt/learnertutors/app pull
sudo -u learnertutors /opt/learnertutors/venv/bin/pip install -r /opt/learnertutors/app/requirements.txt
sudo systemctl restart learnertutors
curl -s http://127.0.0.1:8030/health
```

The `pip install` line is needed only when `requirements.txt` changed. `storage/` and `.env` are not in Git, so pulling never touches data or secrets.

---

## 3. Environment variable template (.env)

### The repository's template (`.env.example`)

```ini
APP_NAME=RAG Assistant API
APP_ENV=development
LOG_LEVEL=INFO
RETRIEVAL_WORKERS=64
# Fernet key that encrypts provider API keys in storage/runtime_config.json. Generate with:
# python -c "from cryptography.fernet import Fernet; print(Fernet.generate_key().decode())"
RUNTIME_CONFIG_ENCRYPTION_KEY=
# Shared secret Moodle sends as X-RAG-API-Key (at least 32 characters). Generate with:
# python -c "import secrets; print(secrets.token_urlsafe(32))"
RAG_API_KEY=
MAX_UPLOAD_MB=20

# Eval
#RAG_ENDPOINT=/api/v1/chat
#RAG_COURSE_ID=3
#RAG_USER_ID=2
```

### Recommended production `.env` (as on the Azure server)

```ini
APP_NAME=RAG Assistant API
APP_ENV=production
LOG_LEVEL=INFO
RETRIEVAL_WORKERS=8
INDEXING_WORKERS=1
MAX_UPLOAD_MB=20
RAG_API_KEY=<generated: at least 32 characters>
RUNTIME_CONFIG_ENCRYPTION_KEY=<generated Fernet key>
```

Generate the two secrets on the server itself (the setup script does this):

```bash
/opt/learnertutors/venv/bin/python -c "import secrets; print(secrets.token_urlsafe(48))"
/opt/learnertutors/venv/bin/python -c "from cryptography.fernet import Fernet; print(Fernet.generate_key().decode())"
```

### Variables in the template

| Variable | Required? | What it does |
|---|---|---|
| `RAG_API_KEY` | **Yes** | Shared secret Moodle sends in the `X-RAG-API-Key` header. At least 32 characters, or every protected request returns 503 |
| `RUNTIME_CONFIG_ENCRYPTION_KEY` | **Yes** | Encrypts the provider API keys Moodle sends, in `storage/runtime_config.json`. If it changes, re-save the plugin settings in Moodle |
| `APP_ENV` | Use `production` on a server | `production` hides `/docs` and `/openapi.json` |
| `APP_NAME` | No | Name shown by `/health` |
| `LOG_LEVEL` | No | `INFO` normally; `DEBUG` for troubleshooting |
| `RETRIEVAL_WORKERS` | No | Search threads (default 64; 8 is enough on 2 vCPU) |
| `INDEXING_WORKERS` | No | Documents indexed at the same time (default 1) |
| `MAX_UPLOAD_MB` | No | Largest file accepted (default 20). Keep nginx's `client_max_body_size` above it |
| `RAG_ENDPOINT`, `RAG_COURSE_ID`, `RAG_USER_ID` | No | Commented out; used only by the evaluation scripts |

### What does *not* go in `.env`

**The AI provider settings and keys** (provider, chat model, embedding model, vision and image models, and their API keys) are set **in Moodle**. When the administrator saves the plugin settings, Moodle sends them to the backend (`POST /api/v1/admin/config`), which stores them encrypted in `storage/runtime_config.json`. They are not needed in `.env`. A fresh backend therefore has no provider key until Moodle saves its settings to it.

---

## 4. Moodle plugin configuration guide

### Requirements

| | |
|---|---|
| Moodle | 5.1 or later (`requires = 2025100600`); tested on 5.3 |
| PHP extensions | `curl`, `openssl` (standard in Moodle) |
| Moodle cron | Must run every minute: document indexing runs as background tasks |
| Plugin | `local_ragassistant` 0.7.0 (`2026120301`), maturity ALPHA |

### Install the plugin

Either:
- **ZIP:** *Site administration → Plugins → Install plugins*, upload the ZIP (it must contain a single folder `ragassistant/`), and follow the prompts; or
- **Files:** copy the plugin folder to `<moodle>/local/ragassistant` (on Moodle 5.x with the `public` folder layout: `<moodle>/public/local/ragassistant`), then visit *Site administration → Notifications* to run the upgrade.

After an upgrade, purge caches: *Site administration → Development → Purge caches*.

### Configure it

Go to **Site administration → Plugins → Local plugins → LearnerTutors** (direct link: `/admin/settings.php?section=local_ragassistant_settings`).

| Section | Setting (as labelled) | Internal name | What to enter |
|---|---|---|---|
| Plugin settings | **Server API URL** | `api_base_url` | The backend address, e.g. `https://<your-dns-name>`, no slash at the end. Must be HTTPS unless it is localhost |
| | **Server API key** | `api_key` | The `RAG_API_KEY` from the server's `.env`. Stored encrypted |
| | **Enable AI chat** | `enable_chat` | Ticked. When unticked, the other settings are hidden |
| LLM | **LLM provider** | `llm_provider` | OpenAI, Google Gemini or Ollama |
| | **LLM model** | `chat_model` | The chat model name, e.g. the one used in testing |
| | **LLM API key** | `provider_api_key` | The provider's API key (hidden for Ollama) |
| Image generation | **Enable image generation** | `image_enabled` | Needed for `/explain` illustrations |
| | **LLM for Image provider** / **Image generation model** | `image_provider` / `image_model` | OpenAI or Gemini, and the image model |
| | Reuse the chat API key, or a separate key | `reuse_chat_api_key` / `image_provider_api_key` | |
| Text embedding | **Text embedding provider** / **Text embedding model** | `embedding_provider` / `embedding_model` | OpenAI, Gemini, Ollama, or "server default". **Don't change it once documents are indexed**: existing documents would have to be reindexed |
| | Reuse the chat API key, or a separate key | `embedding_reuse_chat_api_key` / `embedding_provider_api_key` | |
| Image understanding | **Enable image understanding** | `vision_enabled` | Describes figures in uploaded documents |
| | **Use the chat model**, or a separate provider, model and key | `vision_use_chat_model`, `vision_provider`, `vision_model`, `vision_reuse_api_key`, `vision_provider_api_key` | Changing these offers to reindex figures |
| Local LLM fallback | **Enable local LLM fallback** / **Fallback model** | `fallback_enabled` / `fallback_model` | Uses Ollama when the cloud provider has a temporary failure. Ticked by default, but only active when a fallback model is entered; leave the model blank on a server without Ollama |
| Configuration Health Checks | (buttons) | — | Runs live checks of the backend and each provider |

Then:

1. Run the **Configuration Health Checks**. All checks must pass (or be skipped for switched-off features) **before Save changes works**.
2. Click **Save changes**. This also sends the provider settings and keys to the backend.
3. **On a new or replaced backend, save again even if nothing changed**: Moodle only sends the provider settings when it saves, and a fresh backend has none. Re-entering the provider key and saving is the reliable way.

---

## 5. API endpoints and authentication

### Authentication

| Mechanism | Where | How it works |
|---|---|---|
| **Shared API key** | All `/api/v1/*` routes except illustrations | Moodle sends the header `X-RAG-API-Key: <RAG_API_KEY>`. The backend compares it in constant time (`app/security.py`). Missing or wrong key → **401** `Invalid or missing API key.` Server key missing or shorter than 32 characters → **503** |
| **Signed, expiring link** | `GET /api/v1/illustrations/{image_id}` | Needs `expires` and a 64-character `signature` in the query string; no API key. Moodle's `illustration.php` fetches the image with this link and passes it to the browser; the link itself never reaches the browser. Links expire after `ILLUSTRATION_TTL_MINUTES` (60) |
| **None** | `/health`, `/ready` | Public status checks; they reveal no data |

The API key authenticates **the Moodle server, not the user**. Moodle decides which user may do what (capabilities, course enrolment) and passes `course_id` and `user_id` in each request; the backend trusts them. Anyone with the API key can therefore act for any course or user, so keep it secret and send it only over HTTPS.

In `APP_ENV=production`, the interactive API documentation (`/docs`, `/openapi.json`) is switched off. In development it is at `http://127.0.0.1:8030/docs`.

### Endpoint index

The full list of 21 endpoints, with their authentication and purpose, is in System Architecture §4.3.

# LearnerTutors — AI Models and RAG Configuration

## 1. Ollama installation and configuration

Ollama runs open-weight models on the backend's own machine. LearnerTutors can use it in three ways:

| Use | Where it is set (Moodle plugin settings) |
|---|---|
| Main chat model | **LLM provider** = Ollama, **LLM model** = the Ollama model name |
| Local fallback when the cloud provider has a temporary failure | **Enable local LLM fallback** ticked, **Fallback model** = the Ollama model name |
| Text embeddings | **Text embedding provider** = Ollama, **Text embedding model** = e.g. `nomic-embed-text` |

> **A GPU is required when an Ollama model is used.** Ollama models run on the backend machine itself. Without a suitable NVIDIA GPU they fall back to the CPU, and answers become too slow for students to use. Check each model's hardware requirements in the [Ollama model library](https://ollama.com/library) before choosing it. The local Windows server has an NVIDIA GeForce RTX 5060 Ti for this; the Azure server has no GPU and doesn't run Ollama. If only OpenAI or Gemini are used, no GPU is needed.

### Install

On Windows (as in the backend README):

1. Download the installer from <https://ollama.com/download> and run it.
2. Check it in PowerShell:

```powershell
ollama --version
```

On Ubuntu, use the Linux install command on the same download page.

### Download and test a model

```powershell
ollama pull <model-name>:<tag>
ollama list
ollama run <model-name>:<tag>
```

Type a test prompt; `/bye` exits. Example: `ollama pull qwen3:8b`.

Self-hosted models listed as tested in the backend README:

| Model | Model ID | Role |
|---|---|---|
| Qwen3 8B | `qwen3:8b` | Chat (LLM) |
| Qwen2.5 7B | `qwen2.5:7b` | Chat (LLM) |
| Qwen3 1.7B | `qwen3:1.7b` | Chat (LLM) |
| Nomic Embed Text | `nomic-embed-text:latest` | Text embedding |

A chat model must support **structured (JSON) output** and should have a context window of **at least 16K tokens**; smaller windows can fail or silently drop context (backend README, "Models selection").

### No `.env` changes needed

Once a model is pulled, configure it **only in the Moodle plugin settings** (table above): the model names are sent to the backend when the settings are saved. The backend reaches Ollama at `http://127.0.0.1:11434` by default, so nothing needs adding to `.env` when Ollama runs on the same machine as the backend.

Only these cases need a `.env` line (then restart the backend):

| Variable | Default | When to set it |
|---|---|---|
| `OLLAMA_BASE_URL` | `http://127.0.0.1:11434` | Ollama runs at another address or port |
| `OLLAMA_TIMEOUT_SECONDS` | `180` | A slow model needs longer per call |

Ollama has **no authentication**. Keep it on the same machine as the backend and never open port 11434 to a network.

### How the fallback works

When a call to the cloud provider fails with a **temporary** error (for example a timeout or an outage), the backend retries that call once with the fallback model on Ollama and logs `llm.fallback`. Configuration errors, such as a wrong API key, don't trigger it. If the fallback also fails, the original error is returned (`app/providers/llm_provider.py`, `_with_fallback`). The **Configuration Health Checks** in Moodle test the fallback model, including its structured output, before the settings can be saved.

**Enable local LLM fallback** is ticked by default, but the fallback is used only when a **Fallback model** is also entered. With the model left blank, chat requests carry no fallback and Ollama is never called (`api_client::fallback_model()`).

---

## 2. Text embedding model configuration

Embeddings turn text into vectors so that the backend can find course passages similar to a question.

### Where it is set

In the Moodle plugin settings, section **Text embedding**:

| Setting | Options |
|---|---|
| **Text embedding provider** | Server default, OpenAI, Google Gemini or Ollama |
| **Text embedding model** | The model name. Blank uses the backend's default for that provider (table below); no `.env` change is needed either way |
| Reuse the chat API key, or a separate key | Reuse works only when the embedding provider is the same cloud provider as the chat model; not with Ollama |

Moodle sends these to the backend when the settings are saved.

### Supported providers and defaults

| Provider | Default model | Notes |
|---|---|---|
| OpenAI | `text-embedding-3-small` (`OPENAI_EMBED_MODEL`) | Sent to `<OPENAI_BASE_URL>/embeddings` in batches of 100 |
| Gemini | `gemini-embedding-001` (`GEMINI_EMBED_MODEL`), 768 dimensions (`GEMINI_EMBED_DIMENSIONS`) | Batches of 100; uses separate task types for documents and questions |
| Ollama | `nomic-embed-text` (`OLLAMA_EMBED_MODEL`) | Sent to `/api/embed` in batches of 32; the `search_document:` / `search_query:` prefixes nomic models need are added automatically |

If no embedding provider is set, the backend default is OpenAI (`EMBEDDING_PROVIDER=openai`).

Embedding models listed as tested in the backend README: `text-embedding-3-small` (used on the Azure server), `text-embedding-3-large`, `gemini-embedding-2`, `nomic-embed-text:latest`.

### Changing the embedding model

Each provider-and-model combination gets **its own ChromaDB collection**, because vectors from different models can't be compared (`app/retrieval/vector_store.py`). After a change, the backend switches to the new, empty collection. **Every document must be reindexed** before it can be found again. The old collection stays on disk.

---

## 3. Vision and image generation configuration

### Image understanding (vision)

Vision describes the figures, diagrams and images found in uploaded documents during indexing, so that students' questions can match them and answers can show them.

| Setting (Moodle, section **Image understanding**) | Meaning |
|---|---|
| **Enable image understanding** | Switch figure descriptions on or off |
| **Use the chat model** | Use the chat provider and model for vision |
| Vision provider, vision model, and API key (or reuse the key) | A separate vision model, when **Use the chat model** is off |

The model must accept **image input**. Changing these settings offers to reindex figures, because existing descriptions were made by the previous model.

Optional backend tuning (`.env`). Not needed: the defaults below are what was tested.

| Variable | Default | Meaning |
|---|---|---|
| `VISION_MAX_IMAGES_PER_DOCUMENT` | `200` | Figures described per document at most |
| `VISION_CONCURRENCY` | `2` | Figures described at the same time for one document |
| `VISION_GLOBAL_CONCURRENCY` | `4` | Figures described at the same time across all documents |
| `VISION_RETRIES` | `2` | Retries for a failed description |
| `VISION_PHOTO_MAX_SIDE` / `VISION_DIAGRAM_MAX_SIDE` | `1024` / `1600` | Images are resized to at most this many pixels before sending |
| `VISION_MIN_CONFIDENCE` | `0.7` | Descriptions below this confidence are not used |

Small images, icons and decorations are skipped before any vision call (`IMAGE_MIN_SIDE`, `IMAGE_MAX_ASPECT` and related settings).

### Image generation

Image generation creates the illustrations shown by the `/explain` command.

| Setting (Moodle, section **Image generation**) | Options |
|---|---|
| **Enable image generation** | On or off |
| **LLM for Image provider** | OpenAI or Google Gemini (not Ollama) |
| **Image generation model** | The image model name |
| Reuse the chat API key, or a separate key | |

The model must support **image output**. Image models listed as tested in the backend README: `gpt-image-2.65-flare`, `gpt-image-2.6-sunburst`.

Generated images are kept for `ILLUSTRATION_TTL_MINUTES` (default 60) and then deleted.

---

## 4. Vector database configuration

LearnerTutors uses **ChromaDB**, embedded inside the backend process (`chromadb.PersistentClient`). There is no separate database server, no port and no separate login.

| Setting (`.env`) | Default | Meaning |
|---|---|---|
| `CHROMA_PATH` | `./storage/chroma` | Folder holding the database (relative to the backend folder) |
| `CHROMA_COLLECTION` | `ragassistant_chunks` | Base name of the text collection |

How the data is organised (`app/retrieval/vector_store.py`):

| Item | Detail |
|---|---|
| Collections | One text collection **per embedding provider and model**, named from `CHROMA_COLLECTION` plus the provider and model; a separate collection holds figure records |
| Distance | Cosine (`hnsw:space = cosine`) |
| Stored per chunk | The chunk text, its vector and the metadata `course_id`, `document_id`, `filename`, `owner_id`, `page`, `heading`, `chunk_index`, `visibility` and `retrieval_enabled` |
| Course isolation | Every search filters on `course_id`, `retrieval_enabled = true` and course visibility. A document ID can belong to only one course; indexing it for another course is refused |

Rules:
- **Run one backend worker.** ChromaDB's files must not be opened by two processes at once.
- **Back up the whole `storage/` folder**, with the backend stopped, to keep the vectors and figures together.
- ChromaDB is installed by `pip install -r requirements.txt` (version 1.5.9 on both servers); nothing else needs installing.

---

## 5. Document indexing and retrieval process

### Indexing (upload to searchable)

1. **Upload in Moodle.** A teacher uploads a file in **Manage Course Materials**. A Moodle background task sends it to the backend with `POST /api/v1/documents/index` (file, document ID, course ID and owner) and waits for the result; the document's status in Moodle then becomes **Ready** or **Failed**. Because this request waits for the whole indexing run, proxies in between must allow long requests (900 s on the Azure server).
2. **One run per document.** Each document has its own lock, so two indexing runs of the same document never overlap. Deleting a document, or uploading a newer version, cancels a run in progress. (The backend also offers a queued variant, `POST /api/v1/documents/index-jobs` with `INDEXING_WORKERS` workers, which the current plugin doesn't use.)
3. **Extract text and figures.** Supported formats: **PDF, DOCX, PPTX, TXT and MD** (`app/ingestion/document_parser.py`). Text is read per page or slide, with headings; images and drawn diagrams are extracted from PDFs and Office files. Limits: `MAX_UPLOAD_MB` 20, `MAX_PAGES` 300.
4. **Chunk.** Text is split into overlapping, sentence-aligned chunks of about `CHUNK_SIZE` = 900 characters with `CHUNK_OVERLAP` = 150 (`app/ingestion/chunker.py`). At most `MAX_CHUNKS` = 2,000 per document.
5. **Embed.** Each chunk is embedded together with its file name and heading, using the configured embedding model. When a document is reindexed, chunks whose text hasn't changed reuse their stored vectors, so only changed chunks are paid for.
6. **Store.** The chunks replace any earlier version of the document in ChromaDB. If embedding or storage fails part-way, the partly written chunks are removed again.
7. **Describe figures** (if image understanding is on). Figures are described by the vision model and stored as figure records for the same course.
8. **Suggested questions.** Moodle also asks the backend for suggested questions based on the course documents (`POST /api/v1/documents/suggestions`).

### Retrieval (question to answer)

The chat runs as a LangGraph workflow (`app/rag_graph/graph.py`):

1. **Classify** the message: a course question, small talk, or a tool (`/notes`, `/quiz`, `/flashcards`, `/exam`, `/explain`).
2. **Rewrite** the question into a standalone search query, using the chat history; a compound question can become up to 3 sub-queries.
3. **Retrieve (hybrid search).** For each query, a vector search and a keyword (BM25) search run over the course's chunks. Results are merged by reciprocal rank fusion and near-duplicates are dropped. Every result is read through the course filter: `course_id`, `retrieval_enabled` and visibility.
4. **Grade and re-rank.** Passages too far from the question are removed. The best `TOP_K` (default 6) are kept. When more candidates than that pass, and `RAG_RERANK` is on (default), one model call re-orders them first; if it fails, the search order is kept. The best `RETRIEVAL_NEIGHBOUR_HITS` (3) passages are merged with their neighbouring chunks for context.
5. **Refine** if nothing useful was found: the query is rewritten and the search repeated, up to `RAG_MAX_RETRIEVAL_ATTEMPTS` = 2 attempts. If there is still nothing, the student is told no relevant course material was found.
6. **Figures.** Matching figures are checked for relevance (`RAG_FIGURE_CHECK`) and added to the context.
7. **Generate.** The chat model writes the answer from the numbered passages `[S1]…[Sn]` and returns it with its sources (document and page). Tools produce notes, quizzes, flashcards or exam papers from the same retrieved material instead.

Only documents of the **current course** with **retrieval enabled** are ever searched. A teacher can turn a document's retrieval off in Manage Course Materials (`PATCH /api/v1/documents/{document_id}/retrieval`), and deleting a document removes its chunks, vectors and figures (`DELETE /api/v1/documents/{document_id}`).

# LearnerTutors — Security and Data Privacy

## 1. API authentication and credential management

### Moodle to backend

| Item | Implementation |
|---|---|
| Method | One shared secret, `RAG_API_KEY`, sent by Moodle's PHP code in the `X-RAG-API-Key` header on every `/api/v1/*` request (`app/security.py`) |
| Key strength | The backend refuses to work (HTTP 503) if `RAG_API_KEY` is missing or shorter than 32 characters |
| Checking | Constant-time comparison; a missing or wrong key gets HTTP 401 |
| Transport | The plugin refuses a backend URL that isn't HTTPS, except `localhost`, `127.0.0.1` and `::1` (`api_client.php`). TLS certificate verification stays on |
| Exceptions | `/health` and `/ready` have no key. `/api/v1/illustrations/{id}` uses a signed link (`expires` plus a 64-character signature) instead of the key |
| Who is authenticated | The **Moodle server**, not the user. The backend trusts the `course_id` and `user_id` Moodle sends |

### Where credentials are stored

| Credential | Stored in | Protection |
|---|---|---|
| `RAG_API_KEY` (backend side) | Backend `.env` | On the Azure server: owned by the service user, mode 600 |
| `RAG_API_KEY` (Moodle side, "Server API key") | Moodle `config_plugins` table | AES-256-GCM, fresh nonce per encryption (`classes/local/secret_store.php`) |
| OpenAI and Gemini keys (Moodle side) | Moodle `config_plugins` table | AES-256-GCM, as above |
| Moodle's encryption key | `$CFG->local_ragassistant_encryption_key` in `config.php`, or the `LOCAL_RAGASSISTANT_ENCRYPTION_KEY` environment variable, or else created automatically at `<moodledata>/local_ragassistant/encryption.key` (folder mode 700) | Not in the database |
| OpenAI and Gemini keys (backend side) | `storage/runtime_config.json` | Fernet-encrypted with `RUNTIME_CONFIG_ENCRYPTION_KEY` from `.env` |

- Moodle's settings page shows saved keys as **empty** password fields; it never sends a saved key back to the browser. Leaving a field empty keeps the current key.
- Provider keys travel only from Moodle's PHP code to the backend, in an authenticated request (`POST /api/v1/admin/config`).
- `GET /api/v1/admin/config` returns only whether each key is configured, never the key.
- Saving a key for one provider deletes the other provider's key in the same group, in Moodle and then on the backend.

### Changing a credential

- **`RAG_API_KEY`:** set the new value in the backend `.env`, restart the backend, then enter it in Moodle's **Server API key** and save. Requests fail with 401 between the two steps.
- **Provider keys:** enter the new key in Moodle and save; no backend restart is needed.
- **Encryption keys:** if Moodle's encryption key or the backend's `RUNTIME_CONFIG_ENCRYPTION_KEY` is lost or changed, the keys encrypted with it can't be read. Re-enter them in Moodle.

---

## 2. Course-level and Moodle-site-level data isolation

### Course level

| Where | How |
|---|---|
| Moodle pages | Every plugin page calls `require_login($course)`, so the user must be able to enter that course |
| Search | Every vector and keyword search is filtered on `course_id`, `retrieval_enabled = true` and course visibility (`vector_store.py`, `_course_where`). Keyword ranking never makes a chunk visible on its own |
| Documents | A document ID belongs to one course. Indexing the same ID for another course is refused (`DocumentCourseConflictError`, HTTP 409) |
| Delete and retrieval toggle | Both require the `course_id` and act only on that course's chunks |
| Figures and generated files | Served through Moodle pages that check the course and the user's chat permission |
| Illustrations | `illustration.php` serves an image only if its ID is in **this user's** chat history for **this course**. The backend's signed link stays in the session and never reaches the browser |
| Chat history | Kept in the user's Moodle session, per course (`$SESSION->local_ragassistant_history[$courseid]`) |

## 3. User roles and access permissions

### Capabilities (`db/access.php`)

| Capability | Allows | Default roles |
|---|---|---|
| `local/ragassistant:useassistant` | Using the chat | Student, Non-editing teacher, Teacher, Manager |
| `local/ragassistant:managedocuments` | Uploading, deleting and managing course materials, course chat settings | Teacher, Manager |
| `local/ragassistant:reindexdocuments` | Reindexing documents | Manager |

### Other conditions

| Condition | Effect |
|---|---|
| Site setting **Enable AI chat** | Off: nobody can chat |
| Course setting "Enable the AI chat in this course" | Off: nobody in that course can chat, lecturers included; lecturers can still manage materials and turn it back on (`course_policy::can_use_chat`) |
| Course setting for student exam generation | Controls whether students can use `/exam` (`course_policy::can_use_exam`) |
| Site configuration pages (settings, configuration tests, figure reindex) | Need `moodle/site:config` (site administrators) |
| Forms and actions that change data | Protected with Moodle's `sesskey` |

Students can't upload documents: only course materials (`managedocuments`) are indexed.

---

## 4. Data storage and retention policy

### Where data is kept

| Data | Location | Kept until |
|---|---|---|
| Uploaded files | Moodle file storage (plugin file area) | The document is deleted in Moodle |
| Document records (status, owner, settings) | Moodle table `local_ragassistant_documents` | The document is deleted |
| Suggested questions | Moodle table `local_ragassistant_suggestions` | The document is deleted |
| Course chat settings | Moodle table `local_ragassistant_coursecfg` | — |
| Chat history | Moodle session, per course | Logout or session expiry, or **Clear history** in the chat |
| Text chunks and vectors | Backend `storage/chroma/` | The document is deleted |
| Figures and their descriptions | Backend `storage/` | The document is deleted |
| Generated `/notes` and `/exam` PDFs | Backend `storage/` | 60 minutes (`STUDY_SHEET_TTL_MINUTES`, `EXAM_PAPER_TTL_MINUTES`) |
| `/explain` illustrations | Backend `storage/` | 60 minutes (`ILLUSTRATION_TTL_MINUTES`) |
| Pending yes/no actions | Not stored: a signed token returned with the reply | The token expires after 30 minutes (`PENDING_ACTION_TTL_MINUTES`) |
| Indexing job records | Backend `storage/index_jobs/` | 24 hours (`INDEX_JOB_TTL_HOURS`) |
| Figure relevance cache | Backend memory | 12 hours (`RAG_FIGURE_CACHE_HOURS`), or until the backend restarts |
| Provider settings and keys | Backend `storage/runtime_config.json` (encrypted keys) | Replaced on the next save |
| Backend logs | systemd journal (Azure) or the console window (local) | Rotated by the operating system |

Expired generated files are deleted by a background sweep every 300 seconds (`GENERATED_FILES_CLEANUP_SECONDS`).

### Logs

Logs record request IDs, course IDs, timings and errors. Full prompts are logged only if `LOG_PROMPTS=true` (default off). API keys are not logged.

### Moodle privacy API (`classes/privacy/provider.php`)

The plugin declares its two tables and the data sent to the backend (user ID, course ID, question, history, session ID, owner ID, file). A privacy deletion request **anonymises** the Moodle records (sets `userid` to 0); the documents stay, because they are course materials.

---

## 5. External AI provider data transmission details

The backend sends data to the configured provider (OpenAI, Google Gemini) or keeps it on the machine (Ollama).

| When | What is sent | Model used |
|---|---|---|
| Indexing a document | The text of every chunk, with the file name and heading | Embedding model |
| Indexing, with image understanding on | Each figure image (resized, at most 1024–1600 pixels) and its surrounding text | Vision model |
| Each chat question | The question as an embedding request | Embedding model |
| Each chat question | The question, the last 6 chat turns, and the retrieved course passages | Chat model (query rewrite, re-ranking, answer) |
| Questions that match figures | The candidate figures and question, for a relevance check | Vision or chat model |
| `/notes`, `/quiz`, `/flashcards`, `/exam` | Course passages and the request | Chat model |
| `/explain` with image generation on | A description of the illustration | Image model |
| Configuration Health Checks | Short test prompts | Each configured model |

- **Moodle user IDs, names and e-mail addresses are not sent to the AI provider.** Moodle sends `user_id` and `course_id` to the backend only; the backend doesn't pass them to the provider.
- Text that students type is sent as written, so anything personal they include in a question goes to the provider.
- All provider calls use HTTPS (`https://api.openai.com/v1` by default for OpenAI). Ollama calls stay on the backend machine.
- How long the provider keeps the data is set by the provider's own terms and the organisation's account settings, not by LearnerTutors.

---

## 6. Document and embedding deletion mechanism

### Deleting a document (teacher, **Manage Course Materials → Delete**)

1. Moodle calls `DELETE /api/v1/documents/{document_id}?course_id=…`. This happens **first**, so if the backend fails, the Moodle copy stays and the delete can be tried again (`documents.php`).
2. The backend cancels any indexing run of the document and waits for one that is already writing, so nothing can re-create it.
3. Under the document's lock it deletes, for that course only: all text chunks and vectors, the figure records and figure files, and the stored exam structure of a past paper (`app/api/documents.py`, `remove_document`).
4. Moodle then deletes the uploaded file, the suggested questions and the document record.

If nothing matched, the backend answers 404. A failure answers 500 with a generic message; details go to the backend log.

### Other removals

| Action | Effect |
|---|---|
| **Disable retrieval** on a document | The chunks stay stored but are excluded from every search |
| Changing the embedding model | The old collection stays on disk, unused |
| Uploading a new version | Replaces the document's chunks; unchanged chunks keep their vectors |
| Expired generated files and illustrations | Deleted automatically (section 4) |

### Not implemented

- **A privacy deletion request** anonymises Moodle records but doesn't touch the backend.

## 7. Known security risks and limitations

Confirmed in the current code or in the current deployments.

| # | Risk | Severity | Evidence | Effect |
|---|---|---|---|---|
| 1 | **No Moodle-site isolation** | High, if a backend is shared | Requests have no site identifier; isolation uses `course_id` only | Two Moodle sites on one backend could see each other's course documents when course IDs match. One backend per Moodle site |
| 2 | **Backend trusts Moodle's `course_id` and `user_id`** | By design | `app/security.py` authenticates the server, not the user | Anyone with `RAG_API_KEY` can read or change any course's data. The key must stay secret and HTTPS only |
| 3 | **Course deletion leaves backend data** | Medium | No course-deletion observer in the plugin | Chunks and figures of deleted courses stay on the backend until removed by hand |
| 4 | **Local Windows backend open on all networks, plain HTTP** | Medium | Started with `--host 0.0.0.0 --port 8030`, no HTTPS in front | Anyone on a network the PC is connected to can reach the API; only the API key protects it |
| 5 | **Content goes to third-party AI providers** | Depends on policy | Section 5 | Course material and student questions leave the organisation when OpenAI or Gemini is used |
| 6 | **Encryption keys are on the same hosts as the data** | Low to medium | `encryption.key` in moodledata; `RUNTIME_CONFIG_ENCRYPTION_KEY` in `.env` | Protects against a database-only leak, not against someone with access to the server |
| 7 | **Raw error text in one error response** | Low | `app/api/documents.py` line 644: `f"Suggestion generation failed: {exc}"` | Internal error details can reach the Moodle page when suggestion generation fails |
| 8 | **Illustration links work for anyone who has them** | Low | `GET /api/v1/illustrations/{id}` needs only the signed link | Valid for 60 minutes; the link stays in the Moodle session and isn't sent to browsers |
| 9 | **Ollama has no authentication** | Low while local | Listens on `127.0.0.1:11434` on the local server | Safe as long as port 11434 is never opened to a network |
