<?php
/** intelephense hints: variables injected by render() */
/** @var string $error */
?>
<form method="post" action="<?= e(url('admin/login')) ?>" class="w-full max-w-sm rounded-2xl bg-white p-8 shadow">
    <h1 class="text-xl font-bold text-slate-900">Staff sign in</h1>
    <?php if (!empty($error)): ?><p class="mt-3 rounded bg-red-50 p-2 text-sm text-red-700" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?= csrf_field() ?>
    <label class="mt-4 block text-sm font-medium">Email<input name="email" type="email" required autocomplete="username" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300"></label>
    <label class="mt-4 block text-sm font-medium">Password<input name="password" type="password" required autocomplete="current-password" class="mt-1 block w-full rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300"></label>
    <button class="mt-6 w-full rounded-lg bg-brand-600 py-2.5 font-semibold text-white hover:bg-brand-700">Sign in</button>
</form>
