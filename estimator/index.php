<?php
/**
 * Local fallback when Apache mod_rewrite is unavailable.
 * Serves the TTC Estimator portal at /estimator/.
 */
$_GET['ttc_est'] = 'app';
require dirname(__DIR__) . '/index.php';
