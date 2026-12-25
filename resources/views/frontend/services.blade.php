<?php
$page = [
    'key'   => 'services',
    'title' => 'Our Services',
    'post_id' => 682,
    'body_class' => 'wp-singular page-template-default page page-id-682 wp-embed-responsive wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.14.3 group-blog ast-single-post ast-inherit-site-logo-transparent ast-hfb-header elementor-default elementor-kit-6 elementor-page elementor-page-682',
    'styles' => require resource_path('views/frontend/styles/services.php'),
];

/* ------------------------------------------------------------------
   UI PHASE: service records (Module S fields) kept in a simple array.
   Later this array will be replaced by data from the admin panel.
   Fields: heading, image, intro (rich text), points (bullet list),
           priority (display order), status (enabled / disabled)
------------------------------------------------------------------- */
$u = 'assets/uploads/2026/11/';
$services = [
    [
        'priority' => 1, 'status' => 'enabled',
        'heading'  => 'Property showcasing',
        'image'    => $u . 'South-Mumbai-Residences-at-Dusk-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
        'intro'    => 'Every project is presented as a complete entry, not a listing — curated project presentations with galleries, brochures, configurations and RERA details, so a buyer sees the full picture before the first visit.',
        'points'   => ['Image galleries and developer brochures', 'Available configurations, with price on request', 'RERA details shown clearly', 'Curated, never crowded'],
    ],
    [
        'priority' => 2, 'status' => 'enabled',
        'heading'  => 'Channel partner network',
        'image'    => $u . 'Sunlit-Architects-Workspace-with-Blueprints-and-Model-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
        'intro'    => 'A trusted network of developers and partners, each with their own dedicated project page. Every partner is verified and documented before being shown to buyers who are genuinely looking.',
        'points'   => ['Verified, documented partners', 'A dedicated project page for each partner', 'Projects shown first to genuine buyers'],
    ],
    [
        'priority' => 3, 'status' => 'enabled',
        'heading'  => 'Resale & investment advisory',
        'image'    => $u . 'Powai-Lakefront-Luxury-Courtyard-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
        'intro'    => 'Guidance on resale, rental and investment opportunities across Mumbai’s prime micro-markets, offered after a conversation to understand what you are really looking for.',
        'points'   => ['Resale opportunities', 'Rental opportunities', 'Investment opportunities in prime micro-markets'],
    ],
    [
        'priority' => 4, 'status' => 'enabled',
        'heading'  => 'Site visits & closure support',
        'image'    => $u . 'Warm-Architectural-Consultation-Office-1-1-1-1.png', 'w' => 1182, 'h' => 1330, 'sets' => ['267x300' => 267, '910x1024' => 910, '768x864' => 768],
        'intro'    => 'Appointments, negotiations and documentation, handled end to end by one point of contact — supported until the keys are in your hand.',
        'points'   => ['Site visit appointments', 'Negotiation support', 'Documentation and paperwork', 'One point of contact throughout'],
    ],
];
/* only Enabled records, in Priority order */
$services = array_values(array_filter($services, function ($s) { return $s['status'] === 'enabled'; }));
usort($services, function ($x, $y) { return $x['priority'] - $y['priority']; });

