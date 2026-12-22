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
 * English language strings for local_ragassistant.
 *
 * @package    local_ragassistant
 * @copyright  2026 IMU University
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Plugin name and capabilities (Site administration > Permissions).
$string['pluginname'] = 'LearnerTutors';
$string['assistantname'] = 'LearnerTutors';
$string['ragassistant:useassistant'] = 'Use the LearnerTutors AI chat';
$string['ragassistant:managedocuments'] = 'Manage LearnerTutors course documents';
$string['ragassistant:reindexdocuments'] = 'Reindex LearnerTutors course documents';

// LearnerTutors landing page (index.php).
$string['dashboardheading'] = 'LearnerTutors';
$string['uploadCardTitle'] = 'Manage Course Materials';
$string['uploadCardDesc'] = 'Upload and manage learning materials available to the assistant for this course.';
$string['uploadButton'] = 'Manage documents';

// Chat page: messages, input and states (index.php).
$string['chatnopermission'] = 'You do not have permission to use the AI chat in this course.';
$string['chatinputhint'] = 'AI can make mistake. Do verify important information against the cited source.';
$string['questionplaceholder'] = 'For example: Summarise the main concepts in Week 3 notes.';
$string['yourquestion'] = 'Your question';
$string['sourcepage'] = 'Page / slide';
$string['sourcesheading'] = 'Sources used';
$string['unknown'] = 'Unknown';
$string['questionrequired'] = 'Enter a question with at least two characters.';
$string['questiontoolong'] = 'Keep your question under 4,000 characters.';
$string['chaterror_unavailable'] = 'The assistant is not available right now. Please try again in a few minutes.';
$string['chaterror_failed'] = 'The assistant had a problem answering this question. Please try again. If it keeps happening, contact your teacher or administrator.';
$string['chaterror_session'] = 'Your session has expired. Reload the page and sign in again.';
$string['chaterror_unexpected'] = 'Something went wrong. Reload the page and try again.';
$string['chaterror_network'] = 'Could not reach the server. Check your connection and try again.';
$string['chatdisabledreason'] = 'Chat is disabled in site settings. Configure and test FastAPI and the selected AI provider before enabling it.';
$string['studentchatdisabled'] = 'The AI chat is turned off for this course.';
$string['chatdisabledmanagehint'] = 'You can turn it on in Chat Settings on the course materials page.';
$string['examdisabled'] = 'The /exam command is turned off in this course.';

// Chat composer.
$string['charactercount'] = '{$a->count} / {$a->max}';
$string['studytools'] = 'Study tools';

// Chat: figures from course documents shown in answers.
$string['figureunavailable'] = 'This figure is no longer available.';
$string['figuresourcepage'] = '{$a->filename}, p. {$a->page}';
$string['figurealt'] = 'Figure from {$a}';
$string['figureopen'] = 'Open the full-size figure in a new tab';

// Chat: study sheet (/notes) PDF download.
$string['downloadpdf'] = 'Download PDF';
$string['downloadpdfaria'] = 'Download PDF: {$a}';
$string['downloadavailableuntil'] = 'Available until {$a}';
$string['downloadbusy'] = 'Downloading…';
$string['downloadexpired'] = 'This study sheet has expired. Send /notes again to create a new one.';
$string['downloadfailed'] = 'The download did not complete. Check your connection and try again.';
$string['downloadunavailable'] = 'The study sheet could not be downloaded right now. Try again later.';

// Chat: /quiz multiple-choice practice quiz.
$string['quizaria'] = 'Practice quiz';
$string['quizcheck'] = 'Check answer';
$string['quizcorrect'] = 'Correct!';
$string['quizfinished'] = 'Finished';
$string['quizincorrect'] = 'Not quite — the answer is {$a}.';
$string['quiznext'] = 'Next question';
$string['quizoptions'] = 'Answer options';
$string['quizpercent'] = '{$a}% correct. Review the ones you missed, then try again.';
$string['quizquestionof'] = 'Question {$a->current} of {$a->total}';
$string['quizretry'] = 'Retry quiz';
$string['quizscorearia'] = 'Score {$a->score} out of {$a->total}';
$string['quizscoresofar'] = 'Score so far: {$a->score} / {$a->answered}';
$string['quizseescore'] = 'See my score';
$string['quizsource'] = 'Source: {$a}';
$string['quizverdictclose'] = 'Getting there';
$string['quizverdictexcellent'] = 'Excellent work!';
$string['quizverdictgood'] = 'Good job!';
$string['quizverdictpractise'] = 'Keep practising';

