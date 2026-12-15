<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Banner;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_banners', admin_url('dashboard.php'));

$editId = (int) ($_GET['edit'] ?? 0);
$editing = $editId > 0 ? Banner::find($editId) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? Banner::find($id) : null;

        $badge = trim((string) ($_POST['badge_text'] ?? ''));
        $title = trim((string) ($_POST['title'] ?? ''));
        $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
        $desc = trim((string) ($_POST['description'] ?? ''));
        $ctaText = trim((string) ($_POST['cta_text'] ?? ''));
        $ctaUrl = trim((string) ($_POST['cta_url'] ?? ''));
        $theme = (string) ($_POST['theme_variant'] ?? 'primary_light');
        $order = (int) ($_POST['display_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $startDate = trim((string) ($_POST['start_date'] ?? ''));
        $endDate = trim((string) ($_POST['end_date'] ?? ''));

        $v = (new Validator())
            ->required('title', $title, 'Title')
            ->urlOrPath('cta_url', $ctaUrl, 'CTA URL')
            ->inList('theme_variant', $theme, ['primary_light', 'warm_neutral', 'promo_tint', 'deep_navy'], 'Theme');

        if ($startDate !== '' && $endDate !== '' && $endDate < $startDate) {
            $v->addError('end_date', 'End date cannot be earlier than start date.');
        }

        if ($v->fails()) {
            $errors = array_values($v->errors());
        } else {
            $desktopImg = $existing['desktop_image'] ?? null;
            $mobileImg = $existing['mobile_image'] ?? null;
            $upD = null;
            $upM = null;

            if (!empty($_FILES['desktop_image']['name'])) {
                try {
                    $upD = Uploader::uploadImage($_FILES['desktop_image'], 'banners');
                    $desktopImg = $upD;
                } catch (\Throwable $e) {
                    $errors[] = 'Desktop image: ' . $e->getMessage();
                }
            }
            if (!empty($_FILES['mobile_image']['name'])) {
                try {
                    $upM = Uploader::uploadImage($_FILES['mobile_image'], 'banners');
                    $mobileImg = $upM;
                } catch (\Throwable $e) {
                    $errors[] = 'Mobile image: ' . $e->getMessage();
                }
            }

            if ($errors === []) {
                $payload = [
                    'badge_text' => $badge ?: null,
                    'title' => $title,
                    'subtitle' => $subtitle ?: null,
                    'description' => $desc ?: null,
                    'cta_text' => $ctaText ?: null,
                    'cta_url' => $ctaUrl ?: null,
                    'desktop_image' => $desktopImg,
                    'mobile_image' => $mobileImg ?: $desktopImg,
                    'theme_variant' => $theme,
                    'display_order' => $order,
                    'is_active' => $isActive,
                    'start_date' => $startDate ?: null,
                    'end_date' => $endDate ?: null,
                ];

                if ($existing) {
                    Banner::update($id, $payload);
                    if ($upD && $existing['desktop_image'] && $upD !== $existing['desktop_image']) {
                        Uploader::deleteUploadedFile($existing['desktop_image']);
                    }
                    if ($upM && $existing['mobile_image'] && $upM !== $existing['mobile_image']) {
                        Uploader::deleteUploadedFile($existing['mobile_image']);
                    }
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'banner_update', 'banner', $id, "Updated banner '{$title}'.");
                    flash('success', 'Promotional banner updated.');
                } else {
                    $newId = Banner::create($payload);
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'banner_create', 'banner', $newId, "Created banner '{$title}'.");
                    flash('success', 'Promotional banner created.');
                }
                redirect(admin_url('banners/index.php'));
            }
        }
    }
}

