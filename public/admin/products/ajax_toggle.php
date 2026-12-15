<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Security;
use App\Models\ActivityLog;
use App\Models\Product;

header('Content-Type: application/json; charset=utf-8');

if (!Auth::check() || !($adminUser = Auth::user())) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

if (!Auth::hasPermission('manage_products')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Forbidden']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!Security::verifyCsrf($csrf)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

$payload = json_decode(file_get_contents('php://input') ?: '{}', true);
$id = (int) ($payload['id'] ?? 0);
$field = (string) ($payload['field'] ?? '');
$value = !empty($payload['value']) ? 1 : 0;

if ($id <= 0 || !in_array($field, ['is_active', 'is_featured', 'is_new_arrival'], true)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Invalid parameters']);
    exit;
}

$product = Product::find($id);
if (!$product) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Product not found']);
    exit;
}

Product::toggleField($id, $field, $value);
ActivityLog::record(
    (int) $adminUser['id'],
    $adminUser['full_name'],
    'product_update',
    'product',
    $id,
    "Updated {$field} to {$value} on product '{$product['name']}'."
);

echo json_encode(['ok' => true]);
