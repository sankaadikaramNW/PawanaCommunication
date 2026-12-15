<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\HeroSlide;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_hero_slides', admin_url('dashboard.php'));

$editId = (int) ($_GET['edit'] ?? 0);
$editing = $editId > 0 ? HeroSlide::find($editId) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? HeroSlide::find($id) : null;

        $eyebrow = trim((string) ($_POST['eyebrow'] ?? ''));
        $heading = trim((string) ($_POST['heading'] ?? ''));
        $highlightedText = trim((string) ($_POST['highlighted_text'] ?? ''));
        $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $imageAlt = trim((string) ($_POST['image_alt'] ?? ''));
        $pLabel = trim((string) ($_POST['primary_btn_label'] ?? ''));
        $pUrl = trim((string) ($_POST['primary_btn_url'] ?? ''));
        $sLabel = trim((string) ($_POST['secondary_btn_label'] ?? ''));
        $sUrl = trim((string) ($_POST['secondary_btn_url'] ?? ''));
        $order = (int) ($_POST['display_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $v = (new Validator())
            ->required('heading', $heading, 'Heading')
            ->urlOrPath('primary_btn_url', $pUrl, 'Primary Button URL')
            ->urlOrPath('secondary_btn_url', $sUrl, 'Secondary Button URL');

        if ($v->fails()) {
            $errors = array_values($v->errors());
        } else {
            $imgPath = $existing['image_path'] ?? null;
            $newUpload = null;
            if (!empty($_FILES['image']['name'])) {
                try {
                    $newUpload = Uploader::uploadImage($_FILES['image'], 'hero');
                    $imgPath = $newUpload;
                } catch (\Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }

            if ($errors === []) {
                $payload = [
                    'eyebrow' => $eyebrow ?: null,
                    'heading' => $heading,
                    'highlighted_text' => $highlightedText ?: null,
                    'subtitle' => $subtitle ?: null,
                    'description' => $description ?: null,
                    'image_path' => $imgPath,
                    'image_alt' => $imageAlt ?: $heading,
                    'primary_btn_label' => $pLabel ?: null,
                    'primary_btn_url' => $pUrl ?: null,
                    'secondary_btn_label' => $sLabel ?: null,
                    'secondary_btn_url' => $sUrl ?: null,
                    'display_order' => $order,
                    'is_active' => $isActive,
                ];
                if ($existing) {
                    HeroSlide::update($id, $payload);
                    if ($newUpload && $existing['image_path'] && $newUpload !== $existing['image_path']) {
                        Uploader::deleteUploadedFile($existing['image_path']);
                    }
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'hero_slide_update', 'hero_slide', $id, "Updated hero slide '{$heading}'.");
                    flash('success', 'Hero slide updated.');
                } else {
                    $newId = HeroSlide::create($payload);
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'hero_slide_create', 'hero_slide', $newId, "Created hero slide '{$heading}'.");
                    flash('success', 'Hero slide created.');
                }
                redirect(admin_url('hero-slides/index.php'));
            }
        }
    }
}

$slides = HeroSlide::all();
$adminTitle = 'Hero Slider Management';
$adminActive = 'hero-slides';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display font-semibold text-base text-slate-900"><?= $editing ? 'Edit Hero Slide' : 'Add Hero Slide' ?></h2>
      <?php if ($editing): ?><a href="<?= e(admin_url('hero-slides/index.php')) ?>" class="text-xs text-primary hover:underline">+ New Slide</a><?php endif; ?>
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
        <label class="block text-xs font-semibold text-slate-700 mb-1">Eyebrow Label</label>
        <input type="text" name="eyebrow" value="<?= e($editing['eyebrow'] ?? '') ?>" placeholder="PAWANA COMMUNICATION | YOUR EVERYDAY RETAIL & COMMUNICATION PARTNER" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Heading * <span class="font-normal text-slate-400">(press Enter for line break)</span></label>
        <textarea name="heading" rows="2" required placeholder="Everything You Need.&#10;All in One Place." class="w-full rounded-lg border-slate-300 text-sm"><?= e($editing['heading'] ?? '') ?></textarea>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Highlighted Heading Phrase (Primary Blue)</label>
        <input type="text" name="highlighted_text" value="<?= e($editing['highlighted_text'] ?? '') ?>" placeholder="e.g. All in One Place." class="w-full rounded-lg border-slate-300 text-sm">
        <p class="text-[11px] text-slate-400 mt-1">Exact phrase inside the heading to highlight in Pawana Blue (#0755F5).</p>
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
          <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Button Label</label>
          <input type="text" name="primary_btn_label" value="<?= e($editing['primary_btn_label'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Button URL</label>
          <input type="text" name="primary_btn_url" value="<?= e($editing['primary_btn_url'] ?? 'products.php') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Secondary Button Label</label>
          <input type="text" name="secondary_btn_label" value="<?= e($editing['secondary_btn_label'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Secondary Button URL</label>
          <input type="text" name="secondary_btn_url" value="<?= e($editing['secondary_btn_url'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Display Sequence</label>
          <input type="number" min="0" name="display_order" value="<?= (int) ($editing['display_order'] ?? 0) ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Image Alt Text</label>
          <input type="text" name="image_alt" value="<?= e($editing['image_alt'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Slide Image</label>
        <?php if (!empty($editing['image_path'])): ?>
          <img src="<?= e(asset_url($editing['image_path'])) ?>" alt="" class="h-20 rounded-lg border border-slate-200 object-cover mb-2">
        <?php endif; ?>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-primary-light file:text-primary file:font-semibold">
      </div>
      <label class="flex items-center gap-2 text-xs text-slate-700">
        <input type="checkbox" name="is_active" value="1" <?= !$editing || $editing['is_active'] ? 'checked' : '' ?> class="rounded text-primary">
        <span>Active on Homepage Slider</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 rounded-lg text-sm">
        <?= $editing ? 'Update Slide' : 'Add Slide' ?>
      </button>
    </form>
  </div>

  <div class="lg:col-span-7 space-y-4">
    <?php foreach ($slides as $s): ?>
      <?php $sImg = !empty($s['image_path']) ? asset_url($s['image_path']) : asset_url('assets/images/seed/hero_slide_1.svg'); ?>
      <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row gap-4 items-start sm:items-center">
        <img src="<?= e($sImg) ?>" alt="" class="w-full sm:w-36 h-24 rounded-lg object-cover border border-slate-200 shrink-0">
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-primary">#<?= (int) $s['display_order'] ?></span>
            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold <?= $s['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
              <?= $s['is_active'] ? 'Active' : 'Inactive' ?>
            </span>
          </div>
          <h3 class="font-display font-semibold text-slate-900 mt-1"><?= e($s['heading']) ?></h3>
          <p class="text-xs text-slate-500 line-clamp-2 mt-0.5"><?= e($s['description'] ?? '') ?></p>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
          <a href="<?= e(admin_url('hero-slides/index.php?edit=' . (int) $s['id'])) ?>" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary"><i data-lucide="pencil" class="w-4 h-4"></i></a>
          <form method="post" action="<?= e(admin_url('hero-slides/delete.php')) ?>" class="confirm-delete-form" data-confirm-label="<?= e($s['heading']) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
            <button type="submit" class="p-2 rounded-lg border border-slate-200 text-red-600 hover:bg-red-50"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
