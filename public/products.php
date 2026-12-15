<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Core\Paginator;
use App\Models\Category;
use App\Models\Product;
use App\Services\PublicDataService;

$layout = PublicDataService::layoutData();
extract($layout);

$activeNav = 'products';
$waNumber = $settings['whatsapp_number'] ?? '94771234567';

$q = trim((string) ($_GET['q'] ?? ''));
$catSlug = trim((string) ($_GET['category'] ?? ''));
$group = trim((string) ($_GET['group'] ?? ''));
$sort = trim((string) ($_GET['sort'] ?? 'order'));
$featuredOnly = !empty($_GET['featured']);
$newOnly = !empty($_GET['new']);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$currentCat = $catSlug !== '' ? Category::findBySlug($catSlug) : null;

$filters = [
    'q' => $q,
    'category' => $catSlug,
    'group' => $group,
    'sort' => $sort,
    'featured' => $featuredOnly,
    'new_arrival' => $newOnly,
];

$countProbe = Product::searchPublic($filters, 1, 0);
$paginator = new Paginator($countProbe['total'], $perPage, $page);
$results = Product::searchPublic($filters, $paginator->perPage, $paginator->offset);
$products = $results['items'];

$pageHeading = $currentCat ? $currentCat['name'] : ($group !== '' ? $group : 'All Products');
if ($q !== '') {
    $pageHeading = 'Search: "' . $q . '"';
}

$pageTitle = $pageHeading . ' | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = $currentCat && !empty($currentCat['description'])
    ? $currentCat['description']
    : 'Browse mobile phones, accessories, books, school stationery, and office supplies at Pawana Communication.';

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';

$buildFilterUrl = static function (array $overrides = []) use ($q, $catSlug, $group, $sort, $featuredOnly, $newOnly): string {
    $params = [
        'q' => $q,
        'category' => $catSlug,
        'group' => $group,
        'sort' => $sort !== 'order' ? $sort : '',
        'featured' => $featuredOnly ? '1' : '',
        'new' => $newOnly ? '1' : '',
    ];
    foreach ($overrides as $k => $v) {
        $params[$k] = $v;
    }
    $clean = array_filter($params, static fn($v) => $v !== '' && $v !== null);
    return url('products.php' . ($clean !== [] ? '?' . http_build_query($clean) : ''));
};
?>

