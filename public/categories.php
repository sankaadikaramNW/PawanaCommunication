<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

$layout = PublicDataService::layoutData();
extract($layout);

$activeNav = 'categories';
$pageTitle = 'Product Categories | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = 'Explore all product categories at Pawana Communication including Mobile Phones, Accessories, Chargers, Power Banks, Phone Cases, Books, School Stationery, and Office Supplies.';

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[1360px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <span class="text-on-surface font-medium">Categories</span>
  </nav>

  <div class="mb-8">
    <h1 class="font-headline text-headline-lg text-deep-navy">Browse All Categories</h1>
    <p class="font-body text-body-md text-secondary-text mt-1">Select a category below to explore available products in store.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
    <?php foreach ($categories as $cat): ?>
      <?php $catImg = !empty($cat['image_path']) ? asset_url($cat['image_path']) : asset_url('assets/images/seed/cat_mobile_phones.svg'); ?>
      <a href="<?= e(url('products.php?category=' . urlencode($cat['slug']))) ?>"
         class="group bg-surface border border-border rounded-lg p-5 shadow-sm hover:shadow-md hover:border-primary transition-all duration-state-change flex flex-col gap-4">
        <div class="bg-background rounded-md p-4 aspect-[16/10] flex items-center justify-center overflow-hidden">
          <img src="<?= e($catImg) ?>" alt="<?= e($cat['name']) ?>" loading="lazy" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-surface-enter">
        </div>
        <div class="flex-1 flex flex-col justify-between gap-2">
          <div>
            <div class="flex items-center justify-between gap-2">
              <span class="font-label text-label-sm text-primary uppercase tracking-wider"><?= e($cat['group_name']) ?></span>
              <span class="bg-primary-light text-primary px-2.5 py-0.5 rounded-full font-label text-label-sm tabular-nums"><?= (int) $cat['product_count'] ?> items</span>
            </div>
            <h2 class="font-headline text-title-lg text-on-surface group-hover:text-primary mt-1"><?= e($cat['name']) ?></h2>
            <?php if (!empty($cat['description'])): ?>
              <p class="font-body text-body-sm text-secondary-text mt-1"><?= e($cat['description']) ?></p>
            <?php endif; ?>
          </div>
          <span class="inline-flex items-center gap-1.5 font-label text-label-md text-primary pt-2">
            <span>Explore <?= e($cat['name']) ?></span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
