<?php
/** intelephense hints: variables injected by render() */
/** @var string $content */
/** @var string $title */
?>
<?php $u = current_user();
$f = flash();
$items = [['admin', 'Dashboard', 'dashboard'], ['admin/leads', 'Leads', 'leads.view'], ['admin/ai', 'AI usage', 'ai.view'], ['admin/posts', 'Resources CMS', 'posts'], ['admin/users', 'Users', 'users.manage'], ['admin/audit', 'Audit log', 'audit.view']]; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($title ?? 'Admin') ?> | TechPro Admin</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef4ff',
                            100: '#d9e5ff',
                            600: '#1f4de6',
                            700: '#1a3dba'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-slate-100 font-sans text-sm text-slate-700">
    <header class="bg-slate-900 text-slate-200">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 gap-y-1 px-4 py-3">
            <strong class="text-white">TechPro Admin</strong>
            <?php foreach ($items as [$p, $l, $perm]) if (can($perm)): ?><a class="hover:text-white" href="<?= e(url($p)) ?>"><?= e($l) ?></a><?php endif; ?>
            <a class="hover:text-white" href="<?= e(url()) ?>" target="_blank">View site</a>
            <form method="post" action="<?= e(url('admin/logout')) ?>" class="ml-auto flex items-center gap-3"><?= csrf_field() ?><span class="text-slate-400"><?= e($u['name'] ?? '') ?> (<?= e(ROLES[$u['role'] ?? ''] ?? '') ?>)</span><button class="rounded bg-slate-700 px-3 py-1 hover:bg-slate-600">Sign out</button></form>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-6">
        <?php if ($f): ?><p class="mb-4 rounded-lg p-3 <?= $f['type'] === 'err' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-800' ?>" role="status"><?= e($f['msg']) ?></p><?php endif; ?>
        <?= $content ?></main>
</body>

</html>
