<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Paginator;
use App\Models\ActivityLog;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('view_activity_logs', admin_url('dashboard.php'));

$actionFilter = trim((string) ($_GET['action'] ?? ''));
$search = trim((string) ($_GET['q'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 25;

$probe = ActivityLog::paginate(1, 0, $actionFilter, $search);
$paginator = new Paginator($probe['total'], $perPage, $page);
$data = ActivityLog::paginate($paginator->perPage, $paginator->offset, $actionFilter, $search);
$logs = $data['items'];
$actions = ActivityLog::distinctActions();

$adminTitle = 'Activity Logs';
$adminActive = 'activity-logs';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<form method="get" class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6 flex flex-wrap items-center gap-3">
  <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search administrator or description..." class="flex-1 min-w-[200px] rounded-lg border-slate-300 text-sm">
  <select name="action" class="rounded-lg border-slate-300 text-sm">
    <option value="">All Action Types</option>
    <?php foreach ($actions as $act): ?>
      <option value="<?= e($act) ?>" <?= $actionFilter === $act ? 'selected' : '' ?>><?= e($act) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="px-4 py-2 rounded-lg bg-deep-navy hover:bg-primary text-white text-sm font-medium">Filter</button>
  <?php if ($actionFilter !== '' || $search !== ''): ?>
    <a href="<?= e(admin_url('activity-logs/index.php')) ?>" class="text-sm text-primary hover:underline">Reset</a>
  <?php endif; ?>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
        <tr>
          <th class="px-4 py-3">Date &amp; Time</th>
          <th class="px-4 py-3">Administrator</th>
          <th class="px-4 py-3">Action</th>
          <th class="px-4 py-3">Description</th>
          <th class="px-4 py-3">IP Address</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($logs)): ?>
          <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No activity logs found.</td></tr>
        <?php else: ?>
          <?php foreach ($logs as $log): ?>
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-500 tabular-nums"><?= e($log['created_at']) ?></td>
              <td class="px-4 py-3 font-medium text-slate-800"><?= e($log['admin_name']) ?></td>
              <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700"><?= e($log['action_type']) ?></span></td>
              <td class="px-4 py-3 text-slate-600"><?= e($log['description']) ?></td>
              <td class="px-4 py-3 text-xs text-slate-400 tabular-nums"><?= e($log['ip_address'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($paginator->hasPages()): ?>
    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-sm">
      <span class="text-slate-600">Page <?= $paginator->currentPage ?> of <?= $paginator->totalPages ?> (<?= $paginator->total ?> entries)</span>
      <div class="flex items-center gap-1.5">
        <?php for ($i = 1; $i <= $paginator->totalPages; $i++): ?>
          <a href="<?= e(admin_url('activity-logs/index.php?' . http_build_query(['q' => $search, 'action' => $actionFilter, 'page' => $i]))) ?>"
             class="px-3 py-1 rounded-md <?= $i === $paginator->currentPage ? 'bg-primary text-white font-semibold' : 'bg-white border border-slate-300 text-slate-700' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
