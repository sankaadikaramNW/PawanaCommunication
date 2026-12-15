<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Models\ActivityLog;
use App\Models\HeroSlide;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_hero_slides', admin_url('dashboard.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_request()) {
    flash('error', 'Invalid request.');
    redirect(admin_url('hero-slides/index.php'));
}

$id = (int) ($_POST['id'] ?? 0);
$slide = $id > 0 ? HeroSlide::find($id) : null;
if ($slide) {
    HeroSlide::delete($id);
    Uploader::deleteUploadedFile($slide['image_path']);
    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'hero_slide_delete', 'hero_slide', $id, "Deleted hero slide '{$slide['heading']}'.");
    flash('success', 'Hero slide deleted.');
}
redirect(admin_url('hero-slides/index.php'));
