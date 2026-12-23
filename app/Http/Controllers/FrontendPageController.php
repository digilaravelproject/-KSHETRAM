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
            $html = $this->defaultView($pageRecord)->render();

            return response($this->applySharedHeaderFooter($html))
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }
        if ($pageRecord->content_html) {
            return response($this->refreshAssetVersions($pageRecord->content_html))
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        $html = $this->defaultView($pageRecord)->render();

        return response($this->applySharedHeaderFooter($html))
            ->header('Content-Type', 'text/html; charset=UTF-8');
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
        $html = $this->applySharedHeaderFooter($html, false);
        $html = $this->rewriteLocalOrigins($html);
        if (! str_contains($html, 'process-and-guidance.php')) {
            $html = preg_replace_callback(
                '/(<li\b[^>]*>\s*<a\b[^>]*href=["\'][^"\']*services\.php["\'][^>]*>.*?<\/a>\s*<\/li>)/is',
                static function (array $matches): string {
                    $tabIndex = str_contains($matches[1], 'tabindex="-1"') ? ' tabindex="-1"' : '';
                    $pgItem = '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-712">'
                        .'<a href="'.url('process-and-guidance.php').'" class="elementor-item menu-link"'.$tabIndex.'>Process &amp; Guidance</a></li>';

                    return $matches[1]."\n".$pgItem;
                },
                $html
            ) ?? $html;
        }
        $html = $this->syncActiveNavMenu($html);
        if (str_contains($html, 'elementor-606')) {
            $html = preg_replace('/<div\b[^>]*\bkr-about-cta-row\b[^>]*>.*?<\/div>/is', '', $html) ?? $html;
            $ctaRow = '<div class="kr-about-cta-row">'
                .'<a class="kr-about-cta-btn" href="'.url('explore-opportunities.php').'">Explore Opportunities</a>'
                .'<a class="kr-about-cta-btn" href="'.url('channel-partners.php').'">Explore Partners</a>'
                .'<a class="kr-about-cta-btn" href="'.url('packages.php').'">View Packages</a>'
                .'<a class="kr-about-cta-btn" href="'.url('contact.php').'">Request a Call</a>'
                .'</div>';
            $html = preg_replace(
                '/(<div\b[^>]*\belementor-element-7f96b09b\b[^>]*>.*?<\/div>\s*<\/div>\s*<\/div>)(\s*<\/div>)/is',
                '$1'.$ctaRow.'$2',
                $html,
                1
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
        $html = $this->syncContactInterestOptions($html);

        $html = preg_replace(
            '/assets\/css\/site\.css(?:\?v=\d+)?/',
            'assets/css/site.css?v=12',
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

    private function syncContactInterestOptions(string $html): string
    {
        if (! str_contains($html, 'form-field-interest')) {
            return $html;
        }

        $options = [
            'Residential Properties',
            'Commercial Properties',
            'Land & Plots',
            'Projects & New Launches',
            'Investment Opportunities',
            'Packages',
        ];
        $selectedInterest = (string) request()->query('interest', '');

        $html = preg_replace_callback(
            '/(<select\b[^>]*\bid=["\']form-field-interest["\'][^>]*>)(.*?)(<\/select>)/is',
            static function (array $matches) use ($options, $selectedInterest): string {
                $inner = '';
                foreach ($options as $opt) {
                    $escaped = e($opt);
                    $selected = $selectedInterest === $opt ? ' selected' : '';
                    $inner .= "\n".'<option value="'.$escaped.'"'.$selected.'>'.$escaped.'</option>';
                }

                return $matches[1].$inner."\n".$matches[3];
            },
            $html
        ) ?? $html;

        if (! str_contains($html, 'kr-interest-autoselect')) {
            $script = '<script id="kr-interest-autoselect">(function(){var p=new URLSearchParams(window.location.search).get("interest"),s=document.getElementById("form-field-interest");if(p&&s){for(var i=0;i<s.options.length;i++){if(s.options[i].value===p){s.selectedIndex=i;break;}}}})();</script>';
            $html = str_ireplace('</body>', $script.'</body>', $html);
        }

        return $html;
    }

    public function applySharedHeaderFooter(string $html, bool $syncNav = true): string
    {
        $headerPath = storage_path('app/cms/header.html');
        if (is_file($headerPath)) {
            $sharedHeader = (string) file_get_contents($headerPath);
            if ($sharedHeader !== '') {
                $html = preg_replace(
                    '/<header\b[^>]*data-elementor-type=["\']header["\'][^>]*>.*?<\/header>/is',
                    $sharedHeader,
                    $html,
                    1
                ) ?? $html;
            }
        }

        $footerPath = storage_path('app/cms/footer.html');
        if (is_file($footerPath)) {
            $sharedFooter = (string) file_get_contents($footerPath);
            if ($sharedFooter !== '') {
                $html = preg_replace(
                    '/<footer\b[^>]*data-elementor-type=["\']footer["\'][^>]*>.*?<\/footer>/is',
                    $sharedFooter,
                    $html,
                    1
                ) ?? $html;
            }
        }

        if ($syncNav) {
            $html = $this->rewriteLocalOrigins($html);
            $html = $this->syncActiveNavMenu($html);
        }

        return $html;
    }

    private function syncActiveNavMenu(string $html): string
    {
        $route = request()->route()?->getName();
        $routeTargets = [
            'home' => '',
            'frontend.about' => 'about.php',
            'frontend.partners' => 'channel-partners.php',
            'frontend.services' => 'services.php',
            'frontend.process-and-guidance' => 'process-and-guidance.php',
            'frontend.how' => 'how-we-work.php',
            'frontend.packages' => 'packages.php',
            'frontend.contact' => 'contact.php',
        ];
        $activeTarget = $routeTargets[$route] ?? null;
        $basePath = trim((string) parse_url(url('/'), PHP_URL_PATH), '/');

        return preg_replace_callback(
            '/<header\b[^>]*>.*?<\/header>/is',
            static function (array $headerMatch) use ($activeTarget, $basePath): string {
                $headerHtml = $headerMatch[0];
                // Ensure circled TM badge sits on the logo icon corner and remove inline ™ from KSHETRAM text
                $headerHtml = preg_replace(
                    '/(<div\b[^>]*\belementor-element-(?:4353b70b|524d8d9)\b[^>]*>.*?<img\b[^>]*>)(?!\s*<span\b[^>]*kr-logo-tm)/is',
                    '$1<span class="kr-logo-tm" aria-hidden="true">TM</span>',
                    $headerHtml
                ) ?? $headerHtml;
                $headerHtml = preg_replace(
                    '/(KSHETRAM)\s*(?:™|&trade;|<sup\b[^>]*>.*?<\/sup>)/is',
                    '$1',
                    $headerHtml
                ) ?? $headerHtml;
                // Ensure 3rd tagline line is present below REALTY
                if (! str_contains($headerHtml, 'kr-brand-tagline')) {
                    $taglineBlock = '<div class="elementor-element kr-brand-tagline-wrap elementor-widget elementor-widget-heading" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default"><div class="elementor-widget-container"><p class="elementor-heading-title elementor-size-default kr-brand-tagline">LEGACY. TRUST. ASSURANCE.</p></div></div>';
                    $headerHtml = preg_replace(
                        '/(<div\b[^>]*\belementor-element-(?:7154895b|dbfc10a)\b[^>]*>.*?<\/div>\s*<\/div>)/is',
                        '$1'.$taglineBlock,
                        $headerHtml
                    ) ?? $headerHtml;
                }

                return preg_replace_callback(
                    '/<li\b([^>]*)>\s*<a\b([^>]*)>(.*?)<\/a>\s*<\/li>/is',
                    static function (array $itemMatch) use ($activeTarget, $basePath): string {
                        $liAttrs = $itemMatch[1];
                        $aAttrs = $itemMatch[2];
                        $label = $itemMatch[3];

                        if (! str_contains($liAttrs, 'menu-item') && ! str_contains($aAttrs, 'menu-link')) {
                            return $itemMatch[0];
                        }

                        $liAttrs = preg_replace('/\b(?:current-menu-item|page_item|current_page_item)\b\s*/i', '', $liAttrs) ?? $liAttrs;
                        $aAttrs = preg_replace('/\s+aria-current=["\']page["\']/i', '', $aAttrs) ?? $aAttrs;
                        $aAttrs = preg_replace('/\belementor-item-active\b\s*/i', '', $aAttrs) ?? $aAttrs;

                        $isActive = false;
                        if ($activeTarget !== null && preg_match('/\bhref=["\']([^"\']+)["\']/i', $aAttrs, $hrefMatch)) {
                            $path = trim((string) parse_url($hrefMatch[1], PHP_URL_PATH), '/');
                            if ($basePath !== '' && str_starts_with($path, $basePath)) {
                                $path = trim(substr($path, strlen($basePath)), '/');
                            }
                            $isActive = $activeTarget === ''
                                ? ($path === '')
                                : ($path === $activeTarget);
                        }

                        if ($isActive) {
                            $liAttrs = preg_replace('/\bclass=(["\'])/i', 'class=$1current-menu-item page_item current_page_item ', $liAttrs, 1) ?? $liAttrs;
                            $aAttrs = preg_replace('/\bclass=(["\'])/i', 'class=$1elementor-item-active ', $aAttrs, 1) ?? $aAttrs;
                            $aAttrs .= ' aria-current="page"';
                        }

                        return '<li'.$liAttrs.'><a'.$aAttrs.'>'.$label.'</a></li>';
                    },
                    $headerHtml
                ) ?? $headerHtml;
            },
            $html
        ) ?? $html;
    }
}
