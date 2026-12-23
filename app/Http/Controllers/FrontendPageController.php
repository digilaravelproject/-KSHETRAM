<?php

namespace App\Http\Controllers;

use App\Models\Builder;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\View\View;

class FrontendPageController extends Controller
{
    public function show(string $slug): Response|View
    {
        $pageRecord = Page::where('slug', $slug)->firstOrFail();

        return $this->renderPage($pageRecord);
    }

    public function renderPage(Page $pageRecord): Response|View
    {
        if ($pageRecord->slug === 'channel-partners') {
            return $this->defaultView($pageRecord);
        }
        if ($pageRecord->content_html) {
            return response($this->refreshAssetVersions($pageRecord->content_html))
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        return $this->defaultView($pageRecord);
    }

    public function defaultView(Page $pageRecord): View
    {
        if ($pageRecord->kind === 'builder') {
            $builder = Builder::with(['projects' => fn ($query) => $query->where('active', true)])
                ->where('page_id', $pageRecord->id)->firstOrFail();

            return view('frontend.builders.show', compact('builder'));
        }

        if ($pageRecord->kind === 'project') {
            $project = Project::with('builder')->where('page_id', $pageRecord->id)->firstOrFail();

            return view('frontend.projects.show', compact('project'));
        }

        if ($pageRecord->view_name) {
            return view($pageRecord->view_name);
        }

        return view('frontend.static', compact('pageRecord'));
    }

    public function refreshAssetVersions(string $html): string
    {
        $html = $this->rewriteLocalOrigins($html);
        if (! str_contains($html, 'process-and-guidance.php')) {
            $html = preg_replace_callback(
                '/(<li\b[^>]*>\s*<a\b[^>]*href=["\'][^"\']*services\.php["\'][^>]*>.*?<\/a>\s*<\/li>)/is',
                static function (array $matches): string {
                    $tabIndex = str_contains($matches[1], 'tabindex="-1"') ? ' tabindex="-1"' : '';
                    $pgItem = '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-712'.nav_li('process-and-guidance').'">'
                        .'<a href="'.url('process-and-guidance.php').'"'.nav_aria('process-and-guidance').' class="elementor-item'.nav_a('process-and-guidance').' menu-link"'.$tabIndex.'>Process &amp; Guidance</a></li>';

                    return $matches[1]."\n".$pgItem;
                },
                $html
            ) ?? $html;
        }
        $html = preg_replace(
            '~\/\* partner logo → featured projects \*\/.*?\/\* thumbs inside cards \*\/~s',
            '/* Partner logos navigate directly to builder profiles. */'.PHP_EOL.'  /* thumbs inside cards */',
            $html
        ) ?? $html;
        $html = preg_replace_callback(
            '/<div\b(?=[^>]*\bid=["\']kr-panels["\'])[^>]*>/i',
            static fn (array $matches): string => rtrim(substr($matches[0], 0, -1)).' hidden style="display:none!important">',
            $html,
            1
        ) ?? $html;

        $partnerBase = rtrim(url('builders'), '/');
        $partnerData = Builder::where('active', true)->orderBy('name')->get(['slug', 'name', 'logo_path'])
            ->map(fn (Builder $partner) => [
                'slug' => $partner->slug,
                'name' => $partner->name,
                'logo' => asset($partner->logo_path),
                'url' => $partnerBase.'/'.$partner->slug,
            ])->values();
        $partnerNavigation = '<script id="kr-partner-navigation">(function(){var partners='.
            json_encode($partnerData, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP).';'.
            'function syncPartners(){var cards=Array.from(document.querySelectorAll(".kr-pcard[data-slug]"));if(!cards.length)return;var template=cards[0],parent=template.parentNode,marker=parent.querySelector(".kr-more-wrap");cards.forEach(function(card){card.remove()});partners.forEach(function(partner,index){var card=template.cloneNode(true),img=card.querySelector("img"),link=card.querySelector("a");card.dataset.slug=partner.slug;card.classList.remove("elementor-invisible");card.classList.toggle("kr-hide",index>=6);card.setAttribute("aria-label","View "+partner.name+" profile");if(img){img.src=partner.logo;img.alt=partner.name;img.removeAttribute("srcset");img.removeAttribute("sizes");if(link)link.href=partner.url;else{link=document.createElement("a");link.href=partner.url;link.setAttribute("aria-label","View "+partner.name+" profile");img.parentNode.insertBefore(link,img);link.appendChild(img)}}parent.insertBefore(card,marker)});var more=document.getElementById("kr-more");if(more){more.hidden=partners.length<=6;more.onclick=function(){var hidden=Array.from(document.querySelectorAll(".kr-pcard.kr-hide")).slice(0,6);hidden.forEach(function(card){card.classList.remove("kr-hide")});this.hidden=!document.querySelector(".kr-pcard.kr-hide")}}}document.addEventListener("DOMContentLoaded",syncPartners);document.addEventListener("click",function(event){var card=event.target.closest(".kr-pcard[data-slug]");if(!card||event.target.closest("a"))return;window.location.href='.
            json_encode($partnerBase).'+"/"+encodeURIComponent(card.dataset.slug);});document.addEventListener("keydown",function(event){if(event.key!=="Enter"&&event.key!==" ")return;var card=event.target.closest(".kr-pcard[data-slug]");if(!card)return;event.preventDefault();window.location.href='.
            json_encode($partnerBase).'+"/"+encodeURIComponent(card.dataset.slug);});})();</script>';
        $html = str_ireplace('</body>', $partnerNavigation.'</body>', $html);

        $html = preg_replace(
            '/assets\/css\/site\.css(?:\?v=\d+)?/',
            'assets/css/site.css?v=10',
            $html
        ) ?? $html;
        $html = preg_replace(
            '/assets\/js\/site\.js(?:\?v=\d+)?/',
            'assets/js/site.js?v=2',
            $html
        ) ?? $html;

        $bannerStyle = "background-image:url('/assets/uploads/2026/11/Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png')!important;background-position:center right!important;background-repeat:no-repeat!important;background-size:cover!important";

        $html = preg_replace_callback(
            '/<div\b(?=[^>]*\belementor-element-29c64995\b)[^>]*>/i',
            static function (array $matches) use ($bannerStyle): string {
                $tag = preg_replace('/\sstyle=("|\').*?\1/is', '', $matches[0]) ?? $matches[0];

                return substr($tag, 0, -1).' style="'.$bannerStyle.'">';
            },
            $html,
            1
        ) ?? $html;

        return preg_replace(
            '/(<input[^>]+name=["\']_token["\'][^>]+value=["\'])[^"\']*(["\'])/i',
            '$1'.csrf_token().'$2',
            $html
        ) ?? $html;
    }

    private function rewriteLocalOrigins(string $html): string
    {
        $host = (string) request()->server('HTTP_HOST', request()->getHttpHost());
        $host = preg_replace('/[^a-z0-9.\-:\[\]]/i', '', $host) ?: request()->getHttpHost();
        $forwardedProto = strtolower((string) request()->header('X-Forwarded-Proto'));
        $httpsEnabled = request()->isSecure()
            || strtolower((string) request()->server('HTTPS')) === 'on'
            || str_contains($forwardedProto, 'https');
        $root = ($httpsEnabled ? 'https' : 'http').'://'.$host.rtrim(request()->getBaseUrl(), '/');
        $html = preg_replace(
            '~https?://(?:127\.0\.0\.1|localhost)(?::\d+)?~i',
            $root,
            $html
        ) ?? $html;

        $escapedRoot = str_replace('/', '\\/', $root);

        return preg_replace(
            '~https?:\\\\/\\\\/(?:127\.0\.0\.1|localhost)(?::\d+)?~i',
            $escapedRoot,
            $html
        ) ?? $html;
    }
}
