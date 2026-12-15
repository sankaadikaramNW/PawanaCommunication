<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Service;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_services', admin_url('dashboard.php'));

$editId = (int) ($_GET['edit'] ?? 0);
$editing = $editId > 0 ? Service::find($editId) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? Service::find($id) : null;

        $title = trim((string) ($_POST['title'] ?? ''));
        $desc = trim((string) ($_POST['description'] ?? ''));
        $icon = trim((string) ($_POST['icon_name'] ?? 'printer'));
        $badgeTheme = (string) ($_POST['badge_theme'] ?? 'info');
        $waMsg = trim((string) ($_POST['whatsapp_message'] ?? ''));
        $order = (int) ($_POST['display_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $showSidebar = isset($_POST['show_in_sidebar']) ? 1 : 0;

        $v = (new Validator())
            ->required('title', $title, 'Service Title')
            ->inList('badge_theme', $badgeTheme, ['info', 'purple', 'success', 'promo'], 'Badge Theme');

        if ($v->fails()) {
            $errors = array_values($v->errors());
        } else {
            $imgPath = $existing['image_path'] ?? null;
            $newUpload = null;
            if (!empty($_FILES['image']['name'])) {
                try {
                    $newUpload = Uploader::uploadImage($_FILES['image'], 'services');
                    $imgPath = $newUpload;
                } catch (\Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }

            if ($errors === []) {
                $slug = Service::uniqueSlug(slugify($title), $existing ? $id : null);
                $payload = [
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $desc ?: null,
                    'icon_name' => $icon ?: 'printer',
                    'image_path' => $imgPath,
                    'badge_theme' => $badgeTheme,
                    'whatsapp_message' => $waMsg ?: "Hello Pawana Communication, I would like to inquire about {$title}.",
                    'display_order' => $order,
                    'is_active' => $isActive,
                    'show_in_sidebar' => $showSidebar,
                ];
                if ($existing) {
                    Service::update($id, $payload);
                    if ($newUpload && $existing['image_path'] && $newUpload !== $existing['image_path']) {
                        Uploader::deleteUploadedFile($existing['image_path']);
                    }
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'service_update', 'service', $id, "Updated service '{$title}'.");
                    flash('success', 'Service updated.');
                } else {
                    $newId = Service::create($payload);
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'service_create', 'service', $newId, "Created service '{$title}'.");
                    flash('success', 'Service created.');
                }
                redirect(admin_url('services/index.php'));
            }
        }
    }
}

$services = Service::all();
$adminTitle = 'Communication Services';
$adminActive = 'services';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display font-semibold text-base text-slate-900"><?= $editing ? 'Edit Service' : 'Add Service' ?></h2>
      <?php if ($editing): ?><a href="<?= e(admin_url('services/index.php')) ?>" class="text-xs text-primary hover:underline">+ New Service</a><?php endif; ?>
    </div>

    <?php if ($errors !== []): ?>
      <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700">
        <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="space-y-3">
      <?= csrf_field() ?>
      <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>"><?php endif; ?>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Service Title *</label>
        <input type="text" name="title" value="<?= e($editing['title'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Lucide Icon</label>
          <input type="text" name="icon_name" value="<?= e($editing['icon_name'] ?? 'printer') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Colour</label>
          <select name="badge_theme" class="w-full rounded-lg border-slate-300 text-sm">
            <?php foreach (['info' => 'Blue', 'purple' => 'Purple', 'success' => 'Green', 'promo' => 'Orange'] as $val => $lbl): ?>
              <option value="<?= e($val) ?>" <?= ($editing['badge_theme'] ?? '') === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm"><?= e($editing['description'] ?? '') ?></textarea>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Pre-filled Message</label>
        <input type="text" name="whatsapp_message" value="<?= e($editing['whatsapp_message'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Display Order</label>
          <input type="number" min="0" name="display_order" value="<?= (int) ($editing['display_order'] ?? 0) ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Optional Image</label>
          <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500">
        </div>
      </div>
      <label class="flex items-center gap-2 text-xs text-slate-700">
        <input type="checkbox" name="is_active" value="1" <?= !$editing || $editing['is_active'] ? 'checked' : '' ?> class="rounded text-primary">
        <span>Active</span>
      </label>
      <label class="flex items-center gap-2 text-xs text-slate-700">
        <input type="checkbox" name="show_in_sidebar" value="1" <?= $editing && $editing['show_in_sidebar'] ? 'checked' : '' ?> class="rounded text-primary">
        <span>Show in Hero Category Sidebar</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 rounded-lg text-sm">
        <?= $editing ? 'Update Service' : 'Create Service' ?>
      </button>
    </form>
  </div>

  <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
          <tr>
            <th class="px-4 py-3">Order</th>
            <th class="px-4 py-3">Service</th>
            <th class="px-4 py-3 text-center">Status</th>
            <th class="px-4 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($services as $srv): ?>
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 tabular-nums text-slate-500"><?= (int) $srv['display_order'] ?></td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-lg bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="<?= e($srv['icon_name']) ?>" class="w-4 h-4"></i>
                  </div>
                  <div>
                    <div class="font-semibold text-slate-900"><?= e($srv['title']) ?></div>
                    <div class="text-xs text-slate-500 line-clamp-1"><?= e($srv['description'] ?? '') ?></div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 text-center">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $srv['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
                  <?= $srv['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>
              <td class="px-4 py-3 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="<?= e(admin_url('services/index.php?edit=' . (int) $srv['id'])) ?>" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                  <form method="post" action="<?= e(admin_url('services/delete.php')) ?>" class="inline confirm-delete-form" data-confirm-label="<?= e($srv['title']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $srv['id'] ?>">
                    <button type="submit" class="p-2 rounded-lg border border-slate-200 text-red-600 hover:bg-red-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
