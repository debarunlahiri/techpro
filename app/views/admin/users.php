<?php
/** intelephense hints: variables injected by render() */
/** @var array $users */
?>
<?php $in = 'mt-1 block w-full rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300'; ?>
<h1 class="text-2xl font-bold text-slate-900">Users &amp; roles</h1>
<div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-3">Name</th>
                <th class="p-3">Email</th>
                <th class="p-3">Role</th>
                <th class="p-3">Status</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $x): ?><tr class="border-t">
                    <td class="p-3"><?= e($x['name']) ?></td>
                    <td class="p-3"><?= e($x['email']) ?></td>
                    <td class="p-3"><?= e(ROLES[$x['role']] ?? $x['role']) ?></td>
                    <td class="p-3"><?= $x['active'] ? 'Active' : 'Disabled' ?></td>
                    <td class="p-3"><?php if ((int)$x['id'] !== (int)current_user()['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $x['id'] ?>"><button class="text-brand-700 hover:underline"><?= $x['active'] ? 'Disable' : 'Enable' ?></button></form><?php endif; ?></td>
                </tr><?php endforeach; ?></tbody>
    </table>
</div>
<form method="post" class="mt-6 grid max-w-xl gap-3 rounded-xl bg-white p-5 shadow-sm"><?= csrf_field() ?><input type="hidden" name="action" value="create">
    <h2 class="font-semibold text-slate-900">Add user</h2>
    <label>Name<input name="name" required class="<?= $in ?>"></label><label>Email<input name="email" type="email" required class="<?= $in ?>"></label>
    <label>Role<select name="role" class="<?= $in ?>"><?php foreach (ROLES as $k => $l): ?><option value="<?= $k ?>"><?= e($l) ?></option><?php endforeach; ?></select></label>
    <label>Temporary password (12+ characters)<input name="password" type="password" minlength="12" required autocomplete="new-password" class="<?= $in ?>"></label>
    <button class="rounded-lg bg-brand-600 py-2 font-semibold text-white">Create user</button>
</form>
<table class="mt-6 max-w-xl rounded-xl bg-white text-xs shadow-sm">
    <caption class="p-3 text-left font-semibold text-slate-900">Role matrix</caption>
    <tbody>
        <tr class="border-t">
            <td class="p-2 font-medium">Admin</td>
            <td class="p-2">Everything, incl. users, audit log, data erasure</td>
        </tr>
        <tr class="border-t">
            <td class="p-2 font-medium">Sales Manager</td>
            <td class="p-2">All leads, assign, export, dashboard, AI usage</td>
        </tr>
        <tr class="border-t">
            <td class="p-2 font-medium">Sales Executive</td>
            <td class="p-2">Own assigned leads and dashboard only</td>
        </tr>
        <tr class="border-t">
            <td class="p-2 font-medium">Content Editor</td>
            <td class="p-2">Resources CMS only (no lead data)</td>
        </tr>
    </tbody>
</table>
