<?php

namespace App\Http\Controllers;

use App\Models\Builder;
use App\Models\Page;
use App\Models\Project;
use App\Support\PackageGrid;
use DOMDocument;
use DOMElement;
use DOMXPath;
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
            return response($this->refreshAssetVersions(app(PackageGrid::class)->render($pageRecord, $pageRecord->content_html)))
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        $html = app(PackageGrid::class)->render($pageRecord, $this->defaultView($pageRecord)->render());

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

    public function refreshAssetVersions(string $html, bool $isEditor = false): string
    {
        $html = $this->applySharedHeaderFooter($html, false, $isEditor);
        $html = $this->rewriteLocalOrigins($html);
        $html = $this->ensureQuicksandFont($html);
        if (! str_contains($html, 'process-and-guidance.php')) {
            $html = preg_replace_callback(
                '/(<li\b[^>]*>\s*<a\b[^>]*href=["\'][^"\']*services\.php["\'][^>]*>.*?<\/a>\s*<\/li>)/is',
                static function (array $matches): string {
                    $tabIndex = str_contains($matches[1], 'tabindex="-1"') ? ' tabindex="-1"' : '';
                    $pgItem = '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-712">'
                        .'<a href="'.url('process-and-guidance.php').'" class="elementor-item menu-link"'.$tabIndex.'>Process and guidance</a></li>';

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

            // Remove "The process, step by step" link in How We Work on homepage
            $html = self::removeDivByClass($html, 'elementor-element-6cce71ce');

            // Ensure What We Offer wrapper is discoverable in Theme Customizer
            $html = preg_replace(
                '/<div\b([^>]*\bclass=["\'][^"\']*\bkr-offer\b[^"\']*["\'])(?![^>]*data-element_type)/i',
                '<div$1 data-element_type="container" data-theme-label="What We Offer"',
                $html
            ) ?? $html;
        }

        // Remove "Opportunity · 01" etc. eyebrows on Explore Opportunities page
        $html = preg_replace('/<p\b[^>]*\bclass=["\'][^"\']*\bopp-zig-eyebrow\b[^"\']*["\'][^>]*>.*?<\/p>/is', '', $html) ?? $html;

        // Normalize Channel Partner button text to "View Projects"
        $html = preg_replace('/View Profile\s*(?:&amp;|&)\s*Projects/i', 'View Projects', $html) ?? $html;
        $html = str_ireplace('Partner profile &amp; all projects', 'View Projects', $html);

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
            'function syncPartners(){var cards=Array.from(document.querySelectorAll(".kr-pcard[data-slug]"));if(!cards.length)return;var template=cards[0],parent=template.parentNode,marker=parent.querySelector(".kr-more-wrap");cards.forEach(function(card){card.remove()});partners.forEach(function(partner,index){var card=template.cloneNode(true),img=card.querySelector("img"),link=card.querySelector("a");card.dataset.slug=partner.slug;card.classList.remove("elementor-invisible");card.classList.toggle("kr-hide",index>=6);card.setAttribute("aria-label","View "+partner.name+" projects");if(img){img.src=partner.logo;img.alt=partner.name;img.removeAttribute("srcset");img.removeAttribute("sizes");if(link)link.href=partner.url;else{link=document.createElement("a");link.href=partner.url;link.setAttribute("aria-label","View "+partner.name+" projects");img.parentNode.insertBefore(link,img);link.appendChild(img)}}parent.insertBefore(card,marker)});var more=document.getElementById("kr-more");if(more){more.hidden=partners.length<=6;more.onclick=function(){var hidden=Array.from(document.querySelectorAll(".kr-pcard.kr-hide")).slice(0,6);hidden.forEach(function(card){card.classList.remove("kr-hide")});this.hidden=!document.querySelector(".kr-pcard.kr-hide")}}}document.addEventListener("DOMContentLoaded",syncPartners);document.addEventListener("click",function(event){var card=event.target.closest(".kr-pcard[data-slug]");if(!card||event.target.closest("a"))return;window.location.href='.
            json_encode($partnerBase).'+"/"+encodeURIComponent(card.dataset.slug);});document.addEventListener("keydown",function(event){if(event.key!=="Enter"&&event.key!==" ")return;var card=event.target.closest(".kr-pcard[data-slug]");if(!card)return;event.preventDefault();window.location.href='.
            json_encode($partnerBase).'+"/"+encodeURIComponent(card.dataset.slug);});})();</script>';
        $html = str_ireplace('</body>', $partnerNavigation.'</body>', $html);
        $html = $this->syncContactInterestOptions($html);

        $html = preg_replace(
            '/assets\/css\/site\.css(?:\?v=\d+)?/',
            'assets/css/site.css?v=15',
            $html
        ) ?? $html;
        $html = preg_replace(
            '/assets\/js\/site\.js(?:\?v=\d+)?/',
            'assets/js/site.js?v=4',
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

        $html = preg_replace(
            '/(<input[^>]+name=["\']_token["\'][^>]+value=["\'])[^"\']*(["\'])/i',
            '$1'.csrf_token().'$2',
            $html
        ) ?? $html;

        if (! $isEditor) {
            $html = $this->hideEmptyContentBlocks($html);
        }

        return $html;
    }

    private function ensureQuicksandFont(string $html): string
    {
        if (str_contains($html, 'Quicksand') || ! str_contains($html, '</head>')) {
            return $html;
        }

        $link = '<link rel="stylesheet" id="kshetram-gf-quicksand-css" href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" media="all">';

        return preg_replace('/<\/head>/i', $link."\n</head>", $html, 1) ?? $html;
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
                if (str_contains($matches[1], 'data-cms-options')) {
                    return $matches[0];
                }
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

    public function applySharedHeaderFooter(string $html, bool $syncNav = true, bool $isEditor = false): string
    {
        $headerPath = storage_path('app/cms/header.html');
        if (is_file($headerPath)) {
            $sharedHeader = (string) file_get_contents($headerPath);
        } else {
            $sharedHeader = view('frontend.partials.header')->render();
        }
        if ($sharedHeader !== '') {
            $html = preg_replace(
                '/<header\b[^>]*data-elementor-type=["\']header["\'][^>]*>.*?<\/header>/is',
                $sharedHeader,
                $html,
                1
            ) ?? $html;
        }

        $footerPath = storage_path('app/cms/footer.html');
        if (is_file($footerPath)) {
            $sharedFooter = (string) file_get_contents($footerPath);
        } else {
            $renderedFooter = view('frontend.partials.footer')->render();
            $sharedFooter = preg_match('/<footer\b[^>]*data-elementor-type=["\']footer["\'][^>]*>.*?<\/footer>/is', $renderedFooter, $fm)
                ? $fm[0]
                : '';
        }
        if ($sharedFooter !== '') {
            $html = preg_replace(
                '/<footer\b[^>]*data-elementor-type=["\']footer["\'][^>]*>.*?<\/footer>/is',
                $sharedFooter,
                $html,
                1
            ) ?? $html;
        }

        $html = app(\App\Support\SiteSections::class)->render($html, $isEditor);
        $html = $this->normalizeSharedFooter($html);

        if ($syncNav) {
            $html = $this->rewriteLocalOrigins($html);
            $html = $this->syncActiveNavMenu($html);
            $html = $this->syncContactInterestOptions($html);
            if (! $isEditor) {
                $html = $this->hideEmptyContentBlocks($html);
            }
        }

        return $html;
    }

    private function normalizeSharedFooter(string $html): string
    {
        return preg_replace_callback(
            '/<footer\b[^>]*data-elementor-type=["\']footer["\'][^>]*>.*?<\/footer>/is',
            static function (array $footerMatch): string {
                $footerHtml = $footerMatch[0];

                // Remove top private-line section (72323825) and the divider line (edfc91f) under it
                if (str_contains($footerHtml, 'elementor-element-72323825')) {
                    $footerHtml = self::removeDivByClass($footerHtml, 'elementor-element-72323825');
                }
                if (str_contains($footerHtml, 'elementor-element-edfc91f')) {
                    $footerHtml = self::removeDivByClass($footerHtml, 'elementor-element-edfc91f');
                }

                // Ensure TM badge on footer logo icon
                $footerHtml = preg_replace(
                    '/(<div\b[^>]*\belementor-element-228bb1f9\b[^>]*>.*?<img\b[^>]*>)(?!\s*<span\b[^>]*kr-logo-tm)/is',
                    '$1<span class="kr-logo-tm" aria-hidden="true">TM</span>',
                    $footerHtml
                ) ?? $footerHtml;

                // Ensure LEGACY. TRUST. ASSURANCE. below REALTY in footer
                if (! str_contains($footerHtml, 'kr-brand-tagline')) {
                    $taglineBlock = '<div class="elementor-element kr-brand-tagline-wrap elementor-widget elementor-widget-heading" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default"><div class="elementor-widget-container"><p class="elementor-heading-title elementor-size-default kr-brand-tagline">LEGACY. TRUST. ASSURANCE.</p></div></div>';
                    $footerHtml = preg_replace(
                        '/(<div\b[^>]*\belementor-element-bec8223\b[^>]*>.*?<\/div>\s*<\/div>)/is',
                        '$1'.$taglineBlock,
                        $footerHtml
                    ) ?? $footerHtml;
                }

                // Change "Visit" heading to "Info"
                $footerHtml = preg_replace(
                    '/(<div\b[^>]*\belementor-element-76208844\b[^>]*>.*?<p\b[^>]*>)\s*Visit\s*(<\/p>)/is',
                    '$1Info$2',
                    $footerHtml
                ) ?? $footerHtml;

                // Change © 2026 to © 2027
                $footerHtml = preg_replace(
                    '/(©\s*)2026(\s+KSHETRAM)/i',
                    '${1}2027$2',
                    $footerHtml
                ) ?? $footerHtml;

                // Add "Explore Opportunity" below "Packages" under Partners column
                if (! str_contains($footerHtml, 'explore-opportunities.php')) {
                    $exploreLink = '<p style="margin:0 0 12px"><a href="'.url('explore-opportunities.php').'" style="color:#FFF7EA">Explore Opportunity</a></p>';
                    $footerHtml = preg_replace(
                        '/(<p\b[^>]*>\s*<a\b[^>]*>\s*Packages\s*<\/a>\s*<\/p>)/is',
                        '$1'.$exploreLink,
                        $footerHtml,
                        1
                    ) ?? $footerHtml;
                }

                return $footerHtml;
            },
            $html
        ) ?? $html;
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

                // Remove Request a Call button container from navbar if present
                if (str_contains($headerHtml, 'elementor-element-7a995990')) {
                    $headerHtml = self::removeDivByClass($headerHtml, 'elementor-element-7a995990');
                }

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

                // If legacy menu labels are still present, normalize order & labels to required order
                $hasLegacyLabels = str_contains($headerHtml, '>Channel Partner<')
                    || str_contains($headerHtml, '>Process &amp; Guidance<')
                    || str_contains($headerHtml, '>Process & Guidance<');
                if ($hasLegacyLabels) {
                    $desiredOrder = [
                        '' => 'Home',
                        'about.php' => 'About us',
                        'services.php' => 'Our services',
                        'how-we-work.php' => 'How we work',
                        'channel-partners.php' => 'Channel partners',
                        'packages.php' => 'Packages',
                        'process-and-guidance.php' => 'Process and guidance',
                        'contact.php' => 'Contact us',
                    ];
                    $headerHtml = preg_replace_callback(
                        '/(<ul\b[^>]*\bclass=["\'][^"\']*elementor-nav-menu[^"\']*["\'][^>]*>)(.*?)(<\/ul>)/is',
                        static function (array $ulMatch) use ($desiredOrder, $basePath): string {
                            preg_match_all('/<li\b[^>]*>.*?<\/li>/is', $ulMatch[2], $items);
                            if (empty($items[0])) {
                                return $ulMatch[0];
                            }
                            $byTarget = [];
                            $extras = [];
                            foreach ($items[0] as $li) {
                                if (preg_match('/\bhref=["\']([^"\']+)["\']/i', $li, $hm)) {
                                    $p = trim((string) parse_url($hm[1], PHP_URL_PATH), '/');
                                    if ($basePath !== '' && str_starts_with($p, $basePath)) {
                                        $p = trim(substr($p, strlen($basePath)), '/');
                                    }
                                    if (array_key_exists($p, $desiredOrder)) {
                                        $li = preg_replace('/(<a\b[^>]*>).*?(<\/a>)/is', '$1'.e($desiredOrder[$p]).'$2', $li, 1) ?? $li;
                                        $byTarget[$p] = $li;

                                        continue;
                                    }
                                }
                                $extras[] = $li;
                            }
                            $ordered = [];
                            foreach (array_keys($desiredOrder) as $key) {
                                if (isset($byTarget[$key])) {
                                    $ordered[] = $byTarget[$key];
                                }
                            }
                            foreach ($extras as $extra) {
                                $ordered[] = $extra;
                            }

                            return $ulMatch[1].implode("\n", $ordered).$ulMatch[3];
                        },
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

    /**
     * Hide/remove blank text widgets, blank list items, and their parent icon/label rows
     * on the frontend so leaving any field blank in the customizer never leaves empty gaps or orphan icons.
     */
    private function hideEmptyContentBlocks(string $html): string
    {
        if (! str_contains($html, 'elementor-') && ! str_contains($html, 'theme-custom-section')) {
            return $html;
        }

        if (! preg_match('/(<body\b[^>]*>)(.*?)(<\/body>)/is', $html, $bodyMatch, PREG_OFFSET_CAPTURE)) {
            return $html;
        }

        $bodyInner = $bodyMatch[2][0];
        $bodyInnerOffset = $bodyMatch[2][1];
        $bodyInnerLen = strlen($bodyInner);

        // Mask <script> and <style> blocks so libxml HTML4 parser never chokes on </ inside JS strings
        $maskedBlocks = [];
        $maskedBody = preg_replace_callback(
            '/<(script|style)\b[^>]*>.*?<\/\1>/is',
            static function (array $m) use (&$maskedBlocks): string {
                $token = '<!--KR_MASKED_'.count($maskedBlocks).'-->';
                $maskedBlocks[$token] = $m[0];

                return $token;
            },
            $bodyInner
        ) ?? $bodyInner;

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prevUseErrors = libxml_use_internal_errors(true);
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__kr_root">'.$maskedBody.'</div></body></html>';
        $loaded = $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        if (! $loaded) {
            return $html;
        }

        $xpath = new DOMXPath($dom);
        $root = $dom->getElementById('__kr_root');
        if (! $root) {
            return $html;
        }

        $cleanText = static function (?string $text): string {
            $normalized = str_replace(["\xC2\xA0", '&nbsp;'], ' ', (string) $text);

            return trim(preg_replace('/\s+/u', ' ', $normalized) ?? '');
        };

        $hasNonTextMedia = static function (DOMElement $el) use ($xpath): bool {
            return $xpath->query('.//img | .//svg | .//iframe | .//video | .//form | .//input | .//select | .//textarea', $el)->length > 0;
        };

        $removeNode = static function (DOMElement $node): void {
            if ($node->parentNode) {
                $node->parentNode->removeChild($node);
            }
        };

        // 1. Clean footer Info block lines (remove blank lines around <br> without stripping <br>)
        foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " elementor-element-755a638d ")]//*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-container ")]', $root) as $container) {
            if (! $container instanceof DOMElement) {
                continue;
            }
            $inner = '';
            foreach ($container->childNodes as $child) {
                $inner .= $dom->saveHTML($child);
            }
            $parts = preg_split('/<br\s*\/?>/i', $inner) ?: [];
            $nonEmpty = array_values(array_filter($parts, static fn (string $p): bool => $cleanText(strip_tags($p)) !== ''));
            while ($container->firstChild) {
                $container->removeChild($container->firstChild);
            }
            foreach ($nonEmpty as $idx => $partHtml) {
                if ($idx > 0) {
                    $container->appendChild($dom->createElement('br'));
                }
                $partDom = new DOMDocument('1.0', 'UTF-8');
                $prev = libxml_use_internal_errors(true);
                @$partDom->loadHTML('<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__p">'.$partHtml.'</div></body></html>');
                libxml_clear_errors();
                libxml_use_internal_errors($prev);
                $pRoot = $partDom->getElementById('__p');
                if ($pRoot) {
                    foreach ($pRoot->childNodes as $pChild) {
                        $container->appendChild($dom->importNode($pChild, true));
                    }
                } else {
                    $container->appendChild($dom->createTextNode($cleanText(strip_tags($partHtml))));
                }
            }
        }

        // 2. Remove empty <li> items in icon lists or content lists (excluding header nav)
        $listItems = [];
        foreach ($xpath->query('//li[not(ancestor::header)]', $root) as $li) {
            if ($li instanceof DOMElement) {
                $listItems[] = $li;
            }
        }
        foreach ($listItems as $li) {
            if ($cleanText($li->textContent) === '' && $xpath->query('.//img | .//input | .//select', $li)->length === 0) {
                $removeNode($li);
            }
        }

        // Remove empty icon-list widgets whose <li> items are all gone
        $iconLists = [];
        foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-icon-list ")]', $root) as $w) {
            if ($w instanceof DOMElement) {
                $iconLists[] = $w;
            }
        }
        foreach ($iconLists as $w) {
            if ($xpath->query('.//li', $w)->length === 0) {
                $removeNode($w);
            }
        }

        // 3. Remove empty contact/detail/point rows BEFORE orphaned labels/icons remain
        $candidateRows = [];
        foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " e-con ") and contains(concat(" ", normalize-space(@class), " "), " e-child ")][not(ancestor::header)]', $root) as $row) {
            if ($row instanceof DOMElement) {
                $candidateRows[] = $row;
            }
        }
        // First pass (outer-to-inner): remove icon+text rows and numbered+inner-container rows whose content is empty
        foreach ($candidateRows as $row) {
            if (! $row->parentNode) {
                continue;
            }
            $hasIcon = $xpath->query('./*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-icon ")]', $row)->length > 0;
            $textEditors = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-text-editor ")]', $row);
            $childCons = $xpath->query('./*[contains(concat(" ", normalize-space(@class), " "), " e-con ")]', $row);
            $directHeadings = $xpath->query('./*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-heading ")]', $row);

            if ($hasIcon && $textEditors->length > 0) {
                $allTextEmpty = true;
                foreach ($textEditors as $te) {
                    if ($cleanText($te->textContent) !== '') {
                        $allTextEmpty = false;
                        break;
                    }
                }
                if ($allTextEmpty) {
                    $removeNode($row);

                    continue;
                }
            }

            if ($directHeadings->length === 1 && $childCons->length === 1 && $textEditors->length > 0) {
                $innerCon = $childCons->item(0);
                if ($innerCon instanceof DOMElement && $cleanText($innerCon->textContent) === '') {
                    $removeNode($row);
                }
            }
        }
        // Second pass (inner-to-outer): remove empty direct-step rows & key/value rows
        foreach (array_reverse($candidateRows) as $row) {
            if (! $row->parentNode) {
                continue;
            }
            $hasIcon = $xpath->query('./*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-icon ")]', $row)->length > 0;
            $textEditors = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-text-editor ")]', $row);
            $childCons = $xpath->query('./*[contains(concat(" ", normalize-space(@class), " "), " e-con ")]', $row);
            $directHeadings = $xpath->query('./*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-heading ")]', $row);

            // Numbered step row with direct heading number + direct text-editor (e.g. Packages Enrol steps)
            if (! $hasIcon && $directHeadings->length === 1 && $childCons->length === 0 && $textEditors->length === 1) {
                $te = $textEditors->item(0);
                if ($te instanceof DOMElement && $cleanText($te->textContent) === '') {
                    $removeNode($row);

                    continue;
                }
            }

            // Two-heading key/value row (e.g. Statutory registrations on Contact page)
            if (! $hasIcon && $directHeadings->length === 2 && $childCons->length === 0) {
                $valHeading = $directHeadings->item(1);
                if ($valHeading instanceof DOMElement && $cleanText($valHeading->textContent) === '') {
                    $removeNode($row);

                    continue;
                }
            }

            // Two-column key/value row (e.g. Bank details on Contact page)
            if (! $hasIcon && $childCons->length === 2 && $textEditors->length === 1) {
                $col2 = $childCons->item(1);
                if ($col2 instanceof DOMElement && $cleanText($col2->textContent) === '' && ! $hasNonTextMedia($col2)) {
                    $removeNode($row);

                    continue;
                }
            }

            // Icon row left with only an icon after its child container became empty
            if ($hasIcon && $cleanText($row->textContent) === '' && $xpath->query('.//img | .//input | .//select | .//textarea | .//button', $row)->length === 0) {
                $removeNode($row);
            }
        }

        // 4. Remove empty heading, text-editor, and button widgets (in body, outside header)
        $emptyWidgets = [];
        foreach ($xpath->query('//*[not(ancestor::header)][contains(concat(" ", normalize-space(@class), " "), " elementor-widget-heading ") or contains(concat(" ", normalize-space(@class), " "), " elementor-widget-text-editor ") or contains(concat(" ", normalize-space(@class), " "), " elementor-widget-button ")]', $root) as $w) {
            if ($w instanceof DOMElement) {
                $emptyWidgets[] = $w;
            }
        }
        $removedParents = [];
        foreach ($emptyWidgets as $w) {
            if (! $w->parentNode) {
                continue;
            }
            $isButton = str_contains(' '.$w->getAttribute('class').' ', ' elementor-widget-button ');
            $txt = $cleanText($w->textContent);
            if ($txt === '' && ($isButton || ! $hasNonTextMedia($w))) {
                if ($w->parentNode instanceof DOMElement) {
                    $removedParents[] = $w->parentNode;
                }
                $removeNode($w);
            }
        }

        foreach ($xpath->query('//div[contains(concat(" ", normalize-space(@class), " "), " theme-custom-section ")]//*[self::p or self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6 or self::a]', $root) as $el) {
            if ($el instanceof DOMElement && $el->parentNode && $cleanText($el->textContent) === '' && ! $hasNonTextMedia($el)) {
                if ($el->parentNode instanceof DOMElement) {
                    $removedParents[] = $el->parentNode;
                }
                $removeNode($el);
            }
        }

        // 5. Collapse empty footer columns or containers whose children were removed
        foreach (array_reverse($removedParents) as $parent) {
            while ($parent instanceof DOMElement && $parent !== $root && $parent->parentNode) {
                $classes = ' '.$parent->getAttribute('class').' ';
                if (str_contains($classes, 'elementor-location-footer') || str_contains($classes, 'site-content')) {
                    break;
                }
                $remainingWidgets = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget ")]', $parent);
                $hasMedia = $hasNonTextMedia($parent);
                $textLeft = $cleanText($parent->textContent);
                if (! $hasMedia && $textLeft === '' && $remainingWidgets->length === 0) {
                    $next = $parent->parentNode;
                    $removeNode($parent);
                    $parent = $next;

                    continue;
                }
                if (str_contains($classes, 'elementor-element-28b4ebdd') && $textLeft === 'Info' && $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " elementor-widget-text-editor ")]', $parent)->length === 0) {
                    $removeNode($parent);
                }
                break;
            }
        }

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $dom->saveHTML($child);
        }

        if ($maskedBlocks !== []) {
            $result = strtr($result, $maskedBlocks);
        }

        return substr_replace($html, $result, $bodyInnerOffset, $bodyInnerLen);
    }

    private static function removeDivByClass(string $html, string $className): string
    {
        $pattern = '/<div\b[^>]*\b'.preg_quote($className, '/').'\b[^>]*>/is';
        while (preg_match($pattern, $html, $match, PREG_OFFSET_CAPTURE)) {
            $start = $match[0][1];
            $pos = $start + strlen($match[0][0]);
            $depth = 1;
            while ($depth > 0 && preg_match('/<\/?div\b[^>]*>/i', $html, $tag, PREG_OFFSET_CAPTURE, $pos)) {
                $tagStr = strtolower($tag[0][0]);
                $pos = $tag[0][1] + strlen($tag[0][0]);
                if (str_starts_with($tagStr, '</div')) {
                    $depth--;
                } else {
                    $depth++;
                }
            }
            if ($depth !== 0) {
                break;
            }
            $html = substr($html, 0, $start).substr($html, $pos);
        }

        return $html;
    }
}
