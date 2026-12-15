<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Models\ActivityLog;
use App\Models\Category;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_categories', admin_url('dashboard.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_request()) {
    flash('error', 'Invalid request.');
    redirect(admin_url('categories/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$cat = $id > 0 ? Category::find($id) : null;
if (!$cat) {
    flash('error', 'Category not found.');
    redirect(admin_url('categories/index.php'));
}

$prodCount = Category::productCount($id);
if ($prodCount > 0) {
    flash('error', "Cannot delete '{$cat['name']}' because {$prodCount} product(s) are assigned to it. Reassign or delete those products first.");
    redirect(admin_url('categories/index.php'));
}

Category::delete($id);
Uploader::deleteUploadedFile($cat['image_path']);
ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'category_delete', 'category', $id, "Deleted category '{$cat['name']}'.");
flash('success', "Category '{$cat['name']}' deleted.");
redirect(admin_url('categories/index.php'));