$banners = Banner::all();
$adminTitle = 'Promotional Banners';
$adminActive = 'banners';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display font-semibold text-base text-slate-900"><?= $editing ? 'Edit Banner' : 'Add Promotional Banner' ?></h2>
      <?php if ($editing): ?><a href="<?= e(admin_url('banners/index.php')) ?>" class="text-xs text-primary hover:underline">+ New Banner</a><?php endif; ?>
    </div>

    <?php if ($errors !== []): ?>
      <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700">
        <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="space-y-3">
      <?= csrf_field() ?>
      <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>"><?php endif; ?>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Text</label>
          <input type="text" name="badge_text" value="<?= e($editing['badge_text'] ?? '') ?>" placeholder="Everyday Tech" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Theme Style</label>
          <select name="theme_variant" class="w-full rounded-lg border-slate-300 text-sm">
            <?php foreach (['primary_light' => 'Light Blue', 'warm_neutral' => 'Warm Neutral', 'promo_tint' => 'Promo Orange Tint', 'deep_navy' => 'Deep Navy'] as $val => $lbl): ?>
              <option value="<?= e($val) ?>" <?= ($editing['theme_variant'] ?? '') === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Title *</label>
        <input type="text" name="title" value="<?= e($editing['title'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle</label>
        <input type="text" name="subtitle" value="<?= e($editing['subtitle'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
        <textarea name="description" rows="2" class="w-full rounded-lg border-slate-300 text-sm"><?= e($editing['description'] ?? '') ?></textarea>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">CTA Text</label>
          <input type="text" name="cta_text" value="<?= e($editing['cta_text'] ?? 'Explore Now') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">CTA URL</label>
          <input type="text" name="cta_url" value="<?= e($editing['cta_url'] ?? 'products.php') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Start Date</label>
          <input type="text" name="start_date" value="<?= e($editing['start_date'] ?? '') ?>" placeholder="Optional" class="js-datepicker w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">End Date</label>
          <input type="text" name="end_date" value="<?= e($editing['end_date'] ?? '') ?>" placeholder="Optional" class="js-datepicker w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
          <input type="number" min="0" name="display_order" value="<?= (int) ($editing['display_order'] ?? 0) ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Desktop Image</label>
          <input type="file" name="desktop_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Mobile Image</label>
          <input type="file" name="mobile_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500">
        </div>
      </div>
      <label class="flex items-center gap-2 text-xs text-slate-700">
        <input type="checkbox" name="is_active" value="1" <?= !$editing || $editing['is_active'] ? 'checked' : '' ?> class="rounded text-primary">
        <span>Active</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 rounded-lg text-sm">
        <?= $editing ? 'Update Banner' : 'Create Banner' ?>
      </button>
    </form>
  </div>

  <div class="lg:col-span-7 space-y-4">
    <?php foreach ($banners as $b): ?>
      <?php $bImg = !empty($b['desktop_image']) ? asset_url($b['desktop_image']) : asset_url('assets/images/seed/banner_accessories.svg'); ?>
      <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row gap-4 items-start sm:items-center">
        <img src="<?= e($bImg) ?>" alt="" class="w-full sm:w-32 h-24 rounded-lg object-cover border border-slate-200 shrink-0">
        <div class="flex-1 min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold text-primary"><?= e($b['badge_text'] ?: 'Promo') ?></span>
            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold <?= $b['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
              <?= $b['is_active'] ? 'Active' : 'Inactive' ?>
            </span>
            <?php if ($b['start_date'] || $b['end_date']): ?>
              <span class="text-[11px] text-slate-500"><?= e($b['start_date'] ?: 'Any') ?> &rarr; <?= e($b['end_date'] ?: 'Ongoing') ?></span>
            <?php endif; ?>
          </div>
          <h3 class="font-display font-semibold text-slate-900 mt-1"><?= e($b['title']) ?></h3>
          <p class="text-xs text-slate-500 mt-0.5"><?= e($b['description'] ?? '') ?></p>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
          <a href="<?= e(admin_url('banners/index.php?edit=' . (int) $b['id'])) ?>" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary"><i data-lucide="pencil" class="w-4 h-4"></i></a>
          <form method="post" action="<?= e(admin_url('banners/delete.php')) ?>" class="confirm-delete-form" data-confirm-label="<?= e($b['title']) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
            <button type="submit" class="p-2 rounded-lg border border-slate-200 text-red-600 hover:bg-red-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
