<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

$slug = trim((string) ($_GET['slug'] ?? ''));
$details = $slug !== '' ? PublicDataService::productDetailsData($slug) : null;

if (!$details) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$layout = PublicDataService::layoutData();
extract($layout);

$product = $details['product'];
$gallery = $details['gallery'];
$related = $details['related'];

$activeNav = 'products';
$waNumber = $settings['whatsapp_number'] ?? '94771234567';

$mainImg = !empty($product['main_image']) ? asset_url($product['main_image']) : asset_url('assets/images/seed/prod_smartphone.svg');
$allImages = [$mainImg];
foreach ($gallery as $g) {
    $gUrl = asset_url($g['image_path']);
    if (!in_array($gUrl, $allImages, true)) {
        $allImages[] = $gUrl;
    }
}

$stock = stock_label($product['stock_status'] ?? 'in_stock');
$priceFormatted = format_lkr($product['price']);
$oldPriceFormatted = !empty($product['old_price']) && (float) $product['old_price'] > (float) $product['price']
    ? format_lkr($product['old_price'])
    : '';
$specs = json_decode((string) ($product['specifications'] ?? '[]'), true);
if (!is_array($specs)) $specs = [];

$waInquiry = wa_link($waNumber, "Hello Pawana Communication, I would like to inquire about {$product['name']} ({$priceFormatted}). Is it currently available in store?");

$pageTitle = !empty($product['seo_title']) ? $product['seo_title'] : ($product['name'] . ' | ' . ($settings['business_full_name'] ?? 'Pawana Communication'));
$pageDescription = !empty($product['seo_description']) ? $product['seo_description'] : ($product['short_description'] ?: $product['description']);

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[1360px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <!-- Breadcrumb Navigation -->
  <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <a href="<?= e(url('products.php')) ?>" class="hover:text-primary transition-colors">Products</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <a href="<?= e(url('products.php?category=' . urlencode($product['category_slug']))) ?>" class="hover:text-primary transition-colors"><?= e($product['category_name']) ?></a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <span class="text-on-surface font-medium"><?= e($product['name']) ?></span>
  </nav>

  <!-- Product Showcase Card -->
  <div class="bg-surface border border-border rounded-lg p-6 sm:p-8 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- Image Gallery -->
    <div class="lg:col-span-5 flex flex-col gap-3">
      <div class="bg-background border border-border rounded-md p-6 flex items-center justify-center aspect-square overflow-hidden">
        <img id="detail-main-img" src="<?= e($mainImg) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-contain transition-opacity duration-200">
      </div>
      <?php if (count($allImages) > 1): ?>
        <div class="grid grid-cols-4 gap-2.5">
          <?php foreach ($allImages as $i => $imgUrl): ?>
            <button type="button"
                    onclick="document.getElementById('detail-main-img').src = this.dataset.src;"
                    data-src="<?= e($imgUrl) ?>"
                    aria-label="View product image <?= $i + 1 ?>"
                    class="bg-background border border-border hover:border-primary rounded-sm p-2 aspect-square flex items-center justify-center overflow-hidden focus:outline-none focus:ring-2 focus:ring-primary">
              <img src="<?= e($imgUrl) ?>" alt="" class="w-full h-full object-contain">
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Product Info -->
    <div class="lg:col-span-7 flex flex-col gap-4">
      <div class="flex flex-wrap items-center gap-2">
        <a href="<?= e(url('products.php?category=' . urlencode($product['category_slug']))) ?>" class="bg-primary-light text-primary px-3 py-1 rounded-full font-label text-label-sm hover:bg-primary hover:text-on-primary transition-colors">
          <?= e($product['category_name']) ?>
        </a>
        <?php if (!empty($product['brand'])): ?>
          <span class="bg-surface-subtle text-on-surface-subtle px-3 py-1 rounded-full font-label text-label-sm">
            Brand: <?= e($product['brand']) ?>
          </span>
        <?php endif; ?>
        <span class="<?= e($stock['class']) ?> px-3 py-1 rounded-full font-label text-label-sm">
          <?= e($stock['label']) ?>
        </span>
      </div>

      <h1 class="font-display text-headline-lg text-deep-navy"><?= e($product['name']) ?></h1>

      <div class="flex flex-wrap items-baseline gap-3 py-2 border-y border-border">
        <span class="font-display text-3xl font-bold text-primary tabular-nums"><?= e($priceFormatted) ?></span>
        <?php if ($oldPriceFormatted !== ''): ?>
          <span class="font-body text-body-lg text-secondary-text line-through tabular-nums"><?= e($oldPriceFormatted) ?></span>
          <?php $saving = (float) $product['old_price'] - (float) $product['price']; ?>
          <span class="bg-promo-tint text-on-promo-tint px-2.5 py-0.5 rounded-full font-label text-label-sm">
            Save <?= e(format_lkr($saving)) ?>
          </span>
        <?php endif; ?>
      </div>

      <p class="font-body text-body-lg text-on-surface-subtle leading-relaxed">
        <?= nl2br(e($product['description'] ?: $product['short_description'])) ?>
      </p>

      <?php if (!empty($specs)): ?>
        <div class="bg-background border border-border rounded-md p-4">
          <h2 class="font-headline text-title-sm text-on-surface mb-3">Key Specifications</h2>
          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 font-body text-body-sm text-on-surface-subtle">
            <?php foreach ($specs as $spec): ?>
              <li class="flex items-start gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-primary mt-0.5 shrink-0"></i>
                <span><?= e((string) $spec) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="bg-primary-light/60 border border-primary/15 rounded-md p-4 text-body-sm text-on-surface-subtle flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-primary shrink-0 mt-0.5"></i>
        <span>This is an in-store showcase item. Message us on WhatsApp or call us to check colour availability, reserve stock, or visit our store directly.</span>
      </div>

      <div class="flex flex-wrap items-center gap-3 pt-2">
        <a href="<?= e($waInquiry) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary px-6 py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change">
          <i data-lucide="message-circle" class="w-5 h-5"></i>
          <span>Inquire on WhatsApp</span>
        </a>
        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['telephone'] ?? '')) ?>" class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary px-6 py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change">
          <i data-lucide="phone-call" class="w-4 h-4"></i>
          <span>Call Store</span>
        </a>
        <a href="<?= e(url('contact.php')) ?>" class="inline-flex items-center justify-center gap-2 bg-surface hover:bg-surface-subtle text-on-surface border border-border-strong px-5 py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change">
          <i data-lucide="map-pin" class="w-4 h-4"></i>
          <span>Store Location</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Related Products -->
  <?php if (!empty($related)): ?>
    <section class="mt-12">
      <div class="flex items-center justify-between mb-5">
        <h2 class="font-headline text-headline-md text-on-surface">Related Products</h2>
        <a href="<?= e(url('products.php?category=' . urlencode($product['category_slug']))) ?>" class="font-label text-label-md text-primary hover:underline inline-flex items-center gap-1">
          <span>More in <?= e($product['category_name']) ?></span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-gutter-md items-stretch">
        <?php foreach ($related as $product): ?>
          <?php require dirname(__DIR__) . '/app/Views/partials/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
