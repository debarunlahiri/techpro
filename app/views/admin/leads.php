<?php
/** intelephense hints: variables injected by render() */
/** @var array $leads */
?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-slate-900">Leads</h1><?php if (can('leads.export')): ?><a class="rounded-lg bg-white px-4 py-2 font-medium ring-1 ring-slate-300" href="<?= e(url('admin/export')) ?>">Export CSV</a><?php endif; ?>
</div>
<form class="mt-4 flex flex-wrap gap-2"><input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search name, business, email, phone" class="rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300">
    <select name="stage" class="rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300">
        <option value="">All stages</option><?php foreach (STAGES as $s): ?><option <?= ($_GET['stage'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
    </select>
    <select name="source" class="rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300">
        <option value="">All sources</option><?php foreach (['organic', 'paid search', 'social', 'referral', 'direct', 'whatsapp', 'demo'] as $s): ?><option <?= ($_GET['source'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
    </select>
    <button class="rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white">Filter</button>
</form>
<div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full min-w-[800px] text-left">
        <thead class="bg-slate-50 text-slate-900">
            <tr>
                <th class="p-3">#</th>
                <th class="p-3">Name</th>
                <th class="p-3">Service</th>
                <th class="p-3">Stage</th>
                <th class="p-3">Source</th>
                <th class="p-3">Owner</th>
                <th class="p-3">Created</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leads as $l): ?><tr class="border-t hover:bg-slate-50">
                    <td class="p-3"><a class="text-brand-700 hover:underline" href="<?= e(url('admin/leads/' . $l['id'])) ?>"><?= $l['id'] ?></a></td>
                    <td class="p-3"><?= e($l['name']) ?><br><span class="text-xs text-slate-400"><?= e($l['business']) ?></span><?= $l['repeat_count'] ? ' <span class="rounded bg-amber-100 px-1 text-xs">+' . (int)$l['repeat_count'] . ' repeat</span>' : '' ?></td>
                    <td class="p-3"><?= e($l['service']) ?></td>
                    <td class="p-3"><?= e($l['stage']) ?></td>
                    <td class="p-3"><?= e($l['source']) ?></td>
                    <td class="p-3"><?= e($l['owner'] ?? '-') ?></td>
                    <td class="p-3"><?= e($l['created_at']) ?></td>
                </tr><?php endforeach; ?>
            <?php if (!$leads): ?><tr>
                    <td colspan="7" class="p-6 text-center text-slate-400">No leads found.</td>
                </tr><?php endif; ?></tbody>
    </table>
</div>
