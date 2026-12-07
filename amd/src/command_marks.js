/**
 * Highlight slash commands (/exam, /notes, ...) in page text the way the chat does.
 *
 * Used on the course materials page. Text is only split into text nodes and a styled
 * span, never parsed as HTML. Buttons, links and form fields are left alone, and so are
 * tooltips (title attributes cannot be styled). Content added later (paged tables loaded
 * without a page reload) is highlighted as it arrives.
 *
 * @module local_ragassistant/command_marks
 */

// The chat's study tools (chat.js "commands"). Keep the two lists in step.
const COMMANDS = ['/exam', '/notes', '/flashcards', '/explain', '/quiz', '/studyguide'];

// A command on its own: not part of a path or a longer word ("/exams", "a/exam").
const PATTERN = new RegExp(
    '(^|[^\\w/])(' + COMMANDS.map((command) => command.replace('/', '\\/')).join('|') + ')(?![\\w/])',
    'g'
);

// Text inside these is not changed.
const SKIP = 'button, a, input, textarea, select, option, script, style, code, pre, ' +
    '[contenteditable], .ragassistant-command-mark';

const mark = (command) => {
    const span = document.createElement('span');
    span.className = 'ragassistant-command-mark ragassistant-command-mark-static';
    span.dataset.cmd = command;
    span.textContent = command;
    return span;
};

const highlightText = (node) => {
    const text = node.nodeValue;
    PATTERN.lastIndex = 0;
    if (!PATTERN.test(text)) {
        return;
    }
    PATTERN.lastIndex = 0;

    const fragment = document.createDocumentFragment();
    let last = 0;
    let match;
    while ((match = PATTERN.exec(text)) !== null) {
        const start = match.index + match[1].length;
        fragment.append(document.createTextNode(text.slice(last, start)), mark(match[2]));
        last = start + match[2].length;
    }
    fragment.append(document.createTextNode(text.slice(last)));
    node.replaceWith(fragment);
};

const highlightIn = (root) => {
    if (root.nodeType === Node.TEXT_NODE) {
        if (root.parentElement && !root.parentElement.closest(SKIP)) {
            highlightText(root);
        }
        return;
    }
    if (root.nodeType !== Node.ELEMENT_NODE || root.closest(SKIP)) {
        return;
    }
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
        acceptNode: (node) => (node.parentElement && !node.parentElement.closest(SKIP) && node.nodeValue.includes('/'))
            ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT,
    });
    const nodes = [];
    while (walker.nextNode()) {
        nodes.push(walker.currentNode);
    }
    nodes.forEach(highlightText);
};

/**
 * Highlight commands in the page's main region, now and in content added later.
 *
 * @param {string} selector The region to work in.
 */
export const init = (selector = '#region-main') => {
    const region = document.querySelector(selector) || document.body;
    highlightIn(region);
    new MutationObserver((mutations) => {
        mutations.forEach((mutation) => mutation.addedNodes.forEach(highlightIn));
    }).observe(region, {childList: true, subtree: true});
};
