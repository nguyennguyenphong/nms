<?php

namespace App\Modules\Common\Infrastructure\Support;

use App\Exceptions\HtmlParseException;
use DOMAttr;
use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use InvalidArgumentException;

class HtmlContentSanitizer
{
    /**
     * @var array<int, string>
     */
    private const BASIC_ELEMENTS = [
        'a', 'b', 'blockquote', 'br', 'caption', 'id', 'del', 'div', 'em',
        'figure', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'i', 'input', 'label',
        'li', 'ol', 'p', 'pre', 's', 'span', 'strong', 'sub', 'sup', 'table',
        'tbody', 'td', 'tfoot', 'th', 'thead', 'tr', 'u', 'ul',
    ];

    /**
     * @var array<int, string>
     */
    private const FULL_ONLY_ELEMENTS = ['audio', 'details', 'figcaption', 'iframe', 'img', 'oembed', 'source', 'summary', 'video'];

    /**
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        '*' => ['class', 'style', 'title'],
        'a' => ['href', 'target', 'rel'],
        'audio' => ['src', 'controls', 'preload'],
        'details' => ['open'],
        'div' => ['data-oembed-url'],
        'img' => ['src', 'alt', 'width', 'height'],
        'iframe' => ['src', 'width', 'height', 'allow', 'allowfullscreen', 'frameborder', 'loading', 'referrerpolicy'],
        'input' => ['type', 'checked', 'disabled'],
        'li' => ['value'],
        'oembed' => ['url'],
        'ol' => ['start', 'reversed', 'type'],
        'source' => ['src', 'type'],
        'td' => ['colspan', 'rowspan', 'scope'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'video' => ['src', 'controls', 'width', 'height', 'poster', 'preload'],
    ];

    /**
     * @var array<int, string>
     */
    private const ALLOWED_STYLE_PROPERTIES = [
        'aspect-ratio', 'background-color', 'border', 'border-collapse', 'color',
        'font-family', 'font-size', 'font-style', 'font-weight', 'height',
        'line-height', 'list-style-type', 'margin-left', 'margin-right', 'max-width', 'min-width',
        'padding', 'text-align', 'text-decoration', 'vertical-align', 'width',
    ];

    /**
     * Remove executable markup and unsupported attributes from CKEditor output.
     */
    public function sanitize(string $html, string $mode): string
    {
        if (! in_array($mode, ['basic', 'full'], true)) {
            throw new InvalidArgumentException('CKEditor mode must be either "basic" or "full".');
        }

        if (trim($html) === '') {
            return '';
        }

        $allowedElements = $mode === 'full'
            ? [...self::BASIC_ELEMENTS, ...self::FULL_ONLY_ELEMENTS]
            : self::BASIC_ELEMENTS;

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorSetting = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><div>'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);

        if (! $loaded) {
            throw HtmlParseException::unableToParse();
        }

        $wrapper = $document->getElementsByTagName('div')->item(0);
        if ($wrapper === null) {
            throw HtmlParseException::unableToLocateRoot();
        }

        foreach (iterator_to_array($wrapper->childNodes) as $child) {
            $this->sanitizeNode($child, $allowedElements, $mode);
        }

        $sanitized = '';
        foreach ($wrapper->childNodes as $child) {
            $sanitized .= $document->saveHTML($child);
        }

        return $sanitized;
    }

    /**
     * @param  array<int, string>  $allowedElements
     */
    private function sanitizeNode(DOMNode $node, array $allowedElements, string $mode): void
    {
        if ($node instanceof DOMComment) {
            $node->parentNode?->removeChild($node);

            return;
        }

        if (! $node instanceof DOMElement) {
            return;
        }

        $tag = strtolower($node->tagName);

        if (! in_array($tag, $allowedElements, true)) {
            $this->handleDisallowedElement($node, $tag, $allowedElements, $mode);
        } elseif ($this->shouldRemoveAllowedElement($node, $tag, $mode)) {
            $node->parentNode?->removeChild($node);
        } else {
            $this->sanitizeElementAttributes($node, $tag);
            $this->applyTagPostRules($node, $tag);

            foreach (iterator_to_array($node->childNodes) as $child) {
                $this->sanitizeNode($child, $allowedElements, $mode);
            }
        }
    }