<main class="flex-1 max-w-[1360px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <!-- Breadcrumb Navigation -->
  <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-body-sm text-secondary-text mb-6">
    <a href="<?= e(url()) ?>" class="hover:text-primary transition-colors">Home</a>
    <i data-lucide="chevron-right" class="w-4 h-4"></i>
    <a href="<?= e(url('products.php')) ?>" class="hover:text-primary transition-colors">Products</a>
    <?php if ($currentCat): ?>
      <i data-lucide="chevron-right" class="w-4 h-4"></i>
      <span class="text-on-surface font-medium"><?= e($currentCat['name']) ?></span>
    <?php elseif ($group !== ''): ?>
      <i data-lucide="chevron-right" class="w-4 h-4"></i>
      <span class="text-on-surface font-medium"><?= e($group) ?></span>
    <?php endif; ?>
  </nav>

  <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-gutter-lg items-start">

    <!-- Sidebar Filters -->
    <aside class="bg-surface border border-border rounded-md p-5 shadow-sm lg:sticky lg:top-28">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-headline text-title-md text-on-surface">Filter Catalogue</h2>
        <?php if ($q !== '' || $catSlug !== '' || $group !== '' || $featuredOnly || $newOnly): ?>
          <a href="<?= e(url('products.php')) ?>" class="font-label text-label-sm text-primary hover:underline">Reset</a>
        <?php endif; ?>
      </div>

      <div class="space-y-5">
        <div>
          <p class="font-label text-label-sm text-secondary-text uppercase tracking-wider mb-2.5">Categories</p>
          <ul class="space-y-1">
            <li>
              <a href="<?= e($buildFilterUrl(['category' => '', 'group' => '', 'page' => ''])) ?>"
                 class="flex items-center justify-between px-3 py-2 rounded-sm text-body-sm <?= ($catSlug === '' && $group === '') ? 'bg-primary-light text-primary font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">
                <span>All Categories</span>
              </a>
            </li>
            <?php foreach ($categories as $cat): ?>
              <li>
                <a href="<?= e($buildFilterUrl(['category' => $cat['slug'], 'group' => '', 'page' => ''])) ?>"
                   class="flex items-center justify-between px-3 py-2 rounded-sm text-body-sm <?= $catSlug === $cat['slug'] ? 'bg-primary-light text-primary font-semibold' : 'text-on-surface hover:bg-surface-subtle' ?>">
                  <span class="flex items-center gap-2">
                    <i data-lucide="<?= e($cat['icon_name']) ?>" class="w-4 h-4 shrink-0"></i>
                    <span><?= e($cat['name']) ?></span>
                  </span>
                  <span class="text-xs text-secondary-text tabular-nums"><?= (int) $cat['product_count'] ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="pt-4 border-t border-border">
          <p class="font-label text-label-sm text-secondary-text uppercase tracking-wider mb-2.5">Highlights</p>
          <div class="flex flex-col gap-2">
            <a href="<?= e($buildFilterUrl(['featured' => $featuredOnly ? '' : '1', 'page' => ''])) ?>"
               class="px-3 py-2 rounded-sm text-body-sm border <?= $featuredOnly ? 'border-primary bg-primary-light text-primary font-semibold' : 'border-border text-on-surface hover:border-primary' ?>">
              Featured Products Only
            </a>
            <a href="<?= e($buildFilterUrl(['new' => $newOnly ? '' : '1', 'page' => ''])) ?>"
               class="px-3 py-2 rounded-sm text-body-sm border <?= $newOnly ? 'border-primary bg-primary-light text-primary font-semibold' : 'border-border text-on-surface hover:border-primary' ?>">
              New Arrivals Only
            </a>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main Product Grid -->
    <div>
      <div class="bg-surface border border-border rounded-md p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 class="font-headline text-headline-md text-on-surface"><?= e($pageHeading) ?></h1>
          <p class="font-body text-body-sm text-secondary-text mt-0.5">
            Showing <span class="font-semibold text-on-surface"><?= count($products) ?></span> of <span class="font-semibold text-on-surface"><?= $paginator->total ?></span> product(s)
          </p>
        </div>

        <form method="get" action="<?= e(url('products.php')) ?>" class="flex items-center gap-2">
          <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
          <?php if ($catSlug !== ''): ?><input type="hidden" name="category" value="<?= e($catSlug) ?>"><?php endif; ?>
          <?php if ($group !== ''): ?><input type="hidden" name="group" value="<?= e($group) ?>"><?php endif; ?>
          <?php if ($featuredOnly): ?><input type="hidden" name="featured" value="1"><?php endif; ?>
          <?php if ($newOnly): ?><input type="hidden" name="new" value="1"><?php endif; ?>
          <label for="sort-select" class="font-label text-label-sm text-secondary-text">Sort:</label>
          <select id="sort-select" name="sort" onchange="this.form.submit()" class="bg-background border border-border rounded-sm py-2 pl-3 pr-8 font-body text-body-sm text-on-surface focus:border-primary focus:ring-primary">
            <option value="order" <?= $sort === 'order' ? 'selected' : '' ?>>Recommended</option>
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
          </select>
        </form>
      </div>

      <?php if (empty($products)): ?>
        <div class="bg-surface border border-border rounded-lg p-12 text-center">
          <div class="w-14 h-14 rounded-full bg-primary-light text-primary flex items-center justify-center mx-auto mb-4">
            <i data-lucide="search-x" class="w-7 h-7"></i>
          </div>
          <h2 class="font-headline text-title-lg text-on-surface">No products matched your search</h2>
          <p class="font-body text-body-md text-secondary-text max-w-md mx-auto mt-1 mb-6">
            Try clearing your search filters or inquire with our store team directly on WhatsApp if you are looking for a specific item.
          </p>
          <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="<?= e(url('products.php')) ?>" class="px-5 py-2.5 rounded-sm bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md transition-colors">
              View All Products
            </a>
            <a href="<?= e(wa_link($waNumber, "Hello Pawana Communication, I am looking for: {$q}")) ?>" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-sm bg-whatsapp hover:bg-whatsapp-dark text-on-whatsapp hover:text-on-primary font-label text-label-md transition-colors">
              Ask on WhatsApp
            </a>
          </div>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-gutter-md items-stretch">
          <?php foreach ($products as $product): ?>
            <?php require dirname(__DIR__) . '/app/Views/partials/product-card.php'; ?>
          <?php endforeach; ?>
        </div>

        <?php if ($paginator->hasPages()): ?>
          <nav aria-label="Pagination" class="mt-8 flex items-center justify-center gap-2">
            <?php if ($paginator->currentPage > 1): ?>
              <a href="<?= e($buildFilterUrl(['page' => (string) ($paginator->currentPage - 1)])) ?>" class="px-3.5 py-2 rounded-sm bg-surface border border-border text-on-surface hover:border-primary font-label text-label-md">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $paginator->totalPages; $i++): ?>
              <a href="<?= e($buildFilterUrl(['page' => (string) $i])) ?>"
                 class="w-9 h-9 rounded-sm inline-flex items-center justify-center font-label text-label-md <?= $i === $paginator->currentPage ? 'bg-primary text-on-primary' : 'bg-surface border border-border text-on-surface hover:border-primary' ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>

            <?php if ($paginator->currentPage < $paginator->totalPages): ?>
              <a href="<?= e($buildFilterUrl(['page' => (string) ($paginator->currentPage + 1)])) ?>" class="px-3.5 py-2 rounded-sm bg-surface border border-border text-on-surface hover:border-primary font-label text-label-md">Next</a>
            <?php endif; ?>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>

</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
