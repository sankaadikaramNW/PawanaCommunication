<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;

if (Auth::check()) {
    redirect(admin_url('dashboard.php'));
}
redirect(admin_url('login.php'));
