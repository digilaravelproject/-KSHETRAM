<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Support\Facades\Storage;

class SiteSections
{
    private const CONTACT = '/<div\b[^>]*\bid=["\'](?:contact-details|request-a-call)["\'][^>]*>/i';
    private const FILE = 'cms/contact.html';

    public function publish(string $html): void
    {
        $section = HtmlSection::find($html, self::CONTACT);
        if ($section && ! Storage::disk('local')->put(self::FILE, $section)) {
            throw new \RuntimeException('Could not save the shared contact section.');
        }
    }

    public function render(string $html, bool $editor): string
    {
        if (! $editor && ! str_contains($html, 'id="kr-whatsapp"')) {
            $html = str_ireplace('</body>', view('frontend.partials.whatsapp')->render().'</body>', $html);
        }
        if (str_contains($html, 'pg-pillars-section')) {
            $html = $this->processLinks($html);
        }

        $current = HtmlSection::find($html, self::CONTACT);
        // About and Channel Partners previously had no call request section.
        $root = $current ? null : HtmlSection::find($html, '/<div\b[^>]*data-elementor-type="wp-page"[^>]*data-elementor-id="(?:635|656)"/');
        if (! $current && ! $root && ! str_contains($html, '</main>')) {
            return $html;
        }

        $contact = Storage::disk('local')->get(self::FILE)
            ?? HtmlSection::find((string) Page::where('slug', 'home')->value('content_html'), self::CONTACT)
            ?? (str_contains((string) $current, 'elementor-element-361a78ef') ? $current : null)
            ?? view('frontend.partials.contact-section')->render();
        // The shared widgets use the homepage's scoped Elementor styles.
        $contact = preg_replace('/^<div class="(?!elementor-606 )/', '<div class="elementor-606 ', $contact);
        $contact = preg_replace_callback('~(<form\b[^>]*\baction=")[^"]*"~i',
            fn ($m) => $m[1].e(route('call-requests.store')).'"', $contact);
        if ($current) {
            $html = str_replace($current, $contact, $html);
        } elseif ($root) {
            $html = str_replace($root, substr($root, 0, -6).$contact.'</div>', $html);
        } else {
            $html = str_replace('</main>', '</main><div class="elementor">'.$contact.'</div>', $html);
        }
        $html = str_replace('href="#contact-details"', 'href="#request-a-call"', $html);
        foreach (['css/pages/index.css', 'vendor/elementor-pro/assets/css/widget-form.min.css'] as $asset) {
            if (! str_contains($html, 'assets/'.$asset)) {
                $html = str_ireplace('</head>', '<link rel="stylesheet" href="'.e(asset('assets/'.$asset)).'"></head>', $html);
            }
        }

        return $html;
    }

    private function processLinks(string $html): string
    {
        // Read the actual sections so saved pages follow edits and reordering.
        $tabs = [];
        $ids = [];
        $html = preg_replace_callback('~<section\b([^>]*)>(.*?)</section>~is', function ($match) use (&$tabs, &$ids) {
            [, $attributes, $body] = $match;
            if (! preg_match('~\sclass=["\'][^"\']*\bsvc-zig-section\b~i', $attributes)
                || ! preg_match('~<h2\b[^>]*\bsvc-zig-title\b[^>]*>(.*?)</h2>~is', $body, $heading)) {
                return $match[0];
            }

            // A duplicated division may still carry the original anchor.
            $idPattern = '~\sid=["\']([^"\']*)["\']~i';
            preg_match($idPattern, $attributes, $anchor);
            $base = ($anchor[1] ?? '') ?: 'process-section';
            $id = $base;
            for ($suffix = 2; isset($ids[$id]); $suffix++) {
                $id = $base.'-'.$suffix;
            }
            $ids[$id] = true;

            $title = trim(html_entity_decode(strip_tags($heading[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $title = preg_replace('/^\d+[.)]\s*/u', '', $title);
            if ($title !== '' && ! preg_match('~\shidden\b|\sstyle=["\'][^"\']*display\s*:\s*none~i', $attributes)) {
                $tabs[] = ['id' => $id, 'title' => $title];
            }

            if (($anchor[1] ?? '') === $id) {
                return $match[0];
            }

            return '<section id="'.e($id).'"'.preg_replace($idPattern, '', $attributes).'>'.$body.'</section>';
        }, $html);

        return preg_replace_callback('~<section\b[^>]*class="pg-pillars-section"[^>]*>.*?</section>~is',
            fn () => view('frontend.partials.process-tabs', ['tabs' => $tabs])->render(), $html, 1);
    }
}
