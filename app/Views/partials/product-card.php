<?php
declare(strict_types=1);

/**
 * Reusable Product Card Partial
 * Expected variables: $product, $waNumber
 */
$stock = stock_label($product['stock_status'] ?? 'in_stock');
$imgSrc = !empty($product['main_image']) ? asset_url($product['main_image']) : asset_url('assets/images/seed/prod_smartphone.svg');
$priceFormatted = format_lkr($product['price']);
$oldPriceFormatted = !empty($product['old_price']) && (float) $product['old_price'] > (float) $product['price']
    ? format_lkr($product['old_price'])
    : '';
$detailUrl = url('product-details.php?slug=' . urlencode($product['slug']));
$waInquiry = wa_link($waNumber, "Hello Pawana Communication, I would like to inquire about: {$product['name']} ({$priceFormatted}).");
?>
<article class="product-card bg-surface border border-border rounded-md p-3.5 shadow-sm hover:shadow-md transition-all duration-state-change hover:-translate-y-0.5 flex flex-col justify-between gap-3"
         data-category-slug="<?= e($product['category_slug'] ?? '') ?>"
         data-category-group="<?= e($product['category_group'] ?? '') ?>">
  <div>
    <a href="<?= e($detailUrl) ?>" class="relative bg-background rounded-sm p-3 flex items-center justify-center aspect-square overflow-hidden mb-3 block group">
      <span class="absolute top-2 left-2 <?= e($stock['class']) ?> px-2 py-0.5 rounded-full font-label text-label-sm z-10">
        <?= e($stock['label']) ?>
      </span>
      <?php if (!empty($product['is_new_arrival'])): ?>
        <span class="absolute top-2 right-2 bg-primary text-on-primary px-2 py-0.5 rounded-full font-label text-label-sm z-10">New</span>
      <?php elseif ($oldPriceFormatted !== ''): ?>
        <span class="absolute top-2 right-2 bg-promo-tint text-on-promo-tint px-2 py-0.5 rounded-full font-label text-label-sm z-10">Offer</span>
      <?php endif; ?>
      <img src="<?= e($imgSrc) ?>"
           alt="<?= e($product['name']) ?>"
           loading="lazy"
           class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-surface-enter">
    </a>
    <span class="block font-label text-label-sm text-secondary-text">
      <?= e($product['category_name'] ?? '') ?>
      <?php if (!empty($product['brand'])): ?>
        &middot; <?= e($product['brand']) ?>
      <?php endif; ?>
    </span>
    <h3 class="font-title text-title-sm text-on-surface mt-0.5 line-clamp-2">
      <a href="<?= e($detailUrl) ?>" class="hover:text-primary transition-colors"><?= e($product['name']) ?></a>
    </h3>
    <div class="flex flex-wrap items-baseline gap-2 mt-1">
      <p class="font-title text-title-md text-primary tabular-nums"><?= e($priceFormatted) ?></p>
      <?php if ($oldPriceFormatted !== ''): ?>
        <span class="font-body text-body-sm text-secondary-text line-through tabular-nums"><?= e($oldPriceFormatted) ?></span>
      <?php endif; ?>
    </div>
  </div>
  <footer class="flex items-center gap-2 pt-2.5 border-t border-border">
    <button type="button"
            data-product-id="<?= (int) $product['id'] ?>"
            class="quick-view-btn flex-1 inline-flex items-center justify-center bg-primary-light hover:bg-primary text-primary hover:text-on-primary px-3 py-2 rounded-sm font-label text-label-md transition-colors duration-state-change">
      <span>Quick View</span>
    </button>
    <a href="<?= e($detailUrl) ?>"
       aria-label="View full details for <?= e($product['name']) ?>"
       class="inline-flex items-center justify-center w-9 h-9 rounded-sm border border-border text-secondary-text hover:text-primary hover:border-primary transition-colors duration-state-change shrink-0">
      <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
    </a>
    <a href="<?= e($waInquiry) ?>"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Inquire about <?= e($product['name']) ?> on WhatsApp"
       class="inline-flex items-center justify-center w-9 h-9 rounded-sm bg-success-tint text-on-success-tint hover:bg-whatsapp hover:text-on-whatsapp transition-colors duration-state-change shrink-0">
      <i data-lucide="message-circle" class="w-4 h-4"></i>
    </a>
  </footer>
</article>
