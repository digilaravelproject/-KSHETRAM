<?php
$page = [
    'key'   => 'partners',
    'title' => 'Channel Partner',
    'post_id' => 656,
    'body_class' => 'wp-singular page-template-default page page-id-656 wp-embed-responsive wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.14.3 group-blog ast-single-post ast-inherit-site-logo-transparent ast-hfb-header elementor-default elementor-kit-6 elementor-page elementor-page-656',
    'styles' => require resource_path('views/frontend/styles/channel-partners.php'),
];

/* ================= Module B : Channel Partners data =================
   Fields: id, slug, logo, name (mandatory), intro, website (optional),
   priority (numeric order), status (enabled / disabled), projects (IDs)
   ===================================================================== */
$cp_up = 'assets/uploads/2026/11/';

$cp_all = [
    [
        'id'       => 1,
        'slug'     => 'aurum-estates',
        'logo'     => $cp_up . 'Aurum-Estates-Arch-Logo-1-1-2.png',
        'name'     => 'Aurum Estates',
        'intro'    => 'Premium residential developer focused on South Mumbai towers and sea-facing homes.',
        'website'  => '',
        'priority' => 1,
        'status'   => 'enabled',
        'projects' => [101, 102, 103, 104],
    ],
    [
        'id'       => 2,
        'slug'     => 'elegant-lotus-court',
        'logo'     => $cp_up . 'Elegant-Lotus-Court-Logo-2-1-2.png',
        'name'     => 'Elegant Lotus Court',
        'intro'    => 'Boutique developer of low-rise, garden-facing residences in Mumbai’s western suburbs.',
        'website'  => '',
        'priority' => 2,
        'status'   => 'enabled',
        'projects' => [201, 202],
    ],
    [
        'id'       => 3,
        'slug'     => 'heritage-arc',
        'logo'     => $cp_up . 'Heritage-Arc-Architectural-Logo-1-1-2.png',
        'name'     => 'Heritage Arc',
        'intro'    => 'Restoration-led developer turning heritage precincts into modern luxury addresses.',
        'website'  => '',
        'priority' => 3,
        'status'   => 'enabled',
        'projects' => [301, 302, 303],
    ],
    [
        'id'       => 4,
        'slug'     => 'marine-crest',
        'logo'     => $cp_up . 'Marine-Crest-Skyscraper-Waves-Logo-1-1-2.png',
        'name'     => 'Marine Crest',
        'intro'    => 'Waterfront high-rise specialist delivering sea-view residences across Worli and Bandra.',
        'website'  => '',
        'priority' => 4,
        'status'   => 'enabled',
        'projects' => [401, 402, 403],
    ],
    [
        'id'       => 5,
        'slug'     => 'oakline-realty',
        'logo'     => $cp_up . 'Oakline-Realty-Gold-Leaf-Logo-1-1-2.png',
        'name'     => 'Oakline Realty',
        'intro'    => 'Family-focused communities with landscaped podiums, in Powai and Thane.',
        'website'  => '',
        'priority' => 5,
        'status'   => 'enabled',
        'projects' => [501, 502, 503, 504, 505],
    ],
    [
        'id'       => 6,
        'slug'     => 'pinnacle-reserve',
        'logo'     => $cp_up . 'Pinnacle-Reserve-Logo-1-1-2.png',
        'name'     => 'Pinnacle Reserve',
        'intro'    => 'Ultra-luxury residences with concierge services in prime island-city locations.',
        'website'  => '',
        'priority' => 6,
        'status'   => 'enabled',
        'projects' => [601, 602],
    ],
    [
        'id'       => 7,
        'slug'     => 'vistara-homes',
        'logo'     => $cp_up . 'Vistara-Homes-Gold-House-Logo-1-1-2.png',
        'name'     => 'Vistara Homes',
        'intro'    => 'Spacious 2 and 3 BHK homes for growing families, with clear documentation.',
        'website'  => '',
        'priority' => 7,
        'status'   => 'enabled',
        'projects' => [701, 702, 703, 704, 705, 706],
    ],
    [
        'id'       => 8,
        'slug'     => 'sapphire-landmark',
        'logo'     => $cp_up . 'sapphire_landmark_logo_4-1-1-2.png',
        'name'     => 'Sapphire Landmark',
        'intro'    => 'Landmark commercial and residential projects across Mumbai’s central districts.',
        'website'  => '',
        'priority' => 8,
        'status'   => 'enabled',
        'projects' => [801, 802, 803],
    ],
];

