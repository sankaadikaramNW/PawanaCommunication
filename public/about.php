<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Models\AboutContent;
use App\Models\BusinessBenefit;
use App\Models\Service;
use App\Services\PublicDataService;

$layout = PublicDataService::layoutData();
extract($layout);

$about = AboutContent::getActive();
$benefits = BusinessBenefit::active();
$services = Service::active();

$activeNav = 'about';
$pageTitle = 'About Us | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = $about['description'] ?? 'Learn more about Pawana Communication.';

$aboutImg = !empty($about['image_path']) ? asset_url($about['image_path']) : asset_url('assets/images/seed/about_store.svg');
$highlights = json_decode((string) ($about['highlights_json'] ?? '[]'), true);
if (!is_array($highlights)) $highlights = [];

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[1360px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <span class="text-on-surface font-medium">About Us</span>
  </nav>

  <section class="bg-surface border border-border rounded-lg p-6 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-10">
    <div class="lg:col-span-6">
      <img src="<?= e($aboutImg) ?>" alt="<?= e($about['heading']) ?>" class="w-full rounded-md object-cover aspect-[4/3] border border-border">
    </div>
    <div class="lg:col-span-6 flex flex-col items-start gap-4">
      <span class="font-label text-label-sm text-primary uppercase tracking-wider"><?= e($about['eyebrow']) ?></span>
      <h1 class="font-headline text-display-lg-mobile lg:text-headline-lg text-deep-navy"><?= e($about['heading']) ?></h1>
      <p class="font-body text-body-lg text-on-surface-subtle leading-relaxed"><?= nl2br(e($about['description'])) ?></p>
      <?php if (!empty($about['mission_text'])): ?>
        <div class="bg-primary-light border border-primary/15 rounded-md p-4 w-full">
          <h2 class="font-headline text-title-sm text-primary mb-1">Our Mission</h2>
          <p class="font-body text-body-md text-deep-navy"><?= nl2br(e($about['mission_text'])) ?></p>
        </div>
      <?php endif; ?>
      <?php if (!empty($highlights)): ?>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full pt-2">
          <?php foreach ($highlights as $hl): ?>
            <li class="flex items-center gap-2.5 font-body text-body-md text-on-surface">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-primary shrink-0"></i>
              <span><?= e((string) $hl) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <div class="flex flex-wrap gap-3 pt-2">
        <a href="<?= e(url('products.php')) ?>" class="px-6 py-3 rounded-sm bg-primary hover:bg-primary-hover text-on-primary font-label text-label-lg transition-colors">Explore Products</a>
        <a href="<?= e(url('contact.php')) ?>" class="px-6 py-3 rounded-sm bg-surface border border-border-strong hover:bg-surface-subtle text-on-surface font-label text-label-lg transition-colors">Visit Our Store</a>
      </div>
    </div>
  </section>

  <?php if (!empty($benefits)): ?>
    <section class="mb-10">
      <h2 class="font-headline text-headline-md text-on-surface mb-5">Why Customers Choose Us</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        <?php foreach ($benefits as $benefit): ?>
          <div class="bg-surface border border-border rounded-md p-5 shadow-sm flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-sm bg-primary-light text-primary flex items-center justify-center shrink-0">
              <i data-lucide="<?= e($benefit['icon_name']) ?>" class="w-5 h-5"></i>
            </div>
            <div>
              <h3 class="font-title text-title-md text-on-surface"><?= e($benefit['title']) ?></h3>
              <p class="font-body text-body-sm text-secondary-text mt-1"><?= e($benefit['subtitle']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($services)): ?>
    <section>
      <h2 class="font-headline text-headline-md text-on-surface mb-5">Everyday Services Under One Roof</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        <?php foreach ($services as $srv): ?>
          <div class="bg-surface border border-border rounded-md p-5 shadow-sm">
            <h3 class="font-title text-title-sm text-on-surface"><?= e($srv['title']) ?></h3>
            <p class="font-body text-body-sm text-secondary-text mt-1"><?= e($srv['description']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
