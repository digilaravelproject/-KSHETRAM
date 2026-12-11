<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;
use Illuminate\View\View;

class FrontendPageController extends Controller
{
    public function show(string $slug): Response|View
    {
        $pageRecord = Page::where('slug', $slug)->firstOrFail();

        if ($pageRecord->content_html) {
            return response($this->refreshAssetVersions($pageRecord->content_html))
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        return $this->defaultView($pageRecord);
    }

    public function defaultView(Page $pageRecord): View
    {
        if ($pageRecord->view_name) {
            return view($pageRecord->view_name);
        }

        return view('frontend.static', compact('pageRecord'));
    }

    public function refreshAssetVersions(string $html): string
    {
        $html = preg_replace(
            '/assets\/css\/site\.css(?:\?v=\d+)?/',
            'assets/css/site.css?v=3',
            $html
        ) ?? $html;

        $bannerStyle = "background-image:url('/assets/uploads/2026/11/Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png')!important;background-position:center right!important;background-repeat:no-repeat!important;background-size:cover!important";

        return preg_replace_callback(
            '/<div\b(?=[^>]*\belementor-element-29c64995\b)[^>]*>/i',
            static function (array $matches) use ($bannerStyle): string {
                $tag = preg_replace('/\sstyle=("|\').*?\1/is', '', $matches[0]) ?? $matches[0];

                return substr($tag, 0, -1).' style="'.$bannerStyle.'">';
            },
            $html,
            1
        ) ?? $html;
    }
}
