<?php
/** intelephense hints: variables injected by render() */
/** @var float $cap */
/** @var array $recent */
/** @var float $spend */
/** @var array $totals */
?>
<h1 class="text-2xl font-bold text-slate-900">AI usage &amp; cost</h1>
<div class="mt-4 rounded-xl bg-white p-5 shadow-sm">
    <p>Spend this month: <strong>$<?= number_format($spend, 4) ?></strong> of $<?= number_format($cap, 2) ?> cap. At the cap, the gateway stops calling the paid provider and uses the local fallback.</p>
    <div class="mt-2 h-3 rounded bg-slate-100">
        <div class="h-3 rounded <?= $spend >= $cap ? 'bg-red-500' : 'bg-brand-600' ?>" style="width:<?= min(100, $cap ? round($spend / $cap * 100) : 0) ?>%"></div>
    </div>
</div>
<div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full min-w-[700px] text-left">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-3">Feature</th>
                <th class="p-3">Provider</th>
                <th class="p-3">Requests</th>
                <th class="p-3">Cost</th>
                <th class="p-3">Avg ms</th>
                <th class="p-3">Errors</th>
                <th class="p-3">Quota hits</th>
                <th class="p-3">No evidence</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($totals as $t): ?><tr class="border-t">
                    <td class="p-3"><?= e($t['feature']) ?></td>
                    <td class="p-3"><?= e($t['provider']) ?></td>
                    <td class="p-3"><?= (int)$t['n'] ?></td>
                    <td class="p-3">$<?= number_format((float)$t['cost'], 4) ?></td>
                    <td class="p-3"><?= (int)$t['lat'] ?></td>
                    <td class="p-3"><?= (int)$t['errs'] ?></td>
                    <td class="p-3"><?= (int)$t['quotas'] ?></td>
                    <td class="p-3"><?= (int)$t['noev'] ?></td>
                </tr><?php endforeach; ?></tbody>
    </table>
</div>
<h2 class="mt-6 font-semibold text-slate-900">Recent requests (prompt text is never stored)</h2>
<div class="mt-2 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full min-w-[800px] text-left text-xs">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-2">Time</th>
                <th class="p-2">Request ID</th>
                <th class="p-2">Feature</th>
                <th class="p-2">Provider/model</th>
                <th class="p-2">Prompt v.</th>
                <th class="p-2">ms</th>
                <th class="p-2">Tokens in/out</th>
                <th class="p-2">Cost</th>
                <th class="p-2">Outcome</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent as $r): ?><tr class="border-t">
                    <td class="p-2"><?= e($r['created_at']) ?></td>
                    <td class="p-2 font-mono"><?= e($r['request_id']) ?></td>
                    <td class="p-2"><?= e($r['feature']) ?></td>
                    <td class="p-2"><?= e($r['provider'] . '/' . $r['model']) ?></td>
                    <td class="p-2"><?= e($r['prompt_version']) ?></td>
                    <td class="p-2"><?= (int)$r['latency_ms'] ?></td>
                    <td class="p-2"><?= (int)$r['tokens_in'] ?>/<?= (int)$r['tokens_out'] ?></td>
                    <td class="p-2">$<?= number_format((float)$r['cost'], 5) ?></td>
                    <td class="p-2"><?= e($r['outcome']) ?></td>
                </tr><?php endforeach; ?></tbody>
    </table>
</div>