if (!function_exists('svc_e')) {
function svc_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('svc_roman')) {
function svc_roman($n) {
    $m = ['M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
    $r = ''; foreach ($m as $k => $v) { while ($n >= $v) { $r .= $k; $n -= $v; } } return $r;
}
}
if (!function_exists('svc_srcset')) {
function svc_srcset($s) {
    $i = pathinfo($s['image']); $base = $i['dirname'] . '/' . $i['filename'];
    $o = [url($s['image']) . ' ' . $s['w'] . 'w'];
    foreach ($s['sets'] as $suffix => $w) { $o[] = url($base . '-' . $suffix . '.' . $i['extension']) . ' ' . $w . 'w'; }
    return implode(', ', $o);
}
}
$svc_check = '<svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>';
$svc_arrow = '<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>';

?>
@include('frontend.partials.head')
<?php
?>
@include('frontend.partials.header')
<?php
?>

			<div id="content" class="site-content">
		<div class="ast-container">
		

	<div id="primary" class="content-area primary">

		
					<main id="main" class="site-main">
				<article class="post-682 page type-page status-publish ast-article-single" id="post-682" itemtype="https://schema.org/CreativeWork" itemscope="itemscope">
	
				<header class="entry-header ast-no-thumbnail ast-no-title ast-header-without-markup">
							</header> <!-- .entry-header -->
		
<div class="entry-content clear" itemprop="text">

<style>
/* ===== Services grid (UI) ===== */
.elementor .svc-grid-section.e-con{--content-width:1350px;--container-max-width:1350px;--padding-top:30px;--padding-bottom:110px;--padding-left:40px;--padding-right:40px;background:#F5F0E6;width:100%}
.elementor .svc-grid-section.e-con > .e-con-inner{width:100%;max-width:1350px;margin-left:auto;margin-right:auto;padding-left:0;padding-right:0}
.elementor .svc-grid.e-con{--display:grid;display:grid !important;grid-template-columns:repeat(2,minmax(0,1fr));gap:36px;width:100%;max-width:1350px;margin-left:auto;margin-right:auto}
.svc-card.e-con{--display:flex;display:flex !important;flex-direction:column;gap:0;padding:0;background:#fff;border:1px solid #E7DBC4;border-radius:22px;overflow:hidden;box-shadow:0 1px 0 rgba(70,45,5,.04);transition:transform .45s cubic-bezier(.2,.7,.2,1),box-shadow .45s,border-color .45s}
.svc-card:hover{transform:translateY(-8px);box-shadow:0 28px 60px -24px rgba(70,45,5,.35);border-color:#D4A857}
.svc-media.e-con{--display:block;display:block !important;position:relative;padding:0;width:100%;aspect-ratio:16/11;overflow:hidden;background:#E9DEC7}
.svc-media .elementor-widget-image,.svc-media .elementor-widget-image .elementor-widget-container{height:100%;width:100%;margin:0}
.svc-media img{width:100%;height:100%;object-fit:cover;display:block;transition:transform 1.1s cubic-bezier(.2,.7,.2,1)}
.svc-card:hover .svc-media img{transform:scale(1.07)}
.svc-media::after{content:"";position:absolute;inset:auto 0 0 0;height:45%;background:linear-gradient(to top,rgba(46,29,3,.55),transparent);pointer-events:none}
.svc-media .svc-num{position:absolute;top:20px;left:20px;z-index:3;width:auto;margin:0}
.svc-num .elementor-heading-title{display:inline-flex;align-items:center;justify-content:center;min-width:52px;height:52px;padding:0 16px;border-radius:999px;background:#D4A857;color:#2E1D03;font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;font-size:24px;line-height:1;letter-spacing:0;box-shadow:0 8px 20px -6px rgba(0,0,0,.35)}
.svc-body.e-con{--display:flex;display:flex !important;flex-direction:column;flex:1;gap:16px;padding:32px 34px 34px;align-items:stretch}
.svc-label .elementor-heading-title{font-family:'Albert Sans',sans-serif;font-size:12px;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:#A8691F;margin:0}
.svc-title .elementor-heading-title{font-family:'Instrument Serif',Georgia,serif;font-weight:400;font-size:40px;line-height:1.05;letter-spacing:-.02em;color:#2E1D03;margin:0}
.svc-text,.svc-text .elementor-widget-container{font-family:'Albert Sans',sans-serif;font-size:16px;line-height:1.7;color:#4F4B45}
.svc-list .elementor-icon-list-items{display:grid;gap:11px;margin:4px 0 0;padding:0;list-style:none}
.svc-list .elementor-icon-list-item{display:flex;align-items:center;gap:12px;padding:0}
.svc-list .elementor-icon-list-icon{display:flex;align-items:center;justify-content:center;flex:0 0 22px;width:22px;height:22px;border-radius:50%;background:#D4A857}
.svc-list .elementor-icon-list-icon svg{width:11px;height:11px;fill:#2E1D03}
.svc-list .elementor-icon-list-text{font-family:'Albert Sans',sans-serif;font-size:15px;color:#2E1D03;font-weight:500}
.svc-foot.e-con{--display:flex;display:flex !important;margin-top:auto;padding:22px 0 0;border-top:1px solid #EFE4CF;flex-direction:row;align-items:center}
.svc-btn .elementor-button{display:inline-flex;align-items:center;gap:10px;background:#462D05;color:#fff;font-family:'Albert Sans',sans-serif;font-size:14px;font-weight:600;letter-spacing:.04em;padding:14px 26px;border-radius:0;transition:background .3s,color .3s,gap .3s}
.svc-btn .elementor-button:hover{background:#D4A857;color:#2E1D03;gap:16px}
.svc-btn .elementor-button svg{width:13px;height:13px;fill:currentColor}
@media (max-width:1024px){.elementor .svc-grid-section.e-con{--padding-left:28px;--padding-right:28px}.elementor .svc-grid.e-con{gap:26px}.svc-title .elementor-heading-title{font-size:34px}.svc-body.e-con{padding:26px 26px 28px}}
@media (max-width:767px){.elementor .svc-grid.e-con{grid-template-columns:1fr;gap:22px}.elementor .svc-grid-section.e-con{--padding-bottom:70px;--padding-left:16px;--padding-right:16px}.svc-media.e-con{aspect-ratio:4/3}.svc-title .elementor-heading-title{font-size:32px}.svc-card:hover{transform:none}}
.elementor-element-5b66a66a,.elementor-element-5b66a66a .elementor-widget-container{font-family:'Albert Sans',sans-serif;font-size:14px;letter-spacing:.03em;color:#4F4B45}
.elementor-element-5b66a66a a{text-decoration:none}
</style>

	
			<div data-elementor-type="wp-page" data-elementor-id="682" class="elementor elementor-682" data-elementor-post-type="page">
				<div class="elementor-element elementor-element-52ff8ad7 e-con-full e-flex e-con e-parent" data-id="52ff8ad7" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-220b0d8b e-flex e-con-boxed e-con e-child" data-id="220b0d8b" data-element_type="container" data-e-type="container">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-1fd1aabe e-con-full e-flex e-con e-child" data-id="1fd1aabe" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-1728c764 e-con-full e-flex e-con e-child" data-id="1728c764" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-222ee875 e-con-full e-flex e-con e-child" data-id="222ee875" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4236ea24 e-con-full e-flex e-con e-child" data-id="4236ea24" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-1c754ace elementor-widget elementor-widget-heading" data-id="1c754ace" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Our Services</p>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-51242e1f e-con-full e-flex e-con e-child" data-id="51242e1f" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-58f7e0b8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="58f7e0b8" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">Services, handled</h1>				</div>
				</div>
				<div class="elementor-element elementor-element-2d3cd04c animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="2d3cd04c" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default"><em>end to end.</em></h1>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-26658ac4 elementor-widget__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="26658ac4" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:300}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Four services, delivered by one team — from presenting the right project to standing beside you until the keys are in your hand.								</div>
				</div>
		<div class="elementor-element elementor-element-4b947246 e-con-full e-flex e-con e-child" data-id="4b947246" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6ba8b7b2 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="6ba8b7b2" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper" style="display: none !important;">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="<?= url('#request-a-call') ?>">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Request a Call</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				<div class="elementor-element elementor-element-30253f22 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="30253f22" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:150}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper" style="display: none !important;">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="#services">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Our Services</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-5b66a66a animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="5b66a66a" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="<?= url('/') ?>" style="color:#8C5718">Home</a>  /  Our Services								</div>
				</div>
				</div>
				</div>
					</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-78413433 e-flex e-con-boxed e-con e-parent" data-id="78413433" data-element_type="container" data-e-type="container" id="services" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-26c7fd02 e-con-full e-flex e-con e-child" data-id="26c7fd02" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-35ae528c e-con-full e-flex e-con e-child" data-id="35ae528c" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-14ea1c0f e-con-full e-flex e-con e-child" data-id="14ea1c0f" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-18dea453 e-con-full e-flex e-con e-child" data-id="18dea453" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-3d9fe1e8 elementor-widget elementor-widget-heading" data-id="3d9fe1e8" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Our Services</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-11274d8b animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="11274d8b" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Four things, done by the same <em>one team.</em></h2>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-5714e4b6 e-con-full e-flex e-con e-child" data-id="5714e4b6" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-660b5e9 animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="660b5e9" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Each service has its own page of detail below — what it covers, how it is handled and who stands behind it. Whichever you need, one team and one point of contact remain with you.								</div>
				</div>
				</div>
				</div>
					</div>
				</div>
		<div class="elementor-element svc-grid-section e-flex e-con-boxed e-con e-parent" data-id="a1c93e07" data-element_type="container" data-e-type="container" id="service-list">
					<div class="e-con-inner">
		<div class="elementor-element svc-grid e-con-full e-flex e-con e-child" data-id="b27d41f5" data-element_type="container" data-e-type="container">
<?php foreach ($services as $svc_i => $svc):
    $svc_r = svc_roman($svc_i + 1);
    $svc_delay = ($svc_i % 2) * 150;
?>
		<div class="elementor-element svc-card e-con-full e-flex e-con e-child animated-slow elementor-invisible" data-id="c3e5<?= $svc_i ?>a10" data-element_type="container" data-e-type="container" data-settings="{&quot;animation&quot;:&quot;fadeInUp&quot;,&quot;animation_delay&quot;:<?= $svc_delay ?>}">
		<div class="elementor-element svc-media e-con-full e-flex e-con e-child" data-id="d4f6<?= $svc_i ?>b21" data-element_type="container" data-e-type="container">
				<div class="elementor-element svc-num elementor-widget elementor-widget-heading" data-id="e5a7<?= $svc_i ?>c32" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<div class="elementor-heading-title elementor-size-default"><?= $svc_r ?></div>				</div>
				</div>
				<div class="elementor-element elementor-widget elementor-widget-image" data-id="f6b8<?= $svc_i ?>d43" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img <?= $svc_i > 1 ? 'loading="lazy" ' : '' ?>decoding="async" width="<?= $svc['w'] ?>" height="<?= $svc['h'] ?>" src="<?= url($svc['image']) ?>" class="attachment-full size-full" alt="<?= svc_e($svc['heading']) ?>" srcset="<?= svc_srcset($svc) ?>" sizes="(max-width: 767px) 100vw, 50vw">															</div>
				</div>
				</div>
		<div class="elementor-element svc-body e-con-full e-flex e-con e-child" data-id="a7c9<?= $svc_i ?>e54" data-element_type="container" data-e-type="container">
				<div class="elementor-element svc-label elementor-widget elementor-widget-heading" data-id="b8da<?= $svc_i ?>f65" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Service  ·  <?= $svc_r ?></p>				</div>
				</div>
				<div class="elementor-element svc-title elementor-widget elementor-widget-heading" data-id="c9eb<?= $svc_i ?>076" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default"><?= svc_e($svc['heading']) ?></h3>				</div>
				</div>
				<div class="elementor-element svc-text elementor-widget elementor-widget-text-editor" data-id="dafc<?= $svc_i ?>187" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<?= svc_e($svc['intro']) ?>								</div>
				</div>
				<div class="elementor-element svc-list elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="ebad<?= $svc_i ?>298" data-element_type="widget" data-e-type="widget" data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items">
<?php foreach ($svc['points'] as $svc_pt): ?>
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<?= $svc_check ?>						</span>
										<span class="elementor-icon-list-text"><?= svc_e($svc_pt) ?></span>
									</li>
<?php endforeach; ?>
						</ul>
						</div>
				</div>
		<div class="elementor-element svc-foot e-con-full e-flex e-con e-child" data-id="fcbe<?= $svc_i ?>3a9" data-element_type="container" data-e-type="container">
				<div class="elementor-element svc-btn elementor-widget elementor-widget-button" data-id="adcf<?= $svc_i ?>4ba" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="<?= url('#request-a-call') ?>">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Request a Call</span><?= $svc_arrow ?>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				</div>
				</div>
<?php endforeach; ?>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-6afe5ad1 e-flex e-con-boxed e-con e-parent" data-id="6afe5ad1" data-element_type="container" data-e-type="container" id="request-a-call" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-3028e45e e-con-full e-flex e-con e-child" data-id="3028e45e" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-324ee644 e-con-full e-flex e-con e-child" data-id="324ee644" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-390efd0c e-con-full e-flex e-con e-child" data-id="390efd0c" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4bb5ab68 e-con-full e-flex e-con e-child" data-id="4bb5ab68" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-18fbc4bc elementor-widget elementor-widget-heading" data-id="18fbc4bc" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Request a Call · Contact Us</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-784138e8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="784138e8" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">What would you like <em>to find this season?</em></h2>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-67153861 e-con-full e-flex e-con e-child" data-id="67153861" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6f425006 elementor-widget elementor-widget-text-editor" data-id="6f425006" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A member of the team calls you within one working day. There is no charge, and nobody else sees your details.								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-59a99949 e-con-full e-flex e-con e-child" data-id="59a99949" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-6094d6bc e-con-full e-flex e-con e-child" data-id="6094d6bc" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-5ec1d2bf e-con-full e-flex e-con e-child" data-id="5ec1d2bf" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7891d640 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="7891d640" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-703bba3 e-con-full e-flex e-con e-child" data-id="703bba3" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7de8e64 elementor-widget elementor-widget-heading" data-id="7de8e64" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Office Address</p>				</div>
				</div>
				<div class="elementor-element elementor-element-11c164c3 elementor-widget elementor-widget-text-editor" data-id="11c164c3" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									KSHETRAM REALTY LLP<br>Office No. __, Building Name, Street / Road<br>Locality, Mumbai, Maharashtra 4000XX								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-51da76ba e-con-full e-flex e-con e-child" data-id="51da76ba" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-66216027 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="66216027" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-49b3e1a4 e-con-full e-flex e-con e-child" data-id="49b3e1a4" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-212f617d elementor-widget elementor-widget-heading" data-id="212f617d" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Call Us</p>				</div>
				</div>
				<div class="elementor-element elementor-element-44159dba elementor-widget elementor-widget-text-editor" data-id="44159dba" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="tel:+910000000000" style="color:#462D05">+91 00000 00000</a>  ·  <a href="tel:+910000000001" style="color:#462D05">+91 00000 00001</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-7d526eb2 e-con-full e-flex e-con e-child" data-id="7d526eb2" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-20985225 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="20985225" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fab-whatsapp" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-437e2652 e-con-full e-flex e-con e-child" data-id="437e2652" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-221f5b14 elementor-widget elementor-widget-heading" data-id="221f5b14" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">WhatsApp</p>				</div>
				</div>
				<div class="elementor-element elementor-element-528343c0 elementor-widget elementor-widget-text-editor" data-id="528343c0" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="https://wa.me/910000000000?text=Hello%2C%20I%20am%20interested%20in%20a%20project%20listed%20on%20KSHETRAM%20REALTY.%20Kindly%20share%20further%20details." style="color:#462D05">Chat with us on WhatsApp</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-515653b e-con-full e-flex e-con e-child" data-id="515653b" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6adf0388 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="6adf0388" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-6af10946 e-con-full e-flex e-con e-child" data-id="6af10946" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-21508398 elementor-widget elementor-widget-heading" data-id="21508398" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Email</p>				</div>
				</div>
				<div class="elementor-element elementor-element-40539725 elementor-widget elementor-widget-text-editor" data-id="40539725" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="mailto:hello@kshetram.in" style="color:#462D05">hello@kshetram.in</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-340bb09 e-con-full e-flex e-con e-child" data-id="340bb09" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-5d34495c elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="5d34495c" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-far-clock" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.5 0-200-89.5-200-200S145.5 56 256 56s200 89.5 200 200-89.5 200-200 200zm61.8-104.4l-84.9-61.7c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v141.7l66.8 48.6c5.4 3.9 6.5 11.4 2.6 16.8L334.6 349c-3.9 5.3-11.4 6.5-16.8 2.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-7027b5ff e-con-full e-flex e-con e-child" data-id="7027b5ff" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-50ea7d0c elementor-widget elementor-widget-heading" data-id="50ea7d0c" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Working Hours</p>				</div>
				</div>
				<div class="elementor-element elementor-element-660f5917 elementor-widget elementor-widget-text-editor" data-id="660f5917" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Monday to Saturday: 10:00 AM – 7:00 PM<br>Sunday: By appointment only								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6fb3a5bd e-con-full e-flex e-con e-child" data-id="6fb3a5bd" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-5db02276 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="5db02276" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-certificate" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M458.622 255.92l45.985-45.005c13.708-12.977 7.316-36.039-10.664-40.339l-62.65-15.99 17.661-62.015c4.991-17.838-11.829-34.663-29.661-29.671l-61.994 17.667-15.984-62.671C337.085.197 313.765-6.276 300.99 7.228L256 53.57 211.011 7.229c-12.63-13.351-36.047-7.234-40.325 10.668l-15.984 62.671-61.995-17.667C74.87 57.907 58.056 74.738 63.046 92.572l17.661 62.015-62.65 15.99C.069 174.878-6.31 197.944 7.392 210.915l45.985 45.005-45.985 45.004c-13.708 12.977-7.316 36.039 10.664 40.339l62.65 15.99-17.661 62.015c-4.991 17.838 11.829 34.663 29.661 29.671l61.994-17.667 15.984 62.671c4.439 18.575 27.696 24.018 40.325 10.668L256 458.61l44.989 46.001c12.5 13.488 35.987 7.486 40.325-10.668l15.984-62.671 61.994 17.667c17.836 4.994 34.651-11.837 29.661-29.671l-17.661-62.015 62.65-15.99c17.987-4.302 24.366-27.367 10.664-40.339l-45.984-45.004z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-80cbb46 e-con-full e-flex e-con e-child" data-id="80cbb46" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-505f6c5 elementor-widget elementor-widget-heading" data-id="505f6c5" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Registrations</p>				</div>
				</div>
				<div class="elementor-element elementor-element-1eca74c0 elementor-widget elementor-widget-text-editor" data-id="1eca74c0" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									MahaRERA No.: ____________  ·  GST No.: ____________								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-682b37af e-con-full e-flex e-con e-child" data-id="682b37af" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-1c2dc404 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="1c2dc404" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="https://maps.google.com/">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">View on Google Maps</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-77cc42b2 e-con-full e-flex e-con e-child" data-id="77cc42b2" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-2eb6c48b elementor-button-align-stretch elementor-widget elementor-widget-form" data-id="2eb6c48b" data-element_type="widget" data-e-type="widget" data-settings="{&quot;step_next_label&quot;:&quot;Next&quot;,&quot;step_previous_label&quot;:&quot;Previous&quot;,&quot;button_width&quot;:&quot;100&quot;,&quot;step_type&quot;:&quot;number_text&quot;,&quot;step_icon_shape&quot;:&quot;circle&quot;}" data-widget_type="form.default">
				<div class="elementor-widget-container">
							<form class="elementor-form" method="post" action="<?= route('call-requests.store') ?>" name="Request a Call" aria-label="Request a Call">
			<input type="hidden" name="post_id" value="682">
			<input type="hidden" name="form_id" value="2eb6c48b">
			<input type="hidden" name="referer_title" value="Our Services">

							<input type="hidden" name="queried_id" value="682">
			
			<div class="elementor-form-fields-wrapper elementor-labels-above">
								<div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-name elementor-col-100 elementor-field-required">
												<label for="form-field-name" class="elementor-field-label">
								Full name *							</label>
														<input size="1" type="text" name="form_fields[name]" id="form-field-name" class="elementor-field elementor-size-sm  elementor-field-textual" placeholder="First and last" required="required">
											</div>
								<div class="elementor-field-type-tel elementor-field-group elementor-column elementor-field-group-mobile elementor-col-50 elementor-field-required">
												<label for="form-field-mobile" class="elementor-field-label">
								Mobile number *							</label>
								<input size="1" type="tel" name="form_fields[mobile]" id="form-field-mobile" class="elementor-field elementor-size-sm  elementor-field-textual" placeholder="+91" required="required" pattern="[0-9()#&amp;+*-=.]+" title="Only numbers and phone characters (#, -, *, etc) are accepted.">

						</div>
								<div class="elementor-field-type-email elementor-field-group elementor-column elementor-field-group-email elementor-col-50">
												<label for="form-field-email" class="elementor-field-label">
								Email address							</label>
														<input size="1" type="email" name="form_fields[email]" id="form-field-email" class="elementor-field elementor-size-sm  elementor-field-textual" placeholder="you@example.com">
											</div>
								<div class="elementor-field-type-select elementor-field-group elementor-column elementor-field-group-interest elementor-col-50 elementor-field-required">
												<label for="form-field-interest" class="elementor-field-label">
								Interested in *							</label>
								<div class="elementor-field elementor-select-wrapper remove-before ">
			<div class="select-caret-down-wrapper">
				<svg aria-hidden="true" class="e-font-icon-svg e-eicon-caret-down" viewbox="0 0 571.4 571.4" xmlns="http://www.w3.org/2000/svg"><path d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z"></path></svg>			</div>
			<select name="form_fields[interest]" id="form-field-interest" class="elementor-field-textual elementor-size-sm" required="required">
									<option value="Residential Properties">Residential Properties</option>
									<option value="Commercial Properties">Commercial Properties</option>
									<option value="Land &amp; Plots">Land &amp; Plots</option>
									<option value="Projects &amp; New Launches">Projects &amp; New Launches</option>
									<option value="Investment Opportunities">Investment Opportunities</option>
									<option value="Packages">Packages</option>
							</select>
		</div>
						</div>
								<div class="elementor-field-type-select elementor-field-group elementor-column elementor-field-group-time elementor-col-50">
												<label for="form-field-time" class="elementor-field-label">
								Preferred contact time							</label>
								<div class="elementor-field elementor-select-wrapper remove-before ">
			<div class="select-caret-down-wrapper">
				<svg aria-hidden="true" class="e-font-icon-svg e-eicon-caret-down" viewbox="0 0 571.4 571.4" xmlns="http://www.w3.org/2000/svg"><path d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z"></path></svg>			</div>
			<select name="form_fields[time]" id="form-field-time" class="elementor-field-textual elementor-size-sm">
									<option value="Morning">Morning</option>
									<option value="Afternoon">Afternoon</option>
									<option value="Evening">Evening</option>
							</select>
		</div>
						</div>
								<div class="elementor-field-type-textarea elementor-field-group elementor-column elementor-field-group-message elementor-col-100">
												<label for="form-field-message" class="elementor-field-label">
								Message							</label>
						<textarea class="elementor-field-textual elementor-field  elementor-size-sm" name="form_fields[message]" id="form-field-message" rows="4" placeholder="How can we help?"></textarea>				</div>
								<div class="elementor-field-type-acceptance elementor-field-group elementor-column elementor-field-group-consent elementor-col-100 elementor-field-required">
							<div class="elementor-field-subgroup">
			<span class="elementor-field-option">
				<input type="checkbox" name="form_fields[consent]" id="form-field-consent" class="elementor-field elementor-size-sm  elementor-acceptance-field" required="required">
				<label for="form-field-consent">I agree to the Privacy Policy and consent to be contacted.</label>			</span>
		</div>
						</div>
								<div class="elementor-field-group elementor-column elementor-field-type-submit elementor-col-100 e-form__buttons">
					<button class="elementor-button elementor-size-md" type="submit">
						<span class="elementor-button-content-wrapper">
																						<span class="elementor-button-text">Request a call</span>
													</span>
					</button>
				</div>
			</div>
		</form>
						</div>
				</div>
				<div class="elementor-element elementor-element-64631066 elementor-widget elementor-widget-text-editor" data-id="64631066" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A member of the team replies within one working day.								</div>
				</div>
				</div>
				</div>
					</div>
				</div>
				</div>
		
	
	
</div><!-- .entry-content .clear -->

	
	
</article><!-- #post-## -->

			</main><!-- #main -->
			
		
	</div><!-- #primary -->


	</div> <!-- ast-container -->
	</div><!-- #content -->
		<?php
?>
@include('frontend.partials.footer')
<?php
?>
@include('frontend.partials.scripts')
<?php
