<?php
/**
 * The original WordPress site has NO standalone "Projects" page. Projects are shown as the
 * "Partner projects" section (#partner-projects) on the home page and the partner cards on
 * channel-partners.php. No project data has been invented; this URL simply forwards there.
 */
require __DIR__ . '/includes/config.php';
header('Location: ' . url('#partner-projects'), true, 302);
exit;
