<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Builder;
use App\Models\CallRequest;
use App\Models\Page;
use App\Mail\ProjectEnquiryReceived;
use App\Models\Project;
use Database\Seeders\PropertyCatalogSeeder;
use Database\Seeders\ProjectEnquirySeeder;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_linked_frontend_pages_render(): void
    {
        $this->seed(PageSeeder::class);
        foreach ([
            '/about.php',
            '/channel-partners.php',
            '/services.php',
            '/how-we-work.php',
            '/packages.php',
            '/contact.php',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->assertFileExists(public_path('assets/css/site.css'));
        $this->get('/')
            ->assertOk()
            ->assertSee('assets/css/site.css?v=12', false)
            ->assertSee('assets/js/site.js?v=2', false)
            ->assertSee('/builders/elegant-lotus-court', false)
            ->assertDontSee('partner logo → featured projects', false)
            ->assertSee('Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png', false);
        $this->assertStringContainsString(
            'background-size:cover!important',
            file_get_contents(public_path('assets/css/site.css'))
        );
        $this->assertStringContainsString(
            '@media(max-width:420px)',
            file_get_contents(public_path('assets/css/site.css'))
        );
        $this->assertStringContainsString(
            'box-sizing:border-box!important',
            file_get_contents(public_path('assets/css/site.css'))
        );
        $this->assertStringContainsString(
            'kshetram-menu-open',
            file_get_contents(public_path('assets/js/site.js'))
        );
    }

    public function test_admin_can_log_in_view_dashboard_and_update_profile(): void
    {
        $this->seed(PageSeeder::class);
        $admin = Admin::create([
            'name' => 'Kshetram Administrator',
            'email' => 'admin@kshetram.com',
            'password' => Hash::make('admin@123'),
        ]);

        $this->get('/admin')->assertOk()->assertSee('Go to website');
        $this->get('/admin/dashboard')->assertRedirect('/admin');

        $this->post('/admin', [
            'email' => 'admin@kshetram.com',
            'password' => 'admin@123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Good to see you')->assertSee('Appearance')->assertSee('Recent call requests')->assertSee('Website pages')->assertSee('sidebar-open')->assertSee('desktopSidebarToggle');
        $this->get('/admin/pages/home/document')
            ->assertOk()
            ->assertSee('Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png', false);
        $this->get('/admin/appearance/themes')->assertOk()->assertSee('Kshetram Realty')->assertSee('Customize')->assertSee('Quick page access');
        $this->get('/admin/pages/about')->assertRedirect(route('admin.themes.customize', 'about'));
        $this->get('/admin/appearance/themes/default/customize/about')
            ->assertOk()
            ->assertSee('cropper.min.js')
            ->assertSee('sweetalert2')
            ->assertSee('Theme customizer')
            ->assertSee('Live preview')
            ->assertSee('Publish changes')
            ->assertSee('Change photo')
            ->assertSee('Text content')
            ->assertSee('Hero banner')
            ->assertSee('Photo gallery')
            ->assertSee('data-device="tablet"', false)
            ->assertSee('data-device="mobile"', false)
            ->assertSee('refreshPreview')
            ->assertSee('desktop:{width:1920,height:1080}', false)
            ->assertSee('height:1080', false)
            ->assertSee("shell.style.height=shellHeight+'px'", false)
            ->assertSee('--min-height:950px!important', false)
            ->assertSee('syncSectionFromPreview', false)
            ->assertSee('replayPreviewAnimations', false)
            ->assertDontSee('animation:none!important', false)
            ->assertSee('target.el.src=image', false)
            ->assertSee('scroll-active', false)
            ->assertSee('Add photo')
            ->assertSee('remove-photo', false)
            ->assertSee('togglePreviewMenu', false)
            ->assertSee('sandbox="allow-same-origin"', false)
            ->assertDontSee('contenteditable', false);
        $this->get('/admin/call-requests')->assertOk()->assertSee('All requests');

        $this->put('/admin/profile', [
            'name' => 'Kshetram Admin',
            'email' => 'admin@kshetram.com',
            'phone' => '+91 98765 43210',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('admins', [
            'id' => $admin->id,
            'name' => 'Kshetram Admin',
            'phone' => '+91 98765 43210',
        ]);
    }

    public function test_call_requests_are_stored_and_pages_can_be_published(): void
    {
        $this->seed(PageSeeder::class);

        $this->post('/call-requests', [
            'referer_title' => 'Our Services',
            'form_fields' => [
                'name' => 'Test Visitor',
                'mobile' => '+91 99999 99999',
                'email' => 'visitor@example.com',
                'interest' => 'Property',
                'time' => 'Morning',
                'message' => 'Please call me.',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('call_requests', ['name' => 'Test Visitor', 'source' => 'Our Services']);

        $admin = Admin::create(['name' => 'Admin', 'email' => 'cms@example.com', 'password' => 'admin@123']);
        $page = Page::where('slug', 'about')->firstOrFail();
        $html = '<!doctype html><html><head><title>Edited</title></head><body><h1>Updated from CMS</h1></body></html>';

        $this->actingAs($admin, 'admin')
            ->putJson(route('admin.pages.update', $page), ['content_html' => $html])
            ->assertOk();

        $this->get('/about.php')->assertOk()->assertSee('Updated from CMS');
    }

    public function test_saved_local_asset_urls_are_rewritten_for_the_hosted_domain(): void
    {
        $this->seed(PageSeeder::class);
        $page = Page::where('slug', 'about')->firstOrFail();
        $page->update([
            'content_html' => '<!doctype html><html><head><link rel="stylesheet" href="http://127.0.0.1:8000/assets/site.css"><script src="http:\/\/localhost:8000\/assets\/site.js"></script></head><body>Hosted</body></html>',
        ]);

        $response = $this
            ->withServerVariables([
                'HTTP_HOST' => 'good-lawngreen-partridge-99.hostingersite.com',
                'SERVER_NAME' => 'good-lawngreen-partridge-99.hostingersite.com',
                'SERVER_PORT' => 443,
                'HTTPS' => 'on',
                'REQUEST_SCHEME' => 'https',
            ])
            ->get('https://good-lawngreen-partridge-99.hostingersite.com/about.php');

        $response
            ->assertOk()
            ->assertDontSee('127.0.0.1', false)
            ->assertDontSee('localhost', false)
            ->assertSee('https://good-lawngreen-partridge-99.hostingersite.com/assets/site.css', false)
            ->assertSee('https:\/\/good-lawngreen-partridge-99.hostingersite.com\/assets\/site.js', false);
    }

    public function test_builder_projects_and_project_enquiries_work_end_to_end(): void
    {
        Mail::fake();
        $this->seed(PageSeeder::class);
        $this->seed(PropertyCatalogSeeder::class);

        $this->get('/channel-partners.php')
            ->assertOk()
            ->assertSee('/builders/aurum-estates', false)
            ->assertSee('6 Projects');
        $this->get('/builders/aurum-estates')
            ->assertOk()
            ->assertSee('Projects by')
            ->assertSee('Channel Partners')
            ->assertDontSee('Active projects')
            ->assertDontSee('Why Choose')
            ->assertSee('/projects/aurum-veranda', false);
        $project = Project::where('slug', 'aurum-veranda')->firstOrFail();
        $this->get('/projects/aurum-veranda')
            ->assertOk()
            ->assertSee('Enquire About Aurum Veranda')
            ->assertSee('Curated Gallery');

        $this->post(route('projects.enquiries.store', $project), [
            'name' => 'Aditi Mehta',
            'mobile' => '+91 98200 11223',
            'email' => 'aditi@example.com',
            'preferred_configuration' => '3 BHK Veranda',
            'message' => 'Please arrange a private viewing.',
        ])->assertRedirect();

        $this->assertDatabaseHas('project_enquiries', [
            'project_id' => $project->id,
            'name' => 'Aditi Mehta',
            'status' => 'new',
        ]);
        Mail::assertSent(ProjectEnquiryReceived::class, fn ($mail) => $mail->hasTo('abc@gmail.com'));

        $admin = Admin::create(['name' => 'Admin', 'email' => 'projects@example.com', 'password' => 'password']);
        $this->actingAs($admin, 'admin')
            ->get(route('admin.project-enquiries.index'))
            ->assertOk()
            ->assertSee('Aditi Mehta')
            ->assertSee('Aurum Veranda');
        $this->actingAs($admin, 'admin')
            ->get(route('admin.catalog.index'))
            ->assertOk()
            ->assertSee('Partners & Projects')
            ->assertSee('Aurum Veranda');
        $this->actingAs($admin, 'admin')
            ->get(route('admin.catalog.projects.edit', $project))
            ->assertOk()
            ->assertDontSee('Visible on website')
            ->assertSee('Key highlights')
            ->assertSee('Add more gallery photos');

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.catalog.projects.status', $project), ['active' => 0])
            ->assertRedirect();
        $this->assertFalse($project->fresh()->active);
        $this->actingAs($admin, 'admin')
            ->patch(route('admin.catalog.projects.status', $project), ['active' => 1])
            ->assertRedirect();
        $this->assertTrue($project->fresh()->active);

        $partner = Builder::where('slug', 'aurum-estates')->firstOrFail();
        $this->actingAs($admin, 'admin')
            ->patch(route('admin.catalog.builders.status', $partner), ['active' => 0])
            ->assertRedirect();
        $this->assertFalse($partner->fresh()->active);
        $this->actingAs($admin, 'admin')
            ->patch(route('admin.catalog.builders.status', $partner), ['active' => 1])
            ->assertRedirect();
        $this->assertTrue($partner->fresh()->active);

        $this->seed(ProjectEnquirySeeder::class);
        $this->assertDatabaseCount('project_enquiries', 21);

        $deletableProject = Project::where('slug', 'aurum-horizon')->firstOrFail();
        $projectPageId = $deletableProject->page_id;
        $this->actingAs($admin, 'admin')->delete(route('admin.catalog.projects.destroy', $deletableProject))->assertRedirect(route('admin.catalog.index'));
        $this->assertDatabaseMissing('projects', ['id' => $deletableProject->id]);
        $this->assertDatabaseMissing('pages', ['id' => $projectPageId]);

        $deletablePartner = Builder::where('slug', 'sapphire-landmark')->firstOrFail();
        $partnerProjectIds = $deletablePartner->projects()->pluck('id')->all();
        $this->actingAs($admin, 'admin')->delete(route('admin.catalog.builders.destroy', $deletablePartner))->assertRedirect(route('admin.catalog.index'));
        $this->assertDatabaseMissing('builders', ['id' => $deletablePartner->id]);
        foreach ($partnerProjectIds as $partnerProjectId) {
            $this->assertDatabaseMissing('projects', ['id' => $partnerProjectId]);
        }
    }
}
