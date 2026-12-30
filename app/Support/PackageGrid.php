<?php

namespace App\Support;

use App\Models\Page;
use DOMDocument;
use DOMXPath;

class PackageGrid
{
    private function grid(string $html): ?string
    {
        return HtmlSection::find($html, '/<div\b[^>]*\belementor-element-b1a397a\b[^>]*>/i');
    }

    public function render(Page $page, string $html, bool $editor = false): string
    {
        if ($page->slug === 'home') {
            foreach (['25bd1f91' => 'channel-partners.php', '13a5ec55' => 'packages.php'] as $id => $path) {
                $html = preg_replace_callback(
                    '~(data-id=["\']'.$id.'["\'][^>]*>\s*(?:<div[^>]*>\s*)*<a\b[^>]*\bhref=)["\'][^"\']*["\']~i',
                    fn ($m) => $m[1].'"'.e(url($path)).'"', $html
                );
            }
        }

        if (! in_array($page->slug, ['home', 'packages'], true) || ! ($original = $this->grid($html))) {
            return $html;
        }

        // Prefer the dedicated page for legacy sites with two different grids.
        $grid = $this->savedGrid() ?? $original;
        $grid = str_replace('href="#enrol"', 'href="'.e(url('packages.php#enrol')).'"', $grid);
        $active = $grid;
        while ($card = HtmlSection::find($active, '/<div\b[^>]*data-package-active="0"[^>]*>/i')) {
            $active = str_replace($card, '', $active);
        }
        $html = str_replace($original, $editor ? $grid : $active, $html);

        return $page->slug === 'packages' ? $this->options($html, $active) : $html;
    }

    private function savedGrid(): ?string
    {
        foreach (Page::whereIn('slug', ['packages', 'home'])->whereNotNull('content_html')
            ->orderByRaw("case when slug = 'packages' then 0 else 1 end")->pluck('content_html') as $html) {
            if ($grid = $this->grid($html)) {
                return $grid;
            }
        }

        return null;
    }

    public function publish(Page $page, string $html, bool $changed): string
    {
        if (! in_array($page->slug, ['home', 'packages'], true) || ! ($grid = $this->grid($html))) {
            return $html;
        }

        if (! $changed) {
            return str_replace($grid, $this->savedGrid() ?? $grid, $html);
        }

        $other = Page::where('slug', $page->slug === 'home' ? 'packages' : 'home')->first();
        if ($other && ($old = $this->grid((string) $other->content_html))) {
            $other->update(['content_html' => str_replace($old, $grid, $other->content_html)]);
        }

        return $html;
    }

    private function options(string $html, string $grid): string
    {
        $dom = new DOMDocument();
        $dom->loadHTML('<meta charset="utf-8">'.$grid, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $xpath = new DOMXPath($dom);
        $options = '';
        foreach ($xpath->query('//body/div/div') as $card) {
            $code = trim($xpath->evaluate('string(.//p[1])', $card));
            $name = trim($xpath->evaluate('string(.//h3[1])', $card));
            $label = e(implode(' – ', array_filter([$code, $name], 'strlen')));
            if ($label !== '') {
                $options .= '<option value="'.$label.'">'.$label.'</option>';
            }
        }

        return preg_replace_callback('~(<select\b[^>]*id=["\']form-field-(?:enq|pay)_package["\'][^>]*>).*?</select>~is',
            fn ($m) => $m[1].$options.'</select>', $html);
    }
}
