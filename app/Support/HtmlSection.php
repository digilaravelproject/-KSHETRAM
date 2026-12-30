<?php

namespace App\Support;

class HtmlSection
{
    // Saved Elementor pages are complete documents. Replace only the balanced
    // section so scripts and independent page edits survive unchanged.
    public static function find(string $html, string $pattern): ?string
    {
        if (! preg_match($pattern, $html, $match, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        $start = $offset = $match[0][1];
        $depth = 0;
        while (preg_match('/<\/?div\b[^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE, $offset)) {
            [$tag, $position] = $match[0];
            $offset = $position + strlen($tag);
            $depth += $tag[1] === '/' ? -1 : 1;
            if ($depth === 0) {
                return substr($html, $start, $offset - $start);
            }
        }

        return null;
    }
}