// Chat: /flashcards revision deck.
$string['flashcardanswer'] = 'Answer';
$string['flashcardanswershown'] = 'Answer shown';
$string['flashcardarialabelanswer'] = 'Answer: {$a}. Show the question';
$string['flashcardarialabelquestion'] = 'Question: {$a}. Show the answer';
$string['flashcardcount'] = 'Card {$a->current} of {$a->total}';
$string['flashcardfliphint'] = 'Click or press Space to flip';
$string['flashcardfliphinttouch'] = 'Tap to flip';
$string['flashcardnext'] = 'Next card';
$string['flashcardprevious'] = 'Previous card';
$string['flashcardquestion'] = 'Question';
$string['flashcardquestionshown'] = 'Question shown';
$string['flashcardrestart'] = 'Start again';
$string['flashcardsaria'] = 'Flashcards';
$string['flashcardsource'] = 'Source: {$a}';

// Document management page: navigation and tabs (documents.php).
$string['backtodashboard'] = 'Back to LearnerTutors';
$string['nomanagedocuments'] = 'Only lecturers can manage course materials.';
$string['tabsaria'] = 'Course material settings';
$string['coursematerialslist'] = 'Course materials';
$string['pastexamlist'] = 'Past exam papers';
$string['tab_suggestions'] = 'Suggestions';
$string['tab_settings'] = 'Chat settings';

// Document management: course material upload form.
$string['submitdocument'] = 'Upload course material document';
$string['submitdocumentdesc'] = 'Add the learning materials to become context for the LearnerTutors';
$string['documentfile'] = 'Document file(s)';
$string['documentfile_help'] = 'Select PDF, DOCX, PPTX, TXT, or Markdown file(s), up to 20 MB. Maximum 20 files per upload.';
$string['documentreviewtitle'] = 'Review files';
$string['documentreviewdesc'] = 'Review and add additional notes for each files';
$string['lecturernote'] = 'Lecturer note';
$string['uploadfilesbutton'] = 'Upload all file(s)';
$string['uploadfilesbutton_tooltip'] = 'Upload document(s) to be processed';
$string['cancelupload_tooltip'] = 'Cancel and discard the selected files.';
$string['documentduplicate'] = '{$a->filename} is already in this course as "{$a->existing}". The same document can only be uploaded once.';
$string['documentduplicateupload'] = '{$a->first} and {$a->second} are the same file. Upload it only once.';
$string['pdftoomanypages'] = '{$a->filename} has {$a->pages} pages. PDFs can have at most {$a->limit} pages: split it into smaller files.';
$string['uploadfailed'] = 'The file was not stored. Please try again.';
$string['uploadnotpermitted'] = 'You do not have permission to upload documents in this course.';

// Document management: course material list and actions.
$string['manageUploaded'] = 'Disable or delete uploaded documents. Disabling a document prevents it from being used by the LearnerTutors, but does not delete it. Deleting a document removes it permanently.';
$string['documentname'] = 'Document';
$string['processingstatus'] = 'Processing status';
$string['status_pending'] = 'Pending indexing';
$string['status_processing'] = 'Processing';
$string['status_ready'] = 'Ready';
$string['status_failed'] = 'Failed';
$string['actions'] = 'Actions';
$string['pendingfilename'] = 'Uploaded file';
$string['nodocuments'] = 'No documents have been uploaded for this course yet.';
$string['nogenerateddocuments'] = 'No generated documents are available yet.';
$string['notavailable'] = 'Not available';
$string['indexdocument'] = 'Index';
$string['indexdocument_tooltip'] = 'Process this document so the AI can use it in conversations.';
$string['reindexdocument_tooltip'] = 'Process this document again and refresh its indexed content.';
$string['decisionreplyhint'] = 'Reply **yes** or **no**.';
$string['deletedocument_tooltip'] = 'Permanently delete this document and its indexed content.';
$string['processingdocument_tooltip'] = 'This document is being processed. Actions will be available when it finishes.';
$string['disableretrieval_tooltip'] = 'When this document is disabled, the LearnerTutors will not use it as a reference in future conversations.';
$string['disableretrieval'] = 'Disable retrieval';
$string['enableretrieval'] = 'Enable retrieval';
$string['retrievalenabled'] = 'Document retrieval enabled ({$a} indexed chunks updated).';
$string['retrievaldisabled'] = 'Document retrieval disabled ({$a} indexed chunks updated).';
$string['retrievalnochunks'] = 'No indexed content was found in the search index for this document; delete it and upload it again.';
$string['enableretrieval_tooltip'] = 'When this document is enabled, the LearnerTutors will use it as a reference in future conversations.';

