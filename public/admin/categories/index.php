<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Category;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_categories', admin_url('dashboard.php'));

$editId = (int) ($_GET['edit'] ?? 0);
$editing = $editId > 0 ? Category::find($editId) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? Category::find($id) : null;

        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $groupName = trim((string) ($_POST['group_name'] ?? 'General'));
        $iconName = trim((string) ($_POST['icon_name'] ?? 'tag'));
        $description = trim((string) ($_POST['description'] ?? ''));
        $displayOrder = (int) ($_POST['display_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $showSidebar = isset($_POST['show_in_sidebar']) ? 1 : 0;
        $showHome = isset($_POST['show_in_home']) ? 1 : 0;

        $v = (new Validator())
            ->required('name', $name, 'Category Name')
            ->maxLength('name', $name, 100, 'Category Name');

        if ($v->fails()) {
            $errors = array_values($v->errors());
        } else {
            $imagePath = $existing['image_path'] ?? null;
            $newUpload = null;
            if (!empty($_FILES['image']['name'])) {
                try {
                    $newUpload = Uploader::uploadImage($_FILES['image'], 'categories');
                    $imagePath = $newUpload;
                } catch (\Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }

            if ($errors === []) {
                $slug = Category::uniqueSlug(slugify($slugInput !== '' ? $slugInput : $name), $existing ? $id : null);
                $payload = [
                    'name' => $name,
                    'slug' => $slug,
                    'group_name' => $groupName !== '' ? $groupName : 'General',
                    'icon_name' => $iconName !== '' ? $iconName : 'tag',
                    'image_path' => $imagePath,
                    'description' => $description !== '' ? $description : null,
                    'display_order' => $displayOrder,
                    'is_active' => $isActive,
                    'show_in_sidebar' => $showSidebar,
                    'show_in_home' => $showHome,
                ];

                if ($existing) {
                    Category::update($id, $payload);
                    if ($newUpload && $existing['image_path'] && $newUpload !== $existing['image_path']) {
                        Uploader::deleteUploadedFile($existing['image_path']);
                    }
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'category_update', 'category', $id, "Updated category '{$name}'.");
                    flash('success', "Category '{$name}' updated.");
                } else {
                    $newId = Category::create($payload);
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'category_create', 'category', $newId, "Created category '{$name}'.");
                    flash('success', "Category '{$name}' created.");
                }
                redirect(admin_url('categories/index.php'));
            }
        }
    }
}

$categories = Category::allForAdmin();
$adminTitle = 'Category Management';
$adminActive = 'categories';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

  <!-- Form -->
  <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display font-semibold text-base text-slate-900">
        <?= $editing ? 'Edit Category' : 'Add Category' ?>
      </h2>
      <?php if ($editing): ?>
        <a href="<?= e(admin_url('categories/index.php')) ?>" class="text-xs text-primary hover:underline">+ New Category</a>
      <?php endif; ?>
    </div>

    <?php if ($errors !== []): ?>
      <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
        <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="space-y-3.5">
      <?= csrf_field() ?>
      <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
      <?php endif; ?>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Category Name *</label>
        <input type="text" name="name" value="<?= e($editing['name'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Group Name</label>
          <input type="text" name="group_name" value="<?= e($editing['group_name'] ?? 'Accessories') ?>" placeholder="e.g. Accessories" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Lucide Icon</label>
          <input type="text" name="icon_name" value="<?= e($editing['icon_name'] ?? 'tag') ?>" placeholder="smartphone, book-open..." class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Slug (optional)</label>
          <input type="text" name="slug" value="<?= e($editing['slug'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Display Order</label>
          <input type="number" min="0" name="display_order" value="<?= (int) ($editing['display_order'] ?? 0) ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
        <textarea name="description" rows="2" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary"><?= e($editing['description'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Category Image (JPG/PNG/WebP)</label>
        <?php if (!empty($editing['image_path'])): ?>
          <img src="<?= e(asset_url($editing['image_path'])) ?>" alt="" class="w-16 h-16 rounded-lg border border-slate-200 object-contain bg-slate-50 p-1 mb-2">
        <?php endif; ?>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-light file:text-primary file:font-semibold">
      </div>

      <div class="space-y-2 pt-1">
        <label class="flex items-center gap-2 text-xs text-slate-700">
          <input type="checkbox" name="is_active" value="1" <?= !$editing || $editing['is_active'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
          <span>Active</span>
        </label>
        <label class="flex items-center gap-2 text-xs text-slate-700">
          <input type="checkbox" name="show_in_sidebar" value="1" <?= !$editing || $editing['show_in_sidebar'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
          <span>Show in Hero Category Sidebar</span>
        </label>
        <label class="flex items-center gap-2 text-xs text-slate-700">
          <input type="checkbox" name="show_in_home" value="1" <?= !$editing || $editing['show_in_home'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
          <span>Show in Homepage Categories Grid</span>
        </label>
      </div>

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors">
        <?= $editing ? 'Update Category' : 'Create Category' ?>
      </button>
    </form>
  </div>

  <!-- Table -->
  <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
          <tr>
            <th class="px-4 py-3">Order</th>
            <th class="px-4 py-3">Category</th>
            <th class="px-4 py-3">Group</th>
            <th class="px-4 py-3 text-center">Products</th>
            <th class="px-4 py-3 text-center">Status</th>
            <th class="px-4 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($categories as $c): ?>
            <?php $img = !empty($c['image_path']) ? asset_url($c['image_path']) : asset_url('assets/images/seed/cat_mobile_phones.svg'); ?>
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 tabular-nums text-slate-500"><?= (int) $c['display_order'] ?></td>
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <img src="<?= e($img) ?>" alt="" class="w-10 h-10 rounded-lg border border-slate-200 object-contain bg-slate-50 p-1 shrink-0">
                  <div>
                    <div class="font-semibold text-slate-900"><?= e($c['name']) ?></div>
                    <div class="text-xs text-slate-400"><?= e($c['slug']) ?></div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 text-slate-600"><?= e($c['group_name']) ?></td>
              <td class="px-4 py-3 text-center tabular-nums font-medium text-slate-700"><?= (int) $c['product_count'] ?></td>
              <td class="px-4 py-3 text-center">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $c['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
                  <?= $c['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>
              <td class="px-4 py-3 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="<?= e(admin_url('categories/index.php?edit=' . (int) $c['id'])) ?>" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary hover:border-primary" title="Edit">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                  </a>
                  <form method="post" action="<?= e(admin_url('categories/delete.php')) ?>" class="inline confirm-delete-form" data-confirm-label="<?= e($c['name']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button type="submit" class="p-2 rounded-lg border border-slate-200 text-red-600 hover:bg-red-50 hover:border-red-300" title="Delete">
                      <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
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
