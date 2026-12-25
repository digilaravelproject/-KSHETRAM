<?php

namespace Tests\Unit;

use App\Http\Controllers\FrontendPageController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FrontendNormalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_blank_footer_info_lines_and_contact_rows_are_removed_on_frontend(): void
    {
        $controller = app(FrontendPageController::class);
        $dir = storage_path('app/cms');
        File::ensureDirectoryExists($dir);

        $footerHtml = '<footer data-elementor-type="footer" data-elementor-id="502" class="elementor elementor-502 elementor-location-footer"><div class="elementor-element elementor-element-72323825"><p>Visited by appointment</p></div><div class="elementor-element elementor-element-1b29a4ea"><div class="elementor-element elementor-element-edfc91f"></div><div class="elementor-element elementor-element-7a11260d"><p><a href="#packages">Packages</a></p></div><div class="elementor-element elementor-element-76208844"><p>Visit</p></div><div class="elementor-element elementor-element-755a638d"><div class="elementor-widget-container">Line 1<br><br>hello@kshetram.in<br></div></div><div class="elementor-element elementor-element-784dfc2a">© 2026 KSHETRAM REALTY LLP</div></div></footer>';
        File::put($dir.'/footer.html', $footerHtml);

        $html = '<!DOCTYPE html><html><head></head><body>'
            .'<header data-elementor-type="header" data-elementor-id="309" class="elementor elementor-309 elementor-location-header"><div class="elementor-element elementor-element-35555703"><div class="e-con-inner"><div class="elementor-element elementor-element-7a995990"><div><a href="#request-a-call">Request a Call</a></div></div></div></div></header>'
            .'<div class="elementor-516">'
            .'<div class="elementor-element elementor-element-5cf20275 e-con e-child"><div class="elementor-widget-icon"><i></i></div><div class="e-con e-child"><div class="elementor-widget-heading"><p>Company &amp; Office Address</p></div><div class="elementor-widget-text-editor"><div class="elementor-widget-container">   </div></div></div></div>'
            .'<div class="elementor-element elementor-element-73b5d0c1 e-con e-child"><div class="elementor-widget-heading"><p>MahaRERA Registration No.</p></div><div class="elementor-widget-heading"><p></p></div></div>'
            .'<div class="elementor-element elementor-element-2de3ed12 e-con e-child"><div class="e-con e-child"><div class="elementor-widget-heading"><p>Bank Name</p></div></div><div class="e-con e-child"><div class="elementor-widget-text-editor"><div class="elementor-widget-container"></div></div></div></div>'
            .'<div class="elementor-element elementor-element-80e3cc2 e-con e-child"><div class="elementor-widget-heading"><div>1</div></div><div class="elementor-widget-text-editor"><div class="elementor-widget-container"></div></div></div>'
            .'<p class="opp-zig-eyebrow">Opportunity · 01</p>'
            .'</div>'
            .$footerHtml
            .'</body></html>';

        try {
            $frontend = $controller->refreshAssetVersions($html, false);

            $this->assertStringNotContainsString('elementor-element-7a995990', $frontend);
            $this->assertStringNotContainsString('elementor-element-5cf20275', $frontend);
            $this->assertStringNotContainsString('Company &amp; Office Address', $frontend);
            $this->assertStringNotContainsString('elementor-element-73b5d0c1', $frontend);
            $this->assertStringNotContainsString('elementor-element-2de3ed12', $frontend);
            $this->assertStringNotContainsString('elementor-element-80e3cc2', $frontend);
            $this->assertStringNotContainsString('opp-zig-eyebrow', $frontend);
            $this->assertStringNotContainsString('elementor-element-72323825', $frontend);
            $this->assertStringNotContainsString('elementor-element-edfc91f', $frontend);
            $this->assertStringContainsString('Line 1<br>hello@kshetram.in', $frontend);
            $this->assertStringContainsString('© 2027 KSHETRAM REALTY LLP', $frontend);
            $this->assertStringContainsString('Explore Opportunity', $frontend);

            // Editor mode retains editable containers so blank fields can be re-filled
            $editor = $controller->refreshAssetVersions($html, true);
            $this->assertStringContainsString('elementor-element-5cf20275', $editor);
            $this->assertStringContainsString('elementor-element-73b5d0c1', $editor);
        } finally {
            File::delete($dir.'/footer.html');
        }
    }
}
