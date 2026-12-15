<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Models\Product;
use App\Models\WebsiteSetting;
use App\Services\PublicDataService;

header('Content-Type: application/json; charset=utf-8');

$waNumber = WebsiteSetting::get('whatsapp_number', '94771234567');

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $product = Product::find($id);
    if (!$product || (int) $product['is_active'] !== 1) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }
    echo json_encode([
        'product' => PublicDataService::formatProductForJson($product, $waNumber),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$filters = [
    'category' => trim((string) ($_GET['category'] ?? '')),
    'group' => trim((string) ($_GET['group'] ?? '')),
    'q' => trim((string) ($_GET['q'] ?? '')),
    'sort' => trim((string) ($_GET['sort'] ?? 'order')),
];

$limit = max(1, min(40, (int) ($_GET['limit'] ?? 10)));
$result = Product::searchPublic($filters, $limit, 0);

$formatted = array_map(
    static fn(array $p): array => PublicDataService::formatProductForJson($p, $waNumber),
    $result['items']
);

echo json_encode([
    'total' => $result['total'],
    'products' => $formatted,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
