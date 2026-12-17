<?php
declare(strict_types=1);

/**
 * Root Hosting Entrypoint
 * Allows shared hosting setups where DocumentRoot points to the project root
 * (e.g. public_html/) to serve the public storefront without 403 Forbidden errors.
 */
require __DIR__ . '/public/index.php';
