<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Page;
use Database\Seeders\PageSeeder;
use Database\Seeders\PropertyCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class WebsiteUpdatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_details_and_icons_publish_from_any_customizer_without_replacing_faqs(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $this->seed(PageSeeder::class);
        $this->actingAs(Admin::create(['name' => 'Admin', 'email' => 'contact@example.com', 'password' => 'secret123']), 'admin');
        $contact = '<div id="request-a-call"><div><img src="/icon.png">Updated office</div></div>';
        $this->putJson(route('admin.pages.update', 'services'), [
            'content_html' => '<html><body>'.$contact.'</body></html>',
        ])->assertOk();
        foreach (['/', '/contact.php', '/about.php', '/channel-partners.php', '/packages.php', '/process-and-guidance.php', '/privacy-policy'] as $uri) {
            $this->get($uri)->assertOk()->assertSee('Updated office')->assertSee('/icon.png', false)
                ->assertSee('href="https://wa.me/919933004407"', false);
        }
        $this->get(route('admin.pages.document', 'contact'))->assertSee('Updated office')->assertSee('elementor-accordion-title');
        $this->putJson(route('admin.pages.update', 'contact'), [
            'content_html' => '<html><body>'.str_replace('Updated office', 'New address', $contact).'FAQ text</body></html>',
        ])->assertOk();
        $this->get('/services.php')->assertSee('New address')->assertDontSee('FAQ text');
        $this->putJson(route('admin.pages.update', 'services'), [
            'content_html' => '<html><body>'.$contact.'</body></html>', 'contact_changed' => false,
        ])->assertOk();
        $this->get('/contact.php')->assertSee('New address')->assertSee('FAQ text');
    }

    public function test_inactive_packages_are_editable_but_absent_from_both_pages_and_selects(): void
    {
        $this->seed(PageSeeder::class);
        $grid = view('frontend.partials.package-grid')->render();
        $grid = str_replace('data-id="5f967cb0"', 'data-id="5f967cb0" data-package-active="0"', $grid);
        Page::where('slug', 'home')->update(['content_html' => '<html><body>'.$grid.'</body></html>']);
        foreach (['/', '/packages.php'] as $url) {
            $this->get($url)->assertOk()->assertSee('KRT001')->assertSee('KRT003')->assertDontSee('KRT002');
        }
        $this->actingAs(Admin::create(['name' => 'Admin', 'email' => 'status@example.com', 'password' => 'secret123']), 'admin');
        $this->get(route('admin.pages.document', 'packages'))->assertSee('KRT002')->assertSee('data-package-active="0"', false);
    }

    public function test_process_tabs_target_each_local_service_and_follow_saved_edits(): void
    {
        $this->seed(PageSeeder::class);
        $page = $this->get('/process-and-guidance.php')->assertOk()
            ->assertDontSee('how-we-work.php#step-', false)->getContent();
        $ids = ['agricultural-land', 'na-commercial-land', 'plots-gated-community',
            'bungalows-farmhouses', 'land-development', 'real-estate-investments'];
        foreach ($ids as $id) {
            $this->assertStringContainsString('href="#'.$id.'"', $page);
            $this->assertSame(1, substr_count($page, 'id="'.$id.'"'));
        }
        $this->assertStringContainsString('<b>01</b>AGRICULTURAL LAND', $page);

        Page::where('slug', 'process-and-guidance')->update(['content_html' =>
            '<html><body><section class="pg-pillars-section">Old tabs</section>'
            .'<section id="land" class="svc-zig-section"><h2 class="svc-zig-title">01. Plan &amp; inspect</h2></section>'
            .'<section id="other" class="svc-zig-section" style="display: none !important"><h2 class="svc-zig-title">Hidden</h2></section>'
            .'<section id="land" class="svc-zig-section"><h2 class="svc-zig-title">New service</h2></section></body></html>']);
        $this->get('/process-and-guidance.php')->assertOk()->assertDontSee('Old tabs')
            ->assertSeeInOrder(['href="#land"', '<b>01</b>Plan &amp; inspect', 'href="#land-2"', '<b>02</b>New service', 'id="land-2"'], false)
            ->assertDontSee('href="#other"', false);
    }

    public function test_package_edits_flow_between_both_customizers_and_enrolment_forms(): void
    {
        $this->seed(PageSeeder::class);
        $this->actingAs(Admin::create(['name' => 'Admin', 'email' => 'packages@example.com', 'password' => 'secret123']), 'admin');
        $card = '<div><p>KRT004</p><h3>Diamond &amp; Gold</h3></div>';
        $grid = '<div class="elementor-element-b1a397a">'.$card.'</div>';
        $home = '<html><body><div data-id="25bd1f91"><a href="#partners">Explore Partners</a></div>'
            .'<div data-id="13a5ec55"><a href="#packages">View Packages</a></div>'.$grid.'</body></html>';
        $this->putJson(route('admin.pages.update', 'home'), ['content_html' => $home])->assertOk();
        $this->get('/')->assertOk()->assertSee('href="'.url('channel-partners.php').'"', false)
            ->assertSee('href="'.url('packages.php').'"', false);
        $this->get(route('admin.pages.document', 'packages'))->assertOk()->assertSee('Diamond & Gold');
        $page = $this->get('/packages.php')->assertOk()->assertDontSee('KRT001')->getContent();
        $this->assertSame(2, substr_count($page, 'value="KRT004 – Diamond &amp; Gold"'));

        $packages = '<html><body>Other details'.$grid.'</body></html>';
        $this->putJson(route('admin.pages.update', 'packages'), ['content_html' => str_replace('Diamond', 'Silver', $packages)])->assertOk();
        $this->get('/')->assertSee('Silver & Gold');
        $this->putJson(route('admin.pages.update', 'home'), ['content_html' => $home, 'packages_changed' => false])->assertOk();
        $this->get(route('admin.pages.document', 'home'))->assertSee('Silver & Gold');
        $this->putJson(route('admin.pages.update', 'home'), ['content_html' => str_replace($card, '', $home)])->assertOk();
        $this->get('/packages.php')->assertSee('Other details')->assertDontSee('KRT004');
    }

    public function test_navbar_logo_menu_order_and_removed_request_call_button(): void
    {
        $this->seed(PageSeeder::class);

        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('Quicksand', false)
            ->assertSee('LEGACY. TRUST. ASSURANCE.', false)
            ->assertSee('kr-logo-tm', false)
            ->assertDontSee('elementor-element-7a995990', false);

        $html = $response->getContent();
        $expectedMenu = [
            'Home',
            'About us',
            'Our services',
            'How we work',
            'Channel partners',
            'Packages',
            'Process and guidance',
            'Contact us',
        ];
        $pos = -1;
        foreach ($expectedMenu as $label) {
            $found = strpos($html, '>'.$label.'</a>', $pos + 1);
            $this->assertNotFalse($found, "Missing or out-of-order navbar menu item: {$label}");
            $pos = $found;
        }
    }

    public function test_footer_updates_on_all_frontend_pages(): void
    {
        $this->seed(PageSeeder::class);

        foreach (['/', '/about.php', '/services.php', '/how-we-work.php', '/channel-partners.php', '/packages.php', '/process-and-guidance.php', '/explore-opportunities.php', '/contact.php'] as $uri) {
            $response = $this->get($uri)->assertOk();
            $content = $response->getContent();

            $response->assertDontSee('Visited by appointment', false)
                ->assertDontSee('The Private Line', false)
                ->assertDontSee('elementor-element-72323825', false)
                ->assertDontSee('elementor-element-edfc91f', false)
                ->assertSee('>Info<', false)
                ->assertDontSee('>Visit<', false)
                ->assertSee('© 2027 KSHETRAM REALTY LLP', false)
                ->assertDontSee('© 2026 KSHETRAM REALTY LLP', false)
                ->assertSee('explore-opportunities.php', false)
                ->assertSee('Explore Opportunity', false);

            // Explore Opportunity appears right after Packages in footer
            $packagesPos = strpos($content, '>Packages</a>');
            $explorePos = strpos($content, '>Explore Opportunity</a>');
            $this->assertNotFalse($packagesPos);
            $this->assertNotFalse($explorePos);
            $this->assertGreaterThan($packagesPos, $explorePos);
        }
    }

    public function test_legacy_saved_cms_html_is_upgraded_on_frontend(): void
    {
        $this->seed(PageSeeder::class);

        $home = Page::where('slug', 'home')->firstOrFail();
        $legacyHtml = view('frontend.index')->render();
        // Inject legacy elements simulating an older saved CMS page
        $legacyHtml = str_replace(
            'class="elementor-element elementor-element-124feb04',
            'class="elementor-element elementor-element-6cce71ce"><div class="elementor-widget-container"><p><a href="#how-we-work">The process, step by step</a></p></div></div><div class="elementor-element elementor-element-124feb04',
            $legacyHtml
        );
        $legacyHtml = str_replace('View Projects', 'View Profile &amp; Projects', $legacyHtml);
        $home->update(['content_html' => $legacyHtml]);

        $response = $this->get('/')->assertOk();
        $response->assertDontSee('elementor-element-6cce71ce', false)
            ->assertDontSee('The process, step by step', false)
            ->assertDontSee('View Profile &amp; Projects', false);
    }

    public function test_legacy_shared_header_and_footer_files_are_normalized(): void
    {
        $this->seed(PageSeeder::class);
        $dir = storage_path('app/cms');
        File::ensureDirectoryExists($dir);

        $oldHeader = '<header data-elementor-type="header" data-elementor-id="309" class="elementor elementor-309 elementor-location-header"><div class="elementor-element elementor-element-35555703"><div class="e-con-inner"><div class="elementor-element elementor-element-4353b70b"><div class="elementor-widget-container"><img src="/x.png"></div></div><div class="elementor-element elementor-element-7154895b"><div class="elementor-widget-container"><p>REALTY</p></div></div><nav><ul class="elementor-nav-menu"><li class="menu-item"><a href="'.url('/').'" class="elementor-item menu-link">Home</a></li><li class="menu-item"><a href="'.url('about.php').'" class="elementor-item menu-link">About Us</a></li><li class="menu-item"><a href="'.url('channel-partners.php').'" class="elementor-item menu-link">Channel Partner</a></li><li class="menu-item"><a href="'.url('services.php').'" class="elementor-item menu-link">Our Services</a></li><li class="menu-item"><a href="'.url('process-and-guidance.php').'" class="elementor-item menu-link">Process &amp; Guidance</a></li><li class="menu-item"><a href="'.url('how-we-work.php').'" class="elementor-item menu-link">How we Work</a></li><li class="menu-item"><a href="'.url('packages.php').'" class="elementor-item menu-link">Packages</a></li><li class="menu-item"><a href="'.url('contact.php').'" class="elementor-item menu-link">Contact Us</a></li></ul></nav><div class="elementor-element elementor-element-7a995990"><div class="elementor-widget-container"><a href="#request-a-call">Request a Call</a></div></div></div></div></header>';
        $oldFooter = '<footer data-elementor-type="footer" data-elementor-id="502" class="elementor elementor-502 elementor-location-footer"><div class="elementor-element elementor-element-72323825"><p>Visited by appointment</p></div><div class="elementor-element elementor-element-1b29a4ea"><div class="elementor-element elementor-element-edfc91f"></div><div class="elementor-element elementor-element-228bb1f9"><div class="elementor-widget-container"><img src="/x.png"></div></div><div class="elementor-element elementor-element-bec8223"><div class="elementor-widget-container"><p>REALTY</p></div></div><div class="elementor-element elementor-element-7a11260d"><p><a href="#packages">Packages</a></p></div><div class="elementor-element elementor-element-76208844"><div class="elementor-widget-container"><p>Visit</p></div></div><div class="elementor-element elementor-element-784dfc2a">© 2026 KSHETRAM REALTY LLP</div></div></footer>';

        File::put($dir.'/header.html', $oldHeader);
        File::put($dir.'/footer.html', $oldFooter);

        try {
            $response = $this->get('/about.php')->assertOk();
            $response->assertDontSee('elementor-element-7a995990', false)
                ->assertDontSee('elementor-element-72323825', false)
                ->assertDontSee('elementor-element-edfc91f', false)
                ->assertSee('>Channel partners</a>', false)
                ->assertSee('>Process and guidance</a>', false)
                ->assertSee('>Info</p>', false)
                ->assertSee('© 2027 KSHETRAM REALTY LLP', false)
                ->assertSee('Explore Opportunity', false)
                ->assertSee('kr-logo-tm', false)
                ->assertSee('LEGACY. TRUST. ASSURANCE.', false);
        } finally {
            File::delete([$dir.'/header.html', $dir.'/footer.html']);
        }
    }

    public function test_css_rules_match_all_typography_layout_and_button_requirements(): void
    {
        $css = file_get_contents(public_path('assets/css/site.css'));

        // Logo font, footer bg color on navbar logo, white on footer logo, bigger icon, smaller TM
        $this->assertStringContainsString('"Quicksand"', $css);
        $this->assertStringContainsString('color:#2E1D03!important', $css);
        $this->assertStringContainsString('color:#FFFFFF!important', $css);
        $this->assertStringContainsString('width:74px!important', $css);
        $this->assertStringContainsString('width:14px;height:14px', $css);
        $this->assertStringContainsString('font-size:5.5px', $css);

        // 75px hero heading on homepage
        $this->assertStringContainsString('font-size:75px!important', $css);

        // Single-column About text and 2x2 small square CTA buttons
        $this->assertStringContainsString('.elementor-606 .elementor-element.elementor-element-cdaed78', $css);
        $this->assertStringContainsString('flex-direction:column!important', $css);
        $this->assertStringContainsString('grid-template-columns:repeat(2,minmax(0,1fr))!important', $css);
        $this->assertStringContainsString('font-size:10px!important', $css);

        // 50px H2 across frontend
        $this->assertStringContainsString('font-size:50px!important', $css);
        $this->assertStringContainsString('h2.svc-zig-title', $css);
        $this->assertStringContainsString('h2.opp-zig-title', $css);

        // Square border on buttons & hover/cursor on points
        $this->assertStringContainsString('border-radius:0!important', $css);
        $this->assertStringContainsString('[data-cms-point]', $css);
        $this->assertStringContainsString('cursor:pointer', $css);
    }

    public function test_explore_opportunities_channel_partners_and_interested_in_dropdowns(): void
    {
        $this->seed(PageSeeder::class);
        $this->seed(PropertyCatalogSeeder::class);

        // #18: Explore Opportunities has no "Opportunity · 01" etc.
        $this->get('/explore-opportunities.php')
            ->assertOk()
            ->assertDontSee('Opportunity · 01')
            ->assertDontSee('Opportunity · 02')
            ->assertDontSee('border-radius: 999px', false);

        // #19: Channel partners uses "View Projects" instead of "View Profile & Projects"
        $this->get('/channel-partners.php')
            ->assertOk()
            ->assertSee('View Projects')
            ->assertDontSee('View Profile &amp; Projects', false)
            ->assertDontSee('View Profile & Projects', false);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Partner profile &amp; all projects', false)
            ->assertDontSee('The process, step by step', false);

        // #20: Interested In dropdown matches Contact Us across all form pages
        $expectedOptions = [
            'Residential Properties',
            'Commercial Properties',
            'Land &amp; Plots',
            'Projects &amp; New Launches',
            'Investment Opportunities',
            'Packages',
        ];
        foreach (['/', '/services.php', '/how-we-work.php', '/packages.php', '/process-and-guidance.php', '/explore-opportunities.php', '/contact.php'] as $uri) {
            $res = $this->get($uri)->assertOk();
            $body = $res->getContent();
            $this->assertStringNotContainsString('<option value="Property">', $body, "Old option found on {$uri}");
            $this->assertStringNotContainsString('<option value="General">', $body, "Old option found on {$uri}");
            foreach ($expectedOptions as $opt) {
                $this->assertTrue(
                    str_contains($body, $opt) || str_contains($body, html_entity_decode($opt, ENT_QUOTES)),
                    "Missing option {$opt} on {$uri}"
                );
            }
        }
    }

    public function test_blank_fields_and_removed_points_are_hidden_on_frontend_but_editable_in_admin(): void
    {
        $this->seed(PageSeeder::class);
        $admin = Admin::create(['name' => 'Admin', 'email' => 'blanktest@example.com', 'password' => 'secret123']);

        $homeHtml = view('frontend.index')->render();
        // Simulate admin clearing Office Address (505b60c1) and clearing point #2 in How We Work (7cb01512)
        $homeHtml = preg_replace(
            '/(<div class="elementor-element elementor-element-505b60c1[^>]*>\s*<div class="elementor-widget-container">)(.*?)(<\/div>\s*<\/div>)/is',
            '$1$3',
            $homeHtml,
            1
        );
        $homeHtml = preg_replace(
            '/(<div class="elementor-element elementor-element-6013e14b[^>]*>.*?<h3[^>]*>).*?(<\/h3>)/is',
            '$1$2',
            $homeHtml,
            1
        );
        $homeHtml = preg_replace(
            '/(<div class="elementor-element elementor-element-e10789e[^>]*>\s*<div class="elementor-widget-container">)(.*?)(<\/div>\s*<\/div>)/is',
            '$1$3',
            $homeHtml,
            1
        );

        $home = Page::where('slug', 'home')->firstOrFail();
        $home->update(['content_html' => $homeHtml]);

        // Public frontend hides the entire Office Address row (icon + label) and the blank point row!
        $frontend = $this->get('/')->assertOk();
        $frontend->assertDontSee('elementor-element-749f1b49', false)
            ->assertDontSee('>Office Address<', false)
            ->assertDontSee('elementor-element-7cb01512', false);

        // Admin editor document keeps them in DOM so admin can still edit them in the drawer
        $editorDoc = $this->actingAs($admin, 'admin')
            ->get(route('admin.pages.document', $home))
            ->assertOk();
        $editorDoc->assertSee('elementor-element-505b60c1', false);
    }

    public function test_admin_theme_customizer_supports_packages_points_subdivisions_and_hover(): void
    {
        $this->seed(PageSeeder::class);
        $admin = Admin::create(['name' => 'Admin', 'email' => 'customizer@example.com', 'password' => 'secret123']);

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.themes.customize', 'home'))
            ->assertOk();

        $response->assertSee('isPointRowNode', false)
            ->assertSee('renumberList', false)
            ->assertSee('syncBlankPreview', false)
            ->assertSee('findSubdivisions', false)
            ->assertSee('addSubdivisionToSection', false)
            ->assertSee('Add subdivision', false)
            ->assertSee('Delete division', false)
            ->assertSee('data-cms-point', false)
            ->assertSee('elementor[data-elementor-type="wp-page"]', false)
            ->assertSee('kr-cms-blank-hidden', false)
            ->assertSee('editing-split', false)
            ->assertSee('previewEditingPill', false)
            ->assertSee('point-card', false)
            ->assertSee('point-card-head', false)
            ->assertSee('isAutoNumberNode', false)
            ->assertSee('friendlyPointLabel', false)
            ->assertSee('Add new point', false)
            ->assertSee('Remove', false);
    }
}
