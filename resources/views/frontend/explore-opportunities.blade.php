<?php
$page = [
    'key'   => 'explore-opportunities',
    'title' => 'Explore Opportunities',
    'post_id' => 683,
    'body_class' => 'wp-singular page-template-default page page-id-683 wp-embed-responsive wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.14.3 group-blog ast-single-post ast-inherit-site-logo-transparent ast-hfb-header elementor-default elementor-kit-6 elementor-page elementor-page-683',
    'styles' => require resource_path('views/frontend/styles/services.php'),
];

$opportunities = [
    [
        'num'      => '01',
        'slug'     => 'residential-properties',
        'title'    => '1. Residential Properties',
        'interest' => 'Residential Properties',
        'subtitle' => 'Spaces to Live. Places to Belong.',
        'image'    => 'assets/uploads/services/04-bungalows-farmhouses.webp',
        'alt'      => 'Residential Properties',
        'desc'     => 'Discover an exclusive range of residential real estate opportunities, from thoughtfully designed apartments and premium residences to luxury homes, bungalows and carefully selected resale properties. Whether you are looking for your next home, an upgrade in lifestyle or a well-considered property acquisition, explore residences across sought-after neighbourhoods and promising locations.',
    ],
    [
        'num'      => '02',
        'slug'     => 'commercial-properties',
        'title'    => '2. Commercial Properties',
        'interest' => 'Commercial Properties',
        'subtitle' => 'Strategic Spaces. Meaningful Business Opportunities.',
        'image'    => 'assets/uploads/services/02-na-commercial-land.webp',
        'alt'      => 'Commercial Properties',
        'desc'     => 'Explore commercial real estate opportunities that complement business aspirations and investment objectives. From premium office spaces and retail establishments to commercial premises and income-generating properties, we help connect businesses, entrepreneurs, investors and property owners with opportunities across established and emerging commercial destinations.',
    ],
    [
        'num'      => '03',
        'slug'     => 'land-and-plots',
        'title'    => '3. Land & Plots',
        'interest' => 'Land & Plots',
        'subtitle' => 'The Foundation of Possibility. The Promise of Tomorrow.',
        'image'    => 'assets/uploads/services/01-agricultural-land.webp',
        'alt'      => 'Land and Plots',
        'desc'     => 'Explore a diverse portfolio of land and plotted property opportunities, including agricultural land, non-agricultural plots, residential plots and strategically located development parcels. Whether for personal acquisition, future development or long-term investment, discover land opportunities supported by relevant location insights, development potential and property-specific considerations.',
    ],
    [
        'num'      => '04',
        'slug'     => 'projects-and-new-launches',
        'title'    => '4. Projects & New Launches',
        'interest' => 'Projects & New Launches',
        'subtitle' => 'New Developments. New Perspectives. New Possibilities.',
        'image'    => 'assets/uploads/services/03-plots-gated-community.webp',
        'alt'      => 'Projects and New Launches',
        'desc'     => 'Stay connected with selected residential and commercial developments from reputed developers and established project partners. Discover new launches, upcoming developments and distinctive projects across sought-after locations. Explore project details, configurations, amenities and available opportunities to make informed decisions aligned with your preferences and objectives.',
    ],
    [
        'num'      => '05',
        'slug'     => 'investment-opportunities',
        'title'    => '5. Investment Opportunities',
        'interest' => 'Investment Opportunities',
        'subtitle' => 'Recognising Potential. Creating Enduring Value.',
        'image'    => 'assets/uploads/services/06-real-estate-investments.webp',
        'alt'      => 'Investment Opportunities',
        'desc'     => 'Discover carefully evaluated real estate opportunities spanning residential, commercial, land and development assets. From strategic property acquisitions and emerging growth locations to development-led opportunities and select investment propositions, we aim to connect investors with possibilities that merit consideration through market insight, location assessment and a long-term perspective.',
    ],
];

if (! function_exists('opp_e')) {
    function opp_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}
$opp_arrow = '<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>';
?>
@include('frontend.partials.head')
@include('frontend.partials.header')

