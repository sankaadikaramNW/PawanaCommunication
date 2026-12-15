<?php
declare(strict_types=1);

/**
 * Brand Intro Overlay — Digital Particle 3D Logo Reveal
 * Runs once per session on homepage if enabled in CMS settings.
 */
$introEnabled = ($settings['intro_animation_enabled'] ?? '1') === '1';
if (!empty($showBrandIntro) && $introEnabled):
    $businessFull = $settings['business_full_name'] ?? 'Pawana Communication';
    $introLogoSrc = asset_url('assets/images/pawana-3d-logo.png');
?>
<div id="pawana-intro-overlay"
     data-logo-src="<?= e($introLogoSrc) ?>"
     aria-hidden="true"
     class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden select-none intro-studio-bg"
     style="display: none;">

  <!-- GPU WebGL / Canvas 2D Digital Particle Field -->
  <canvas id="intro-particle-canvas" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>

  <!-- Subtle Ambient Holographic Lighting -->
  <div id="intro-glow" class="absolute w-[340px] h-[340px] sm:w-[520px] sm:h-[520px] rounded-full bg-primary/20 blur-3xl pointer-events-none opacity-0"></div>

  <!-- 3D Parallax Logo Reveal Stage -->
  <div id="intro-logo-stage" class="relative z-10 flex items-center justify-center w-[min(92vw,760px)] aspect-[16/9] pointer-events-none">
    <!-- Subtle expanding holographic ring pulse -->
    <div id="intro-energy-ring" class="absolute w-[52%] aspect-square rounded-full border border-sky-400/50 shadow-[0_0_40px_rgba(7,85,245,0.45)] opacity-0 scale-75"></div>

    <!-- Exact Original 3D Logo (transparent PNG cutout, zero rectangular border) -->
    <div id="intro-logo-mask" class="relative w-full h-full flex items-center justify-center">
      <img id="intro-logo-img"
           src="<?= e($introLogoSrc) ?>"
           alt="<?= e($businessFull) ?>"
           class="w-full h-full object-contain opacity-0 will-change-transform select-none drop-shadow-[0_12px_32px_rgba(7,85,245,0.28)]"
           draggable="false">

      <!-- Metallic specular sheen clipped strictly to logo alpha silhouette -->
      <div class="absolute inset-0 overflow-hidden pointer-events-none"
           style="-webkit-mask-image: url('<?= e($introLogoSrc) ?>'); -webkit-mask-size: contain; -webkit-mask-position: center; -webkit-mask-repeat: no-repeat; mask-image: url('<?= e($introLogoSrc) ?>'); mask-size: contain; mask-position: center; mask-repeat: no-repeat;">
        <div id="intro-logo-sheen" class="absolute inset-y-0 -left-1/3 w-1/3 bg-gradient-to-r from-transparent via-white/30 to-transparent -skew-x-12 opacity-0"></div>
      </div>
    </div>

    <!-- Digital Energy Scanning Beam -->
    <div id="intro-scan-beam" class="absolute left-[18%] right-[18%] h-[3px] rounded-full opacity-0 pointer-events-none intro-scan-line"></div>
  </div>

  <!-- Minimalist Bottom Bar: Subtle Progress + Skip Intro -->
  <div class="absolute bottom-7 inset-x-0 px-6 sm:px-10 z-20 flex items-center justify-between max-w-[1360px] mx-auto">
    <div class="flex items-center gap-3 opacity-80">
      <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
      <div class="w-28 sm:w-40 h-[2px] bg-white/15 rounded-full overflow-hidden">
        <div id="intro-progress-bar" class="h-full w-0 bg-gradient-to-r from-primary via-sky-400 to-white rounded-full"></div>
      </div>
    </div>

    <button type="button"
            id="skip-intro-btn"
            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-slate-200 hover:text-white text-xs font-label backdrop-blur-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400">
      <span>Skip Intro</span>
      <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
    </button>
  </div>
</div>
<script>
  (function () {
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var seen = false;
    try { seen = sessionStorage.getItem('pawana_intro_seen') === '1'; } catch (e) {}
    var forceReplay = window.location.search.indexOf('replay_intro=1') !== -1;
    var el = document.getElementById('pawana-intro-overlay');
    if (el && !reduced && (!seen || forceReplay)) {
      el.style.display = 'flex';
    }
  })();
</script>
<?php endif; ?>
