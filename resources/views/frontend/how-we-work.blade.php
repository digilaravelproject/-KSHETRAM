<?php
$page = [
    'key'   => 'how',
    'title' => 'How We Work',
    'post_id' => 712,
    'body_class' => 'wp-singular page-template-default page page-id-712 wp-embed-responsive wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.14.3 group-blog ast-single-post ast-inherit-site-logo-transparent ast-hfb-header elementor-default elementor-kit-6 elementor-page elementor-page-712',
    'styles' => require resource_path('views/frontend/styles/how-we-work.php'),
];

/* ------------------------------------------------------------------
   UI PHASE - "How We Work" records (Module A fields)
   id          : auto-generated unique record ID
   image       : uploaded JPG / PNG / WebP
   heading     : mandatory title
   content     : rich-text description (HTML)
   priority    : numeric display sequence
   status      : enabled | disabled   (only enabled records are shown)
   created_at / updated_at : audit timestamps
   Later this array is replaced by the data saved from the admin panel.
------------------------------------------------------------------- */
$u = 'assets/uploads/2026/11/';
$steps = [
    ['id' => 'HWW001', 'priority' => 1, 'status' => 'enabled',
     'heading' => 'Understood in person',
     'image' => $u . 'Warm-Architectural-Consultation-Office-1-1-1-1.png', 'w' => 1182, 'h' => 1330, 'sets' => ['267x300' => 267, '910x1024' => 910, '768x864' => 768],
     'content' => '<p>We begin with a conversation, to know what you are really looking for and why.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
    ['id' => 'HWW002', 'priority' => 2, 'status' => 'enabled',
     'heading' => 'Curated, never crowded',
     'image' => $u . 'Sunlit-Architects-Workspace-with-Blueprints-and-Model-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
     'content' => '<p>A short list from our partner projects, matched to your needs, budget and timeline.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
    ['id' => 'HWW003', 'priority' => 3, 'status' => 'enabled',
     'heading' => 'Presented with clarity',
     'image' => $u . 'South-Mumbai-Residences-at-Dusk-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
     'content' => '<p>Complete project details, galleries, configurations and RERA information, up front.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
    ['id' => 'HWW004', 'priority' => 4, 'status' => 'enabled',
     'heading' => 'Supported until the keys',
     'image' => $u . 'Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png', 'w' => 1600, 'h' => 800, 'sets' => ['300x150' => 300, '1024x512' => 1024, '768x384' => 768, '1536x768' => 1536],
     'content' => '<p>One team handles visits, negotiation, paperwork and every follow-up after.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
];
/* only Enabled records, in Priority order */
$steps = array_values(array_filter($steps, function ($r) { return $r['status'] === 'enabled' && trim($r['heading']) !== ''; }));
usort($steps, function ($a, $b) { return $a['priority'] - $b['priority']; });

if (!function_exists('hww_e')) {
function hww_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('hww_srcset')) {
function hww_srcset($r) {
    $i = pathinfo($r['image']); $base = $i['dirname'] . '/' . $i['filename'];
    $o = [url($r['image']) . ' ' . $r['w'] . 'w'];
    foreach ($r['sets'] as $suffix => $w) { $o[] = url($base . '-' . $suffix . '.' . $i['extension']) . ' ' . $w . 'w'; }
    return implode(', ', $o);
}
}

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
/* ===== How We Work : process timeline (UI) ===== */
.elementor .hww-section.e-con{--content-width:1350px;--container-max-width:1350px;--padding-top:20px;--padding-bottom:120px;--padding-left:40px;--padding-right:40px;background:#F5F0E6;width:100%}
.elementor .hww-section.e-con > .e-con-inner{width:100%;max-width:1350px;margin-left:auto;margin-right:auto;padding-left:0;padding-right:0}
.elementor .hww-index.e-con{--display:flex;display:flex !important;flex-direction:row;flex-wrap:wrap;justify-content:center;gap:12px;width:100%;margin:0 auto 70px}
.hww-pill .elementor-button{display:inline-flex;align-items:center;gap:10px;background:#fff;color:#2E1D03;border:1px solid #E1D3B8;border-radius:0;padding:11px 22px 11px 12px;font-family:'Albert Sans',sans-serif;font-size:14px;font-weight:600;letter-spacing:.01em;transition:all .3s}
.hww-pill .elementor-button b{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;border-radius:50%;background:#D4A857;color:#2E1D03;font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;font-size:16px}
.hww-pill .elementor-button:hover{background:#462D05;border-color:#462D05;color:#fff}
.elementor .hww-timeline.e-con{--display:flex;display:flex !important;flex-direction:column;gap:84px;position:relative;width:100%;max-width:1350px;margin:0 auto}
.hww-timeline::before{content:"";position:absolute;left:50%;top:36px;bottom:36px;width:2px;transform:translateX(-50%);background:linear-gradient(to bottom,#D4A857 0%,#E7DBC4 100%)}
.hww-step.e-con{--display:grid;display:grid !important;grid-template-columns:minmax(0,1fr) 84px minmax(0,1fr);grid-template-areas:"media node body";align-items:center;column-gap:0;padding:0;position:relative;scroll-margin-top:120px}
.hww-step.hww-flip.e-con{grid-template-areas:"body node media"}
.hww-media.e-con{grid-area:media;--display:block;display:block !important;padding:0;margin:0 44px 0 0;position:relative;aspect-ratio:4/3;border-radius:24px;overflow:hidden;box-shadow:0 30px 60px -28px rgba(70,45,5,.45);background:#E9DEC7}
.hww-flip .hww-media.e-con{margin:0 0 0 44px}
.hww-media .elementor-widget-image,.hww-media .elementor-widget-image .elementor-widget-container{height:100%;width:100%;margin:0}
.hww-media img{width:100%;height:100%;object-fit:cover;display:block;transition:transform 1.1s cubic-bezier(.2,.7,.2,1)}
.hww-step:hover .hww-media img{transform:scale(1.06)}
.hww-node.e-con{grid-area:node;--display:flex;display:flex !important;align-items:center;justify-content:center;padding:0;z-index:2}
.hww-node .elementor-heading-title{display:flex;align-items:center;justify-content:center;width:72px;height:72px;border-radius:50%;background:#462D05;color:#D4A857;border:5px solid #F5F0E6;box-shadow:0 0 0 2px #D4A857;font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;font-size:28px;line-height:1;letter-spacing:0;margin:0;transition:transform .4s,background .4s,color .4s}
.hww-step:hover .hww-node .elementor-heading-title{transform:scale(1.1);background:#D4A857;color:#2E1D03}
.hww-body.e-con{grid-area:body;--display:flex;display:flex !important;flex-direction:column;gap:14px;margin:0 0 0 44px;padding:40px 42px;background:#fff;border:1px solid #E7DBC4;border-radius:24px;transition:box-shadow .4s,border-color .4s}
.hww-flip .hww-body.e-con{margin:0 44px 0 0}
.hww-step:hover .hww-body.e-con{box-shadow:0 26px 54px -26px rgba(70,45,5,.32);border-color:#D4A857}
.hww-label .elementor-heading-title{font-family:'Albert Sans',sans-serif;font-size:12px;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:#A8691F;margin:0}
.hww-title .elementor-heading-title{font-family:'Instrument Serif',Georgia,serif;font-weight:400;font-size:44px;line-height:1.05;letter-spacing:-.02em;color:#2E1D03;margin:0}
.hww-text,.hww-text .elementor-widget-container{font-family:'Albert Sans',sans-serif;font-size:17px;line-height:1.75;color:#4F4B45}
.hww-text p{margin:0 0 12px}.hww-text p:last-child{margin-bottom:0}
.hww-text ul{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:10px}
.hww-text li{position:relative;padding-left:32px;color:#2E1D03;font-weight:500}
.hww-text li::before{content:"✓";position:absolute;left:0;top:2px;width:21px;height:21px;border-radius:50%;background:#D4A857;color:#2E1D03;font-size:12px;line-height:21px;text-align:center;font-weight:700}
.hww-text a{color:#A8691F}
.elementor-element-5b66a66a,.elementor-element-5b66a66a .elementor-widget-container{font-family:'Albert Sans',sans-serif;font-size:14px;letter-spacing:.03em;color:#4F4B45}
.elementor-element-5b66a66a a{text-decoration:none}
@media (max-width:1024px){.elementor .hww-section.e-con{--padding-left:28px;--padding-right:28px}.hww-title .elementor-heading-title{font-size:36px}.hww-body.e-con{padding:30px 28px}.hww-step.e-con{grid-template-columns:minmax(0,1fr) 64px minmax(0,1fr)}.hww-node .elementor-heading-title{width:58px;height:58px;font-size:23px}.hww-media.e-con{margin-right:26px}.hww-flip .hww-media.e-con{margin-left:26px}.hww-body.e-con{margin-left:26px}.hww-flip .hww-body.e-con{margin-right:26px}}
@media (max-width:820px){
 .elementor .hww-section.e-con{--padding-bottom:80px;--padding-left:16px;--padding-right:16px}
 .elementor .hww-index.e-con{margin-bottom:46px}
 .elementor .hww-timeline.e-con{gap:48px}
 .hww-timeline::before{left:28px;transform:none}
 .hww-step.e-con,.hww-step.hww-flip.e-con{grid-template-columns:56px minmax(0,1fr);grid-template-areas:"node media" "node body";row-gap:18px}
 .hww-node.e-con{align-self:start;justify-content:flex-start}
 .hww-node .elementor-heading-title{width:56px;height:56px;font-size:21px;border-width:4px}
 .hww-media.e-con,.hww-flip .hww-media.e-con{margin:0 0 0 14px;aspect-ratio:16/11}
 .hww-body.e-con,.hww-flip .hww-body.e-con{margin:0 0 0 14px;padding:26px 22px}
 .hww-title .elementor-heading-title{font-size:32px}.hww-text,.hww-text .elementor-widget-container{font-size:16px}
}
</style>

			<div data-elementor-type="wp-page" data-elementor-id="712" class="elementor elementor-712" data-elementor-post-type="page">
				<div class="elementor-element elementor-element-418ea939 e-con-full e-flex e-con e-parent" data-id="418ea939" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-1e65326b e-flex e-con-boxed e-con e-child" data-id="1e65326b" data-element_type="container" data-e-type="container">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-12f29ff9 e-con-full e-flex e-con e-child" data-id="12f29ff9" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-76317980 e-con-full e-flex e-con e-child" data-id="76317980" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-3467a7c4 e-con-full e-flex e-con e-child" data-id="3467a7c4" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-113ed4a6 e-con-full e-flex e-con e-child" data-id="113ed4a6" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-780851f2 elementor-widget elementor-widget-heading" data-id="780851f2" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">How We Work</p>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-1253a871 e-con-full e-flex e-con e-child" data-id="1253a871" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-3f721440 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="3f721440" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">Every property gets an entry,</h1>				</div>
				</div>
				<div class="elementor-element elementor-element-78bd0ca animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="78bd0ca" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default"><em>not a listing.</em></h1>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-2d0b46a3 elementor-widget__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="2d0b46a3" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:300}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Four simple steps — from a first conversation to the day the keys are in your hand — each handled in person by one team.								</div>
				</div>
		<div class="elementor-element elementor-element-347ea722 e-con-full e-flex e-con e-child" data-id="347ea722" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-57f35901 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="57f35901" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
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
				<div class="elementor-element elementor-element-535c0233 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="535c0233" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:150}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper" style="display: none !important;">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="#steps">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">The Process</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-5b66a66a animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="5b66a66a" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="<?= url('/') ?>" style="color:#8C5718">Home</a>  /  How We Work								</div>
				</div>
				</div>
				</div>
					</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6b10e3a7 e-flex e-con-boxed e-con e-parent" data-id="6b10e3a7" data-element_type="container" data-e-type="container" id="steps" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-3ad00315 e-con-full e-flex e-con e-child" data-id="3ad00315" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-589c805f e-con-full e-flex e-con e-child" data-id="589c805f" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4f54f392 e-con-full e-flex e-con e-child" data-id="4f54f392" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-190825b4 e-con-full e-flex e-con e-child" data-id="190825b4" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-7644e006 elementor-widget elementor-widget-heading" data-id="7644e006" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">How We Work</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-30fab38f animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="30fab38f" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">The process, <em>step by step.</em></h2>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-4f754e23 e-con-full e-flex e-con e-child" data-id="4f754e23" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-22db17e6 animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="22db17e6" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									From the first conversation to the final follow-up, every property goes through the same four steps. Each one is handled in person, by one team.								</div>
				</div>
				</div>
				</div>
					</div>
				</div>
		<div class="elementor-element hww-section e-flex e-con-boxed e-con e-parent" data-id="e1a2b3c4" data-element_type="container" data-e-type="container" id="process">
					<div class="e-con-inner">
		<div class="elementor-element hww-index e-con-full e-flex e-con e-child" data-id="e2b3c4d5" data-element_type="container" data-e-type="container">
<?php foreach ($steps as $i => $st): $n = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?>
				<div class="elementor-element hww-pill elementor-widget elementor-widget-button" data-id="e3c4<?= $i ?>d5e6" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="#step-<?= $i + 1 ?>">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text"><b><?= $n ?></b><?= hww_e($st['heading']) ?></span>
					</span>
					</a>
				</div>
								</div>
				</div>
<?php endforeach; ?>
				</div>
		<div class="elementor-element hww-timeline e-con-full e-flex e-con e-child" data-id="e4d5f6a7" data-element_type="container" data-e-type="container">
<?php foreach ($steps as $i => $st):
    $n = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    $flip = ($i % 2 === 1) ? ' hww-flip' : '';
?>
		<div class="elementor-element hww-step<?= $flip ?> e-con-full e-flex e-con e-child animated-slow elementor-invisible" id="step-<?= $i + 1 ?>" data-record-id="<?= hww_e($st['id']) ?>" data-id="e5e6<?= $i ?>a7b8" data-element_type="container" data-e-type="container" data-settings="{&quot;animation&quot;:&quot;fadeInUp&quot;}">
		<div class="elementor-element hww-media e-con-full e-flex e-con e-child" data-id="e6f7<?= $i ?>b8c9" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-widget elementor-widget-image" data-id="e7a8<?= $i ?>c9d0" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img <?= $i > 0 ? 'loading="lazy" ' : '' ?>decoding="async" width="<?= (int) $st['w'] ?>" height="<?= (int) $st['h'] ?>" src="<?= url($st['image']) ?>" class="attachment-full size-full" alt="<?= hww_e($st['heading']) ?>" srcset="<?= hww_srcset($st) ?>" sizes="(max-width: 820px) 100vw, 45vw">															</div>
				</div>
				</div>
		<div class="elementor-element hww-node e-con-full e-flex e-con e-child" data-id="e8b9<?= $i ?>d0e1" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-widget elementor-widget-heading" data-id="e9c0<?= $i ?>e1f2" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<div class="elementor-heading-title elementor-size-default"><?= $n ?></div>				</div>
				</div>
				</div>
		<div class="elementor-element hww-body e-con-full e-flex e-con e-child" data-id="f0d1<?= $i ?>f2a3" data-element_type="container" data-e-type="container">
				<div class="elementor-element hww-label elementor-widget elementor-widget-heading" data-id="f1e2<?= $i ?>a3b4" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Step  ·  <?= $n ?></p>				</div>
				</div>
				<div class="elementor-element hww-title elementor-widget elementor-widget-heading" data-id="f2f3<?= $i ?>b4c5" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default"><?= hww_e($st['heading']) ?></h2>				</div>
				</div>
				<div class="elementor-element hww-text elementor-widget elementor-widget-text-editor" data-id="f3a4<?= $i ?>c5d6" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<?= $st['content'] ?>								</div>
				</div>
				</div>
				</div>
<?php endforeach; ?>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-274be032 e-flex e-con-boxed e-con e-parent" data-id="274be032" data-element_type="container" data-e-type="container" id="request-a-call" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-d5ad11f e-con-full e-flex e-con e-child" data-id="d5ad11f" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-509bdd5c e-con-full e-flex e-con e-child" data-id="509bdd5c" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-3ac42770 e-con-full e-flex e-con e-child" data-id="3ac42770" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4f9af5ad e-con-full e-flex e-con e-child" data-id="4f9af5ad" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-22c378d5 elementor-widget elementor-widget-heading" data-id="22c378d5" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Request a Call · Contact Us</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-1a517b42 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="1a517b42" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">What would you like <em>to find this season?</em></h2>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-177bf9fe e-con-full e-flex e-con e-child" data-id="177bf9fe" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-23ee5754 elementor-widget elementor-widget-text-editor" data-id="23ee5754" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A member of the team calls you within one working day. There is no charge, and nobody else sees your details.								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6271e128 e-con-full e-flex e-con e-child" data-id="6271e128" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-5fc08309 e-con-full e-flex e-con e-child" data-id="5fc08309" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-5a855a64 e-con-full e-flex e-con e-child" data-id="5a855a64" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6d4b057d elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="6d4b057d" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-7e33db79 e-con-full e-flex e-con e-child" data-id="7e33db79" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-1a989c3f elementor-widget elementor-widget-heading" data-id="1a989c3f" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Office Address</p>				</div>
				</div>
				<div class="elementor-element elementor-element-5d836a33 elementor-widget elementor-widget-text-editor" data-id="5d836a33" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									KSHETRAM REALTY LLP<br>Office No. __, Building Name, Street / Road<br>Locality, Mumbai, Maharashtra 4000XX								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-581add7a e-con-full e-flex e-con e-child" data-id="581add7a" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-35fd275c elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="35fd275c" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-28f4e8f3 e-con-full e-flex e-con e-child" data-id="28f4e8f3" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7129d875 elementor-widget elementor-widget-heading" data-id="7129d875" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Call Us</p>				</div>
				</div>
				<div class="elementor-element elementor-element-4bd6e687 elementor-widget elementor-widget-text-editor" data-id="4bd6e687" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="tel:+910000000000" style="color:#462D05">+91 00000 00000</a>  ·  <a href="tel:+910000000001" style="color:#462D05">+91 00000 00001</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-427ea20c e-con-full e-flex e-con e-child" data-id="427ea20c" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-4d56202c elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="4d56202c" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fab-whatsapp" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-c471944 e-con-full e-flex e-con e-child" data-id="c471944" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6e53796e elementor-widget elementor-widget-heading" data-id="6e53796e" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">WhatsApp</p>				</div>
				</div>
				<div class="elementor-element elementor-element-7672548a elementor-widget elementor-widget-text-editor" data-id="7672548a" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="https://wa.me/910000000000?text=Hello%2C%20I%20am%20interested%20in%20a%20project%20listed%20on%20KSHETRAM%20REALTY.%20Kindly%20share%20further%20details." style="color:#462D05">Chat with us on WhatsApp</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-8a6a3c6 e-con-full e-flex e-con e-child" data-id="8a6a3c6" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-3cfe52b7 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="3cfe52b7" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-1583d331 e-con-full e-flex e-con e-child" data-id="1583d331" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-41b6b751 elementor-widget elementor-widget-heading" data-id="41b6b751" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Email</p>				</div>
				</div>
				<div class="elementor-element elementor-element-8f65729 elementor-widget elementor-widget-text-editor" data-id="8f65729" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="mailto:hello@kshetram.in" style="color:#462D05">hello@kshetram.in</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-1b1fd62e e-con-full e-flex e-con e-child" data-id="1b1fd62e" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-9634e71 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="9634e71" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-far-clock" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.5 0-200-89.5-200-200S145.5 56 256 56s200 89.5 200 200-89.5 200-200 200zm61.8-104.4l-84.9-61.7c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v141.7l66.8 48.6c5.4 3.9 6.5 11.4 2.6 16.8L334.6 349c-3.9 5.3-11.4 6.5-16.8 2.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-65534e6a e-con-full e-flex e-con e-child" data-id="65534e6a" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-5e406484 elementor-widget elementor-widget-heading" data-id="5e406484" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Working Hours</p>				</div>
				</div>
				<div class="elementor-element elementor-element-6077bcd elementor-widget elementor-widget-text-editor" data-id="6077bcd" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Monday to Saturday: 10:00 AM – 7:00 PM<br>Sunday: By appointment only								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-656f7f9b e-con-full e-flex e-con e-child" data-id="656f7f9b" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-2c4b0dc8 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="2c4b0dc8" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-certificate" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M458.622 255.92l45.985-45.005c13.708-12.977 7.316-36.039-10.664-40.339l-62.65-15.99 17.661-62.015c4.991-17.838-11.829-34.663-29.661-29.671l-61.994 17.667-15.984-62.671C337.085.197 313.765-6.276 300.99 7.228L256 53.57 211.011 7.229c-12.63-13.351-36.047-7.234-40.325 10.668l-15.984 62.671-61.995-17.667C74.87 57.907 58.056 74.738 63.046 92.572l17.661 62.015-62.65 15.99C.069 174.878-6.31 197.944 7.392 210.915l45.985 45.005-45.985 45.004c-13.708 12.977-7.316 36.039 10.664 40.339l62.65 15.99-17.661 62.015c-4.991 17.838 11.829 34.663 29.661 29.671l61.994-17.667 15.984 62.671c4.439 18.575 27.696 24.018 40.325 10.668L256 458.61l44.989 46.001c12.5 13.488 35.987 7.486 40.325-10.668l15.984-62.671 61.994 17.667c17.836 4.994 34.651-11.837 29.661-29.671l-17.661-62.015 62.65-15.99c17.987-4.302 24.366-27.367 10.664-40.339l-45.984-45.004z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-33efea21 e-con-full e-flex e-con e-child" data-id="33efea21" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-2a5cef07 elementor-widget elementor-widget-heading" data-id="2a5cef07" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Registrations</p>				</div>
				</div>
				<div class="elementor-element elementor-element-65475304 elementor-widget elementor-widget-text-editor" data-id="65475304" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									MahaRERA No.: ____________  ·  GST No.: ____________								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-344777e4 e-con-full e-flex e-con e-child" data-id="344777e4" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-4f3e14ac animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="4f3e14ac" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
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
		<div class="elementor-element elementor-element-70469f69 e-con-full e-flex e-con e-child" data-id="70469f69" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-132f07f8 elementor-button-align-stretch elementor-widget elementor-widget-form" data-id="132f07f8" data-element_type="widget" data-e-type="widget" data-settings="{&quot;step_next_label&quot;:&quot;Next&quot;,&quot;step_previous_label&quot;:&quot;Previous&quot;,&quot;button_width&quot;:&quot;100&quot;,&quot;step_type&quot;:&quot;number_text&quot;,&quot;step_icon_shape&quot;:&quot;circle&quot;}" data-widget_type="form.default">
				<div class="elementor-widget-container">
							<form class="elementor-form" method="post" action="<?= route('call-requests.store') ?>" name="Request a Call" aria-label="Request a Call">
			<input type="hidden" name="post_id" value="712">
			<input type="hidden" name="form_id" value="132f07f8">
			<input type="hidden" name="referer_title" value="How we Work">

							<input type="hidden" name="queried_id" value="712">
			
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
				<div class="elementor-element elementor-element-7daabe65 elementor-widget elementor-widget-text-editor" data-id="7daabe65" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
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