// Document indexing: results and errors (background task).
$string['storedfilemissing'] = 'The stored document file could not be found.';
$string['filetempfailed'] = 'Moodle could not prepare the stored document for indexing.';
$string['indexfailedconnection'] = 'The assistant server could not be reached. Try again later.';
$string['indexfailedtimeout'] = 'Indexing took too long. Try again, or split the document into smaller files.';
$string['indexfailedgeneric'] = 'Indexing failed. Try again, or contact your administrator if it keeps failing.';
$string['indexfailedreason'] = 'Reason: {$a}';

// Document management: past exam papers tab (their structure shapes /exam practice papers).
$string['documentrole_past_exam'] = 'Past exam paper';
$string['pastexamstructure'] = 'Detected exam structure';
$string['pastexamenable'] = 'Use for /exam';
$string['pastexamdisable'] = 'Stop using for /exam';
$string['pastexamenable_tooltip'] = '/exam practice papers will follow the structure of this past paper.';
$string['pastexamdisable_tooltip'] = '/exam practice papers will no longer follow the structure of this past paper. The structure is kept.';
$string['pastexamenabled'] = 'This past paper is now used for /exam practice papers.';
$string['pastexamdisabled'] = 'This past paper is no longer used for /exam practice papers.';
$string['pastexamused'] = 'Used for /exam';
$string['pastexamnotused'] = 'Not used';
$string['pastexamunsupported'] = 'The assistant server does not support past exam papers yet, so the file was not kept. Ask your administrator to update the server.';
$string['pastexamupload'] = 'Upload past exam papers';
$string['pastexamuploaddesc'] = 'Students\' /exam practice papers follow the format of these papers. Only the structure is kept. The papers are not searchable in the chat, and students never see its questions.';
$string['pastexamfile'] = 'Past exam paper(s)';
$string['pastexamfile_help'] = 'Select PDF, DOCX, PPTX, TXT, or Markdown file(s), up to 20 MB. Maximum 20 files per upload. When a student uses /exam, the assistant writes new questions from the course materials in the structure of these papers and gives them a PDF practice paper with no answers. With several past papers, it combines them into one typical structure. Scanned PDFs without text cannot be analysed.';
$string['pastexamuploadbutton'] = 'Upload past papers';
$string['pastexamuploadbutton_tooltip'] = 'Upload past exam paper(s) and detect their structure';
$string['pastexamsnone'] = 'No past paper is in use yet, so /exam answers in the chat as usual.';
$string['pastexamsinuse'] = '{$a} past paper(s) in use: /exam gives students a PDF practice paper in this format.';
$string['pastexamlistdesc'] = 'The papers /exam practice papers are modelled on. Stop using a paper to leave it out of /exam without deleting it.';
$string['pastexamlistempty'] = 'No past exam papers yet. Upload one above so /exam follows your format.';
$string['pastexamusedcolumn'] = 'Used for /exam';
$string['pastexamreviewtitle'] = 'Review past exam papers';
$string['pastexamreviewdesc'] = 'Check these are past exam papers before uploading. Only each paper\'s structure will be kept for /exam.';
$string['pastexamreviewitem'] = 'Paper';

// Document management: suggestions tab.
$string['generatesuggestion_tooltip'] = 'Generate a suggested question for students from this document.';
$string['regeneratesuggestion_tooltip'] = 'Replace this suggestion with a newly generated one.';
$string['suggestionstatus_empty'] = 'Not generated';
$string['suggestionstatus_generating'] = 'Generating';
$string['suggestionstatus_ready'] = 'Generated';
$string['suggestionstatus_failed'] = 'Failed';
$string['generatingsuggestion_tooltip'] = 'This suggestion is being generated.';

