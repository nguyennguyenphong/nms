<?php

declare(strict_types=1);

namespace App\Modules\Common\Infrastructure\Support\Media;

use DOMDocument;
use DOMElement;
use DOMXPath;

class HtmlMediaExtractor
{
    /**
     * @return array<int, string>
     */
    public function extractPublicPaths(?string $html): array
    {
        $paths = [];

        if (is_string($html) && trim($html) !== '') {
            $previousState = libxml_use_internal_errors(true);

            $dom = new DOMDocument('1.0', 'UTF-8');
            $loaded = $dom->loadHTML(
                '<?xml encoding="utf-8" ?><div>'.$html.'</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
            );

            libxml_clear_errors();
            libxml_use_internal_errors($previousState);

            if ($loaded) {
                $xpath = new DOMXPath($dom);
                $nodes = $xpath->query(
                    '//img[@src] | //video[@src] | //video/source[@src] | //audio[@src] | //audio/source[@src] | //a[@href]'
                );

                if ($nodes !== false) {
                    $paths = $this->collectNormalizedPaths($nodes);
                }
            }
        }

        return array_values(array_unique($paths));
    }

    /**
     * @param  \DOMNodeList<\DOMNode>  $nodes
     * @return array<int, string>
     */
    private function collectNormalizedPaths(\DOMNodeList $nodes): array
    {
        $paths = [];

        foreach ($nodes as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $attr = $node->tagName === 'a' ? 'href' : 'src';
            $normalized = $this->normalizeStoragePath($node->getAttribute($attr));
            if ($normalized !== null) {
                $paths[] = $normalized;
            }
        }

        return $paths;
    }

    public function normalizeStoragePath(?string $rawPath): ?string
    {
        $result = null;

        if (is_string($rawPath)) {
            $trimmed = trim($rawPath);

            if ($trimmed !== '') {
                $parsedPath = parse_url($trimmed, PHP_URL_PATH);
                $candidate = ltrim(is_string($parsedPath) ? $parsedPath : $trimmed, '/');

                if (str_starts_with($candidate, 'storage/')) {
                    $candidate = substr($candidate, strlen('storage/'));
                } elseif (! $this->matchesDatedMediaPath($candidate)) {
                    $candidate = '';
                }

                if ($candidate !== '' && ! str_contains($candidate, '..')) {
                    $result = $candidate;
                }
            }
        }

        return $result;
    }

    private function matchesDatedMediaPath(string $candidate): bool
    {
        return preg_match('#^[a-zA-Z0-9_-]+/\d{4}/\d{2}/\d{2}/#', $candidate) === 1
            || preg_match('#^\d{4}/\d{2}/\d{2}/#', $candidate) === 1;
    }
}
