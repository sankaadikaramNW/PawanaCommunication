<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Database;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_products', admin_url('dashboard.php'));

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$product = $id > 0 ? Product::find($id) : null;
if (!$product) {
    flash('error', 'Product not found.');
    redirect(admin_url('products/index.php'));
}

$categories = Category::all(false);
$gallery = ProductImage::forProduct($id);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid security token. Please try again.';
    } elseif (!empty($_POST['delete_gallery_id'])) {
        $galId = (int) $_POST['delete_gallery_id'];
        $galItem = ProductImage::find($galId);
        if ($galItem && (int) $galItem['product_id'] === $id) {
            ProductImage::delete($galId);
            Uploader::deleteUploadedFile($galItem['image_path']);
            ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'product_update', 'product', $id, "Removed gallery image from '{$product['name']}'.");
            flash('success', 'Gallery image removed.');
        }
        redirect(admin_url('products/edit.php?id=' . $id));
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $brand = trim((string) ($_POST['brand'] ?? ''));
        $shortDesc = trim((string) ($_POST['short_description'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $specsRaw = trim((string) ($_POST['specifications_text'] ?? ''));
        $price = trim((string) ($_POST['price'] ?? '0'));
        $oldPrice = trim((string) ($_POST['old_price'] ?? ''));
        $stockStatus = (string) ($_POST['stock_status'] ?? 'in_stock');
        $displayOrder = (int) ($_POST['display_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isNew = isset($_POST['is_new_arrival']) ? 1 : 0;
        $seoTitle = trim((string) ($_POST['seo_title'] ?? ''));
        $seoDesc = trim((string) ($_POST['seo_description'] ?? ''));

        $v = (new Validator())
            ->required('name', $name, 'Product Name')
            ->maxLength('name', $name, 180, 'Product Name')
            ->required('category_id', $categoryId > 0 ? (string) $categoryId : '', 'Category')
            ->numeric('price', $price, 'Price', 0)
            ->numeric('old_price', $oldPrice, 'Old Price', 0)
            ->inList('stock_status', $stockStatus, ['in_stock', 'limited', 'out_of_stock', 'pre_order'], 'Stock Status');

        if ($v->fails()) {
            $errors = array_values($v->errors());
        } else {
            $mainImagePath = $product['main_image'];
            $newUpload = null;
            if (!empty($_FILES['main_image']['name'])) {
                try {
                    $newUpload = Uploader::uploadImage($_FILES['main_image'], 'products');
                    $mainImagePath = $newUpload;
                } catch (\Throwable $e) {
                    $errors[] = 'Main image: ' . $e->getMessage();
                }
            }

            if ($errors === []) {
                $specsArray = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $specsRaw) ?: [])));
                $baseSlug = slugify($slugInput !== '' ? $slugInput : $name);
                $slug = Product::uniqueSlug($baseSlug, $id);

                try {
                    Database::transaction(static function () use (
                        $id, $categoryId, $name, $slug, $brand, $shortDesc, $description, $specsArray,
                        $mainImagePath, $price, $oldPrice, $stockStatus, $isActive, $isFeatured,
                        $isNew, $displayOrder, $seoTitle, $seoDesc
                    ): void {
                        Product::update($id, [
                            'category_id' => $categoryId,
                            'name' => $name,
                            'slug' => $slug,
                            'brand' => $brand !== '' ? $brand : null,
                            'short_description' => $shortDesc !== '' ? $shortDesc : null,
                            'description' => $description !== '' ? $description : null,
                            'specifications' => json_encode($specsArray, JSON_UNESCAPED_UNICODE),
                            'main_image' => $mainImagePath,
                            'price' => $price,
                            'old_price' => $oldPrice !== '' ? $oldPrice : null,
                            'stock_status' => $stockStatus,
                            'is_active' => $isActive,
                            'is_featured' => $isFeatured,
                            'is_new_arrival' => $isNew,
                            'display_order' => $displayOrder,
                            'seo_title' => $seoTitle !== '' ? $seoTitle : null,
                            'seo_description' => $seoDesc !== '' ? $seoDesc : null,
                        ]);

                        if (!empty($_FILES['gallery_images']['name'][0])) {
                            $count = count($_FILES['gallery_images']['name']);
                            for ($i = 0; $i < $count; $i++) {
                                if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                                    continue;
                                }
                                $file = [
                                    'name' => $_FILES['gallery_images']['name'][$i],
                                    'type' => $_FILES['gallery_images']['type'][$i],
                                    'tmp_name' => $_FILES['gallery_images']['tmp_name'][$i],
                                    'error' => $_FILES['gallery_images']['error'][$i],
                                    'size' => $_FILES['gallery_images']['size'][$i],
                                ];
                                $gPath = Uploader::uploadImage($file, 'products');
                                ProductImage::add($id, $gPath, $name, $i + 1);
                            }
                        }
                    });

                    if ($newUpload && $product['main_image'] && $newUpload !== $product['main_image']) {
                        Uploader::deleteUploadedFile($product['main_image']);
                    }

                    ActivityLog::record(
                        (int) $adminUser['id'],
                        $adminUser['full_name'],
                        'product_update',
                        'product',
                        $id,
                        "Updated product '{$name}'."
                    );
                    flash('success', "Product '{$name}' updated successfully.");
                    redirect(admin_url('products/edit.php?id=' . $id));
                } catch (\Throwable $e) {
                    if ($newUpload) {
                        Uploader::deleteUploadedFile($newUpload);
                    }
                    $errors[] = 'Failed to update product: ' . $e->getMessage();
                }
            }
        }
    }
}

