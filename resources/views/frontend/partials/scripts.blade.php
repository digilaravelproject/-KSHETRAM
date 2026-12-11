<?php
/**
 * Footer scripts. Order and content mirror the original WordPress output, with the two
 * configuration objects regenerated so every URL points at THIS install (see docs/ELEMENTOR-FIX.md).
 */
$js = static fn(string $p): string => e(url('assets/vendor/' . $p));

// ---- Elementor frontend config (core) -------------------------------------------------------
$cfg = json_decode((string) file_get_contents(resource_path('views/frontend/config/elementor-config.json')));
$cfg->urls->assets    = abs_url('assets/vendor/elementor/assets/');   // <- lazy chunks + lib/* are resolved from here
$cfg->urls->ajaxurl   = abs_url('form-handler.php');
$cfg->urls->uploadUrl = abs_url('assets/uploads');
$cfg->post = (object) ['id' => $page['post_id'], 'title' => frontend_page_title($page['title']), 'excerpt' => '', 'featuredImage' => false];
$cfg->nonces = (object) [];

// ---- Elementor Pro frontend config -----------------------------------------------------------
$pro = json_decode((string) file_get_contents(resource_path('views/frontend/config/elementor-pro-config.json')));
$pro->ajaxurl      = abs_url('form-handler.php');
$pro->nonce        = '';
$pro->urls->assets = abs_url('assets/vendor/elementor-pro/assets/');
$pro->urls->rest   = abs_url('');
$pro->popup        = (object) ['hasPopUps' => false];                 // no popup templates exist in this site
unset($pro->lottie);

$flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
?>
<script id="astra-theme-js-js-extra">
var astra = {"break_point":"921","isRtl":"","is_scroll_to_id":"1","is_scroll_to_top":"1","is_header_footer_builder_active":"1","responsive_cart_click":"flyout","is_dark_palette":""};
</script>
<script id="astra-theme-js-js" src="<?= $js('astra/assets/js/minified/frontend.min.js?ver=4.14.3') ?>"></script>
<script id="elementor-webpack-runtime-js" src="<?= $js('elementor/assets/js/webpack.runtime.min.js?ver=4.4.1') ?>"></script>
<script id="elementor-frontend-modules-js" src="<?= $js('elementor/assets/js/frontend-modules.min.js?ver=4.4.1') ?>"></script>
<script id="jquery-ui-core-js-before">jQuery.uiBackCompat = true;</script>
<script id="jquery-ui-core-js" src="<?= $js('wp-includes/js/jquery/ui/core.min.js?ver=1.14.2') ?>"></script>
<script id="elementor-frontend-js-before">
var elementorFrontendConfig = <?= json_encode($cfg, $flags) ?>;
</script>
<script id="elementor-frontend-js" src="<?= $js('elementor/assets/js/frontend.min.js?ver=4.4.1') ?>"></script>
<script id="smartmenus-js" src="<?= $js('elementor-pro/assets/lib/smartmenus/jquery.smartmenus.min.js?ver=1.2.1') ?>"></script>
<script id="e-sticky-js" src="<?= $js('elementor-pro/assets/lib/sticky/jquery.sticky.min.js?ver=4.2.3') ?>"></script>
<script id="elementor-pro-webpack-runtime-js" src="<?= $js('elementor-pro/assets/js/webpack-pro.runtime.min.js?ver=4.2.3') ?>"></script>
<script id="wp-hooks-js" src="<?= $js('wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255') ?>"></script>
<script id="wp-i18n-js" src="<?= $js('wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216') ?>"></script>
<script id="wp-i18n-js-after">wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );</script>
<script id="elementor-pro-frontend-js-before">
var ElementorProFrontendConfig = <?= json_encode($pro, $flags) ?>;
</script>
<script id="elementor-pro-frontend-js" src="<?= $js('elementor-pro/assets/js/frontend.min.js?ver=4.2.3') ?>"></script>
<script id="pro-elements-handlers-js" src="<?= $js('elementor-pro/assets/js/elements-handlers.min.js?ver=4.2.3') ?>"></script>
<script id="kshetram-site-js" src="<?= e(url('assets/js/site.js?v=1')) ?>"></script>
</body>
</html>