    /**
     * @param  array<int, string>  $allowedElements
     */
    private function handleDisallowedElement(
        DOMElement $node,
        string $tag,
        array $allowedElements,
        string $mode
    ): void {
        $parent = $node->parentNode;
        if ($parent === null) {
            return;
        }

        if (in_array($tag, ['script', 'style', 'object', 'embed', 'svg', 'math'], true)) {
            $parent->removeChild($node);

            return;
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            $this->sanitizeNode($child, $allowedElements, $mode);
        }

        while ($node->firstChild !== null) {
            $parent->insertBefore($node->firstChild, $node);
        }

        $parent->removeChild($node);
    }

    private function shouldRemoveAllowedElement(DOMElement $node, string $tag, string $mode): bool
    {
        if ($mode !== 'full' && $tag === 'figure') {
            $classes = preg_split('/\s+/', trim($node->getAttribute('class'))) ?: [];
            if (array_intersect($classes, ['image', 'media']) !== []) {
                return true;
            }
        }

        if ($tag === 'input' && strtolower($node->getAttribute('type')) !== 'checkbox') {
            return true;
        }

        return $mode === 'full'
            && in_array($tag, ['img', 'iframe', 'oembed'], true)
            && ! $this->hasSafeMediaSource($node, $tag);
    }

    private function sanitizeElementAttributes(DOMElement $node, string $tag): void
    {
        $allowedAttributes = [
            ...(self::ALLOWED_ATTRIBUTES['*'] ?? []),
            ...(self::ALLOWED_ATTRIBUTES[$tag] ?? []),
        ];

        foreach (iterator_to_array($node->attributes) as $attribute) {
            $name = strtolower($attribute->name);
            if (! in_array($name, $allowedAttributes, true)) {
                $node->removeAttributeNode($attribute);

                continue;
            }

            $this->sanitizeSingleAttribute($node, $attribute, $tag, $name);
        }
    }

    private function sanitizeSingleAttribute(
        DOMElement $node,
        DOMAttr $attribute,
        string $tag,
        string $name
    ): void {
        if ($name === 'style') {
            $style = $this->sanitizeStyle($attribute->value);
            if ($style === '') {
                $node->removeAttributeNode($attribute);
            } else {
                $node->setAttribute('style', $style);
            }
        } elseif (in_array($name, ['href', 'src', 'poster'], true) && ! $this->isSafeUrl($attribute->value)) {
            $node->removeAttributeNode($attribute);
        } elseif (in_array($name, ['data-oembed-url', 'url'], true) && ! $this->isSafeMediaUrl($attribute->value)) {
            $node->removeAttributeNode($attribute);
        } elseif (in_array($name, ['width', 'height', 'colspan', 'rowspan', 'start', 'value', 'frameborder'], true)
            && ! preg_match('/^\d{1,4}$/', $attribute->value)) {
            $node->removeAttributeNode($attribute);
        } elseif ($name === 'type' && $tag === 'ol' && ! in_array($attribute->value, ['1', 'a', 'A', 'i', 'I'], true)) {
            $node->removeAttributeNode($attribute);
        } elseif ($name === 'type' && $tag === 'source' && ! preg_match('/^(video|audio)\/[a-zA-Z0-9.+-]+$/', $attribute->value)) {
            $node->removeAttributeNode($attribute);
        } elseif ($name === 'class') {
            $node->setAttribute('class', preg_replace('/[^a-zA-Z0-9 _-]/', '', $attribute->value) ?? '');
        }
    }

    private function applyTagPostRules(DOMElement $node, string $tag): void
    {
        if ($tag === 'input') {
            $node->setAttribute('disabled', 'disabled');
        }

        if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
            $node->setAttribute('rel', 'noopener noreferrer');
        }

