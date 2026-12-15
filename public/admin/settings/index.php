<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_settings', admin_url('dashboard.php'));

$settings = WebsiteSetting::allAssoc();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid security token.';
    } else {
        $actionType = (string) ($_POST['form_type'] ?? 'settings');

        if ($actionType === 'settings') {
            $pairs = [
                'business_name' => trim((string) ($_POST['business_name'] ?? 'PAWANA')),
                'business_subname' => trim((string) ($_POST['business_subname'] ?? 'COMMUNICATION')),
                'business_full_name' => trim((string) ($_POST['business_full_name'] ?? 'Pawana Communication')),
                'business_tagline' => trim((string) ($_POST['business_tagline'] ?? '')),
                'welcome_text' => trim((string) ($_POST['welcome_text'] ?? '')),
                'header_note' => trim((string) ($_POST['header_note'] ?? '')),
                'telephone' => trim((string) ($_POST['telephone'] ?? '')),
                'whatsapp_number' => preg_replace('/[^0-9]/', '', (string) ($_POST['whatsapp_number'] ?? '')),
                'whatsapp_display' => trim((string) ($_POST['whatsapp_display'] ?? '')),
                'whatsapp_default_message' => trim((string) ($_POST['whatsapp_default_message'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
                'address' => trim((string) ($_POST['address'] ?? '')),
                'address_note' => trim((string) ($_POST['address_note'] ?? '')),
                'opening_hours' => trim((string) ($_POST['opening_hours'] ?? '')),
                'opening_hours_short' => trim((string) ($_POST['opening_hours_short'] ?? '')),
                'google_maps_link' => trim((string) ($_POST['google_maps_link'] ?? '')),
                'google_maps_embed_url' => trim((string) ($_POST['google_maps_embed_url'] ?? '')),
                'footer_description' => trim((string) ($_POST['footer_description'] ?? '')),
                'copyright_text' => trim((string) ($_POST['copyright_text'] ?? '')),
                'footer_subtext' => trim((string) ($_POST['footer_subtext'] ?? '')),
                'intro_animation_enabled' => isset($_POST['intro_animation_enabled']) ? '1' : '0',
                'seo_default_title' => trim((string) ($_POST['seo_default_title'] ?? '')),
                'seo_default_description' => trim((string) ($_POST['seo_default_description'] ?? '')),
            ];

            $v = (new Validator())
                ->required('business_full_name', $pairs['business_full_name'], 'Business Full Name')
                ->email('email', $pairs['email'], 'Contact Email');

            if ($v->fails()) {
                $errors = array_values($v->errors());
            } else {
                if (!empty($_FILES['logo_file']['name'])) {
                    try {
                        $newLogo = Uploader::uploadImage($_FILES['logo_file'], 'branding');
                        if (!empty($settings['logo_path'])) {
                            Uploader::deleteUploadedFile($settings['logo_path']);
                        }
                        $pairs['logo_path'] = $newLogo;
                    } catch (\Throwable $e) {
                        $errors[] = 'Logo: ' . $e->getMessage();
                    }
                }
                if (!empty($_FILES['favicon_file']['name'])) {
                    try {
                        $newFav = Uploader::uploadImage($_FILES['favicon_file'], 'branding');
                        if (!empty($settings['favicon_path'])) {
                            Uploader::deleteUploadedFile($settings['favicon_path']);
                        }
                        $pairs['favicon_path'] = $newFav;
                    } catch (\Throwable $e) {
                        $errors[] = 'Favicon: ' . $e->getMessage();
                    }
                }

                if ($errors === []) {
                    WebsiteSetting::saveMany($pairs, 'general');
                    ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'settings_update', 'website_settings', null, 'Updated website settings, contact details, and branding configuration.');
                    flash('success', 'Website settings saved successfully.');
                    redirect(admin_url('settings/index.php'));
                }
            }
        } elseif ($actionType === 'social_add') {
            $platform = trim((string) ($_POST['platform'] ?? ''));
            $label = trim((string) ($_POST['label'] ?? ''));
            $urlVal = trim((string) ($_POST['url'] ?? ''));
            $icon = trim((string) ($_POST['icon_name'] ?? 'globe'));
            $order = (int) ($_POST['display_order'] ?? 0);

            if ($platform !== '' && $urlVal !== '') {
                $sid = SocialLink::create([
                    'platform' => $platform,
                    'label' => $label ?: $platform,
                    'url' => $urlVal,
                    'icon_name' => $icon ?: 'globe',
                    'display_order' => $order,
                    'is_active' => 1,
                ]);
                ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'settings_update', 'social_links', $sid, "Added social link '{$platform}'.");
                flash('success', 'Social link added.');
            }
            redirect(admin_url('settings/index.php'));
        } elseif ($actionType === 'social_delete') {
            $sid = (int) ($_POST['social_id'] ?? 0);
            if ($sid > 0) {
                SocialLink::delete($sid);
                ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'settings_update', 'social_links', $sid, 'Removed a social link.');
                flash('success', 'Social link removed.');
            }
            redirect(admin_url('settings/index.php'));
        }
    }
}

