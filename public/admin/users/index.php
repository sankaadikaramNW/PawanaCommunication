<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/app/Core/Bootstrap.php';
\App\Core\Bootstrap::init(true);

use App\Core\Auth;
use App\Core\Validator;
use App\Models\ActivityLog;
use App\Models\Admin;
use App\Models\Role;

$adminUser = Auth::requireAuth(admin_url('login.php'));
Auth::requirePermission('manage_users', admin_url('dashboard.php'));

$editId = (int) ($_GET['edit'] ?? 0);
$editing = $editId > 0 ? Admin::findWithRole($editId) : null;
$roles = Role::all();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_request()) {
        $errors[] = 'Invalid security token.';
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? Admin::findWithRole($id) : null;

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'active');
        $password = (string) ($_POST['password'] ?? '');

        $v = (new Validator())
            ->required('full_name', $fullName, 'Full Name')
            ->required('username', $username, 'Username')
            ->minLength('username', $username, 3, 'Username')
            ->required('email', $email, 'Email')
            ->email('email', $email, 'Email')
            ->inList('status', $status, ['active', 'inactive'], 'Status');

        if (!$existing) {
            $v->required('password', $password, 'Password')
              ->minLength('password', $password, 8, 'Password');
        } elseif ($password !== '') {
            $v->minLength('password', $password, 8, 'New Password');
        }

        $roleObj = Role::find($roleId);
        if (!$roleObj) {
            $v->addError('role_id', 'Please select a valid role.');
        }

        if (Admin::existsUsernameOrEmail($username, $email, $existing ? $id : null)) {
            $v->addError('username', 'Username or email is already in use by another administrator.');
        }

        // Prevent deactivating/demoting the last active Super Admin
        if ($existing && $existing['role_slug'] === 'super_admin') {
            $demotingOrDisabling = ($roleObj && $roleObj['slug'] !== 'super_admin') || $status !== 'active';
            if ($demotingOrDisabling && Admin::countActiveSuperAdmins($id) === 0) {
                $v->addError('status', 'Cannot deactivate or demote the last active Super Admin account.');
            }
        }

        if ($v->fails()) {
            $errors = array_values($v->errors());
        } else {
            if ($existing) {
                Admin::update($id, [
                    'role_id' => $roleId,
                    'full_name' => $fullName,
                    'username' => $username,
                    'email' => $email,
                    'status' => $status,
                ]);
                if ($password !== '') {
                    Admin::updatePassword($id, password_hash($password, PASSWORD_DEFAULT));
                }
                ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'admin_update', 'admin', $id, "Updated administrator '{$username}' ({$roleObj['name']}, {$status}).");
                flash('success', "Administrator '{$username}' updated.");
            } else {
                $newId = Admin::create([
                    'role_id' => $roleId,
                    'full_name' => $fullName,
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'status' => $status,
                ]);
                ActivityLog::record((int) $adminUser['id'], $adminUser['full_name'], 'admin_create', 'admin', $newId, "Created administrator '{$username}' with role '{$roleObj['name']}'.");
                flash('success', "Administrator '{$username}' created.");
            }
            redirect(admin_url('users/index.php'));
        }
    }
}

$admins = Admin::allWithRoles();
$adminTitle = 'Admin User Management';
$adminActive = 'users';
require dirname(__DIR__, 3) . '/app/Views/admin/layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display font-semibold text-base text-slate-900">
        <?= $editing ? 'Edit Administrator' : 'Create Administrator' ?>
      </h2>
      <?php if ($editing): ?><a href="<?= e(admin_url('users/index.php')) ?>" class="text-xs text-primary hover:underline">+ New Admin</a><?php endif; ?>
    </div>

    <?php if ($errors !== []): ?>
      <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
        <?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="space-y-3.5">
      <?= csrf_field() ?>
      <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>"><?php endif; ?>

      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
        <input type="text" name="full_name" value="<?= e($editing['full_name'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Username *</label>
        <input type="text" name="username" value="<?= e($editing['username'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
        <input type="email" name="email" value="<?= e($editing['email'] ?? '') ?>" required class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Role *</label>
          <select name="role_id" class="w-full rounded-lg border-slate-300 text-sm">
            <?php foreach ($roles as $r): ?>
              <option value="<?= (int) $r['id'] ?>" <?= ((int) ($editing['role_id'] ?? 2)) === (int) $r['id'] ? 'selected' : '' ?>>
                <?= e($r['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
          <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
            <option value="active" <?= ($editing['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= ($editing['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">
          <?= $editing ? 'New Password (leave blank to keep current)' : 'Password (min 8 characters) *' ?>
        </label>
        <input type="password" name="password" <?= $editing ? '' : 'required' ?> minlength="8" autocomplete="new-password" class="w-full rounded-lg border-slate-300 text-sm">
      </div>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-semibold py-2.5 rounded-lg text-sm">
        <?= $editing ? 'Update Administrator' : 'Create Administrator' ?>
      </button>
    </form>
  </div>

  <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
          <tr>
            <th class="px-4 py-3">Administrator</th>
            <th class="px-4 py-3">Role</th>
            <th class="px-4 py-3 text-center">Status</th>
            <th class="px-4 py-3">Last Login</th>
            <th class="px-4 py-3 text-right">Edit</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($admins as $a): ?>
            <tr class="hover:bg-slate-50/70">
              <td class="px-4 py-3">
                <div class="font-semibold text-slate-900"><?= e($a['full_name']) ?></div>
                <div class="text-xs text-slate-500">@<?= e($a['username']) ?> &middot; <?= e($a['email']) ?></div>
              </td>
              <td class="px-4 py-3">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $a['role_slug'] === 'super_admin' ? 'bg-indigo-100 text-indigo-800' : 'bg-blue-50 text-blue-700' ?>">
                  <?= e($a['role_name']) ?>
                </span>
              </td>
              <td class="px-4 py-3 text-center">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $a['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' ?>">
                  <?= ucfirst(e($a['status'])) ?>
                </span>
              </td>
              <td class="px-4 py-3 text-xs text-slate-500 tabular-nums"><?= e($a['last_login_at'] ?: 'Never') ?></td>
              <td class="px-4 py-3 text-right">
                <a href="<?= e(admin_url('users/index.php?edit=' . (int) $a['id'])) ?>" class="inline-flex p-2 rounded-lg border border-slate-200 text-slate-600 hover:text-primary"><i data-lucide="pencil" class="w-4 h-4"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require dirname(__DIR__, 3) . '/app/Views/admin/layout_bottom.php'; ?>
