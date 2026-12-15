<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Paginator;
use App\Models\Category;
use App\Models\Product;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_products', admin_url('dashboard.php'));

$adminTitle = 'Product Management';
$adminActive = 'products';

$q = trim((string) ($_GET['q'] ?? ''));
$catId = (int) ($_GET['category_id'] ?? 0);
$status = (string) ($_GET['status'] ?? '');
$flag = (string) ($_GET['flag'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$filters = [
    'q' => $q,
    'category_id' => $catId ?: null,
    'status' => $status,
    'flag' => $flag,
];

$probe = Product::searchAdmin($filters, 1, 0);
$paginator = new Paginator($probe['total'], $perPage, $page);
$results = Product::searchAdmin($filters, $paginator->perPage, $paginator->offset);
$products = $results['items'];
$categories = Category::all(false);

require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
  <div>
    <p class="text-sm text-slate-500">Manage all showcase products, prices, images, and visibility flags.</p>
  </div>
  <a href="<?= e(admin_url('products/create.php')) ?>" class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
    <i data-lucide="plus" class="w-4 h-4"></i>
    <span>Add Product</span>
  </a>
</div>

<!-- Filters -->
<form method="get" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, brand, category..." class="rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary lg:col-span-2">

  <select name="category_id" class="rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
    <option value="">All Categories</option>
    <?php foreach ($categories as $cat): ?>
      <option value="<?= (int) $cat['id'] ?>" <?= $catId === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
    <option value="">All Statuses</option>
    <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Active</option>
    <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Inactive</option>
  </select>

  <div class="flex items-center gap-2">
    <select name="flag" class="flex-1 rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      <option value="">All Flags</option>
      <option value="featured" <?= $flag === 'featured' ? 'selected' : '' ?>>Featured</option>
      <option value="new" <?= $flag === 'new' ? 'selected' : '' ?>>New Arrival</option>
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg bg-deep-navy hover:bg-primary text-white text-sm font-medium transition-colors">Filter</button>
  </div>
</form>

<!-- Products Table -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
        <tr>
          <th class="px-4 py-3">Product</th>
          <th class="px-4 py-3">Category</th>
          <th class="px-4 py-3">Price</th>
          <th class="px-4 py-3 text-center">Featured</th>
          <th class="px-4 py-3 text-center">New</th>
          <th class="px-4 py-3 text-center">Active</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($products)): ?>
          <tr>
            <td colspan="7" class="px-4 py-10 text-center text-slate-500">No products found matching your criteria.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($products as $p): ?>
            <?php $img = !empty($p['main_image']) ? asset_url($p['main_image']) : asset_url('assets/images/seed/prod_smartphone.svg'); ?>
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <img src="<?= e($img) ?>" alt="" class="w-11 h-11 rounded-lg border border-slate-200 object-contain bg-slate-50 p-1 shrink-0">
                  <div class="min-w-0">
                    <div class="font-semibold text-slate-900 truncate max-w-xs"><?= e($p['name']) ?></div>
                    <div class="text-xs text-slate-500">
                      <?= e($p['brand'] ?: 'No brand') ?> &middot; Order: <?= (int) $p['display_order'] ?>
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 text-slate-700"><?= e($p['category_name']) ?></td>
              <td class="px-4 py-3 tabular-nums">
                <div class="font-semibold text-primary"><?= e(format_lkr($p['price'])) ?></div>
                <?php if (!empty($p['old_price'])): ?>
                  <div class="text-xs text-slate-400 line-through"><?= e(format_lkr($p['old_price'])) ?></div>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3 text-center">
                <button type="button"
                        data-id="<?= (int) $p['id'] ?>"
                        data-field="is_featured"
                        data-value="<?= (int) $p['is_featured'] ?>"
                        class="js-toggle-btn inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition-colors <?= $p['is_featured'] ? 'bg-orange-100 text-orange-800' : 'bg-slate-100 text-slate-500' ?>">
                  <?= $p['is_featured'] ? 'Featured' : 'Standard' ?>
                </button>
              </td>
              <td class="px-4 py-3 text-center">
                <button type="button"
                        data-id="<?= (int) $p['id'] ?>"
                        data-field="is_new_arrival"
                        data-value="<?= (int) $p['is_new_arrival'] ?>"
                        class="js-toggle-btn inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition-colors <?= $p['is_new_arrival'] ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-500' ?>">
                  <?= $p['is_new_arrival'] ? 'New' : 'No' ?>
                </button>
              </td>
              <td class="px-4 py-3 text-center">
                <button type="button"
                        data-id="<?= (int) $p['id'] ?>"
                        data-field="is_active"
                        data-value="<?= (int) $p['is_active'] ?>"
                        class="js-toggle-btn inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition-colors <?= $p['is_active'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
                  <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                </button>
              </td>
              <td class="px-4 py-3 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="<?= e(url('product-details.php?slug=' . urlencode($p['slug']))) ?>" target="_blank" rel="noopener noreferrer" title="Preview" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary hover:border-primary">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                  </a>
                  <a href="<?= e(admin_url('products/edit.php?id=' . (int) $p['id'])) ?>" title="Edit" class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary hover:border-primary">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                  </a>
                  <form method="post" action="<?= e(admin_url('products/delete.php')) ?>" class="inline confirm-delete-form" data-confirm-label="<?= e($p['name']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button type="submit" title="Delete" class="p-2 rounded-lg border border-slate-200 text-red-600 hover:bg-red-50 hover:border-red-300">
                      <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($paginator->hasPages()): ?>
    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-sm">
      <span class="text-slate-600">Page <?= $paginator->currentPage ?> of <?= $paginator->totalPages ?> (<?= $paginator->total ?> products)</span>
      <div class="flex items-center gap-1.5">
        <?php for ($i = 1; $i <= $paginator->totalPages; $i++): ?>
          <?php $pUrl = admin_url('products/index.php?' . http_build_query(['q' => $q, 'category_id' => $catId ?: '', 'status' => $status, 'flag' => $flag, 'page' => $i])); ?>
          <a href="<?= e($pUrl) ?>" class="px-3 py-1 rounded-md <?= $i === $paginator->currentPage ? 'bg-primary text-white font-semibold' : 'bg-white border border-slate-300 text-slate-700 hover:border-primary' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const csrfToken = <?= json_encode(csrf_token()) ?>;
  const toggleUrl = <?= json_encode(admin_url('products/ajax_toggle.php')) ?>;

  document.querySelectorAll('.js-toggle-btn').forEach(function (btn) {
    btn.addEventListener('click', async function () {
      const id = btn.dataset.id;
      const field = btn.dataset.field;
      const nextVal = btn.dataset.value === '1' ? 0 : 1;

      btn.disabled = true;
      try {
        const res = await fetch(toggleUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
          },
          body: JSON.stringify({ id: Number(id), field, value: nextVal })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          Swal.fire('Error', data.error || 'Could not update product flag.', 'error');
          return;
        }
        btn.dataset.value = String(nextVal);
        if (field === 'is_featured') {
          btn.textContent = nextVal ? 'Featured' : 'Standard';
          btn.className = 'js-toggle-btn inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition-colors ' + (nextVal ? 'bg-orange-100 text-orange-800' : 'bg-slate-100 text-slate-500');
        } else if (field === 'is_new_arrival') {
          btn.textContent = nextVal ? 'New' : 'No';
          btn.className = 'js-toggle-btn inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition-colors ' + (nextVal ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-500');
        } else {
          btn.textContent = nextVal ? 'Active' : 'Inactive';
          btn.className = 'js-toggle-btn inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition-colors ' + (nextVal ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600');
        }
      } catch (err) {
        Swal.fire('Error', 'Network error while updating.', 'error');
      } finally {
        btn.disabled = false;
      }
    });
  });
});
</script>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
