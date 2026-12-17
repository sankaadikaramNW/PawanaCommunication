<?php
declare(strict_types=1);

/**
 * Shared Public Footer, Floating WhatsApp Button, Back-To-Top Button, Quick View Modal & Mobile Drawer
 */
$businessMain = $settings['business_name'] ?? 'PAWANA';
$businessSub = $settings['business_subname'] ?? 'COMMUNICATION';
$businessFull = $settings['business_full_name'] ?? 'Pawana Communication';
$footerDesc = $settings['footer_description'] ?? '';
$copyright = $settings['copyright_text'] ?? '© 2026 Pawana Communication. All Rights Reserved.';
$footerSub = $settings['footer_subtext'] ?? 'Sri Lanka Retail & Communication Services';
$address = $settings['address'] ?? '';
$telephone = $settings['telephone'] ?? '';
$waDisplay = $settings['whatsapp_display'] ?? '';
$waNumber = $settings['whatsapp_number'] ?? '94771234567';
$waDefaultMsg = $settings['whatsapp_default_message'] ?? 'Hello Pawana Communication, I have an inquiry.';
$waHref = wa_link($waNumber, $waDefaultMsg);
$email = $settings['email'] ?? '';
$openShort = $settings['opening_hours_short'] ?? '';
$logoPath = $settings['logo_path'] ?? '';
$isHome = (($activeNav ?? '') === 'home');
?>
  <!-- 12. DARK NAVY FOOTER -->
  <footer class="bg-deep-navy text-on-deep-navy border-t border-border-strong/20 mt-auto">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
        <!-- Column 01: Business Information -->
        <div class="flex flex-col gap-4">
          <div class="flex items-center gap-3">
            <?php if ($logoPath !== ''): ?>
              <img src="<?= e(asset_url($logoPath)) ?>" alt="<?= e($businessFull) ?>" class="w-12 h-12 rounded-lg bg-white/95 p-1 object-contain shrink-0 shadow-sm">
            <?php else: ?>
              <div class="w-10 h-10 rounded-md bg-primary flex items-center justify-center text-on-primary shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M7 19V5H13.5C16.2614 5 18.5 7.23858 18.5 10C18.5 12.7614 16.2614 15 13.5 15H10.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            <?php endif; ?>
            <div class="flex flex-col leading-none">
              <span class="font-headline text-title-md text-on-primary font-bold"><?= e($businessMain) ?></span>
              <span class="font-label text-label-sm text-on-deep-navy/75 tracking-wider mt-0.5"><?= e($businessSub) ?></span>
            </div>
          </div>
          <p class="font-body text-body-sm text-on-deep-navy/75 leading-relaxed">
            <?= e($footerDesc) ?>
          </p>
          <div class="flex items-center gap-3 pt-1">
            <?php foreach ($socialLinks as $soc): ?>
              <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($soc['label']) ?>" class="w-9 h-9 rounded-sm bg-on-deep-navy/10 hover:bg-primary text-on-deep-navy flex items-center justify-center transition-colors duration-state-change">
                <i data-lucide="<?= e($soc['icon_name']) ?>" class="w-4 h-4"></i>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Column 02: Quick Links -->
        <div>
          <h3 class="font-headline text-title-sm text-on-primary mb-4">Quick Links</h3>
          <ul class="flex flex-col gap-2.5 font-body text-body-sm text-on-deep-navy/75">
            <li><a href="<?= e(url()) ?>" class="hover:text-on-primary transition-colors duration-state-change">Home</a></li>
            <li><a href="<?= e(url('about.php')) ?>" class="hover:text-on-primary transition-colors duration-state-change">About Us</a></li>
            <li><a href="<?= e(url('products.php')) ?>" class="hover:text-on-primary transition-colors duration-state-change">Products</a></li>
            <li><a href="<?= e(url('categories.php')) ?>" class="hover:text-on-primary transition-colors duration-state-change">Categories</a></li>
            <li><a href="<?= e($isHome ? '#services' : url('index.php#services')) ?>" class="hover:text-on-primary transition-colors duration-state-change">Services</a></li>
            <li><a href="<?= e(url('contact.php')) ?>" class="hover:text-on-primary transition-colors duration-state-change">Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 03: Categories -->
        <div>
          <h3 class="font-headline text-title-sm text-on-primary mb-4">Categories</h3>
          <ul class="flex flex-col gap-2.5 font-body text-body-sm text-on-deep-navy/75">
            <?php foreach (array_slice($categories, 0, 6) as $cat): ?>
              <li>
                <a href="<?= e(url('products.php?category=' . urlencode($cat['slug']))) ?>" class="hover:text-on-primary transition-colors duration-state-change">
                  <?= e($cat['name']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Column 04: Contact Information -->
        <div>
          <h3 class="font-headline text-title-sm text-on-primary mb-4">Contact Information</h3>
          <ul class="flex flex-col gap-2.5 font-body text-body-sm text-on-deep-navy/75">
            <li class="flex items-start gap-2"><i data-lucide="map-pin" class="w-4 h-4 mt-0.5 shrink-0"></i><span><?= e($address) ?></span></li>
            <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 shrink-0"></i><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $telephone)) ?>" class="tabular-nums hover:text-on-primary"><?= e($telephone) ?></a></li>
            <li class="flex items-center gap-2"><i data-lucide="message-circle" class="w-4 h-4 shrink-0 text-whatsapp"></i><a href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" class="tabular-nums hover:text-on-primary"><?= e($waDisplay) ?></a></li>
            <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 shrink-0"></i><a href="mailto:<?= e($email) ?>" class="hover:text-on-primary"><?= e($email) ?></a></li>
            <li class="flex items-start gap-2"><i data-lucide="clock" class="w-4 h-4 mt-0.5 shrink-0"></i><span><?= e($openShort) ?></span></li>
          </ul>
        </div>
      </div>

      <div class="mt-10 pt-6 border-t border-on-deep-navy/15 flex flex-col sm:flex-row items-center justify-between gap-3 lg:pr-20 font-body text-body-sm text-on-deep-navy/65">
        <p><?= e($copyright) ?></p>
        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-x-4 gap-y-2">
          <a href="<?= e(url('privacy-policy.php')) ?>" class="hover:text-on-primary transition-colors">Privacy Policy</a>
          <a href="<?= e(url('terms.php')) ?>" class="hover:text-on-primary transition-colors">Terms &amp; Conditions</a>
          <span><?= e($footerSub) ?></span>
          <span class="hidden sm:inline text-on-deep-navy/30" aria-hidden="true">|</span>
          <span class="text-on-deep-navy/80">Powered By <strong class="font-semibold text-on-primary">Ceylonix</strong></span>
        </div>
      </div>
    </div>
  </footer>

</div>

<!-- Back To Top Button -->
<button type="button"
        id="back-to-top-btn"
        aria-label="Back to top"
        class="fixed bottom-24 right-6 z-40 w-11 h-11 rounded-full bg-surface border border-border-strong text-deep-navy hover:bg-primary hover:text-on-primary hover:border-primary shadow-md flex items-center justify-center opacity-0 pointer-events-none translate-y-3 transition-all duration-state-change">
  <i data-lucide="arrow-up" class="w-5 h-5"></i>
</button>

<!-- 13. FLOATING WHATSAPP BUTTON -->
<div class="fixed bottom-5 right-5 z-50 group flex items-center gap-2.5">
  <span class="hidden sm:inline-block opacity-0 group-hover:opacity-100 translate-x-2 group-hover:translate-x-0 transition-all duration-state-change bg-deep-navy text-on-deep-navy px-3 py-1.5 rounded-sm font-label text-label-sm shadow-md pointer-events-none">
    Chat with us
  </span>
  <a href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp" class="w-14 h-14 rounded-full bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary shadow-lg flex items-center justify-center transition-transform duration-state-change hover:scale-105 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
    <i data-lucide="message-circle" class="w-7 h-7"></i>
  </a>
</div>

<!-- PRODUCT DETAILS MODAL (Quick View) -->
<dialog id="product-modal" aria-labelledby="modal-product-title" class="bg-surface text-on-surface border border-border rounded-lg shadow-xl max-w-2xl w-[92%] p-0 m-auto">
  <header class="flex items-center justify-between px-6 py-4 border-b border-border">
    <div>
      <span id="modal-product-cat" class="font-label text-label-sm text-primary uppercase tracking-wider">Category</span>
      <h2 id="modal-product-title" class="font-headline text-title-lg text-on-surface">Product Name</h2>
    </div>
    <button type="button" id="modal-close-btn" aria-label="Close product details" class="inline-flex items-center justify-center w-9 h-9 rounded-sm text-secondary-text hover:bg-surface-subtle hover:text-on-surface transition-colors duration-state-change">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>
  </header>
  <div class="p-6 grid grid-cols-1 sm:grid-cols-12 gap-6 items-start">
    <div class="sm:col-span-5 bg-background border border-border rounded-md p-4 flex items-center justify-center aspect-square">
      <img id="modal-product-img" src="" alt="" class="w-full h-full object-contain">
    </div>
    <div class="sm:col-span-7 flex flex-col gap-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-baseline gap-2">
          <span id="modal-product-price" class="font-headline text-headline-md text-primary tabular-nums">Rs. 0.00</span>
          <span id="modal-product-old-price" class="hidden font-body text-body-sm text-secondary-text line-through tabular-nums"></span>
        </div>
        <span id="modal-product-stock" class="bg-success-tint text-on-success-tint px-3 py-1 rounded-full font-label text-label-sm">In Stock</span>
      </div>
      <p id="modal-product-brand" class="hidden font-label text-label-sm text-secondary-text"></p>
      <p id="modal-product-desc" class="font-body text-body-md text-secondary-text"></p>
      <div class="pt-2 border-t border-border">
        <h3 class="font-title text-title-sm text-on-surface mb-2">Specifications</h3>
        <ul id="modal-product-specs" class="flex flex-col gap-1.5 font-body text-body-sm text-secondary-text"></ul>
      </div>
    </div>
  </div>
  <footer class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-t border-border bg-background">
    <a id="modal-detail-page-link" href="<?= e(url('products.php')) ?>" class="font-label text-label-md text-primary hover:underline inline-flex items-center gap-1">
      <span>Full Product Page</span>
      <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
    </a>
    <div class="flex items-center gap-3">
      <button type="button" id="modal-cancel-btn" class="px-4 py-2.5 rounded-sm border border-border bg-surface text-on-surface font-label text-label-md hover:bg-surface-subtle">Close</button>
      <a id="modal-whatsapp-link" href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-sm bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary font-label text-label-lg transition-colors duration-state-change">
        <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
        <span>Inquire on WhatsApp</span>
      </a>
    </div>
  </footer>
</dialog>

<!-- QUICK SEARCH DIALOG -->
<dialog id="search-modal" aria-labelledby="search-modal-title" class="bg-surface text-on-surface border border-border rounded-xl shadow-2xl max-w-xl w-[92%] p-0 mt-16 mx-auto overflow-hidden">
  <div id="search-modal-panel" class="p-5 sm:p-6">
    <div class="flex items-center justify-between gap-3 mb-4">
      <h2 id="search-modal-title" class="font-headline text-title-md text-deep-navy flex items-center gap-2">
        <i data-lucide="search" class="w-4 h-4 text-primary" aria-hidden="true"></i>
        <span>Search Products &amp; Stationery</span>
      </h2>
      <button type="button" id="search-modal-close-btn" aria-label="Close search" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-secondary-text hover:bg-surface-subtle hover:text-on-surface transition-colors">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>
    <form action="<?= e(url('products.php')) ?>" method="get" role="search" id="quick-search-form" class="space-y-3">
      <div class="flex flex-col sm:flex-row gap-2.5">
        <select name="category" aria-label="Filter search by category" class="sm:w-44 bg-background border border-border rounded-md py-2.5 px-3 font-label text-label-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-light">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="relative flex-1">
          <input id="quick-search-input" name="q" type="search" placeholder="Search phones, earbuds, books, pens…" class="w-full bg-background border border-border rounded-md py-2.5 pl-4 pr-11 font-body text-body-md text-on-surface placeholder:text-secondary-text focus:border-primary focus:ring-2 focus:ring-primary-light">
          <button type="submit" aria-label="Submit search" class="absolute right-1.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded-sm bg-primary text-on-primary hover:bg-primary-hover transition-colors">
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>
        </div>
      </div>
      <div class="flex flex-wrap items-center gap-1.5 pt-1 text-[12px] text-secondary-text">
        <span>Popular:</span>
        <a href="<?= e(url('products.php?category=mobile-phones')) ?>" class="px-2.5 py-1 rounded-full bg-primary-light text-primary hover:bg-primary hover:text-on-primary transition-colors">Mobile Phones</a>
        <a href="<?= e(url('products.php?group=Accessories')) ?>" class="px-2.5 py-1 rounded-full bg-background border border-border hover:border-primary hover:text-primary transition-colors">Accessories</a>
        <a href="<?= e(url('products.php?group=Books+%26+Stationery')) ?>" class="px-2.5 py-1 rounded-full bg-background border border-border hover:border-primary hover:text-primary transition-colors">Books &amp; Stationery</a>
      </div>
    </form>
  </div>
</dialog>

<!-- MOBILE CATEGORY & MENU DRAWER -->
<dialog id="mobile-drawer" aria-labelledby="drawer-title" class="bg-transparent text-on-surface h-full max-h-none max-w-xs w-full m-0 ml-auto p-0 overflow-visible">
  <div id="mobile-drawer-panel" class="bg-surface border-l border-border h-full w-full flex flex-col shadow-2xl">
    <header class="flex items-center justify-between px-5 py-4 bg-primary text-on-primary shrink-0">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-md bg-white/15 flex items-center justify-center text-on-primary">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M7 19V5H13.5C16.2614 5 18.5 7.23858 18.5 10C18.5 12.7614 16.2614 15 13.5 15H10.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </div>
        <h2 id="drawer-title" class="font-headline text-title-md">Pawana Menu</h2>
      </div>
      <button type="button" id="drawer-close-btn" aria-label="Close drawer" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-on-primary hover:bg-primary-hover transition-colors">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </header>

    <div class="p-4 border-b border-border shrink-0">
      <form action="<?= e(url('products.php')) ?>" method="get" role="search" class="relative flex items-center w-full bg-background border border-border rounded-md focus-within:border-primary">
        <input name="q" type="search" aria-label="Search products" placeholder="Search phones, books, services…" class="w-full bg-transparent border-none py-2 pl-3.5 pr-10 font-body text-body-sm text-on-surface placeholder:text-secondary-text focus:ring-0">
        <button type="submit" aria-label="Submit search" class="absolute right-1 inline-flex items-center justify-center w-7 h-7 rounded-sm text-secondary-text hover:text-primary">
          <i data-lucide="search" class="w-4 h-4"></i>
        </button>
      </form>
    </div>

    <nav class="p-4 flex-1 flex flex-col gap-4 overflow-y-auto">
      <div>
        <p class="font-label text-label-sm text-secondary-text uppercase tracking-wider mb-2 px-2">Navigation</p>
        <ul class="flex flex-col gap-1">
          <li><a href="<?= e(url()) ?>" class="drawer-link drawer-anim-item block px-3 py-2 rounded-md font-label text-label-md <?= ($activeNav ?? '') === 'home' ? 'text-primary bg-primary-light font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">Home</a></li>
          <li><a href="<?= e(url('products.php')) ?>" class="drawer-link drawer-anim-item block px-3 py-2 rounded-md font-label text-label-md <?= ($activeNav ?? '') === 'products' ? 'text-primary bg-primary-light font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">Products</a></li>
          <li><a href="<?= e(url('categories.php')) ?>" class="drawer-link drawer-anim-item block px-3 py-2 rounded-md font-label text-label-md <?= ($activeNav ?? '') === 'categories' ? 'text-primary bg-primary-light font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">Categories</a></li>
          <li><a href="<?= e($isHome ? '#services' : url('index.php#services')) ?>" class="drawer-link drawer-anim-item block px-3 py-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-subtle">Services</a></li>
          <li><a href="<?= e(url('about.php')) ?>" class="drawer-link drawer-anim-item block px-3 py-2 rounded-md font-label text-label-md <?= ($activeNav ?? '') === 'about' ? 'text-primary bg-primary-light font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">About Us</a></li>
          <li><a href="<?= e(url('contact.php')) ?>" class="drawer-link drawer-anim-item block px-3 py-2 rounded-md font-label text-label-md <?= ($activeNav ?? '') === 'contact' ? 'text-primary bg-primary-light font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">Contact Us</a></li>
        </ul>
      </div>
      <div class="border-t border-border pt-3">
        <p class="font-label text-label-sm text-secondary-text uppercase tracking-wider mb-2 px-2">Product Categories</p>
        <ul class="flex flex-col gap-1">
          <?php foreach ($sidebarCategories as $cat): ?>
            <li>
              <a href="<?= e(url('products.php?category=' . urlencode($cat['slug']))) ?>" class="drawer-link drawer-anim-item flex items-center gap-2.5 px-3 py-2 rounded-md text-body-sm text-on-surface hover:bg-primary-light">
                <i data-lucide="<?= e($cat['icon_name']) ?>" class="w-4 h-4 text-primary"></i>
                <span><?= e($cat['name']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="border-t border-border pt-3">
        <p class="font-label text-label-sm text-secondary-text uppercase tracking-wider mb-2 px-2">Communication Services</p>
        <ul class="flex flex-col gap-1">
          <?php foreach ($sidebarServices as $srv): ?>
            <li>
              <a href="<?= e($isHome ? '#services' : url('index.php#services')) ?>" class="drawer-link drawer-anim-item flex items-center gap-2.5 px-3 py-2 rounded-md text-body-sm text-on-surface hover:bg-primary-light">
                <i data-lucide="<?= e($srv['icon_name']) ?>" class="w-4 h-4 text-primary"></i>
                <span><?= e($srv['title']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </nav>

    <footer class="p-4 border-t border-border bg-background grid grid-cols-2 gap-2.5 shrink-0">
      <a href="<?= e($waHref) ?>" target="_blank" rel="noopener noreferrer" class="drawer-link inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-full bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary font-label text-label-md transition-colors">
        <i data-lucide="message-circle" class="w-4 h-4"></i>
        <span>WhatsApp</span>
      </a>
      <a href="<?= e($isHome ? '#contact-location' : url('contact.php')) ?>" class="drawer-link inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-full bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md transition-colors">
        <i data-lucide="phone-call" class="w-4 h-4"></i>
        <span>Contact</span>
      </a>
    </footer>
  </div>
</dialog>

<script>
  window.PAWANA_CONFIG = {
    baseUrl: <?= json_encode(url()) ?>,
    apiProductsUrl: <?= json_encode(url('api/products.php')) ?>,
    whatsappNumber: <?= json_encode(preg_replace('/[^0-9]/', '', $waNumber)) ?>
  };
</script>
</body>
</html>