// Document management: chat settings tab (per course).
$string['chatsettingstitle'] = 'Chat Settings';
$string['chatsettingsdesc'] = 'Configure the LearnerTutors chat settings for this course.';
$string['allowstudentchat'] = 'Enable the LearnerTutors in this course';
$string['allowstudentchat_desc'] = 'When this is off, the LearnerTutors is hidden for everyone in this course, lecturers included. You can still upload and manage course materials, and turn the chat on again here.';
$string['allowstudentexam'] = 'Allow students to use /exam';
$string['allowstudentexam_desc'] = 'When this is off, students cannot use /exam to generate exam questions or practice exam papers, whether or not you have uploaded past papers. Educators with document-management permission can still use it.';
$string['savepolicy_tooltip'] = 'Save the chat settings for this course.';
$string['policysaved'] = 'Course chat settings saved.';

// Backend connection errors (shown wherever the backend is called).
$string['apikeymissing'] = 'The RAG API key is not configured. Ask a site administrator to configure it.';
$string['backendconnectionfailed'] = 'Could not connect to the RAG backend. Check that FastAPI is running and the base URL is correct.';
$string['backendrequestfailed'] = 'The RAG backend rejected the request: {$a}';
$string['backendinvalidresponse'] = 'The RAG backend returned an invalid response.';
$string['backendhttpsrequired'] = 'The FastAPI URL must use HTTPS. HTTP is allowed only for localhost or loopback development addresses.';

// Site admin settings: general (settings.php).
$string['settingsheading'] = 'Plugin settings';
$string['settingsintro'] = 'Configure local FastAPI service. Do not expose this service publicly without authentication and network restrictions.';
$string['apibaseurl'] = 'Server API URL';
$string['apibaseurl_desc'] = 'URL used for API call to the server.';
$string['apikey'] = 'Server API key';
$string['apikey_desc'] = 'Enter the server API key matching the generated key created during server setup.';
$string['enablechat'] = 'Enable AI chat';
$string['enablechat_desc'] = 'Turns LearnerTutors on for the whole site. When unchecked, nobody can use it in any course, lecturers included: the course link, the AI chat and the course materials page are all unavailable, and the AI model settings below are hidden. Documents already queued still finish indexing.';

// Site admin settings: LLM (chat) model.
$string['llm_heading'] = 'LLM configuration';
$string['llm_heading_desc'] = 'Configure the LLM settings for the RAG system.';
$string['llmprovider'] = 'LLM provider';
$string['llmprovider_desc'] = 'Select the LLM provider used for chat generation.';
$string['llm_model'] = 'LLM model';
$string['llm_model_desc'] = 'Enter the LLM model identifier corresponding to the selected provider.';
$string['provider_api_key'] = 'LLM API key';
$string['provider_api_key_desc'] = 'Enter the API key for the provider selected above (OpenAI or Google Gemini).';

// Site admin settings: image generation model.
$string['image_heading'] = 'LLM for Image generation configuration';
$string['image_heading_desc'] = 'Configure the LLM for image generation settings for the RAG system.';
$string['image_enabled'] = 'Enable image generation';
$string['image_enabled_desc'] = 'Lets /explain add a generated illustration when one would help. When unchecked, /explain answers without an illustration and no image generation requests are made. The provider, model and key below are kept and apply again when this is checked.';
$string['image_provider'] = 'LLM for Image provider';
$string['image_provider_desc'] = 'Select the LLM provider for image generation.';
$string['image_model'] = 'Image generation model';
$string['image_model_desc'] = 'Enter the model identifier for the selected image generation provider, for example gpt-image-1. Leave blank to turn image generation off: /explain then answers without an illustration.';
$string['reuse_chat_api_key'] = 'Reuse chat provider API key';
$string['reuse_chat_api_key_desc'] = 'If the provider for image generation is the same as the chat provider, and use the same API key, you can reuse the chat provider API key. ';
$string['image_provider_api_key'] = 'Image generation provider API key';
$string['image_provider_api_key_desc'] = 'Enter the API key for the selected image generation provider.';