$socialLinks = SocialLink::all();
$adminTitle = 'Website Settings';
$adminActive = 'settings';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<?php if ($errors !== []): ?>
  <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 space-y-1">
    <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
  </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="space-y-6 mb-8">
  <?= csrf_field() ?>
  <input type="hidden" name="form_type" value="settings">

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Branding & UX -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Branding &amp; Header</h2>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Logo Brand Name</label>
          <input type="text" name="business_name" value="<?= e($settings['business_name'] ?? 'PAWANA') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Logo Subtitle</label>
          <input type="text" name="business_subname" value="<?= e($settings['business_subname'] ?? 'COMMUNICATION') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Full Business Name *</label>
          <input type="text" name="business_full_name" value="<?= e($settings['business_full_name'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Tagline</label>
          <input type="text" name="business_tagline" value="<?= e($settings['business_tagline'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Top Bar Welcome Text</label>
        <input type="text" name="welcome_text" value="<?= e($settings['welcome_text'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Navigation Right Note</label>
        <input type="text" name="header_note" value="<?= e($settings['header_note'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Custom Logo (optional)</label>
          <input type="file" name="logo_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Favicon (optional)</label>
          <input type="file" name="favicon_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500">
        </div>
      </div>
      <label class="flex items-center gap-2.5 text-sm text-slate-700 pt-1">
        <input type="checkbox" name="intro_animation_enabled" value="1" <?= ($settings['intro_animation_enabled'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded text-primary">
        <span>Enable Homepage Branding Intro Animation</span>
      </label>
    </div>

    <!-- Contact & Location -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Contact &amp; Store Location</h2>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Telephone</label>
          <input type="text" name="telephone" value="<?= e($settings['telephone'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
          <input type="email" name="email" value="<?= e($settings['email'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Digits (e.g. 94771234567)</label>
          <input type="text" name="whatsapp_number" value="<?= e($settings['whatsapp_number'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Display Number</label>
          <input type="text" name="whatsapp_display" value="<?= e($settings['whatsapp_display'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Default WhatsApp Inquiry Message</label>
        <input type="text" name="whatsapp_default_message" value="<?= e($settings['whatsapp_default_message'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Store Address</label>
        <input type="text" name="address" value="<?= e($settings['address'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Opening Hours (Full)</label>
          <input type="text" name="opening_hours" value="<?= e($settings['opening_hours'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Opening Hours (Short)</label>
          <input type="text" name="opening_hours_short" value="<?= e($settings['opening_hours_short'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Google Maps Link</label>
        <input type="text" name="google_maps_link" value="<?= e($settings['google_maps_link'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Google Maps Embed URL</label>
        <input type="text" name="google_maps_embed_url" value="<?= e($settings['google_maps_embed_url'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <input type="hidden" name="address_note" value="<?= e($settings['address_note'] ?? '') ?>">
    </div>

    <!-- Footer & SEO -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Footer &amp; Default SEO</h2>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Footer Description</label>
        <textarea name="footer_description" rows="2" class="w-full rounded-lg border-slate-300 text-sm"><?= e($settings['footer_description'] ?? '') ?></textarea>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Copyright Text</label>
          <input type="text" name="copyright_text" value="<?= e($settings['copyright_text'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Footer Subtext</label>
          <input type="text" name="footer_subtext" value="<?= e($settings['footer_subtext'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Default SEO Title</label>
          <input type="text" name="seo_default_title" value="<?= e($settings['seo_default_title'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Default SEO Meta Description</label>
          <input type="text" name="seo_default_description" value="<?= e($settings['seo_default_description'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
      </div>
      <div class="pt-2">
        <button type="submit" class="bg-primary hover:bg-primary-hover text-white font-semibold px-6 py-2.5 rounded-lg text-sm shadow-sm">
          Save All Website Settings
        </button>
      </div>
    </div>
  </div>
</form>

<!-- Social Links Manager -->
<div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
  <h2 class="font-display font-semibold text-base text-slate-900 mb-4">Social Media Links</h2>
  <form method="post" class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-5">
    <?= csrf_field() ?>
    <input type="hidden" name="form_type" value="social_add">
    <input type="text" name="platform" placeholder="Platform (e.g. Facebook)" required class="rounded-lg border-slate-300 text-sm">
    <input type="text" name="label" placeholder="Aria Label" class="rounded-lg border-slate-300 text-sm">
    <input type="url" name="url" placeholder="https://..." required class="rounded-lg border-slate-300 text-sm sm:col-span-2">
    <div class="flex gap-2">
      <input type="text" name="icon_name" placeholder="facebook" value="globe" class="w-24 rounded-lg border-slate-300 text-sm">
      <button type="submit" class="flex-1 bg-deep-navy hover:bg-primary text-white text-sm font-semibold rounded-lg px-3">Add</button>
    </div>
  </form>

  <div class="divide-y divide-slate-100">
    <?php foreach ($socialLinks as $soc): ?>
      <div class="py-2.5 flex items-center justify-between gap-4 text-sm">
        <div class="flex items-center gap-3">
          <i data-lucide="<?= e($soc['icon_name']) ?>" class="w-4 h-4 text-primary"></i>
          <span class="font-semibold text-slate-900"><?= e($soc['platform']) ?></span>
          <span class="text-slate-500 truncate max-w-md"><?= e($soc['url']) ?></span>
        </div>
        <form method="post" class="confirm-delete-form" data-confirm-label="<?= e($soc['platform']) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="form_type" value="social_delete">
          <input type="hidden" name="social_id" value="<?= (int) $soc['id'] ?>">
          <button type="submit" class="text-xs text-red-600 hover:underline">Remove</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
