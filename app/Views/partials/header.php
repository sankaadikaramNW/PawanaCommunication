<?php
declare(strict_types=1);

/**
 * Shared Public Header (Top Bar, Main Header, Desktop Nav, Mobile Quick Bar, Mobile Drawer)
 * Expected variables: $settings, $categories, $sidebarCategories, $sidebarServices, $activeNav (optional)
 */
$businessMain = $settings['business_name'] ?? 'PAWANA';
$businessSub = $settings['business_subname'] ?? 'COMMUNICATION';
$businessFull = $settings['business_full_name'] ?? 'Pawana Communication';
$welcomeText = $settings['welcome_text'] ?? 'Welcome to Pawana Communication';
$headerNote = $settings['header_note'] ?? 'Visit us in-store or inquire via WhatsApp';
$telephone = $settings['telephone'] ?? '+94 11 234 5678';
$telHref = 'tel:' . preg_replace('/[^0-9+]/', '', $telephone);
$waNumber = $settings['whatsapp_number'] ?? '94771234567';
$waDefaultMsg = $settings['whatsapp_default_message'] ?? 'Hello Pawana Communication, I have an inquiry.';
$waHref = wa_link($waNumber, $waDefaultMsg);
$openShort = $settings['opening_hours_short'] ?? 'Mon – Sat: 8:30 AM – 8:00 PM';
$logoPath = $settings['logo_path'] ?? '';
$activeNav = $activeNav ?? 'home';
$isHome = ($activeNav === 'home');

