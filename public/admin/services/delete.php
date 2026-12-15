<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Models\ActivityLog;
use App\Models\Service;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_services', admin_url('dashboard.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_request()) {
    flash('error', 'Invalid request.');
    redirect(admin_url('services/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$srv = $id > 0 ? Service::find($id) : null;
if ($srv) {
    Service::delete($id);
    Uploader::deleteUploadedFile($srv['image_path']);
    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'service_delete', 'service', $id, "Deleted service '{$srv['title']}'.");
    flash('success', 'Service deleted.');
}
redirect(admin_url('services/index.php'));