<div id="content" class="site-content">
    <div class="ast-container">
        <div id="primary" class="content-area primary">
            <main id="main" class="site-main">
                <article class="post-682 page type-page status-publish ast-article-single" id="post-683" itemtype="https://schema.org/CreativeWork" itemscope="itemscope">
                    <header class="entry-header ast-no-thumbnail ast-no-title ast-header-without-markup"></header>

                    <div class="entry-content clear" itemprop="text">
                        <style>
                        /* ===== Explore Opportunities Alternating Showcase ===== */
                        .opp-zig-section {
                            background: #FFFFFF;
                            color: #2E1D03;
                            width: 100%;
                            padding: 56px 40px;
                            border-bottom: 1px solid #E7DBC4;
                        }
                        .opp-zig-section:nth-of-type(even) {
                            background: #F5F0E6;
                        }
                        .opp-zig-inner {
                            max-width: 1350px;
                            margin: 0 auto;
                            display: grid;
                            grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
                            gap: 44px;
                            align-items: center;
                        }
                        .opp-zig-media {
                            order: 1;
                        }
                        .opp-zig-media img {
                            width: 100%;
                            height: auto;
                            aspect-ratio: 16 / 10;
                            object-fit: cover;
                            display: block;
                            border-radius: 12px;
                            box-shadow: 0 18px 40px -18px rgba(70, 45, 5, 0.25);
                        }
                        .opp-zig-content {
                            order: 2;
                        }
                        .opp-zig-section--reverse .opp-zig-inner {
                            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
                        }
                        .opp-zig-section--reverse .opp-zig-media {
                            order: 2;
                        }
                        .opp-zig-section--reverse .opp-zig-content {
                            order: 1;
                        }
                        .opp-zig-eyebrow {
                            font-family: 'Albert Sans', sans-serif;
                            font-size: 12px;
                            font-weight: 700;
                            letter-spacing: 0.2em;
                            text-transform: uppercase;
                            color: #A8691F;
                            margin: 0 0 8px;
                        }
                        .opp-zig-title {
                            font-family: 'Instrument Serif', Georgia, serif;
                            font-weight: 400;
                            font-size: 50px;
                            line-height: 1.08;
                            color: #2E1D03;
                            margin: 0 0 10px;
                        }
                        .opp-zig-subtitle {
                            font-family: 'Instrument Serif', Georgia, serif;
                            font-style: italic;
                            font-size: 24px;
                            line-height: 1.3;
                            color: #A8691F;
                            margin: 0 0 16px;
                        }
                        .opp-zig-desc {
                            font-family: 'Albert Sans', sans-serif;
                            font-size: 16px;
                            line-height: 1.72;
                            color: #4F4B45;
                            margin: 0 0 26px;
                        }
                        .opp-cta-btn {
                            display: inline-flex;
                            align-items: center;
                            gap: 10px;
                            background: #462D05;
                            color: #FFFFFF !important;
                            font-family: 'Albert Sans', sans-serif;
                            font-size: 14px;
                            font-weight: 600;
                            letter-spacing: .04em;
                            padding: 14px 26px;
                            border-radius: 0;
                            text-decoration: none !important;
                            transition: background .3s, color .3s, gap .3s;
                        }
                        .opp-cta-btn:hover {
                            background: #D4A857;
                            color: #2E1D03 !important;
                            gap: 16px;
                        }
                        .opp-cta-btn svg {
                            width: 13px;
                            height: 13px;
                            fill: currentColor;
                        }
                        .elementor-element-5b66a66a, .elementor-element-5b66a66a .elementor-widget-container {
                            font-family: 'Albert Sans', sans-serif;
                            font-size: 14px;
                            letter-spacing: .03em;
                            color: #4F4B45;
                        }
                        .elementor-element-5b66a66a a { text-decoration: none; }

                        @media (max-width: 1024px) {
                            .opp-zig-section { padding: 44px 24px; }
                            .opp-zig-inner { gap: 28px; }
                            .opp-zig-title { font-size: 40px; }
                        }
                        @media (max-width: 900px) {
                            .opp-zig-section { padding: 36px 18px; }
                            .opp-zig-inner,
                            .opp-zig-section--reverse .opp-zig-inner {
                                grid-template-columns: 1fr;
                                gap: 22px;
                            }
                            .opp-zig-media,
                            .opp-zig-section--reverse .opp-zig-media {
                                order: 1;
                            }
                            .opp-zig-content,
                            .opp-zig-section--reverse .opp-zig-content {
                                order: 2;
                            }
                            .opp-zig-title { font-size: 34px; }
                            .opp-zig-subtitle { font-size: 20px; }
                        }
                        </style>

                        <div data-elementor-type="wp-page" data-elementor-id="683" class="elementor elementor-682" data-elementor-post-type="page">
                            <!-- Hero Banner -->
                            <div class="elementor-element elementor-element-52ff8ad7 e-con-full e-flex e-con e-parent" data-id="52ff8ad7" data-element_type="container" data-e-type="container" data-theme-label="Hero Banner" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                <div class="elementor-element elementor-element-220b0d8b e-flex e-con-boxed e-con e-child" data-id="220b0d8b" data-element_type="container" data-e-type="container">
                                    <div class="e-con-inner">
                                        <div class="elementor-element elementor-element-1fd1aabe e-con-full e-flex e-con e-child" data-id="1fd1aabe" data-element_type="container" data-e-type="container">
                                            <div class="elementor-element elementor-element-1728c764 e-con-full e-flex e-con e-child" data-id="1728c764" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-222ee875 e-con-full e-flex e-con e-child" data-id="222ee875" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-element-4236ea24 e-con-full e-flex e-con e-child" data-id="4236ea24" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"></div>
                                                    <div class="elementor-element elementor-element-1c754ace elementor-widget elementor-widget-heading" data-id="1c754ace" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <p class="elementor-heading-title elementor-size-default">Kshetram Realty · Explore Opportunities</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-51242e1f e-con-full e-flex e-con e-child" data-id="51242e1f" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-element-58f7e0b8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="58f7e0b8" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <h1 class="elementor-heading-title elementor-size-default">Explore Real Estate</h1>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-2d3cd04c animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="2d3cd04c" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <h1 class="elementor-heading-title elementor-size-default"><em>Opportunities.</em></h1>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-26658ac4 elementor-widget__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="26658ac4" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:300}" data-widget_type="text-editor.default">
                                                    <div class="elementor-widget-container">
                                                        Curated residential, commercial, land, new launch and investment opportunities — guided by insight and transparency.
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-5b66a66a animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="5b66a66a" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="text-editor.default">
                                                    <div class="elementor-widget-container">
                                                        <a href="<?= url('/') ?>" style="color:#8C5718">Home</a> / Explore Opportunities
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 5 Alternating Opportunity Sections -->
<?php foreach ($opportunities as $index => $opp):
    $isReverse = ($index % 2) === 1;
