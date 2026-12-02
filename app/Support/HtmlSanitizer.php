<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

final class HtmlSanitizer
{
    /** @var list<string> */
    private const array ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'a', 'h3', 'h4', 'span', 'div',
    ];

    /** @var list<string> */
    private const array BLOCKED_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed',
        'svg', 'math', 'form', 'input', 'textarea', 'button', 'noscript',
    ];

    /**
     * Convert stored plain text or rich HTML into XSS-safe HTML for display.
     */
    public static function toSafeHtml(?string $input): string
    {
        $trimmed = trim((string) $input);

        if ($trimmed === '') {
            return '';
        }

        if (strip_tags($trimmed) === $trimmed) {
            return nl2br(e($trimmed), false);
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);

        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="__root__">'.$trimmed.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('__root__');

        if (! $root instanceof DOMElement) {
            return nl2br(e(strip_tags($trimmed)), false);
        }

        self::sanitizeChildren($root, $dom);

        $output = '';

        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * Extract clean single-line plain text for summaries and tables.
     */
    public static function toPlainText(?string $input): string
    {
        $text = html_entity_decode(strip_tags((string) $input), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    private static function sanitizeChildren(DOMNode $parent, DOMDocument $dom): void
    {
        $children = iterator_to_array($parent->childNodes);

        foreach ($children as $node) {
            if (! $node instanceof DOMElement) {
                if ($node->nodeType === XML_COMMENT_NODE) {
                    $parent->removeChild($node);
                }

                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::BLOCKED_TAGS, true)) {
                $parent->removeChild($node);

                continue;
            }

            self::sanitizeChildren($node, $dom);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($node->firstChild !== null) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::sanitizeAttributes($node, $tag);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = $tag === 'a' ? ['href', 'title', 'target', 'rel'] : [];
        $attributes = iterator_to_array($element->attributes);

        foreach ($attributes as $attr) {
            $name = strtolower($attr->name);

            if (! in_array($name, $allowed, true)) {
                $element->removeAttribute($attr->name);
            }
        }

        if ($tag !== 'a') {
            return;
        }

        $href = trim($element->getAttribute('href'));

        if ($href !== '' && ! self::isSafeUrl($href)) {
            $element->removeAttribute('href');
        }

        if ($element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return ! str_starts_with($url, '//');
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        if (! is_string($scheme)) {
            return false;
        }

        return in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true);
    }
}
