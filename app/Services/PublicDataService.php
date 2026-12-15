<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\AboutContent;
use App\Models\Banner;
use App\Models\BusinessBenefit;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;

class PublicDataService
{
    public static function layoutData(): array
    {
        return [
            'settings' => WebsiteSetting::allAssoc(),
            'categories' => Category::all(true),
            'sidebarCategories' => Category::sidebarCategories(),
            'sidebarServices' => Service::sidebarServices(),
            'socialLinks' => SocialLink::active(),
        ];
    }

    public static function homepageData(): array
    {
        return array_merge(self::layoutData(), [
            'heroSlides' => HeroSlide::active(),
            'benefits' => BusinessBenefit::active(),
            'homeCategories' => Category::homeCategories(),
            'categoryGroups' => Category::groups(),
            'featuredProducts' => Product::featuredForHome(10),
            'banners' => Banner::activeForPublic(),
            'services' => Service::active(),
            'about' => AboutContent::getActive(),
        ]);
    }

    public static function formatProductForJson(array $p, string $waNumber): array
    {
        $stock = stock_label($p['stock_status'] ?? 'in_stock');
        $priceFormatted = format_lkr($p['price']);
        $oldPriceFormatted = !empty($p['old_price']) && (float) $p['old_price'] > (float) $p['price']
            ? format_lkr($p['old_price'])
            : '';
        $specs = [];
        if (!empty($p['specifications'])) {
            $decoded = json_decode((string) $p['specifications'], true);
            if (is_array($decoded)) {
                $specs = $decoded;
            }
        }
        $img = !empty($p['main_image']) ? asset_url($p['main_image']) : asset_url('assets/images/seed/prod_smartphone.svg');
        $detailUrl = url('product-details.php?slug=' . urlencode($p['slug']));
        $waUrl = wa_link($waNumber, "Hello Pawana Communication, I would like to check availability for {$p['name']} ({$priceFormatted}).");

        return [
            'id' => (int) $p['id'],
            'name' => $p['name'],
            'slug' => $p['slug'],
            'brand' => $p['brand'] ?? '',
            'category_name' => $p['category_name'] ?? '',
            'category_slug' => $p['category_slug'] ?? '',
            'short_description' => $p['short_description'] ?? '',
            'description' => $p['description'] ?? '',
            'specifications_list' => $specs,
            'image_url' => $img,
            'price' => (float) $p['price'],
            'price_formatted' => $priceFormatted,
            'old_price_formatted' => $oldPriceFormatted,
            'stock_status' => $p['stock_status'],
            'stock_label' => $stock['label'],
            'stock_class' => $stock['class'],
            'is_featured' => (bool) $p['is_featured'],
            'is_new_arrival' => (bool) $p['is_new_arrival'],
            'detail_url' => $detailUrl,
            'whatsapp_url' => $waUrl,
        ];
    }

    public static function productDetailsData(string $slug): ?array
    {
        $product = Product::findBySlugPublic($slug);
        if (!$product) {
            return null;
        }
        $gallery = ProductImage::forProduct((int) $product['id']);
        $related = Product::related((int) $product['category_id'], (int) $product['id'], 4);
        return [
            'product' => $product,
            'gallery' => $gallery,
            'related' => $related,
        ];
    }
}