// Site admin settings: text embedding model.
$string['embedding_heading'] = 'Text embedding model configuration';
$string['embedding_heading_desc'] = 'Configure the text embedding model used for document indexing and retrieval.';
$string['embedding_provider'] = 'Text embedding provider';
$string['embedding_provider_desc'] = 'Select the provider for the text embedding model.';
$string['embedding_provider_server'] = 'Use the server setting';
$string['embedding_change_warning'] = 'Changing the model may reduce RAG performance and will trigger automatic reindexing. This process can consume a significant number of tokens, depending on how many documents have already been uploaded.';
$string['embedding_reuse_chat_api_key'] = 'Reuse chat provider API key';
$string['embedding_reuse_chat_api_key_desc'] = 'If the text embedding provider is the same as the chat provider and uses the same API key, you can reuse the chat provider API key.';
$string['embedding_model'] = 'Text embedding model';
$string['embedding_model_desc'] = 'Enter the text embedding model identifier corresponding to the selected provider.';
$string['embedding_provider_api_key'] = 'Text embedding provider API key';
$string['embedding_provider_api_key_desc'] = 'Enter the API key for the selected text embedding';

// Site admin settings: vision model (image understanding while documents are indexed).
$string['vision_heading'] = 'Vision model (image descriptions)';
$string['vision_heading_desc'] = 'Describes figures, charts and diagrams in course documents when they are indexed.';
$string['vision_enabled'] = 'Enable image understanding';
$string['vision_enabled_desc'] = 'Every image inside a document uploaded for indexing is extracted and checked for relevance to the document, and the relevant ones are described so the LearnerTutors can find and use them in its answers. This improves answers about figures, charts and diagrams, but it uses more API requests (at least one for each image) and documents take longer to index. When off, only image with captions are indexed.';
$string['vision_use_chat_model'] = 'Use the chat model';
$string['vision_use_chat_model_desc'] = 'Enable only if the LLM model for chat above have the capability to accest image input.';
$string['vision_provider'] = 'Vision provider';
$string['vision_provider_desc'] = 'The provider of the model that reviews and describes images.';
$string['vision_reuse_api_key'] = 'Use the same API key as an earlier setting';
$string['vision_reuse_api_key_desc'] = 'The chat, image generation or text embedding settings above already use this provider. Tick to use the same API key: the first key saved for this provider in those settings, in that order. Untick to enter a separate key for the vision model.';
$string['vision_provider_api_key'] = 'Vision provider API key';
$string['vision_provider_api_key_desc'] = 'The API key for the vision provider selected above. Saved encrypted and never shown again. Leave blank to keep the saved key.';
$string['vision_model'] = 'Vision model';
$string['vision_model_desc'] = 'A model that accepts images, for example gpt-4o-mini, gemini-2.5-flash or llava. Without a model, vision stays off.';
$string['vision_keymissing'] = '**No {$a} API key is set for the vision model.** Enter a vision provider API key, or use the same key as an earlier setting. Until then, images are indexed without descriptions.';
$string['vision_reindex_offer'] = '**Image descriptions apply to documents indexed from now on.** Reindex existing documents to add them. This makes one request to the vision model for each image in every document.

[Reindex existing documents]({$a->reindexurl}) · [Not now]({$a->dismissurl})';
$string['vision_reindex_queued'] = 'Reindexing has been queued. Existing documents get image descriptions as Moodle\'s background tasks process them.';
$string['vision_reindex_failed'] = 'Reindexing could not be queued. Try again.';

// Site admin settings: local LLM fallback.
$string['fallback_heading'] = 'Local LLM fallback';
$string['fallback_heading_desc'] = 'Configure the local Ollama model. This model will be run inside local environments when the primary cloud model call fails. The provider is fixed to Ollama.';
$string['fallback_enabled'] = 'Enable local LLM fallback';
$string['fallback_enabled_desc'] = 'When the primary cloud model fails for a temporary reason (rate limit, server error or timeout), the chat answer is generated by the local Ollama model instead. When unchecked, such a failure shows the chat error and Ollama is never used. The fallback model below is kept and applies again when this is checked.';
$string['fallback_model'] = 'Fallback model';
$string['fallback_model_desc'] = 'Enter the Ollama model identifier installed on the server. Leave blank for no fallback.';

