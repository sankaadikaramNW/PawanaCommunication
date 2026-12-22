<?php
declare(strict_types=1);

<<<<<<< HEAD
/**
 * Root Hosting Entrypoint
 * Allows shared hosting setups where DocumentRoot points to the project root
 * (e.g. public_html/) to serve the public storefront without 403 Forbidden errors.
 */
require __DIR__ . '/public/index.php';
=======
require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

$data = PublicDataService::homepageData();
extract($data);

$activeNav = 'home';
$showBrandIntro = true;
$waNumber = $settings['whatsapp_number'] ?? '94771234567';
$waHref = wa_link($waNumber, $settings['whatsapp_default_message'] ?? 'Hello Pawana Communication, I have an inquiry.');

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/intro.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main id="top" class="flex-1">

  <?php
    $heroSlidesList = !empty($heroSlides) ? $heroSlides : [[
        'eyebrow' => 'PAWANA COMMUNICATION | YOUR EVERYDAY RETAIL & COMMUNICATION PARTNER',
        'heading' => "Everything You Need.\nAll in One Place.",
        'highlighted_text' => 'All in One Place.',
        'description' => 'Discover mobile phones, quality accessories, books, stationery and reliable communication services – all conveniently available at Pawana Communication.',
        'image_path' => 'assets/images/hero-showcase.png',
        'image_alt' => 'Smartphones, wireless earbuds, smartwatch, accessories, and stationery at Pawana Communication',
        'primary_btn_label' => 'Explore Products',
        'primary_btn_url' => 'products.php',
        'secondary_btn_label' => 'Contact Us',
        'secondary_btn_url' => '#contact-location',
    ]];
    $hasMultipleSlides = count($heroSlidesList) > 1;

    $renderHeroHeading = static function (string $heading, ?string $highlight): string {
        $lines = preg_split('/\r\n|\r|\n/', trim($heading)) ?: [$heading];
        $highlightTrim = trim((string) $highlight);
        $out = '';
        foreach ($lines as $line) {
            $escapedLine = e($line);
            if ($highlightTrim !== '') {
                $escapedHighlight = e($highlightTrim);
                if (str_contains($escapedLine, $escapedHighlight)) {
                    $highlightedHtml = '<span class="hero-highlight relative inline-block text-primary"><span>'
                        . $escapedHighlight
                        . '</span><span class="hero-highlight-bar absolute left-0 -bottom-1 w-full h-[5px] bg-primary/20 rounded-full origin-left pointer-events-none" aria-hidden="true"></span></span>';
                    $escapedLine = str_replace($escapedHighlight, $highlightedHtml, $escapedLine);
                }
            }
            $out .= '<span class="hero-line block overflow-hidden py-0.5"><span class="hero-line-inner block">' . $escapedLine . '</span></span>';
        }
        return $out;
    };

    $benefitCount = count($benefits);
    $benefitGridCols = match (true) {
        $benefitCount <= 1 => 'grid-cols-1',
        $benefitCount === 2 => 'grid-cols-1 sm:grid-cols-2',
        $benefitCount === 3 => 'grid-cols-1 md:grid-cols-3',
        default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    };
  ?>

  <!-- 4. PREMIUM SPLIT-LAYOUT HERO SECTION -->
  <section id="hero-section" class="relative overflow-hidden bg-gradient-to-b from-primary-light/75 via-background to-background border-b border-border/80">
    <!-- Subtle Ambient Blue Lighting & Architectural Background Accents -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
      <div class="hero-ambient-glow absolute -top-28 right-[-8%] w-[420px] h-[420px] sm:w-[560px] sm:h-[560px] rounded-full bg-primary/10 blur-3xl"></div>
      <div class="hero-ambient-glow-alt absolute -bottom-32 left-[-6%] w-[320px] h-[320px] sm:w-[440px] sm:h-[440px] rounded-full bg-primary-light blur-3xl"></div>
      <div class="hero-dot-grid absolute top-8 right-8 w-56 h-56 opacity-45 hidden lg:block"></div>
    </div>

    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-10 sm:pt-12 sm:pb-12 lg:pt-14 lg:pb-14 relative z-10">

      <!-- Hero Slider / Showcase -->
      <div id="hero-slider" class="relative">
        <div class="swiper pawana-hero-swiper">
          <div class="swiper-wrapper">
            <?php foreach ($heroSlidesList as $idx => $slide): ?>
              <?php
                $slideImg = !empty($slide['image_path']) ? asset_url($slide['image_path']) : asset_url('assets/images/hero-showcase.png');
                $primaryUrl = !empty($slide['primary_btn_url']) ? $slide['primary_btn_url'] : 'products.php';
                if (!str_starts_with($primaryUrl, '#') && !preg_match('#^https?://#i', $primaryUrl)) {
                    $primaryUrl = url($primaryUrl);
                }
                $secondaryUrl = !empty($slide['secondary_btn_url']) ? $slide['secondary_btn_url'] : '';
                if ($secondaryUrl !== '' && !str_starts_with($secondaryUrl, '#') && !preg_match('#^https?://#i', $secondaryUrl)) {
                    $secondaryUrl = url($secondaryUrl);
                }
                $headingHtml = $renderHeroHeading((string) ($slide['heading'] ?? ''), $slide['highlighted_text'] ?? null);
              ?>
              <div class="swiper-slide">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-12 py-2">

                  <!-- LEFT SIDE: Introductory Label, Display Headline, Description, CTAs -->
                  <div class="lg:col-span-6 flex flex-col items-start text-left">
                    <?php if (!empty($slide['eyebrow'])): ?>
                      <div class="hero-eyebrow inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface border border-primary/20 shadow-xs mb-5">
                        <span class="w-2 h-2 rounded-full bg-primary shrink-0" aria-hidden="true"></span>
                        <span class="font-label text-[11px] sm:text-label-sm font-semibold text-primary uppercase tracking-[0.08em]"><?= e($slide['eyebrow']) ?></span>
                      </div>
                    <?php endif; ?>

                    <?php if ($idx === 0): ?>
                      <h1 class="hero-title font-display font-bold text-[34px] leading-[1.12] sm:text-[44px] lg:text-[52px] xl:text-[58px] tracking-[-0.025em] text-deep-navy mb-5 text-balance">
                        <?= $headingHtml ?>
                      </h1>
                    <?php else: ?>
                      <h2 class="hero-title font-display font-bold text-[34px] leading-[1.12] sm:text-[44px] lg:text-[52px] xl:text-[58px] tracking-[-0.025em] text-deep-navy mb-5 text-balance">
                        <?= $headingHtml ?>
                      </h2>
                    <?php endif; ?>

                    <?php if (!empty($slide['description'])): ?>
                      <p class="hero-desc font-body text-body-lg sm:text-[17px] leading-relaxed text-on-surface-subtle max-w-[540px] mb-8 text-pretty">
                        <?= e($slide['description']) ?>
                      </p>
                    <?php endif; ?>

                    <div class="hero-actions flex flex-wrap items-center gap-3.5">
                      <?php if (!empty($slide['primary_btn_label'])): ?>
                        <a href="<?= e($primaryUrl) ?>"
                           class="hero-cta-btn group inline-flex items-center justify-center gap-2.5 bg-primary hover:bg-primary-hover text-on-primary px-7 py-3.5 rounded-full font-label text-label-lg shadow-md shadow-primary/25 hover:shadow-lg hover:shadow-primary/30 transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                          <span><?= e($slide['primary_btn_label']) ?></span>
                          <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                        </a>
                      <?php endif; ?>

                      <?php if (!empty($slide['secondary_btn_label']) && $secondaryUrl !== ''): ?>
                        <a href="<?= e($secondaryUrl) ?>"
                           class="hero-cta-btn group inline-flex items-center justify-center gap-2.5 bg-surface hover:bg-primary-light text-deep-navy hover:text-primary border border-border-strong hover:border-primary/40 px-7 py-3.5 rounded-full font-label text-label-lg shadow-xs transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                          <i data-lucide="phone-call" class="w-4 h-4 text-primary transition-transform duration-200 group-hover:scale-110" aria-hidden="true"></i>
                          <span><?= e($slide['secondary_btn_label']) ?></span>
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- RIGHT SIDE: Layered Product & Technology Visual Composition (45-50% width) -->
                  <div class="lg:col-span-6 relative flex items-center justify-center">
                    <div class="hero-visual-wrap relative w-full max-w-[580px] mx-auto px-2 sm:px-4 py-2">
                      <!-- Decorative Layered Backdrop & Glow -->
                      <div aria-hidden="true" class="hero-visual-glow absolute -inset-4 rounded-[32px] bg-gradient-to-tr from-primary/15 via-primary-light/80 to-surface blur-2xl opacity-90"></div>
                      <div aria-hidden="true" class="hero-deco-ring absolute -top-3 -right-1 sm:right-2 w-28 h-28 rounded-2xl border border-primary/20 bg-primary-light/50 -rotate-6"></div>
                      <div aria-hidden="true" class="hero-deco-ring-2 absolute -bottom-3 left-0 sm:left-3 w-24 h-24 rounded-full border border-primary/15 bg-surface/70"></div>

                      <!-- Main Layered Image Frame -->
                      <div class="hero-image-card relative rounded-2xl bg-gradient-to-br from-surface via-primary-light/50 to-surface p-2.5 sm:p-3.5 border border-primary/15 shadow-xl shadow-deep-navy/[0.07]">
                        <div class="relative rounded-xl overflow-hidden bg-primary-light aspect-[4/3]">
                          <img src="<?= e($slideImg) ?>"
                               alt="<?= e($slide['image_alt'] ?: $slide['heading']) ?>"
                               <?= $idx > 0 ? 'loading="lazy"' : '' ?>
                               class="hero-img w-full h-full object-cover will-change-transform">
                          <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-primary/5 via-transparent to-white/15"></div>
                        </div>
                      </div>

                      <!-- Subtle Floating Depth Chips (Pawana Palette) -->
                      <div class="hero-float-badge hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-full bg-surface/95 backdrop-blur-md border border-border shadow-md absolute -top-2 right-6 z-20">
                        <span class="w-2 h-2 rounded-full bg-whatsapp shrink-0" aria-hidden="true"></span>
                        <span class="font-label text-[12px] font-semibold text-deep-navy">In-Store &amp; WhatsApp</span>
                      </div>

                      <div class="hero-float-badge-alt hidden sm:flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-surface/95 backdrop-blur-md border border-border shadow-lg absolute -bottom-3 left-6 z-20">
                        <div class="w-8 h-8 rounded-lg bg-primary-light text-primary flex items-center justify-center shrink-0">
                          <i data-lucide="smartphone" class="w-4 h-4" aria-hidden="true"></i>
                        </div>
                        <div class="leading-tight">
                          <p class="font-label text-[12px] font-semibold text-deep-navy">Tech, Books &amp; Services</p>
                          <p class="font-body text-[11px] text-secondary-text">Your trusted local store</p>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if ($hasMultipleSlides): ?>
          <!-- Minimal Slider Controls (shown when multiple slides are active in CMS) -->
          <div class="mt-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
              <button type="button" id="hero-prev" aria-label="Previous slide" class="w-9 h-9 rounded-full bg-surface border border-border text-on-surface hover:border-primary hover:text-primary inline-flex items-center justify-center shadow-xs transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
              </button>
              <button type="button" id="hero-next" aria-label="Next slide" class="w-9 h-9 rounded-full bg-surface border border-border text-on-surface hover:border-primary hover:text-primary inline-flex items-center justify-center shadow-xs transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
              </button>
              <button type="button" id="hero-pause" aria-label="Pause automatic slider" class="w-9 h-9 rounded-full bg-surface border border-border text-secondary-text hover:text-primary inline-flex items-center justify-center shadow-xs transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <i data-lucide="pause" class="w-3.5 h-3.5"></i>
              </button>
            </div>
            <div id="hero-pagination" class="flex items-center gap-2 !w-auto"></div>
          </div>
        <?php endif; ?>
      </div>

      <!-- 5. TRUST INDICATORS / BUSINESS HIGHLIGHTS (CMS-Driven) -->
      <?php if (!empty($benefits)): ?>
        <div id="hero-benefits-strip" class="mt-10 lg:mt-12 pt-7 border-t border-border/80">
          <div class="grid <?= e($benefitGridCols) ?> gap-4 lg:gap-6">
            <?php foreach ($benefits as $benefit): ?>
              <div class="hero-benefit-item flex items-center gap-3.5 bg-surface/90 backdrop-blur-sm border border-border rounded-xl px-4 py-3.5 shadow-xs hover:border-primary/35 hover:shadow-sm transition-all duration-200">
                <div class="w-10 h-10 rounded-lg bg-primary-light text-primary flex items-center justify-center shrink-0">
                  <i data-lucide="<?= e($benefit['icon_name']) ?>" class="w-5 h-5" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                  <h3 class="font-title text-title-sm text-deep-navy font-semibold leading-snug"><?= e($benefit['title']) ?></h3>
                  <p class="font-body text-body-sm text-secondary-text leading-snug"><?= e($benefit['subtitle']) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- 6. EXPLORE OUR CATEGORIES SECTION -->
  <section id="categories-section" class="reveal-section max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between gap-4 mb-5">
      <h2 class="font-headline text-headline-md text-on-surface">Explore Our Categories</h2>
      <a href="<?= e(url('categories.php')) ?>" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
        <span>View All</span>
        <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
      </a>
    </div>

    <div class="flex md:grid md:grid-cols-4 lg:grid-cols-8 gap-gutter-md overflow-x-auto no-scrollbar pb-2 md:pb-0">
      <?php foreach ($homeCategories as $cat): ?>
        <?php $catImg = !empty($cat['image_path']) ? asset_url($cat['image_path']) : asset_url('assets/images/seed/cat_mobile_phones.svg'); ?>
        <a href="<?= e(url('products.php?category=' . urlencode($cat['slug']))) ?>"
           class="category-card-anim group min-w-[140px] md:min-w-0 bg-surface border border-border rounded-md p-3 flex flex-col items-center text-center gap-2.5 hover:border-primary hover:shadow-md transition-all duration-state-change hover:-translate-y-0.5">
          <div class="w-full aspect-square bg-background rounded-sm overflow-hidden flex items-center justify-center p-2">
            <img src="<?= e($catImg) ?>" alt="<?= e($cat['name']) ?>" loading="lazy" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-surface-enter">
          </div>
          <h3 class="font-title text-title-sm text-on-surface group-hover:text-primary"><?= e($cat['name']) ?></h3>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 7. FEATURED PRODUCTS SECTION -->
  <section id="featured-products" class="reveal-section max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
      <div>
        <h2 class="font-headline text-headline-md text-on-surface">Featured Products</h2>
        <p class="font-body text-body-md text-secondary-text mt-1">Discover our latest products and everyday essentials.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2" id="product-filter-pills">
        <button type="button" data-filter="all" class="filter-pill px-3.5 py-1.5 rounded-full font-label text-label-md bg-primary text-on-primary transition-colors duration-state-change">All</button>
        <?php foreach ($categoryGroups as $grp): ?>
          <button type="button" data-filter="<?= e($grp) ?>" class="filter-pill px-3.5 py-1.5 rounded-full font-label text-label-md bg-surface border border-border text-on-surface hover:border-primary transition-colors duration-state-change">
            <?= e($grp) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <div id="products-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-gutter-md items-stretch">
      <?php foreach ($featuredProducts as $product): ?>
        <?php require dirname(__DIR__) . '/app/Views/partials/product-card.php'; ?>
      <?php endforeach; ?>
    </div>

    <p id="no-products-msg" class="<?= empty($featuredProducts) ? '' : 'hidden' ?> text-center py-10 font-body text-body-md text-secondary-text">
      No matching products found. Try another category or browse our full catalogue.
    </p>

    <div class="mt-7 flex justify-center">
      <a href="<?= e(url('products.php')) ?>" class="inline-flex items-center gap-2 bg-surface hover:bg-primary hover:text-on-primary text-on-surface border border-border-strong hover:border-primary px-6 py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change">
        <span>Browse All Products</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
    </div>
  </section>

  <!-- 8. PROMOTIONAL BANNER SECTION -->
  <?php if (!empty($banners)): ?>
    <section id="special-offers" class="reveal-section max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
        <?php foreach ($banners as $banner): ?>
          <?php
            $theme = match ($banner['theme_variant'] ?? 'primary_light') {
                'warm_neutral' => ['card' => 'bg-warm-neutral', 'badge' => 'bg-promo-tint text-on-promo-tint', 'title' => 'text-deep-navy', 'desc' => 'text-on-surface-subtle', 'btn' => 'bg-deep-navy hover:bg-primary text-on-primary'],
                'promo_tint' => ['card' => 'bg-promo-tint', 'badge' => 'bg-surface text-on-promo-tint', 'title' => 'text-deep-navy', 'desc' => 'text-on-surface-subtle', 'btn' => 'bg-promo-orange hover:bg-deep-navy text-on-primary'],
                'deep_navy' => ['card' => 'bg-deep-navy', 'badge' => 'bg-primary text-on-primary', 'title' => 'text-on-primary', 'desc' => 'text-on-deep-navy/80', 'btn' => 'bg-primary hover:bg-primary-hover text-on-primary'],
                default => ['card' => 'bg-primary-light', 'badge' => 'bg-surface text-primary', 'title' => 'text-deep-navy', 'desc' => 'text-on-surface-subtle', 'btn' => 'bg-primary hover:bg-primary-hover text-on-primary'],
            };
            $desktopImg = !empty($banner['desktop_image']) ? asset_url($banner['desktop_image']) : asset_url('assets/images/seed/banner_accessories.svg');
            $ctaUrl = !empty($banner['cta_url']) ? $banner['cta_url'] : 'products.php';
            if (!str_starts_with($ctaUrl, '#') && !preg_match('#^https?://#i', $ctaUrl)) {
                $ctaUrl = url($ctaUrl);
            }
          ?>
          <div class="<?= e($theme['card']) ?> border border-border rounded-lg p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-12 items-center gap-4 overflow-hidden hover:shadow-md transition-shadow duration-state-change">
            <div class="sm:col-span-7 flex flex-col items-start gap-3">
              <?php if (!empty($banner['badge_text'])): ?>
                <span class="<?= e($theme['badge']) ?> px-3 py-1 rounded-full font-label text-label-sm"><?= e($banner['badge_text']) ?></span>
              <?php endif; ?>
              <h3 class="font-headline text-headline-md <?= e($theme['title']) ?>"><?= e($banner['title']) ?></h3>
              <?php if (!empty($banner['description'])): ?>
                <p class="font-body text-body-md <?= e($theme['desc']) ?>"><?= e($banner['description']) ?></p>
              <?php endif; ?>
              <?php if (!empty($banner['cta_text'])): ?>
                <a href="<?= e($ctaUrl) ?>" class="inline-flex items-center gap-2 <?= e($theme['btn']) ?> px-5 py-2.5 rounded-sm font-label text-label-md transition-colors duration-state-change">
                  <span><?= e($banner['cta_text']) ?></span>
                  <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                </a>
              <?php endif; ?>
            </div>
            <div class="sm:col-span-5 flex justify-center">
              <img src="<?= e($desktopImg) ?>" alt="<?= e($banner['title']) ?>" loading="lazy" class="w-full max-w-[220px] rounded-md object-cover aspect-[4/3]">
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <!-- 9. COMMUNICATION SERVICES SECTION -->
  <section id="services" class="reveal-section max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
      <h2 class="font-headline text-headline-md text-on-surface">Our Communication Services</h2>
      <p class="font-body text-body-md text-secondary-text mt-1">Convenient and reliable services for your everyday requirements.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
      <?php foreach ($services as $srv): ?>
        <?php
          $badgeCss = match ($srv['badge_theme'] ?? 'info') {
              'purple' => 'bg-purple-tint text-on-purple-tint',
              'success' => 'bg-success-tint text-on-success-tint',
              'promo' => 'bg-promo-tint text-on-promo-tint',
              default => 'bg-info-tint text-on-info-tint',
          };
          $srvMsg = !empty($srv['whatsapp_message']) ? $srv['whatsapp_message'] : "Hello Pawana Communication, I would like to inquire about {$srv['title']}.";
          $srvWa = wa_link($waNumber, $srvMsg);
        ?>
        <article class="bg-surface border border-border rounded-md p-gutter-lg shadow-sm hover:shadow-md transition-all duration-state-change hover:-translate-y-0.5 flex flex-col justify-between gap-4">
          <div class="flex flex-col gap-3">
            <?php if (!empty($srv['image_path'])): ?>
              <div class="w-full h-32 rounded-sm overflow-hidden bg-background border border-border mb-1">
                <img src="<?= e(asset_url($srv['image_path'])) ?>" alt="<?= e($srv['title']) ?>" loading="lazy" class="w-full h-full object-cover">
              </div>
            <?php endif; ?>
            <div class="w-11 h-11 rounded-sm <?= e($badgeCss) ?> flex items-center justify-center">
              <i data-lucide="<?= e($srv['icon_name']) ?>" class="w-5 h-5"></i>
            </div>
            <h3 class="font-title text-title-md text-on-surface"><?= e($srv['title']) ?></h3>
            <p class="font-body text-body-sm text-secondary-text"><?= e($srv['description']) ?></p>
          </div>
          <a href="<?= e($srvWa) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
            <span>Inquire</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 10. ABOUT PAWANA COMMUNICATION -->
  <section id="about-us" class="reveal-section max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <?php
      $aboutImg = !empty($about['image_path']) ? asset_url($about['image_path']) : asset_url('assets/images/seed/about_store.svg');
      $highlights = json_decode((string) ($about['highlights_json'] ?? '[]'), true);
      if (!is_array($highlights)) $highlights = [];
      $aboutCtaUrl = !empty($about['cta_url']) ? $about['cta_url'] : 'about.php';
      if (!str_starts_with($aboutCtaUrl, '#') && !preg_match('#^https?://#i', $aboutCtaUrl)) {
          $aboutCtaUrl = url($aboutCtaUrl);
      }
    ?>
    <div class="bg-surface border border-border rounded-lg p-6 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-6">
        <img src="<?= e($aboutImg) ?>" alt="<?= e($about['heading']) ?>" loading="lazy" class="w-full rounded-md object-cover aspect-[4/3] border border-border">
      </div>
      <div class="lg:col-span-6 flex flex-col items-start gap-gutter-md">
        <span class="font-label text-label-sm text-primary uppercase tracking-wider"><?= e($about['eyebrow']) ?></span>
        <h2 class="font-headline text-headline-lg text-on-surface text-balance"><?= e($about['heading']) ?></h2>
        <p class="font-body text-body-lg text-secondary-text max-w-prose text-pretty"><?= e($about['description']) ?></p>
        <?php if (!empty($highlights)): ?>
          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full py-2">
            <?php foreach ($highlights as $hl): ?>
              <li class="flex items-center gap-2.5 font-body text-body-md text-on-surface">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-primary shrink-0"></i>
                <span><?= e((string) $hl) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <div class="flex flex-wrap items-center gap-3">
          <a href="<?= e($aboutCtaUrl) ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary px-6 py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change">
            <span><?= e($about['cta_text'] ?: 'Get to Know Us') ?></span>
            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
          </a>
          <a href="<?= e(url('about.php')) ?>" class="inline-flex items-center gap-2 bg-surface hover:bg-surface-subtle text-on-surface border border-border-strong px-5 py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change">
            <span>Read Our Story</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 11. CONTACT AND STORE LOCATION SECTION -->
  <section id="contact-location" class="reveal-section max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-10 pb-16">
    <div class="mb-6">
      <h2 class="font-headline text-headline-md text-on-surface">Contact &amp; Store Location</h2>
      <p class="font-body text-body-md text-secondary-text mt-1">Visit our store or reach out directly on WhatsApp for product availability and service inquiries.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
      <!-- Left: Contact Details Card -->
      <div class="lg:col-span-5 bg-surface border border-border rounded-lg p-6 sm:p-8 shadow-sm flex flex-col justify-between gap-6">
        <div class="flex flex-col gap-5">
          <div>
            <h3 class="font-headline text-title-lg text-on-surface"><?= e($settings['business_full_name'] ?? 'Pawana Communication') ?></h3>
            <p class="font-body text-body-sm text-secondary-text"><?= e($settings['business_tagline'] ?? 'Retail & Communication Hub') ?></p>
          </div>
          <div class="flex flex-col gap-4">
            <div class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-sm bg-primary-light text-primary flex items-center justify-center shrink-0"><i data-lucide="map-pin" class="w-4 h-4"></i></div>
              <div>
                <p class="font-label text-label-sm text-secondary-text">Store Address</p>
                <p class="font-body text-body-md text-on-surface"><?= e($settings['address'] ?? '') ?></p>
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
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-border">
          <a href="<?= e($settings['google_maps_link'] ?? 'https://maps.google.com') ?>" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary px-5 py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change">
            <i data-lucide="navigation" class="w-4 h-4" aria-hidden="true"></i>
            <span>Get Directions</span>
          </a>
          <a href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-2 bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary px-5 py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change">
            <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>WhatsApp Us</span>
          </a>
        </div>
      </div>

      <!-- Right: Dynamic Google Maps Embed / Fallback -->
      <div class="lg:col-span-7 bg-primary-light border border-border rounded-lg overflow-hidden shadow-sm min-h-[360px] flex flex-col relative">
        <?php if (!empty($settings['google_maps_embed_url'])): ?>
          <iframe
            title="Pawana Communication Store Location Map"
            src="<?= e($settings['google_maps_embed_url']) ?>"
            class="w-full h-full min-h-[360px] border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
        <?php else: ?>
          <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
            <div class="w-14 h-14 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-md mb-4">
              <i data-lucide="map-pin" class="w-7 h-7"></i>
            </div>
            <h3 class="font-headline text-title-lg text-deep-navy">Pawana Communication — Store Map</h3>
            <p class="font-body text-body-md text-on-surface-subtle max-w-md mt-1 mb-5"><?= e($settings['address'] ?? '') ?>. <?= e($settings['address_note'] ?? '') ?></p>
            <a href="<?= e($settings['google_maps_link'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-surface hover:bg-surface-subtle text-on-surface border border-border-strong px-5 py-2.5 rounded-sm font-label text-label-md shadow-sm transition-colors duration-state-change">
              <i data-lucide="external-link" class="w-4 h-4 text-primary" aria-hidden="true"></i>
              <span>Open in Google Maps</span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
>>>>>>> d5591a87fb9baae251f1d54b356de9a04c7e996f
