<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Models\Category;
use App\Models\Product;

header('Content-Type: application/xml; charset=utf-8');

$staticPages = [
    ['loc' => absolute_url(''), 'priority' => '1.0', 'changefreq' => 'daily'],
    ['loc' => absolute_url('products.php'), 'priority' => '0.9', 'changefreq' => 'daily'],
    ['loc' => absolute_url('categories.php'), 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => absolute_url('about.php'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => absolute_url('contact.php'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => absolute_url('privacy-policy.php'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => absolute_url('terms.php'), 'priority' => '0.3', 'changefreq' => 'yearly'],
];

$categories = Category::all(true);
$products = Product::allSlugsForSitemap();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($staticPages as $page) {
    echo "  <url>\n";
    echo '    <loc>' . e($page['loc']) . "</loc>\n";
    echo '    <changefreq>' . e($page['changefreq']) . "</changefreq>\n";
    echo '    <priority>' . e($page['priority']) . "</priority>\n";
    echo "  </url>\n";
}

foreach ($categories as $cat) {
    echo "  <url>\n";
    echo '    <loc>' . e(absolute_url('products.php?category=' . urlencode($cat['slug']))) . "</loc>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.7</priority>\n";
    echo "  </url>\n";
}

foreach ($products as $prod) {
    $lastmod = date('Y-m-d', strtotime((string) $prod['updated_at']));
    echo "  <url>\n";
    echo '    <loc>' . e(absolute_url('product-details.php?slug=' . urlencode($prod['slug']))) . "</loc>\n";
    echo '    <lastmod>' . e($lastmod) . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}

echo "</urlset>\n";
