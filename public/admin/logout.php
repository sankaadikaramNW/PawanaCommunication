<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_request()) {
    Auth::logout(true);
} else {
    Auth::logout(false);
}

redirect(admin_url('login.php'));
