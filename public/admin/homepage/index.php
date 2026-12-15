<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\AboutContent;
use App\Models\ActivityLog;
use App\Models\BusinessBenefit;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_homepage', admin_url('dashboard.php'));

$about = AboutContent::getActive();
$editBenefitId = (int) ($_GET['edit_benefit'] ?? 0);
$editingBenefit = $editBenefitId > 0 ? BusinessBenefit::find($editBenefitId) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid security token.';
    } else {
        $formType = (string) ($_POST['form_type'] ?? '');

        if ($formType === 'about') {
            $eyebrow = trim((string) ($_POST['eyebrow'] ?? ''));
            $heading = trim((string) ($_POST['heading'] ?? ''));
            $desc = trim((string) ($_POST['description'] ?? ''));
            $mission = trim((string) ($_POST['mission_text'] ?? ''));
            $highlightsRaw = trim((string) ($_POST['highlights_text'] ?? ''));
            $ctaText = trim((string) ($_POST['cta_text'] ?? ''));
            $ctaUrl = trim((string) ($_POST['cta_url'] ?? ''));

            $v = (new Validator())
                ->required('eyebrow', $eyebrow, 'Eyebrow')
                ->required('heading', $heading, 'Heading')
                ->required('description', $desc, 'Description')
                ->urlOrPath('cta_url', $ctaUrl, 'CTA URL');

            if ($v->fails()) {
                $errors = array_values($v->errors());
            } else {
                $imgPath = $about['image_path'] ?? null;
                $newUpload = null;
                if (!empty($_FILES['image']['name'])) {
                    try {
                        $newUpload = Uploader::uploadImage($_FILES['image'], 'about');
                        $imgPath = $newUpload;
                    } catch (\Throwable $e) {
                        $errors[] = $e->getMessage();
                    }
                }
                if ($errors === []) {
                    $hlArray = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $highlightsRaw) ?: [])));
                    AboutContent::save([
                        'eyebrow' => $eyebrow,
                        'heading' => $heading,
                        'description' => $desc,
                        'mission_text' => $mission,
                        'image_path' => $imgPath,
                        'highlights_json' => json_encode($hlArray, JSON_UNESCAPED_UNICODE),
                        'cta_text' => $ctaText ?: 'Get to Know Us',
                        'cta_url' => $ctaUrl ?: 'contact.php',
                    ]);
                    if ($newUpload && !empty($about['image_path']) && $newUpload !== $about['image_path']) {
                        Uploader::deleteUploadedFile($about['image_path']);
                    }
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'about_update', 'about', 1, 'Updated About Pawana Communication section.');
                    flash('success', 'About section updated.');
                    redirect(admin_url('homepage/index.php'));
                }
            }
        } elseif ($formType === 'benefit_save') {
            $bId = (int) ($_POST['benefit_id'] ?? 0);
            $title = trim((string) ($_POST['title'] ?? ''));
            $subtitle = trim((string) ($_POST['subtitle'] ?? ''));
            $icon = trim((string) ($_POST['icon_name'] ?? 'award'));
            $order = (int) ($_POST['display_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            $v = (new Validator())
                ->required('title', $title, 'Benefit Title')
                ->required('subtitle', $subtitle, 'Benefit Subtitle');
            if ($v->fails()) {
                $errors = array_values($v->errors());
            } else {
                $payload = [
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'icon_name' => $icon ?: 'award',
                    'display_order' => $order,
                    'is_active' => $isActive,
                ];
                if ($bId > 0) {
                    BusinessBenefit::update($bId, $payload);
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'benefit_update', 'business_benefit', $bId, "Updated business benefit '{$title}'.");
                    flash('success', 'Business benefit updated.');
                } else {
                    $newBId = BusinessBenefit::create($payload);
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'benefit_create', 'business_benefit', $newBId, "Created business benefit '{$title}'.");
                    flash('success', 'Business benefit added.');
                }
                redirect(admin_url('homepage/index.php'));
            }
        } elseif ($formType === 'benefit_delete') {
            $bId = (int) ($_POST['benefit_id'] ?? 0);
            if ($bId > 0) {
                BusinessBenefit::delete($bId);
                ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'benefit_delete', 'business_benefit', $bId, 'Deleted a business benefit item.');
                flash('success', 'Business benefit deleted.');
            }
            redirect(admin_url('homepage/index.php'));
        }
    }
}

$benefits = BusinessBenefit::all();
$highlightsArr = json_decode((string) ($about['highlights_json'] ?? '[]'), true);
$highlightsText = is_array($highlightsArr) ? implode("\n", $highlightsArr) : '';

