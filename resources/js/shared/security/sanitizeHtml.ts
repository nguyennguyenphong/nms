import { isSafeUrl } from '@/shared/security/safeUrl';

const ALLOWED_ELEMENTS = [
    'a',
    'b',
    'blockquote',
    'br',
    'code',
    'div',
    'em',
    'h1',
    'h2',
    'h3',
    'h4',
    'h5',
    'h6',
    'hr',
    'i',
    'li',
    'ol',
    'p',
    'pre',
    's',
    'small',
    'span',
    'strong',
    'sub',
    'sup',
    'table',
    'tbody',
    'td',
    'tfoot',
    'th',
    'thead',
    'tr',
    'u',
    'ul',
] as const;

const ALLOWED_ELEMENT_SET = new Set<string>(ALLOWED_ELEMENTS);

const DROP_WITH_CONTENT_SET = new Set<string>([
    'applet',
    'base',
    'embed',
    'form',
    'frame',
    'frameset',
    'head',
    'iframe',
    'link',
    'math',
    'meta',
    'noscript',
    'object',
    'script',
    'style',
    'svg',
    'template',
    'title',
]);

const GLOBAL_ALLOWED_ATTRS = new Set<string>(['class', 'title', 'dir', 'lang']);

const ELEMENT_ALLOWED_ATTRS: Readonly<Record<string, ReadonlySet<string>>> = {
    a: new Set(['href', 'target', 'rel']),
    td: new Set(['colspan', 'rowspan']),
    th: new Set(['colspan', 'rowspan', 'scope']),
};

type SanitizerCapableElement = Element & {
    setHTML?: (
        html: string,
        options?: {
            sanitizer?: {
                elements?: readonly string[];
                attributes?: readonly string[];
            };
        },
    ) => void;
};

function sanitizeDomNode(node: Node, ownerDoc: Document): Node | null {
    if (node.nodeType === Node.TEXT_NODE) {
        return ownerDoc.createTextNode(node.textContent ?? '');
    }

    if (node.nodeType !== Node.ELEMENT_NODE) {
        return null;
    }

    const el = node as Element;
    const tag = el.tagName.toLowerCase();

    if (DROP_WITH_CONTENT_SET.has(tag)) {
        return null;
    }

    if (!ALLOWED_ELEMENT_SET.has(tag)) {
        return null;
    }

    const cleanEl = ownerDoc.createElement(tag);
    const tagSpecificAttrs = ELEMENT_ALLOWED_ATTRS[tag];

    for (const attr of Array.from(el.attributes)) {
        const name = attr.name.toLowerCase();
        if (name.startsWith('on')) {
            continue;
        }

        const isAllowed =
            GLOBAL_ALLOWED_ATTRS.has(name) ||
            Boolean(tagSpecificAttrs?.has(name));

        if (!isAllowed) {
            continue;
        }

        if (name === 'href') {
            if (!isSafeUrl(attr.value)) {
                continue;
            }
            cleanEl.setAttribute('href', attr.value.trim());
            continue;
        }

        if (name === 'target') {
            if (attr.value === '_blank') {
                cleanEl.setAttribute('target', '_blank');
            }
            continue;
        }

        if ((name === 'colspan' || name === 'rowspan') && !/^\d{1,3}$/.test(attr.value)) {
            continue;
        }

        cleanEl.setAttribute(name, attr.value);
    }

    if (tag === 'a' && cleanEl.getAttribute('target') === '_blank') {
        cleanEl.setAttribute('rel', 'noopener noreferrer');
    }

    for (const child of Array.from(el.childNodes)) {
        const cleanChild = sanitizeDomNode(child, ownerDoc);
        if (cleanChild) {
            cleanEl.appendChild(cleanChild);
        }
    }

    return cleanEl;
}

/**
 * Sanitizes untrusted HTML and mounts it into `container` without `innerHTML` re-parsing.
 * Uses native `Element.prototype.setHTML` when supported by the browser (with strict post-check
 * on anchor URLs/rel), falling back to inert `DOMParser` + allowlist node reconstruction and
 * `Element.prototype.replaceChildren`.
 */
export function applySafeHtml(container: HTMLElement, rawHtml: string): void {
    if (!rawHtml || rawHtml.trim() === '') {
        container.replaceChildren();
        return;
    }

    const capable = container as SanitizerCapableElement;
    if (typeof capable.setHTML === 'function') {
        try {
            capable.setHTML(rawHtml, {
                sanitizer: {
                    elements: ALLOWED_ELEMENTS,
                    attributes: ['class', 'title', 'dir', 'lang', 'href', 'target', 'rel', 'colspan', 'rowspan', 'scope'],
                },
            });

            for (const anchor of Array.from(container.querySelectorAll('a'))) {
                const href = anchor.getAttribute('href');
                if (href && !isSafeUrl(href)) {
                    anchor.removeAttribute('href');
                }
                if (anchor.getAttribute('target') === '_blank') {
                    anchor.setAttribute('rel', 'noopener noreferrer');
                }
            }
            return;
        } catch {
            // Fall through to deterministic DOMParser allowlist reconstruction
        }
    }

    const parser = new DOMParser();
    const parsedDoc = parser.parseFromString(rawHtml, 'text/html');
    const ownerDoc = container.ownerDocument;
    const safeNodes: Node[] = [];

    for (const child of Array.from(parsedDoc.body.childNodes)) {
        const clean = sanitizeDomNode(child, ownerDoc);
        if (clean) {
            safeNodes.push(clean);
        }
    }

    container.replaceChildren(...safeNodes);
}
