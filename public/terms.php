<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

$layout = PublicDataService::layoutData();
extract($layout);

$activeNav = '';
$pageTitle = 'Terms & Conditions | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = 'Terms and conditions for browsing products and services at Pawana Communication.';

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[960px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <span class="text-on-surface font-medium">Terms &amp; Conditions</span>
  </nav>

  <article class="bg-surface border border-border rounded-lg p-6 sm:p-10 shadow-sm space-y-5">
    <h1 class="font-headline text-headline-lg text-deep-navy">Terms &amp; Conditions</h1>
    <p class="font-body text-body-sm text-secondary-text">Effective Year: 2026 &middot; <?= e($settings['business_full_name'] ?? 'Pawana Communication') ?></p>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">1. Product Showcase &amp; Availability</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        This website showcases retail products and communication services offered at <?= e($settings['business_full_name'] ?? 'Pawana Communication') ?>. Displayed prices and availability are subject to in-store confirmation and may change without prior notice.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">2. No Online Checkout</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        No online purchases or card payments are processed through this website. All inquiries and purchases are completed directly in store or confirmed with our staff via official contact channels.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">3. Intellectual Property</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        All Pawana Communication branding, descriptions, and layout content remain the property of <?= e($settings['business_full_name'] ?? 'Pawana Communication') ?>. Third-party product brand names belong to their respective manufacturers.
      </p>
    </section>
  </article>
</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
