<?php
/**
 * Local fallback when Apache mod_rewrite is unavailable.
 * Serves job reports at /estimator/reports/.
 */
$_GET['ttc_est'] = 'reports';
require dirname(__DIR__, 2) . '/index.php';