        if ($tag === 'img') {
            $classes = preg_split('/\s+/', trim($node->getAttribute('class'))) ?: [];
            $node->setAttribute('class', implode(' ', array_unique(array_filter([...$classes, 'img-fluid']))));
        }
    }

    private function sanitizeStyle(string $style): string
    {
        $declarations = [];

        foreach (explode(';', $style) as $declaration) {
            $parts = explode(':', $declaration, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $property = strtolower(trim($parts[0]));
            $value = trim($parts[1]);
            if (
                ! in_array($property, self::ALLOWED_STYLE_PROPERTIES, true)
                || preg_match('/url\s*\(|expression\s*\(|@import|javascript\s*:|[\\\\<>]/i', $value)
                || ! $this->isSafeStyleValue($property, $value)
            ) {
                continue;
            }

            $declarations[] = $property.': '.$value;
        }

        return implode('; ', $declarations);
    }

    private function isSafeStyleValue(string $property, string $value): bool
    {
        $color = '(?:#[0-9a-f]{3,8}|[a-z]{1,20}|rgba?\\([0-9.,%\\s]+\\)|hsla?\\([0-9.,%\\s]+\\))';
        $length = '(?:auto|0|\\d+(?:\\.\\d+)?(?:px|em|rem|%|pt|vh|vw))';

        return match ($property) {
            'color', 'background-color' => (bool) preg_match('/^'.$color.'$/i', $value),
            'font-size' => (bool) preg_match('/^(?:xx-small|x-small|small|medium|large|x-large|xx-large|'.$length.')$/i', $value),
            'font-family' => (bool) preg_match('/^[a-zA-Z0-9 _,"\'-]+$/', $value),
            'font-style' => in_array(strtolower($value), ['normal', 'italic', 'oblique'], true),
            'font-weight' => (bool) preg_match('/^(?:normal|bold|bolder|lighter|[1-9]00)$/i', $value),
            'list-style-type' => in_array(strtolower($value), [
                'disc', 'circle', 'square', 'decimal', 'decimal-leading-zero',
                'lower-alpha', 'upper-alpha', 'lower-roman', 'upper-roman', 'none',
            ], true),
            'text-align' => in_array(strtolower($value), ['left', 'right', 'center', 'justify', 'start', 'end'], true),
            'text-decoration' => in_array(strtolower($value), ['none', 'underline', 'overline', 'line-through'], true),
            'line-height', 'height', 'max-width', 'min-width', 'margin-left', 'margin-right', 'padding', 'width' => (bool) preg_match('/^'.$length.'$/i', $value),
            'vertical-align' => (bool) preg_match('/^(?:baseline|sub|super|top|text-top|middle|bottom|text-bottom|'.$length.')$/i', $value),
            'aspect-ratio' => (bool) preg_match('/^\\d+(?:\\.\\d+)?\\s*\\/\\s*\\d+(?:\\.\\d+)?$/', $value),
            'border' => (bool) preg_match('/^(?:none|0|\\d+(?:\\.\\d+)?px\\s+(?:solid|dashed|dotted|double)\\s+'.$color.')$/i', $value),
            'border-collapse' => in_array(strtolower($value), ['collapse', 'separate'], true),
            default => false,
        };
    }

    private function hasSafeMediaSource(DOMElement $node, string $tag): bool
    {
        $attribute = match ($tag) {
            'img', 'iframe' => 'src',
            'oembed' => 'url',
            default => null,
        };

        return $attribute !== null
            && $node->hasAttribute($attribute)
            && ($tag === 'img'
                ? $this->isSafeUrl($node->getAttribute($attribute))
                : $this->isSafeMediaUrl($node->getAttribute($attribute)));
    }

    private function isSafeUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '//')) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if ($scheme === null) {
            return true;
        }

        return in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true);
    }

    private function isSafeMediaUrl(string $url): bool
    {
        if (! $this->isSafeUrl($url) || strtolower((string) parse_url($url, PHP_URL_SCHEME)) !== 'https') {
            return false;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $allowedHosts = [
            'dailymotion.com',
            'dai.ly',
            'spotify.com',
            'streamable.com',
            'twitch.tv',
            'vimeo.com',
            'youtube-nocookie.com',
            'youtube.com',
        ];

        foreach ($allowedHosts as $allowedHost) {
            if ($host === $allowedHost || str_ends_with($host, '.'.$allowedHost)) {
                return true;
            }
        }

        return false;
    }
}
