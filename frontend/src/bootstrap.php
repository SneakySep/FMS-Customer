<?php
/**
 * Frontend path anchor.
 *
 * Pages live at src/views/<role>/components/<Section>/<page>.php, which makes
 * `../../../../` include chains break the moment a file moves. Every page and
 * partial starts with:
 *
 *   require_once dirname(__DIR__, 4) . '/bootstrap.php';
 *
 * then uses SRC_ROOT for includes and root-absolute /assets/... for static
 * files. Depth no longer matters.
 */

if (!defined('SRC_ROOT')) {
    define('SRC_ROOT', __DIR__);            // .../frontend/src
}

if (!defined('FRONTEND_ROOT')) {
    define('FRONTEND_ROOT', dirname(__DIR__)); // .../frontend
}
