<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Validator;

if (Auth::check()) {
    redirect(admin_url('dashboard.php'));
}

$error = get_flash('error');
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $error = 'Security token expired or invalid. Please refresh and try again.';
    } else {
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $v = (new Validator())
            ->required('identifier', $identifier, 'Username or Email')
            ->required('password', $password, 'Password');

        if ($v->fails()) {
            $error = $v->firstError();
        } else {
            $res = Auth::attempt($identifier, $password);
            if ($res['ok']) {
                flash('success', 'Welcome back, ' . $res['admin']['full_name'] . '.');
                redirect(admin_url('dashboard.php'));
            }
            $error = $res['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Pawana Communication</title>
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
          },
          fontFamily: {
            'display': ['"Poppins"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
          }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 font-body">

  <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="bg-deep-navy px-8 py-7 text-white flex items-center gap-3.5">
      <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M7 19V5H13.5C16.2614 5 18.5 7.23858 18.5 10C18.5 12.7614 16.2614 15 13.5 15H10.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </div>
      <div>
        <h1 class="font-display font-bold text-lg tracking-tight">PAWANA COMMUNICATION</h1>
        <p class="text-xs text-slate-300">CMS Administration Portal</p>
      </div>
    </div>

    <div class="p-8">
      <h2 class="font-display font-bold text-xl text-slate-900 mb-1">Administrator Sign In</h2>
      <p class="text-sm text-slate-500 mb-6">Enter your credentials to manage products, banners, and website content.</p>

      <?php if ($error): ?>
        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm flex items-start gap-2.5">
          <i data-lucide="shield-alert" class="w-4 h-4 mt-0.5 shrink-0"></i>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= e(admin_url('login.php')) ?>" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label for="identifier" class="block text-sm font-medium text-slate-700 mb-1.5">Username or Email</label>
          <input type="text" id="identifier" name="identifier" value="<?= e($identifier) ?>" required autofocus autocomplete="username"
                 class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary focus:ring-primary">
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
          <input type="password" id="password" name="password" required autocomplete="current-password"
                 class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary focus:ring-primary">
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors shadow-sm flex items-center justify-center gap-2">
          <i data-lucide="lock" class="w-4 h-4"></i>
          <span>Sign In to Dashboard</span>
        </button>
      </form>

      <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
        <a href="<?= e(url()) ?>" class="text-primary hover:underline inline-flex items-center gap-1">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
          <span>Back to Website</span>
        </a>
        <span>Protected Session</span>
      </div>
    </div>
  </div>

  <script>
    if (window.lucide) window.lucide.createIcons();
  </script>
</body>
</html>
