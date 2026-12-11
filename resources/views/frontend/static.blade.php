<?php
$page = [
    'key' => $pageRecord->slug,
    'title' => $pageRecord->title,
    'post_id' => 900 + $pageRecord->id,
    'body_class' => 'wp-singular page-template-default astra elementor-default kshetram-static-page',
    'styles' => require resource_path('views/frontend/styles/about.php'),
];
?>
@include('frontend.partials.head')
@include('frontend.partials.header')
<div id="content" class="site-content">
    <main style="background:#f7f4ee;padding:90px 20px;min-height:60vh">
        <article style="max-width:1050px;margin:auto;background:#fffdf8;padding:clamp(30px,6vw,80px);box-shadow:0 20px 60px rgba(46,29,3,.06)">
            <span style="font:600 11px 'Albert Sans',sans-serif;letter-spacing:2.2px;text-transform:uppercase;color:#a67814">Kshetram Realty</span>
            <h1 style="font:400 clamp(44px,7vw,76px)/1 'Instrument Serif',serif;color:#462d05;margin:14px 0 28px"><?= e($pageRecord->title) ?></h1>
            <div style="font:400 16px/1.9 'Albert Sans',sans-serif;color:#5c4a2f">
                <p>This page can be fully managed from the Kshetram administration panel.</p>
                <p>Select this text in the visual editor to add the approved <?= e(strtolower($pageRecord->title)) ?> content, images, and additional content sections.</p>
            </div>
        </article>
    </main>
</div>
@include('frontend.partials.footer')
@include('frontend.partials.scripts')