$searchQueryVal = $_GET['q'] ?? '';
$searchCatVal = $_GET['category'] ?? ($_GET['group'] ?? 'all');
?>
<div class="min-h-screen flex flex-col">

  <!-- 1. SUBTLE TOP UTILITY BAR -->
  <div class="bg-deep-navy text-on-deep-navy border-b border-border-strong/20">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between gap-2">
      <p class="font-body text-[11px] sm:text-[12px] text-on-deep-navy/90 flex items-center gap-1.5 min-w-0">
        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-primary-light shrink-0" aria-hidden="true"></i>
        <span class="truncate"><?= e($welcomeText) ?></span>
      </p>
      <div class="hidden md:flex items-center gap-5 text-[12px] text-on-deep-navy/85 shrink-0">
        <a href="<?= e($telHref) ?>" class="inline-flex items-center gap-1.5 hover:text-on-primary transition-colors duration-state-change">
          <i data-lucide="phone" class="w-3.5 h-3.5" aria-hidden="true"></i>
          <span class="tabular-nums"><?= e($telephone) ?></span>
        </a>
        <span class="inline-flex items-center gap-1.5">
          <i data-lucide="clock" class="w-3.5 h-3.5" aria-hidden="true"></i>
          <span><?= e($openShort) ?></span>
        </span>
        <a href="<?= e($isHome ? '#contact-location' : url('contact.php')) ?>" class="inline-flex items-center gap-1.5 hover:text-on-primary transition-colors duration-state-change">
          <i data-lucide="map-pin" class="w-3.5 h-3.5" aria-hidden="true"></i>
          <span>Store Location</span>
        </a>
      </div>
      <div class="flex md:hidden items-center gap-2 text-[11px] shrink-0">
        <a href="<?= e($telHref) ?>" class="inline-flex items-center gap-1 text-on-deep-navy/90 whitespace-nowrap">
          <i data-lucide="phone" class="w-3 h-3" aria-hidden="true"></i>
          <span class="tabular-nums"><?= e($telephone) ?></span>
        </a>
      </div>
    </div>
  </div>

  <!-- 2. PREMIUM STICKY NAVIGATION HEADER -->
  <header id="site-header" class="sticky top-0 z-40 bg-surface/90 backdrop-blur-md border-b border-border/80 transition-all duration-300">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
      <div class="h-[68px] sm:h-[80px] flex items-center justify-between gap-2 sm:gap-4">

        <!-- Left: Pawana Communication Brand Logo -->
        <a href="<?= e(url()) ?>" class="brand-logo-link flex items-center gap-2 sm:gap-3 shrink-0 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 rounded-sm">
          <?php if ($logoPath !== ''): ?>
            <img src="<?= e(asset_url($logoPath)) ?>" alt="<?= e($businessFull) ?>" class="h-10 sm:h-14 w-auto max-w-[120px] sm:max-w-[160px] object-contain transition-transform duration-state-change group-hover:scale-105">
          <?php else: ?>
            <div class="brand-icon-box w-10 h-10 sm:w-12 sm:h-12 rounded-md bg-primary flex items-center justify-center text-on-primary shadow-sm group-hover:bg-primary-hover transition-all duration-state-change group-hover:scale-105">
              <svg class="w-5 h-5 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M7 19V5H13.5C16.2614 5 18.5 7.23858 18.5 10C18.5 12.7614 16.2614 15 13.5 15H10.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M14.5 9.5C15.3284 9.5 16 10.1716 16 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
              </svg>
            </div>
          <?php endif; ?>
          <div class="flex flex-col leading-none">
            <span class="font-headline text-[16px] sm:text-[20px] text-primary tracking-tight font-bold"><?= e($businessMain) ?></span>
            <span class="font-label text-[9px] sm:text-[11px] text-deep-navy tracking-[0.12em] sm:tracking-[0.14em] font-semibold mt-0.5"><?= e($businessSub) ?></span>
          </div>
        </a>

        <!-- Center: Clean Horizontal Navigation Links (Desktop) -->
        <nav aria-label="Main navigation" class="hidden lg:flex items-center">
          <ul class="flex items-center gap-1 xl:gap-2">
            <?php
              $primaryNavLinks = [
                  ['label' => 'Home', 'href' => url(), 'active' => $activeNav === 'home'],
                  ['label' => 'Products', 'href' => url('products.php'), 'active' => $activeNav === 'products'],
                  ['label' => 'Categories', 'href' => url('categories.php'), 'active' => $activeNav === 'categories'],
                  ['label' => 'Services', 'href' => $isHome ? '#services' : url('index.php#services'), 'active' => false],
                  ['label' => 'About Us', 'href' => url('about.php'), 'active' => $activeNav === 'about'],
                  ['label' => 'Contact', 'href' => url('contact.php'), 'active' => $activeNav === 'contact'],
              ];
            ?>
            <?php foreach ($primaryNavLinks as $navLink): ?>
              <li>
                <a href="<?= e($navLink['href']) ?>"
                   class="nav-link-item relative px-3.5 py-2 rounded-full font-label text-label-md transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary <?= $navLink['active'] ? 'text-primary bg-primary-light font-semibold' : 'text-on-surface/85 hover:text-primary hover:bg-primary-light/60' ?>">
                  <span><?= e($navLink['label']) ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>

        <!-- Right: Search Trigger + WhatsApp Shortcut + Prominent Contact Us Button + Mobile Menu Trigger -->
        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
          <button type="button"
                  id="search-modal-open-btn"
                  aria-label="Search products"
                  title="Search products"
                  class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-border bg-background hover:bg-primary-light hover:border-primary/40 text-on-surface hover:text-primary transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <i data-lucide="search" class="w-4 h-4" aria-hidden="true"></i>
          </button>

          <a href="<?= e($waHref) ?>"
             target="_blank"
             rel="noopener noreferrer"
             aria-label="Chat on WhatsApp"
             class="inline-flex items-center justify-center gap-1.5 w-10 h-10 sm:w-auto sm:px-3.5 sm:py-2 rounded-full bg-success-tint hover:bg-whatsapp text-on-success-tint hover:text-on-whatsapp border border-whatsapp/25 font-label text-label-md transition-all duration-state-change hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-whatsapp">
            <i data-lucide="message-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span class="hidden sm:inline">WhatsApp</span>
          </a>

          <a href="<?= e($isHome ? '#contact-location' : url('contact.php')) ?>"
             class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md shadow-sm shadow-primary/20 hover:shadow-md hover:shadow-primary/25 transition-all duration-state-change hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 group">
            <span>Contact Us</span>
            <i data-lucide="arrow-up-right" class="w-4 h-4 transition-transform duration-state-change group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true"></i>
          </a>

          <button type="button"
                  id="mobile-menu-open-btn"
                  aria-label="Open navigation menu"
                  aria-expanded="false"
                  aria-controls="mobile-drawer"
                  class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-border bg-background text-on-surface hover:bg-primary-light hover:text-primary hover:border-primary/40 transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
          </button>
        </div>

      </div>
    </div>
  </header>
