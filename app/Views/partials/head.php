<?php
declare(strict_types=1);

/**
 * Shared Public Head Partial
 * Expected optional variables: $pageTitle, $pageDescription, $settings
 */
$siteTitle = $pageTitle ?? ($settings['seo_default_title'] ?? 'Pawana Communication — Mobile Phones, Accessories, Books, Stationery & Services');
$siteDesc = $pageDescription ?? ($settings['seo_default_description'] ?? 'Pawana Communication is your trusted Sri Lankan retail and communication hub.');
$favicon = !empty($settings['favicon_path']) ? asset_url($settings['favicon_path']) : '';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($siteTitle) ?></title>
  <meta name="description" content="<?= e($siteDesc) ?>">
  <meta property="og:title" content="<?= e($siteTitle) ?>">
  <meta property="og:description" content="<?= e($siteDesc) ?>">
  <meta property="og:type" content="website">
  <?php if ($favicon !== ''): ?>
    <link rel="icon" href="<?= e($favicon) ?>">
  <?php endif; ?>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#0755F5',
            'on-primary': '#FFFFFF',
            'primary-hover': '#0046D6',
            'primary-light': '#EFF5FF',
            'on-primary-light': '#00277F',
            'deep-navy': '#0F172A',
            'on-deep-navy': '#F8FAFC',
            'surface': '#FFFFFF',
            'on-surface': '#111827',
            'background': '#F8FAFC',
            'on-background': '#111827',
            'surface-subtle': '#F1F5F9',
            'on-surface-subtle': '#475569',
            'secondary-text': '#64748B',
            'border': '#E5E7EB',
            'border-strong': '#CBD5E1',
            'whatsapp': '#25D366',
            'on-whatsapp': '#0F172A',
            'whatsapp-dark': '#128C7E',
            'on-whatsapp-dark': '#FFFFFF',
            'promo-orange': '#F97316',
            'on-promo-orange': '#111827',
            'promo-tint': '#FFF7ED',
            'on-promo-tint': '#9A3412',
            'warm-neutral': '#F5F3EF',
            'on-warm-neutral': '#111827',
            'success-tint': '#ECFDF5',
            'on-success-tint': '#065F46',
            'info-tint': '#EFF6FF',
            'on-info-tint': '#1E40AF',
            'purple-tint': '#F5F3FF',
            'on-purple-tint': '#5B21B6',
          },
          borderRadius: {
            'sm': '8px',
            'DEFAULT': '10px',
            'md': '12px',
            'lg': '14px',
            'xl': '16px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section': '48px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Poppins"', 'sans-serif'],
            'headline': ['"Poppins"', 'sans-serif'],
            'title': ['"Inter"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['42px', { lineHeight: '50px', letterSpacing: '-0.75px', fontWeight: '700' }],
            'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.3px', fontWeight: '700' }],
            'headline-md': ['22px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '19px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '280ms',
            'surface-exit': '180ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
            'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
          },
        },
      },
    };
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/public.css')) ?>">

  <script defer src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <?php if (!empty($showBrandIntro) && (($settings['intro_animation_enabled'] ?? '1') === '1')): ?>
    <script defer src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
    <script defer src="<?= e(asset_url('assets/js/intro-particles.js')) ?>"></script>
  <?php endif; ?>
  <script defer src="<?= e(asset_url('assets/js/public.js')) ?>"></script>
</head>
<body class="bg-background text-on-background font-body antialiased selection:bg-primary-light selection:text-primary overflow-x-hidden">
