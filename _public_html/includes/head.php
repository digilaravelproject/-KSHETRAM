<?php
/** Document head. Expects $page = [key,title,post_id,body_class,styles] (set by each page file). */
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en-US">
<head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(page_title($page['title'])) ?></title>
<?php if (NOINDEX): ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php foreach ($page['styles'] as [$kind, $href, $id]): ?>
<link rel="stylesheet" id="<?= e($id) ?>" href="<?= $kind === 'local' ? e(url($href)) : e($href) ?>" media="all">
<?php endforeach; ?>
<link rel="stylesheet" id="kshetram-site-css" href="<?= e(url('assets/css/site.css?v=1')) ?>" media="all">
<script id="jquery-core-js" src="<?= e(url('assets/vendor/wp-includes/js/jquery/jquery.min.js?ver=3.7.1')) ?>"></script>
<script id="jquery-migrate-js" src="<?= e(url('assets/vendor/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1')) ?>"></script>
</head>
<body itemtype="https://schema.org/WebPage" itemscope="itemscope" class="<?= e($page['body_class']) ?>">
<?php include __DIR__ . '/_pre.html'; ?>