/* show only Enabled partners, sorted by Priority */
$cp_partners = [];
foreach ($cp_all as $cp_row) {
    if (($cp_row['status'] ?? 'disabled') === 'enabled' && !empty($cp_row['name'])) { $cp_partners[] = $cp_row; }
}
usort($cp_partners, function ($a, $b) { return ($a['priority'] ?? 999) - ($b['priority'] ?? 999); });
$cp_counts = \App\Models\Builder::query()
    ->withCount(['projects' => fn ($query) => $query->where('active', true)])
    ->pluck('projects_count', 'slug');

/* Live catalog data replaces the legacy design samples above. */
$cp_live_partners = \App\Models\Builder::query()
    ->where('active', true)
    ->withCount(['projects' => fn ($query) => $query->where('active', true)])
    ->orderBy('name')
    ->get()
    ->map(fn ($partner) => [
        'id' => $partner->id,
        'slug' => $partner->slug,
        'logo' => $partner->logo_path,
        'name' => $partner->name,
        'intro' => $partner->intro,
        'website' => '',
        'projects_count' => $partner->projects_count,
    ])->all();
if ($cp_live_partners) {
    $cp_partners = $cp_live_partners;
    $cp_counts = collect($cp_partners)->pluck('projects_count', 'slug');
}

if (!function_exists('cp_srcset')) {
    function cp_srcset($path) {
        $i = pathinfo($path);
        $base = $i['dirname'] . '/' . $i['filename'];
        $out = array(url($path) . ' 1600w');
        foreach (array('300x100' => 300, '1024x341' => 1024, '768x256' => 768, '1536x512' => 1536) as $s => $w) {
            $candidate = $base . '-' . $s . '.' . $i['extension'];
            if (file_exists(public_path($candidate))) $out[] = url($candidate) . ' ' . $w . 'w';
        }
        return implode(', ', $out);
    }
}
if (!function_exists('cp_profile_url')) {
    function cp_profile_url($p) { return route('builders.show', $p['slug']); }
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
				<article class="post-656 page type-page status-publish ast-article-single" id="post-656" itemtype="https://schema.org/CreativeWork" itemscope="itemscope">
	
				<header class="entry-header ast-no-thumbnail ast-no-title ast-header-without-markup">
							</header> <!-- .entry-header -->
		
<div class="entry-content clear" itemprop="text">

	
			<div data-elementor-type="wp-page" data-elementor-id="656" class="elementor elementor-656" data-elementor-post-type="page">
				<div class="elementor-element elementor-element-782eacf3 e-con-full e-flex e-con e-parent" data-id="782eacf3" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-1060ac6a e-flex e-con-boxed e-con e-child" data-id="1060ac6a" data-element_type="container" data-e-type="container">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-28882733 e-con-full e-flex e-con e-child" data-id="28882733" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-248744e6 e-con-full e-flex e-con e-child" data-id="248744e6" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-5636fb08 e-con-full e-flex e-con e-child" data-id="5636fb08" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-331ff872 elementor-widget elementor-widget-heading" data-id="331ff872" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Channel Partners</p>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6e9734b9 e-con-full e-flex e-con e-child" data-id="6e9734b9" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6f867ac1 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="6f867ac1" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">Our trusted</h1>				</div>
				</div>
				<div class="elementor-element elementor-element-426c494d animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="426c494d" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default"><em>partner network.</em></h1>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-7c7c485c elementor-widget__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="7c7c485c" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:300}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									We work with Mumbai’s most respected developers. Every partner is verified, documented and RERA aware, with a dedicated profile and a full listing of their projects.								</div>
				</div>
		<div class="elementor-element elementor-element-19ddd8b9 e-con-full e-flex e-con e-child" data-id="19ddd8b9" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-76bfa6f4 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="76bfa6f4" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper" style="display: none !important;">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="#partners-list">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Explore Partners</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				<div class="elementor-element elementor-element-5cb99f84 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="5cb99f84" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper" style="display: none !important;">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="<?= url('contact.php') ?>">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Become a Partner</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-5663d79 animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="5663d79" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="<?= url('/') ?>" style="color:#8C5718">Home</a>  /  Channel Partners								</div>
				</div>
				</div>
					</div>
				</div>
				</div>
		<div id="partners-list" class="elementor-element elementor-element-20980be1 e-flex e-con-boxed e-con e-parent" data-id="20980be1" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-148d9600 e-con-full e-flex e-con e-child" data-id="148d9600" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-2c606945 e-con-full e-flex e-con e-child" data-id="2c606945" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-51814726 e-con-full e-flex e-con e-child" data-id="51814726" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-4b1c0b6e elementor-widget elementor-widget-heading" data-id="4b1c0b6e" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Our Channel Partners</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-4c08dc06 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="4c08dc06" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">We work with Mumbai’s <em>most trusted developers.</em></h2>				</div>
				</div>
				<div class="elementor-element elementor-element-1d1fe06a elementor-widget__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="1d1fe06a" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Select a partner to open their profile and see every project they have listed with KSHETRAM REALTY.								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-45fe46ee e-con-full e-flex e-con e-child" data-id="45fe46ee" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-3f2b0b2c e-con-full e-flex e-con e-child" data-id="3f2b0b2c" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-14283ca4 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="14283ca4" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-user-check" viewbox="0 0 640 512" xmlns="http://www.w3.org/2000/svg"><path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm89.6 32h-16.7c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16h-16.7C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-74.2-60.2-134.4-134.4-134.4zm323-128.4l-27.8-28.1c-4.6-4.7-12.1-4.7-16.8-.1l-104.8 104-45.5-45.8c-4.6-4.7-12.1-4.7-16.8-.1l-28.1 27.9c-4.7 4.6-4.7 12.1-.1 16.8l81.7 82.3c4.6 4.7 12.1 4.7 16.8.1l141.3-140.2c4.6-4.7 4.7-12.2.1-16.8z"></path></svg>			</div>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-78c62072 elementor-widget elementor-widget-text-editor" data-id="78c62072" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Verified partners								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-31c5d01b e-con-full e-flex e-con e-child" data-id="31c5d01b" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-44bd2cbf elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="44bd2cbf" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-file-contract" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M224 136V0H24C10.7 0 0 10.7 0 24v464c0 13.3 10.7 24 24 24h336c13.3 0 24-10.7 24-24V160H248c-13.2 0-24-10.8-24-24zM64 72c0-4.42 3.58-8 8-8h80c4.42 0 8 3.58 8 8v16c0 4.42-3.58 8-8 8H72c-4.42 0-8-3.58-8-8V72zm0 64c0-4.42 3.58-8 8-8h80c4.42 0 8 3.58 8 8v16c0 4.42-3.58 8-8 8H72c-4.42 0-8-3.58-8-8v-16zm192.81 248H304c8.84 0 16 7.16 16 16s-7.16 16-16 16h-47.19c-16.45 0-31.27-9.14-38.64-23.86-2.95-5.92-8.09-6.52-10.17-6.52s-7.22.59-10.02 6.19l-7.67 15.34a15.986 15.986 0 0 1-14.31 8.84c-.38 0-.75-.02-1.14-.05-6.45-.45-12-4.75-14.03-10.89L144 354.59l-10.61 31.88c-5.89 17.66-22.38 29.53-41 29.53H80c-8.84 0-16-7.16-16-16s7.16-16 16-16h12.39c4.83 0 9.11-3.08 10.64-7.66l18.19-54.64c3.3-9.81 12.44-16.41 22.78-16.41s19.48 6.59 22.77 16.41l13.88 41.64c19.77-16.19 54.05-9.7 66 14.16 2.02 4.06 5.96 6.5 10.16 6.5zM377 105L279.1 7c-4.5-4.5-10.6-7-17-7H256v128h128v-6.1c0-6.3-2.5-12.4-7-16.9z"></path></svg>			</div>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-4e9fa10a elementor-widget elementor-widget-text-editor" data-id="4e9fa10a" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Documented &amp; RERA aware								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-46354e40 e-con-full e-flex e-con e-child" data-id="46354e40" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7427fcc9 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="7427fcc9" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-building" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M436 480h-20V24c0-13.255-10.745-24-24-24H56C42.745 0 32 10.745 32 24v456H12c-6.627 0-12 5.373-12 12v20h448v-20c0-6.627-5.373-12-12-12zM128 76c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v40c0 6.627-5.373 12-12 12h-40c-6.627 0-12-5.373-12-12V76zm0 96c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v40c0 6.627-5.373 12-12 12h-40c-6.627 0-12-5.373-12-12v-40zm52 148h-40c-6.627 0-12-5.373-12-12v-40c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v40c0 6.627-5.373 12-12 12zm76 160h-64v-84c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v84zm64-172c0 6.627-5.373 12-12 12h-40c-6.627 0-12-5.373-12-12v-40c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v40zm0-96c0 6.627-5.373 12-12 12h-40c-6.627 0-12-5.373-12-12v-40c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v40zm0-96c0 6.627-5.373 12-12 12h-40c-6.627 0-12-5.373-12-12V76c0-6.627 5.373-12 12-12h40c6.627 0 12 5.373 12 12v40z"></path></svg>			</div>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-27b4b86e elementor-widget elementor-widget-text-editor" data-id="27b4b86e" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Multiple projects per partner								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-4c9d49ad e-con-full e-flex e-con e-child" data-id="4c9d49ad" data-element_type="container" data-e-type="container">
