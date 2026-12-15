<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

$layout = PublicDataService::layoutData();
extract($layout);

$activeNav = 'contact';
$waNumber = $settings['whatsapp_number'] ?? '94771234567';
$waHref = wa_link($waNumber, $settings['whatsapp_default_message'] ?? 'Hello Pawana Communication, I have an inquiry.');

$pageTitle = 'Contact & Store Location | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = 'Contact Pawana Communication via telephone, WhatsApp, or visit our retail and communication store.';

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[1360px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-16">

  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <span class="text-on-surface font-medium">Contact &amp; Location</span>
  </nav>

  <div class="mb-8">
    <h1 class="font-headline text-headline-lg text-deep-navy">Contact &amp; Store Location</h1>
    <p class="font-body text-body-md text-secondary-text mt-1">Visit our store or send us a message on WhatsApp for quick product &amp; service assistance.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
    <div class="lg:col-span-5 bg-surface border border-border rounded-lg p-6 sm:p-8 shadow-sm flex flex-col justify-between gap-6">
      <div class="space-y-5">
        <div>
          <h2 class="font-headline text-title-lg text-on-surface"><?= e($settings['business_full_name'] ?? 'Pawana Communication') ?></h2>
          <p class="font-body text-body-sm text-secondary-text"><?= e($settings['business_tagline'] ?? 'Retail & Communication Hub') ?></p>
        </div>

        <div class="space-y-4">
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-sm bg-primary-light text-primary flex items-center justify-center shrink-0"><i data-lucide="map-pin" class="w-4 h-4"></i></div>
            <div>
              <p class="font-label text-label-sm text-secondary-text">Store Address</p>
              <p class="font-body text-body-md text-on-surface"><?= e($settings['address'] ?? '') ?></p>
              <?php if (!empty($settings['address_note'])): ?>
                <p class="font-body text-body-sm text-secondary-text mt-0.5"><?= e($settings['address_note']) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-sm bg-primary-light text-primary flex items-center justify-center shrink-0"><i data-lucide="phone" class="w-4 h-4"></i></div>
            <div>
              <p class="font-label text-label-sm text-secondary-text">Telephone</p>
              <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['telephone'] ?? '')) ?>" class="font-body text-body-md text-on-surface hover:text-primary tabular-nums"><?= e($settings['telephone'] ?? '') ?></a>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-sm bg-success-tint text-on-success-tint flex items-center justify-center shrink-0"><i data-lucide="message-circle" class="w-4 h-4"></i></div>
            <div>
              <p class="font-label text-label-sm text-secondary-text">WhatsApp</p>
              <a href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-on-surface hover:text-primary tabular-nums"><?= e($settings['whatsapp_display'] ?? '') ?></a>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-sm bg-primary-light text-primary flex items-center justify-center shrink-0"><i data-lucide="mail" class="w-4 h-4"></i></div>
            <div>
              <p class="font-label text-label-sm text-secondary-text">Email</p>
              <a href="mailto:<?= e($settings['email'] ?? '') ?>" class="font-body text-body-md text-on-surface hover:text-primary"><?= e($settings['email'] ?? '') ?></a>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-sm bg-primary-light text-primary flex items-center justify-center shrink-0"><i data-lucide="clock" class="w-4 h-4"></i></div>
            <div>
              <p class="font-label text-label-sm text-secondary-text">Opening Hours</p>
              <p class="font-body text-body-md text-on-surface"><?= e($settings['opening_hours'] ?? '') ?></p>
            </div>
          </div>
        </div>

        <!-- Quick WhatsApp Inquiry Composer -->
        <div class="pt-4 border-t border-border">
          <h3 class="font-title text-title-sm text-on-surface mb-2">Quick WhatsApp Inquiry</h3>
          <form id="wa-quick-form" class="space-y-2.5">
            <input type="text" id="wa-inq-name" placeholder="Your Name" class="w-full rounded-sm border border-border bg-background px-3 py-2 text-body-sm focus:border-primary focus:ring-primary">
            <textarea id="wa-inq-msg" rows="2" placeholder="Ask about a product, printing, or service..." class="w-full rounded-sm border border-border bg-background px-3 py-2 text-body-sm focus:border-primary focus:ring-primary"></textarea>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary px-5 py-2.5 rounded-sm font-label text-label-lg transition-colors">
              <i data-lucide="message-circle" class="w-4 h-4"></i>
              <span>Send via WhatsApp</span>
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="lg:col-span-7 bg-primary-light border border-border rounded-lg overflow-hidden shadow-sm min-h-[420px] flex flex-col">
      <?php if (!empty($settings['google_maps_embed_url'])): ?>
        <iframe
          title="Pawana Communication Store Location Map"
          src="<?= e($settings['google_maps_embed_url']) ?>"
          class="w-full h-full min-h-[420px] border-0"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen></iframe>
      <?php endif; ?>
      <div class="bg-surface border-t border-border px-5 py-3 flex items-center justify-between">
        <span class="font-body text-body-sm text-secondary-text"><?= e($settings['address'] ?? '') ?></span>
        <a href="<?= e($settings['google_maps_link'] ?? 'https://maps.google.com') ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
          <span>Open in Google Maps</span>
          <i data-lucide="external-link" class="w-4 h-4"></i>
        </a>
      </div>
    </div>
  </div>

</main>

<script>
  document.getElementById('wa-quick-form')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const name = (document.getElementById('wa-inq-name')?.value || '').trim();
    const msg = (document.getElementById('wa-inq-msg')?.value || '').trim();
    const num = (window.PAWANA_CONFIG && window.PAWANA_CONFIG.whatsappNumber) || '94771234567';
    const text = `Hello Pawana Communication${name ? ', my name is ' + name : ''}. ${msg || 'I would like to make an inquiry.'}`;
    window.open(`https://wa.me/${num}?text=${encodeURIComponent(text)}`, '_blank', 'noopener,noreferrer');
  });
</script>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
