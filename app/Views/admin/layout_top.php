<?php
declare(strict_types=1);

use App\Core\Auth;

/**
 * Shared Admin Layout Header & Responsive Sidebar
 * Expected: $adminUser, $adminTitle, $adminActive
 */
$adminTitle = $adminTitle ?? 'Admin Panel';
$adminActive = $adminActive ?? 'dashboard';
$flashSuccess = get_flash('success');
$flashError = get_flash('error');

$navItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => admin_url('dashboard.php'), 'icon' => 'layout-dashboard', 'perm' => null],
    ['key' => 'products', 'label' => 'Products', 'url' => admin_url('products/index.php'), 'icon' => 'package', 'perm' => 'manage_products'],
    ['key' => 'categories', 'label' => 'Categories', 'url' => admin_url('categories/index.php'), 'icon' => 'folder-tree', 'perm' => 'manage_categories'],
    ['key' => 'hero-slides', 'label' => 'Hero Slider', 'url' => admin_url('hero-slides/index.php'), 'icon' => 'images', 'perm' => 'manage_hero_slides'],
    ['key' => 'banners', 'label' => 'Promo Banners', 'url' => admin_url('banners/index.php'), 'icon' => 'megaphone', 'perm' => 'manage_banners'],
    ['key' => 'services', 'label' => 'Services', 'url' => admin_url('services/index.php'), 'icon' => 'printer', 'perm' => 'manage_services'],
    ['key' => 'homepage', 'label' => 'Homepage & About', 'url' => admin_url('homepage/index.php'), 'icon' => 'home', 'perm' => 'manage_homepage'],
    ['key' => 'settings', 'label' => 'Website Settings', 'url' => admin_url('settings/index.php'), 'icon' => 'settings', 'perm' => 'manage_settings'],
    ['key' => 'users', 'label' => 'Admin Users', 'url' => admin_url('users/index.php'), 'icon' => 'users', 'perm' => 'manage_users'],
    ['key' => 'activity-logs', 'label' => 'Activity Logs', 'url' => admin_url('activity-logs/index.php'), 'icon' => 'shield-check', 'perm' => 'view_activity_logs'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?> — Pawana CMS</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script>
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary': '#0755F5',
            'primary-hover': '#0046D6',
            'primary-light': '#EFF5FF',
            'deep-navy': '#0F172A',
            'background': '#F8FAFC',
            'whatsapp': '#25D366',
            'promo-orange': '#F97316',
          },
          fontFamily: {
            'display': ['"Poppins"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
          }
        }
      }
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
</head>
<body class="bg-background text-slate-900 font-body antialiased">

<div class="min-h-screen flex">
  <!-- Mobile Sidebar Backdrop -->
  <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

  <!-- Sidebar -->
  <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-deep-navy text-slate-100 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 shrink-0">
    <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
      <a href="<?= e(admin_url('dashboard.php')) ?>" class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center text-white font-display font-bold">P</div>
        <div class="leading-none">
          <div class="font-display font-bold text-white text-sm tracking-wide">PAWANA</div>
          <div class="text-[11px] text-slate-400 tracking-widest uppercase mt-0.5">CMS Admin</div>
        </div>
      </a>
      <button type="button" id="admin-sidebar-close" class="lg:hidden text-slate-400 hover:text-white p-1" aria-label="Close sidebar">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
      <?php foreach ($navItems as $item): ?>
        <?php if ($item['perm'] !== null && !Auth::hasPermission($item['perm'])) continue; ?>
        <?php $isCurrent = ($adminActive === $item['key']); ?>
        <a href="<?= e($item['url']) ?>"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?= $isCurrent ? 'bg-primary text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
          <i data-lucide="<?= e($item['icon']) ?>" class="w-4 h-4 shrink-0"></i>
          <span><?= e($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="p-4 border-t border-slate-800 space-y-2">
      <a href="<?= e(url()) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-medium text-slate-200 transition-colors">
        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        <span>View Public Website</span>
      </a>
      <form method="post" action="<?= e(admin_url('logout.php')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg border border-slate-700 hover:bg-red-500/15 hover:border-red-500/40 hover:text-red-300 text-xs font-medium text-slate-300 transition-colors">
          <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
          <span>Sign Out</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content Column -->
  <div class="flex-1 flex flex-col min-w-0">
    <!-- Top Header -->
    <header class="bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div class="flex items-center gap-3">
        <button type="button" id="admin-sidebar-open" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100" aria-label="Open menu">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <h1 class="font-display font-bold text-lg sm:text-xl text-deep-navy truncate"><?= e($adminTitle) ?></h1>
      </div>
      <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
          <div class="text-sm font-semibold text-slate-800"><?= e($adminUser['full_name']) ?></div>
          <div class="text-xs text-slate-500"><?= e($adminUser['role_name']) ?></div>
        </div>
        <div class="w-9 h-9 rounded-full bg-primary-light text-primary font-display font-bold flex items-center justify-center text-sm">
          <?= e(strtoupper(mb_substr($adminUser['full_name'], 0, 1))) ?>
        </div>
      </div>
    </header>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
      <?php if ($flashSuccess): ?>
        <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm flex items-center justify-between gap-3">
          <span class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i><span><?= e($flashSuccess) ?></span></span>
          <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
      <?php endif; ?>

      <?php if ($flashError): ?>
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm flex items-center justify-between gap-3">
          <span class="flex items-center gap-2"><i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i><span><?= e($flashError) ?></span></span>
          <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
      <?php endif; ?>
