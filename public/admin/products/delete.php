<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Database;
use App\Core\Uploader;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\ProductImage;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_products', admin_url('dashboard.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_request()) {
    flash('error', 'Invalid delete request.');
    redirect(admin_url('products/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$product = $id > 0 ? Product::find($id) : null;
if (!$product) {
    flash('error', 'Product not found.');
    redirect(admin_url('products/index.php'));
}

$gallery = ProductImage::forProduct($id);

Database::transaction(static function () use ($id): void {
    Product::delete($id);
});

Uploader::deleteUploadedFile($product['main_image']);
foreach ($gallery as $g) {
    Uploader::deleteUploadedFile($g['image_path']);
}

ActivityLog::record(
    (int) $adminUser['id'],
    $adminUser['full_name'],
    'product_delete',
    'product',
    $id,
    "Deleted product '{$product['name']}'."
);

flash('success', "Product '{$product['name']}' deleted.");
redirect(admin_url('products/index.php'));
