<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

$layout = PublicDataService::layoutData();
extract($layout);

$activeNav = '';
$pageTitle = 'Privacy Policy | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = 'Privacy policy for Pawana Communication website visitors.';

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[960px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <span class="text-on-surface font-medium">Privacy Policy</span>
  </nav>

  <article class="bg-surface border border-border rounded-lg p-6 sm:p-10 shadow-sm space-y-5">
    <h1 class="font-headline text-headline-lg text-deep-navy">Privacy Policy</h1>
    <p class="font-body text-body-sm text-secondary-text">Effective Year: 2026 &middot; <?= e($settings['business_full_name'] ?? 'Pawana Communication') ?></p>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">1. Information We Collect</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        <?= e($settings['business_full_name'] ?? 'Pawana Communication') ?> operates this website as a product catalogue and service information showcase. Public visitors can browse products, categories, and services without registering an account or submitting payment details.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">2. Direct Inquiries via WhatsApp, Phone &amp; Email</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        When you choose to contact us via WhatsApp, telephone, or email, the contact details and inquiry message you share are used solely to respond to your product availability or service request.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">3. Session Storage &amp; Security</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        We use lightweight browser session storage solely to remember whether the welcome branding animation has played during your current visit. Essential server security logs may record IP addresses for abuse prevention.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="font-headline text-title-md text-on-surface">4. Contact Us</h2>
      <p class="font-body text-body-md text-on-surface-subtle leading-relaxed">
        If you have questions regarding this policy, contact us at <a href="mailto:<?= e($settings['email'] ?? '') ?>" class="text-primary hover:underline"><?= e($settings['email'] ?? '') ?></a> or visit <?= e($settings['address'] ?? '') ?>.
      </p>
    </section>
  </article>
</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
