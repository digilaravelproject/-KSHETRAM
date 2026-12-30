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
$steps = require resource_path('views/frontend/config/work-steps.php');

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
									Simple steps — from a first conversation to the day the keys are in your hand — each handled in person by one team.								</div>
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
									From the first conversation to the final follow-up, every property goes through the same steps. Each one is handled in person, by one team.								</div>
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