// Site admin settings: API key storage and credential status (never display key values).
$string['apikeytoolong'] = 'Use an application API key with at least 32 characters.';
$string['providerkeytoolong'] = 'Use a provider API key with at least 20 characters.';
$string['providerkeynotrequired'] = 'Ollama does not require an API key. Select OpenAI or Google Gemini to save a provider credential.';
$string['secretstoragefailed'] = 'The application API key could not be stored securely.';
$string['credentialconfigured'] = 'Configured — saved credential is available';
$string['credentialnotconfigured'] = 'Not configured — enter an API key';
$string['credentialverificationfailed'] = 'A saved credential exists but could not be verified. Check the encryption key and restore it from backup if necessary.';
$string['credentialinputplaceholder'] = '*******************************';
$string['encryptionkeymissing'] = 'Moodle could not access its protected data directory to initialize secure credential storage. Check the dataroot path and PHP write permissions.';
$string['encryptionkeyinvalid'] = 'The configured Moodle credential encryption key is invalid, or the saved key file is damaged. Restore the original key from backup; do not generate a replacement while encrypted credentials exist.';
$string['secretencryptionfailed'] = 'Moodle could not encrypt the application API key.';
$string['secretdecryptionfailed'] = 'Moodle could not decrypt the stored application API key. Verify that the original Moodle credential encryption key or moodledata key file has been restored.';

// Site admin settings: configuration health checks.
$string['configurationhealth_heading'] = 'Configuration Health Checks';
$string['configurationhealth_heading_desc'] = 'Check the connectivity of the RAG system and the availability of the configured LLM providers and models. Before the changes are saved, run the tests and fix any failed checks. All tests must pass before configuration setting can be saved.';
$string['configurationhealth'] = 'Test RAG configuration';
$string['configurationhealth_desc'] = 'Check the connectivity of the RAG system and the availability of the configured LLM providers and models.';
$string['runconfigurationtests'] = 'Run Configuration Tests';
$string['healthcheck_test_server'] = 'Application Server';
$string['healthcheck_test_cron'] = 'Background tasks (cron)';
$string['healthcheck_test_llm'] = 'LLM provider and model';
$string['healthcheck_test_llm_structured'] = 'Main LLM structured output';
$string['healthcheck_test_image'] = 'Image generation provider and model';
$string['healthcheck_test_embedding'] = 'Text embedding provider and model';
$string['healthcheck_test_vision'] = 'Vision model';
$string['healthcheck_test_fallback'] = 'Local fallback model (Ollama)';
$string['healthcheck_test_fallback_structured'] = 'Fallback model structured output';
$string['healthcheck_status_idle'] = 'Not tested';
$string['healthcheck_status_testing'] = 'Testing...';
$string['healthcheck_status_pass'] = 'Passed';
$string['healthcheck_status_fail'] = 'Failed';
$string['healthcheck_status_skipped'] = 'Skipped';
$string['healthcheck_running'] = 'Running tests...';
$string['healthcheck_testing_row'] = 'Testing {$a}...';
$string['healthcheck_elapsed'] = '{$a} s elapsed. AI checks can take up to a minute.';
$string['healthcheck_summary'] = '{$a->pass} passed, {$a->fail} failed, {$a->skipped} skipped';
$string['healthcheck_stale'] = 'Settings changed. Run the tests again.';
$string['healthcheck_keysaved'] = 'A key is saved for this provider. Leave blank to keep it.';
$string['healthcheck_keynone'] = 'No key is saved for this provider yet.';
$string['healthcheck_notneeded'] = 'Not needed: chat already uses Ollama.';
$string['healthcheck_embedding_notneeded'] = 'Not needed: the server\'s own embedding setting is used.';
$string['healthcheck_vision_notneeded'] = 'Not needed: image understanding is off.';
$string['healthcheck_image_notneeded'] = 'Not needed: no image generation model is set, so image generation is off.';
$string['healthcheck_fallback_notneeded'] = 'Not needed: no fallback model is set.';
$string['healthcheck_image_off'] = 'Not needed: image generation is off.';
$string['healthcheck_fallback_off'] = 'Not needed: the local LLM fallback is off.';
$string['healthcheck_apikeymissing'] = 'No application API key is saved. Enter it above and save the settings first.';
$string['healthcheck_llmmodelmissing'] = 'Enter a chat model before running the tests.';
$string['healthcheck_needsmodel'] = 'Not tested because the backend needs a chat model to run any provider test.';
$string['healthcheck_embedding_needschatmodel'] = 'The assistant server needs a chat model to run any test. Turn on the AI chat, choose a chat model, then turn the AI chat off again before testing.';
$string['healthcheck_notreported'] = 'The backend did not report a result for this test.';
$string['healthcheck_requestfailed'] = 'Unable to complete the configuration tests. Check your settings and backend connection.';
$string['healthcheck_requires_backend'] = 'Not tested because the application server check failed.';
$string['healthcheck_server_pass'] = 'Reachable, and the application API key was accepted.';
$string['healthcheck_server_fail'] = 'Could not reach the backend. Check that FastAPI is running and the saved backend URL is correct.';
$string['healthcheck_cron_pass'] = 'Cron last ran {$a} ago, and no indexing tasks are stuck.';
$string['healthcheck_cron_never'] = 'Moodle cron has never run. Document indexing runs as a background task, so uploads will not be processed until cron is set up.';
$string['healthcheck_cron_overdue'] = 'Moodle cron last ran {$a} ago. Document indexing waits until cron runs again, so check the cron schedule.';
$string['healthcheck_cron_failing'] = '{$a} document indexing task(s) are failing and waiting to retry. Check Site administration > Server > Tasks > Ad hoc tasks.';
$string['healthcheck_cron_waiting'] = '{$a} document indexing task(s) have been waiting for more than an hour.';
$string['healthcheck_cron_error'] = 'Could not check the background tasks.';