?>
                            <section id="<?= opp_e($opp['slug']) ?>" class="opp-zig-section<?= $isReverse ? ' opp-zig-section--reverse' : '' ?>" data-element_type="container" data-theme-label="<?= opp_e($opp['title']) ?>">
                                <div class="opp-zig-inner">
                                    <div class="opp-zig-media">
                                        <img <?= $index > 1 ? 'loading="lazy" ' : '' ?>decoding="async" src="<?= url($opp['image']) ?>" alt="<?= opp_e($opp['alt']) ?>">
                                    </div>
                                    <div class="opp-zig-content">
                                        <h2 class="opp-zig-title"><?= opp_e($opp['title']) ?></h2>
                                        <p class="opp-zig-subtitle"><?= opp_e($opp['subtitle']) ?></p>
                                        <p class="opp-zig-desc"><?= opp_e($opp['desc']) ?></p>
                                        <a class="opp-cta-btn" href="<?= url('contact.php?interest=' . urlencode($opp['interest'])) ?>">
                                            <span>Request a Call</span><?= $opp_arrow ?>
                                        </a>
                                    </div>
                                </div>
                            </section>
<?php endforeach; ?>

                            <!-- Request a Call -->
                            @include('frontend.partials.contact-section')
                        </div>
                    </div>
                </article>
            </main>
        </div>
    </div>
</div>

@include('frontend.partials.footer')
@include('frontend.partials.scripts')
