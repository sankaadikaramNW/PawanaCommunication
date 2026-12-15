<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Models\ActivityLog;
use App\Models\Banner;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_banners', admin_url('dashboard.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_request()) {
    flash('error', 'Invalid request.');
    redirect(admin_url('banners/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$banner = $id > 0 ? Banner::find($id) : null;
if ($banner) {
    Banner::delete($id);
    Uploader::deleteUploadedFile($banner['desktop_image']);
    Uploader::deleteUploadedFile($banner['mobile_image']);
    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'banner_delete', 'banner', $id, "Deleted banner '{$banner['title']}'.");
    flash('success', 'Banner deleted.');
}
redirect(admin_url('banners/index.php'));