$adminTitle = 'Homepage & About Management';
$adminActive = 'homepage';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<?php if ($errors !== []): ?>
  <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 space-y-1">
    <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

  <!-- About Section Form -->
  <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="font-display font-semibold text-base text-slate-900 mb-4">About Pawana Communication Section</h2>
    <form method="post" enctype="multipart/form-data" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="form_type" value="about">

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Eyebrow Label *</label>
        <input type="text" name="eyebrow" value="<?= e($about['eyebrow']) ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Heading *</label>
        <input type="text" name="heading" value="<?= e($about['heading']) ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Main Description *</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border-slate-300 text-sm"><?= e($about['description']) ?></textarea>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Mission Statement (shown on About page)</label>
        <textarea name="mission_text" rows="3" class="w-full rounded-lg border-slate-300 text-sm"><?= e($about['mission_text'] ?? '') ?></textarea>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Highlights Checklist (one per line)</label>
        <textarea name="highlights_text" rows="4" class="w-full rounded-lg border-slate-300 text-sm"><?= e($highlightsText) ?></textarea>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">CTA Label</label>
          <input type="text" name="cta_text" value="<?= e($about['cta_text'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">CTA URL</label>
          <input type="text" name="cta_url" value="<?= e($about['cta_url'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Store / Business Image</label>
        <?php if (!empty($about['image_path'])): ?>
          <img src="<?= e(asset_url($about['image_path'])) ?>" alt="" class="h-24 rounded-lg border border-slate-200 object-cover mb-2">
        <?php endif; ?>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500">
      </div>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 rounded-lg text-sm">
        Save About Section
      </button>
    </form>
  </div>

  <!-- Business Benefits Strip -->
  <div class="lg:col-span-6 space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-display font-semibold text-base text-slate-900">
          <?= $editingBenefit ? 'Edit Business Benefit' : 'Add Business Benefit' ?>
        </h2>
        <?php if ($editingBenefit): ?>
          <a href="<?= e(admin_url('homepage/index.php')) ?>" class="text-xs text-primary hover:underline">+ New Benefit</a>
        <?php endif; ?>
      </div>

      <form method="post" class="space-y-3">
        <?= csrf_field() ?>
        <input type="hidden" name="form_type" value="benefit_save">
        <?php if ($editingBenefit): ?><input type="hidden" name="benefit_id" value="<?= (int) $editingBenefit['id'] ?>"><?php endif; ?>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Title *</label>
            <input type="text" name="title" value="<?= e($editingBenefit['title'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Lucide Icon</label>
            <input type="text" name="icon_name" value="<?= e($editingBenefit['icon_name'] ?? 'award') ?>" class="w-full rounded-lg border-slate-300 text-sm">
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle *</label>
          <input type="text" name="subtitle" value="<?= e($editingBenefit['subtitle'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="flex items-center justify-between gap-4">
          <div class="w-28">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
            <input type="number" min="0" name="display_order" value="<?= (int) ($editingBenefit['display_order'] ?? 0) ?>" class="w-full rounded-lg border-slate-300 text-sm">
          </div>
          <label class="flex items-center gap-2 text-xs text-slate-700 pt-5">
            <input type="checkbox" name="is_active" value="1" <?= !$editingBenefit || $editingBenefit['is_active'] ? 'checked' : '' ?> class="rounded text-primary">
            <span>Active</span>
          </label>
          <button type="submit" class="mt-4 bg-deep-navy hover:bg-primary text-white font-semibold px-5 py-2.5 rounded-lg text-sm">
            <?= $editingBenefit ? 'Update' : 'Add Benefit' ?>
          </button>
        </div>
      </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-3">
      <h2 class="font-display font-semibold text-base text-slate-900">Active Business Benefits Strip</h2>
      <?php foreach ($benefits as $b): ?>
        <div class="flex items-center justify-between gap-3 p-3 rounded-lg border border-slate-200">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-primary-light text-primary flex items-center justify-center shrink-0">
              <i data-lucide="<?= e($b['icon_name']) ?>" class="w-4 h-4"></i>
            </div>
            <div>
              <div class="font-semibold text-sm text-slate-900"><?= e($b['title']) ?></div>
              <div class="text-xs text-slate-500"><?= e($b['subtitle']) ?></div>
            </div>
          </div>
          <div class="flex items-center gap-1.5">
            <a href="<?= e(admin_url('homepage/index.php?edit_benefit=' . (int) $b['id'])) ?>" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:text-primary"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></a>
            <form method="post" class="confirm-delete-form" data-confirm-label="<?= e($b['title']) ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="form_type" value="benefit_delete">
              <input type="hidden" name="benefit_id" value="<?= (int) $b['id'] ?>">
              <button type="submit" class="p-1.5 rounded-lg border border-slate-200 text-red-600 hover:bg-red-50"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
