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
		@include('frontend.partials.contact-section')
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