// Site admin: test connection page (test_connection.php).
$string['testconnection'] = 'Test FastAPI connection';
$string['testconnectionheading'] = 'Test FastAPI authentication';
$string['testconnectionintro'] = 'Send a server-to-server authentication test using the configured URL and shared key. The key is never displayed.';
$string['testconnectionsuccess'] = 'FastAPI connection and API-key authentication succeeded.';

// Privacy API (classes/privacy/provider.php).
$string['privacy:metadata:documents'] = 'Course documents uploaded for the AI assistant, with who uploaded them.';
$string['privacy:metadata:documents:userid'] = 'The user who uploaded the document.';
$string['privacy:metadata:documents:courseid'] = 'The course the document belongs to.';
$string['privacy:metadata:documents:filename'] = 'The name of the uploaded file.';
$string['privacy:metadata:documents:lecturernote'] = 'A note the lecturer added to the document.';
$string['privacy:metadata:documents:timecreated'] = 'When the document was uploaded.';
$string['privacy:metadata:documents:timemodified'] = 'When the document was last changed.';
$string['privacy:metadata:suggestions'] = 'Starter questions generated from an uploaded document.';
$string['privacy:metadata:suggestions:userid'] = 'The user who uploaded the document the suggestion was generated from.';
$string['privacy:metadata:suggestions:courseid'] = 'The course the suggestion belongs to.';
$string['privacy:metadata:suggestions:suggestion'] = 'The suggested question.';
$string['privacy:metadata:suggestions:timecreated'] = 'When the suggestion was generated.';
$string['privacy:metadata:core_files'] = 'Uploaded course documents are stored in the Moodle file system.';
$string['privacy:metadata:ragbackend'] = 'The AI assistant backend server configured by the site administrator. It answers chat questions and indexes course documents, and may pass content to the AI provider selected in the plugin settings.';
$string['privacy:metadata:ragbackend:user_id'] = 'The ID of the user asking a question.';
$string['privacy:metadata:ragbackend:course_id'] = 'The course the question or document belongs to.';
$string['privacy:metadata:ragbackend:question'] = 'The question the user typed in the chat.';
$string['privacy:metadata:ragbackend:history'] = 'The last messages of the conversation, so the answer follows on from them.';
$string['privacy:metadata:ragbackend:session_id'] = 'An identifier for the current conversation.';
$string['privacy:metadata:ragbackend:owner_id'] = 'The ID of the user who uploaded a document.';
$string['privacy:metadata:ragbackend:file'] = 'The content of an uploaded course document, for indexing.';
$string['privacy:path:documents'] = 'Uploaded documents';
$string['privacy:path:suggestions'] = 'Generated suggestions';