$specsDecoded = json_decode((string) ($product['specifications'] ?? '[]'), true);
$specsText = is_array($specsDecoded) ? implode("\n", $specsDecoded) : '';

$adminTitle = 'Edit Product';
$adminActive = 'products';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="mb-6 flex items-center justify-between">
  <a href="<?= e(admin_url('products/index.php')) ?>" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-primary">
    <i data-lucide="arrow-left" class="w-4 h-4"></i>
    <span>Back to Products</span>
  </a>
  <a href="<?= e(url('product-details.php?slug=' . urlencode($product['slug']))) ?>" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-primary hover:underline inline-flex items-center gap-1">
    <span>View Live Page</span>
    <i data-lucide="external-link" class="w-4 h-4"></i>
  </a>
</div>

<?php if ($errors !== []): ?>
  <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 space-y-1">
    <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
  </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?>">

  <div class="lg:col-span-8 space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Product Information</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium text-slate-700 mb-1">Product Name *</label>
          <input type="text" name="name" value="<?= e($product['name']) ?>" required class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">URL Slug</label>
          <input type="text" name="slug" value="<?= e($product['slug']) ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Brand</label>
          <input type="text" name="brand" value="<?= e($product['brand'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Category *</label>
          <select name="category_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['id'] ?>" <?= (int) $product['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Stock Status</label>
          <select name="stock_status" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
            <?php foreach (['in_stock' => 'In Stock', 'limited' => 'Limited Stock', 'pre_order' => 'Pre-Order', 'out_of_stock' => 'Out of Stock'] as $val => $lbl): ?>
              <option value="<?= e($val) ?>" <?= $product['stock_status'] === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Short Summary</label>
        <input type="text" name="short_description" value="<?= e($product['short_description'] ?? '') ?>" maxlength="320" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Full Description</label>
        <textarea name="description" rows="4" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary"><?= e($product['description'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Specifications (one per line)</label>
        <textarea name="specifications_text" rows="4" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary"><?= e($specsText) ?></textarea>
      </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">SEO Metadata</h2>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">SEO Title</label>
        <input type="text" name="seo_title" value="<?= e($product['seo_title'] ?? '') ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">SEO Meta Description</label>
        <textarea name="seo_description" rows="2" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary"><?= e($product['seo_description'] ?? '') ?></textarea>
      </div>
    </div>
  </div>

  <div class="lg:col-span-4 space-y-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Pricing &amp; Visibility</h2>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Display Price (LKR) *</label>
        <input type="number" step="0.01" min="0" name="price" value="<?= e((string) $product['price']) ?>" required class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Old Price (optional)</label>
        <input type="number" step="0.01" min="0" name="old_price" value="<?= e((string) ($product['old_price'] ?? '')) ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Display Order</label>
        <input type="number" min="0" name="display_order" value="<?= (int) $product['display_order'] ?>" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary focus:ring-primary">
      </div>

      <div class="space-y-2.5 pt-2">
        <label class="flex items-center gap-2.5 text-sm text-slate-700">
          <input type="checkbox" name="is_active" value="1" <?= $product['is_active'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
          <span>Active (visible on website)</span>
        </label>
        <label class="flex items-center gap-2.5 text-sm text-slate-700">
          <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
          <span>Featured on Homepage</span>
        </label>
        <label class="flex items-center gap-2.5 text-sm text-slate-700">
          <input type="checkbox" name="is_new_arrival" value="1" <?= $product['is_new_arrival'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
          <span>Mark as New Arrival</span>
        </label>
      </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
      <h2 class="font-display font-semibold text-base text-slate-900">Main &amp; Gallery Images</h2>
      <?php if (!empty($product['main_image'])): ?>
        <img src="<?= e(asset_url($product['main_image'])) ?>" alt="" class="w-32 h-32 object-contain rounded-lg border border-slate-200 bg-slate-50 p-2">
      <?php endif; ?>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Replace Main Image</label>
        <input type="file" name="main_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-primary-light file:text-primary file:font-semibold">
      </div>
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Add Gallery Images</label>
        <input type="file" name="gallery_images[]" multiple accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold">
      </div>

      <?php if (!empty($gallery)): ?>
        <div class="grid grid-cols-3 gap-2 pt-2">
          <?php foreach ($gallery as $g): ?>
            <div class="relative border border-slate-200 rounded-lg p-1 bg-slate-50">
              <img src="<?= e(asset_url($g['image_path'])) ?>" alt="" class="w-full aspect-square object-contain">
              <button type="submit" name="delete_gallery_id" value="<?= (int) $g['id'] ?>" title="Remove image" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-600 text-white text-xs flex items-center justify-center shadow hover:bg-red-700">&times;</button>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-3 px-5 rounded-xl text-sm shadow-sm transition-colors">
      Save Changes
    </button>
  </div>
</form>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
