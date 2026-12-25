<?php /** Document head. Expects the $page metadata array set by each page view. */ ?>
<!DOCTYPE html>
<html lang="en-US">
<head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e(frontend_page_title($page['title'])) ?></title>
<link rel="icon" type="image/png" href="<?= asset('assets/uploads/2026/11/Golden-Ribbon-Monogram-Icon-1-1-150x150.png') ?>">
<?php if (config('app.env') !== 'production'): ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" id="kshetram-gf-quicksand-css" href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" media="all">
<?php foreach ($page['styles'] as [$kind, $href, $id]): ?>
<link rel="stylesheet" id="<?= e($id) ?>" href="<?= $kind === 'local' ? e(url($href)) : e($href) ?>" media="all">
<?php endforeach; ?>
<link rel="stylesheet" id="kshetram-site-css" href="<?= e(url('assets/css/site.css?v=12')) ?>" media="all">
<script id="jquery-core-js" src="<?= e(url('assets/vendor/wp-includes/js/jquery/jquery.min.js?ver=3.7.1')) ?>"></script>
<script id="jquery-migrate-js" src="<?= e(url('assets/vendor/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1')) ?>"></script>
</head>
<body itemtype="https://schema.org/WebPage" itemscope="itemscope" class="<?= e($page['body_class']) ?>">
@include('frontend.partials._pre')
@if(session('request_sent'))
<div role="status" style="position:fixed;right:20px;top:20px;z-index:99999;max-width:390px;background:#2e1d03;color:#fff7ea;border-left:4px solid #d4a857;padding:16px 20px;font:500 14px/1.5 'Albert Sans',sans-serif;box-shadow:0 14px 40px rgba(0,0,0,.22)">Thank you. Your request has been received and our team will contact you shortly.</div>
@endif