<?php if (empty($cp_partners)): ?>
				<div class="elementor-element elementor-widget elementor-widget-text-editor" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">No partners are available at the moment. Please check back soon.</div>
				</div>
<?php endif; ?>
<?php foreach ($cp_partners as $cp):
    $cp_count   = (int) ($cp_counts[$cp['slug']] ?? 0);
    $cp_profile = cp_profile_url($cp);
    $cp_name    = htmlspecialchars($cp['name'], ENT_QUOTES, 'UTF-8');
    $cp_intro   = isset($cp['intro']) ? $cp['intro'] : '';
?>
		<div class="elementor-element elementor-element-7444a25e e-con-full e-flex e-con e-child" data-id="7444a25e" data-partner-id="<?= (int) $cp['id'] ?>" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
		<div class="elementor-element elementor-element-5386249c e-con-full e-flex e-con e-child" data-id="5386249c" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-element elementor-element-5b649ca4 elementor-widget elementor-widget-image" data-id="5b649ca4" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
																<a href="<?= htmlspecialchars($cp_profile) ?>" aria-label="<?= $cp_name ?> – View Profile &amp; Projects">
							<img loading="lazy" decoding="async" width="1600" height="533" src="<?= url($cp['logo']) ?>" class="attachment-full size-full" alt="<?= $cp_name ?>" srcset="<?= cp_srcset($cp['logo']) ?>" sizes="(max-width: 1600px) 100vw, 1600px">								</a>
															</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-5827eee3 e-con-full e-flex e-con e-child" data-id="5827eee3" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-40c30aeb elementor-widget elementor-widget-heading" data-id="40c30aeb" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default"><?= $cp_count ?> <?= $cp_count === 1 ? 'Project' : 'Projects' ?></p>				</div>
				</div>
				<div class="elementor-element elementor-element-3f6953f7 elementor-widget elementor-widget-heading" data-id="3f6953f7" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default"><a href="<?= htmlspecialchars($cp_profile) ?>"><?= $cp_name ?></a></h3>				</div>
				</div>
				<div class="elementor-element elementor-element-fe9247c elementor-widget elementor-widget-text-editor" data-id="fe9247c" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<?= $cp_intro ?>								</div>
				</div>
				<div class="elementor-element elementor-element-3bed13b4 elementor-widget elementor-widget-button" data-id="3bed13b4" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="<?= htmlspecialchars($cp_profile) ?>">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">View Profile &amp; Projects</span>
					</span>
					</a>
				</div>
								</div>
				</div>
<?php if (!empty($cp['website'])): ?>
				<div class="elementor-element elementor-element-fe9247c elementor-widget elementor-widget-text-editor" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="<?= htmlspecialchars($cp['website']) ?>" target="_blank" rel="noopener noreferrer" style="color:#8C5718">Visit website</a>								</div>
				</div>
<?php endif; ?>
				</div>
				</div>
<?php endforeach; ?>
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
