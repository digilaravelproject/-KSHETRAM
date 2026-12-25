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
                            <div class="elementor-element elementor-element-6afe5ad1 e-flex e-con-boxed e-con e-parent" data-id="6afe5ad1" data-element_type="container" data-e-type="container" id="request-a-call" data-theme-label="Request a Call" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                <div class="e-con-inner">
                                    <div class="elementor-element elementor-element-3028e45e e-con-full e-flex e-con e-child" data-id="3028e45e" data-element_type="container" data-e-type="container">
                                        <div class="elementor-element elementor-element-324ee644 e-con-full e-flex e-con e-child" data-id="324ee644" data-element_type="container" data-e-type="container">
                                            <div class="elementor-element elementor-element-390efd0c e-con-full e-flex e-con e-child" data-id="390efd0c" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-4bb5ab68 e-con-full e-flex e-con e-child" data-id="4bb5ab68" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}"></div>
                                                <div class="elementor-element elementor-element-18fbc4bc elementor-widget elementor-widget-heading" data-id="18fbc4bc" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                                    <div class="elementor-widget-container">
                                                        <p class="elementor-heading-title elementor-size-default">Request a Call · Contact Us</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-784138e8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="784138e8" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h2 class="elementor-heading-title elementor-size-default">What would you like <em>to find this season?</em></h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-67153861 e-con-full e-flex e-con e-child" data-id="67153861" data-element_type="container" data-e-type="container">
                                            <div class="elementor-element elementor-element-6f425006 elementor-widget elementor-widget-text-editor" data-id="6f425006" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                                <div class="elementor-widget-container">
                                                    A member of the team calls you within one working day. There is no charge, and nobody else sees your details.
                                                </div>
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
                                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-703bba3 e-con-full e-flex e-con e-child" data-id="703bba3" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-element-7de8e64 elementor-widget elementor-widget-heading" data-id="7de8e64" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <p class="elementor-heading-title elementor-size-default">Office Address</p>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-11c164c3 elementor-widget elementor-widget-text-editor" data-id="11c164c3" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                                        <div class="elementor-widget-container">
                                                            KSHETRAM REALTY LLP<br>Office No. __, Building Name, Street / Road<br>Locality, Mumbai, Maharashtra 4000XX
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-51da76ba e-con-full e-flex e-con e-child" data-id="51da76ba" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-66216027 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="66216027" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="elementor-icon-wrapper">
                                                            <div class="elementor-icon">
                                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path></svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-49b3e1a4 e-con-full e-flex e-con e-child" data-id="49b3e1a4" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-element-212f617d elementor-widget elementor-widget-heading" data-id="212f617d" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <p class="elementor-heading-title elementor-size-default">Call Us</p>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-44159dba elementor-widget elementor-widget-text-editor" data-id="44159dba" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                                        <div class="elementor-widget-container">
                                                            <a href="tel:+910000000000" style="color:#462D05">+91 00000 00000</a> · <a href="tel:+910000000001" style="color:#462D05">+91 00000 00001</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-7d526eb2 e-con-full e-flex e-con e-child" data-id="7d526eb2" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-20985225 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="20985225" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="elementor-icon-wrapper">
                                                            <div class="elementor-icon">
                                                                <svg aria-hidden="true" class="e-font-icon-svg e-fab-whatsapp" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-437e2652 e-con-full e-flex e-con e-child" data-id="437e2652" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-element-221f5b14 elementor-widget elementor-widget-heading" data-id="221f5b14" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <p class="elementor-heading-title elementor-size-default">WhatsApp</p>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-528343c0 elementor-widget elementor-widget-text-editor" data-id="528343c0" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                                        <div class="elementor-widget-container">
                                                            <a href="https://wa.me/910000000000?text=Hello%2C%20I%20am%20interested%20in%20a%20project%20listed%20on%20KSHETRAM%20REALTY.%20Kindly%20share%20further%20details." style="color:#462D05">Chat with us on WhatsApp</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-515653b e-con-full e-flex e-con e-child" data-id="515653b" data-element_type="container" data-e-type="container">
                                                <div class="elementor-element elementor-element-6adf0388 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="6adf0388" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="elementor-icon-wrapper">
                                                            <div class="elementor-icon">
                                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-6af10946 e-con-full e-flex e-con e-child" data-id="6af10946" data-element_type="container" data-e-type="container">
                                                    <div class="elementor-element elementor-element-21508398 elementor-widget elementor-widget-heading" data-id="21508398" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <p class="elementor-heading-title elementor-size-default">Email</p>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-40539725 elementor-widget elementor-widget-text-editor" data-id="40539725" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                                                        <div class="elementor-widget-container">
                                                            <a href="mailto:hello@kshetram.in" style="color:#462D05">hello@kshetram.in</a>
                                                        </div>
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
                                                        <input type="hidden" name="post_id" value="683">
                                                        <input type="hidden" name="form_id" value="2eb6c48b">
                                                        <input type="hidden" name="referer_title" value="Explore Opportunities">
                                                        <input type="hidden" name="queried_id" value="683">
                                                        <div class="elementor-form-fields-wrapper elementor-labels-above">
                                                            <div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-name elementor-col-100 elementor-field-required">
                                                                <label for="form-field-name" class="elementor-field-label">Full name *</label>
                                                                <input size="1" type="text" name="form_fields[name]" id="form-field-name" class="elementor-field elementor-size-sm elementor-field-textual" placeholder="First and last" required="required">
                                                            </div>
                                                            <div class="elementor-field-type-tel elementor-field-group elementor-column elementor-field-group-mobile elementor-col-50 elementor-field-required">
                                                                <label for="form-field-mobile" class="elementor-field-label">Mobile number *</label>
                                                                <input size="1" type="tel" name="form_fields[mobile]" id="form-field-mobile" class="elementor-field elementor-size-sm elementor-field-textual" placeholder="+91" required="required" pattern="[0-9()#&amp;+*-=.]+" title="Only numbers and phone characters (#, -, *, etc) are accepted.">
                                                            </div>
                                                            <div class="elementor-field-type-email elementor-field-group elementor-column elementor-field-group-email elementor-col-50">
                                                                <label for="form-field-email" class="elementor-field-label">Email address</label>
                                                                <input size="1" type="email" name="form_fields[email]" id="form-field-email" class="elementor-field elementor-size-sm elementor-field-textual" placeholder="you@example.com">
                                                            </div>
                                                            <div class="elementor-field-type-select elementor-field-group elementor-column elementor-field-group-interest elementor-col-50 elementor-field-required">
                                                                <label for="form-field-interest" class="elementor-field-label">Interested in *</label>
                                                                <div class="elementor-field elementor-select-wrapper remove-before">
                                                                    <div class="select-caret-down-wrapper">
                                                                        <svg aria-hidden="true" class="e-font-icon-svg e-eicon-caret-down" viewbox="0 0 571.4 571.4" xmlns="http://www.w3.org/2000/svg"><path d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z"></path></svg>
                                                                    </div>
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
                                                                <label for="form-field-time" class="elementor-field-label">Preferred contact time</label>
                                                                <div class="elementor-field elementor-select-wrapper remove-before">
                                                                    <div class="select-caret-down-wrapper">
                                                                        <svg aria-hidden="true" class="e-font-icon-svg e-eicon-caret-down" viewbox="0 0 571.4 571.4" xmlns="http://www.w3.org/2000/svg"><path d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z"></path></svg>
                                                                    </div>
                                                                    <select name="form_fields[time]" id="form-field-time" class="elementor-field-textual elementor-size-sm">
                                                                        <option value="Morning">Morning</option>
                                                                        <option value="Afternoon">Afternoon</option>
                                                                        <option value="Evening">Evening</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-field-type-textarea elementor-field-group elementor-column elementor-field-group-message elementor-col-100">
                                                                <label for="form-field-message" class="elementor-field-label">Message</label>
                                                                <textarea class="elementor-field-textual elementor-field elementor-size-sm" name="form_fields[message]" id="form-field-message" rows="4" placeholder="How can we help?"></textarea>
                                                            </div>
                                                            <div class="elementor-field-type-acceptance elementor-field-group elementor-column elementor-field-group-consent elementor-col-100 elementor-field-required">
                                                                <div class="elementor-field-subgroup">
                                                                    <span class="elementor-field-option">
                                                                        <input type="checkbox" name="form_fields[consent]" id="form-field-consent" class="elementor-field elementor-size-sm elementor-acceptance-field" required="required">
                                                                        <label for="form-field-consent">I agree to the Privacy Policy and consent to be contacted.</label>
                                                                    </span>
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
                                                    A member of the team replies within one working day.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </main>
        </div>
    </div>
</div>

@include('frontend.partials.footer')
@include('frontend.partials.scripts')
