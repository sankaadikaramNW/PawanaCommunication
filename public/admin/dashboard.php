<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;

$adminUser = Auth::requireAuth(admin_url('login.php'));
$adminTitle = 'Dashboard';
$adminActive = 'dashboard';

$prodCounts = Product::counts();
$totalCategories = Category::countTotal();
$activeCategories = Category::countActive();
$activePromos = Banner::countActive();
$totalServices = Service::countTotal();
$recentLogs = ActivityLog::recent(8);
$chartCatData = Product::countByCategoryChart();

$catLabels = array_column($chartCatData, 'name');
$catValues = array_map('intval', array_column($chartCatData, 'total'));

require dirname(__DIR__, 2) . '/app/Views/admin/layout_top.php';
?>

<!-- Summary Metrics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Products</span>
      <span class="w-9 h-9 rounded-lg bg-primary-light text-primary flex items-center justify-center"><i data-lucide="package" class="w-4 h-4"></i></span>
    </div>
    <div class="mt-3 text-3xl font-display font-bold text-slate-900 tabular-nums"><?= $prodCounts['total'] ?></div>
    <p class="text-xs text-slate-500 mt-1"><?= $prodCounts['featured'] ?> featured &middot; <?= $prodCounts['new_arrivals'] ?> new</p>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Products</span>
      <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-4 h-4"></i></span>
    </div>
    <div class="mt-3 text-3xl font-display font-bold text-slate-900 tabular-nums"><?= $prodCounts['active'] ?></div>
    <p class="text-xs text-slate-500 mt-1">Visible on public catalogue</p>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Categories</span>
      <span class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center"><i data-lucide="folder-tree" class="w-4 h-4"></i></span>
    </div>
    <div class="mt-3 text-3xl font-display font-bold text-slate-900 tabular-nums"><?= $totalCategories ?></div>
    <p class="text-xs text-slate-500 mt-1"><?= $activeCategories ?> active categories</p>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Promos</span>
      <span class="w-9 h-9 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center"><i data-lucide="megaphone" class="w-4 h-4"></i></span>
    </div>
    <div class="mt-3 text-3xl font-display font-bold text-slate-900 tabular-nums"><?= $activePromos ?></div>
    <p class="text-xs text-slate-500 mt-1">Currently scheduled &amp; live</p>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between">
      <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Services</span>
      <span class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center"><i data-lucide="printer" class="w-4 h-4"></i></span>
    </div>
    <div class="mt-3 text-3xl font-display font-bold text-slate-900 tabular-nums"><?= $totalServices ?></div>
    <p class="text-xs text-slate-500 mt-1">Communication services</p>
  </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm mb-8">
  <h2 class="font-display font-semibold text-base text-slate-900 mb-4">Quick Actions</h2>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
    <?php if (Auth::hasPermission('manage_products')): ?>
      <a href="<?= e(admin_url('products/create.php')) ?>" class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 hover:border-primary hover:bg-primary-light/60 text-sm font-medium text-slate-800 transition-colors">
        <i data-lucide="plus-circle" class="w-4 h-4 text-primary shrink-0"></i>
        <span>Add Product</span>
      </a>
    <?php endif; ?>
    <?php if (Auth::hasPermission('manage_categories')): ?>
      <a href="<?= e(admin_url('categories/index.php')) ?>" class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 hover:border-primary hover:bg-primary-light/60 text-sm font-medium text-slate-800 transition-colors">
        <i data-lucide="folder-plus" class="w-4 h-4 text-primary shrink-0"></i>
        <span>Add Category</span>
      </a>
    <?php endif; ?>
    <?php if (Auth::hasPermission('manage_banners')): ?>
      <a href="<?= e(admin_url('banners/index.php')) ?>" class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 hover:border-primary hover:bg-primary-light/60 text-sm font-medium text-slate-800 transition-colors">
        <i data-lucide="image-plus" class="w-4 h-4 text-primary shrink-0"></i>
        <span>Add Promotion</span>
      </a>
    <?php endif; ?>
    <?php if (Auth::hasPermission('manage_services')): ?>
      <a href="<?= e(admin_url('services/index.php')) ?>" class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 hover:border-primary hover:bg-primary-light/60 text-sm font-medium text-slate-800 transition-colors">
        <i data-lucide="wrench" class="w-4 h-4 text-primary shrink-0"></i>
        <span>Manage Services</span>
      </a>
    <?php endif; ?>
    <?php if (Auth::hasPermission('manage_settings')): ?>
      <a href="<?= e(admin_url('settings/index.php')) ?>" class="flex items-center gap-2.5 p-3 rounded-lg border border-slate-200 hover:border-primary hover:bg-primary-light/60 text-sm font-medium text-slate-800 transition-colors">
        <i data-lucide="sliders" class="w-4 h-4 text-primary shrink-0"></i>
        <span>Website Info</span>
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- Analytics Charts + Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
  <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="font-display font-semibold text-base text-slate-900 mb-4">Products per Category</h2>
    <div class="h-72">
      <canvas id="categoryChart"></canvas>
    </div>
  </div>

  <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="font-display font-semibold text-base text-slate-900 mb-4">Catalogue Status Breakdown</h2>
    <div class="h-72 flex items-center justify-center">
      <canvas id="statusChart"></canvas>
    </div>
  </div>

  <div class="lg:col-span-12 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Recent Administrative Activities</h2>
      <?php if (Auth::hasPermission('view_activity_logs')): ?>
        <a href="<?= e(admin_url('activity-logs/index.php')) ?>" class="text-xs font-semibold text-primary hover:underline">View All Logs</a>
      <?php endif; ?>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
          <tr>
            <th class="py-2.5 pr-4">Date &amp; Time</th>
            <th class="py-2.5 pr-4">Administrator</th>
            <th class="py-2.5 pr-4">Action</th>
            <th class="py-2.5">Description</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (empty($recentLogs)): ?>
            <tr><td colspan="4" class="py-6 text-center text-slate-500">No recent activities recorded.</td></tr>
          <?php else: ?>
            <?php foreach ($recentLogs as $log): ?>
              <tr>
                <td class="py-2.5 pr-4 whitespace-nowrap text-slate-500 tabular-nums"><?= e($log['created_at']) ?></td>
                <td class="py-2.5 pr-4 font-medium text-slate-800"><?= e($log['admin_name']) ?></td>
                <td class="py-2.5 pr-4">
                  <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700"><?= e($log['action_type']) ?></span>
                </td>
                <td class="py-2.5 text-slate-600"><?= e($log['description']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const ctxCat = document.getElementById('categoryChart');
  if (ctxCat && window.Chart) {
    new Chart(ctxCat, {
      type: 'bar',
      data: {
        labels: <?= json_encode($catLabels) ?>,
        datasets: [{
          label: 'Products',
          data: <?= json_encode($catValues) ?>,
          backgroundColor: '#0755F5',
          borderRadius: 6,
          maxBarThickness: 38
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  const ctxStatus = document.getElementById('statusChart');
  if (ctxStatus && window.Chart) {
    new Chart(ctxStatus, {
      type: 'doughnut',
      data: {
        labels: ['Active Products', 'Inactive Products', 'Featured', 'New Arrivals'],
        datasets: [{
          data: [
            <?= $prodCounts['active'] ?>,
            <?= max(0, $prodCounts['total'] - $prodCounts['active']) ?>,
            <?= $prodCounts['featured'] ?>,
            <?= $prodCounts['new_arrivals'] ?>
          ],
          backgroundColor: ['#0755F5', '#CBD5E1', '#F97316', '#25D366'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        cutout: '62%'
      }
    });
  }
});
</script>

<?php require dirname(__DIR__, 2) . '/app/Views/admin/layout_bottom.php'; ?>
