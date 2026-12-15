<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(false);

use App\Services\PublicDataService;

http_response_code(404);
$layout = PublicDataService::layoutData();
extract($layout);

$activeNav = '';
$pageTitle = 'Page Not Found (404) | ' . ($settings['business_full_name'] ?? 'Pawana Communication');
$pageDescription = 'The page you requested could not be found.';

require dirname(__DIR__) . '/app/Views/partials/head.php';
require dirname(__DIR__) . '/app/Views/partials/header.php';
?>

<main class="flex-1 max-w-[960px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-16 flex items-center justify-center">
  <div class="bg-surface border border-border rounded-lg p-8 sm:p-12 shadow-sm text-center max-w-lg w-full">
    <div class="w-16 h-16 rounded-2xl bg-primary-light text-primary flex items-center justify-center mx-auto mb-5 font-display text-2xl font-bold">
      404
    </div>
    <h1 class="font-headline text-headline-lg text-deep-navy">Page Not Found</h1>
    <p class="font-body text-body-md text-secondary-text mt-2 mb-6">
      Sorry, the page or product you are looking for might have been moved or is no longer available.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-3">
      <a href="<?= e(url()) ?>" class="px-5 py-2.5 rounded-sm bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md transition-colors">
        Back to Homepage
      </a>
      <a href="<?= e(url('products.php')) ?>" class="px-5 py-2.5 rounded-sm bg-surface border border-border-strong hover:bg-surface-subtle text-on-surface font-label text-label-md transition-colors">
        Browse Products
      </a>
    </div>
  </div>
</main>

<?php require dirname(__DIR__) . '/app/Views/partials/footer.php'; ?>
