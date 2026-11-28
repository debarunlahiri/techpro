<?php
/** intelephense hints: variables injected by render() */
/** @var array $rows */
?>
<h1 class="text-2xl font-bold text-slate-900">Audit log</h1>
<div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full min-w-[700px] text-left text-xs">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-2">Time</th>
                <th class="p-2">User</th>
                <th class="p-2">Action</th>
                <th class="p-2">Entity</th>
                <th class="p-2">Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?><tr class="border-t">
                    <td class="p-2"><?= e($r['created_at']) ?></td>
                    <td class="p-2"><?= e($r['email'] ?? '-') ?></td>
                    <td class="p-2"><?= e($r['action']) ?></td>
                    <td class="p-2"><?= e($r['entity'] . ' ' . $r['entity_id']) ?></td>
                    <td class="p-2"><?= e($r['detail']) ?></td>
                </tr><?php endforeach; ?></tbody>
    </table>
</div>
