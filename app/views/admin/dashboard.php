<?php
/** intelephense hints: variables injected by render() */
/** @var mixed $ai */
/** @var mixed $breach */
/** @var mixed $due */
/** @var mixed $events */
/** @var mixed $sla */
/** @var mixed $sources */
/** @var array $stageCounts */
?>
<?php $total = array_sum($stageCounts);
$max = max(1, max($stageCounts));
$card = 'rounded-xl bg-white p-5 shadow-sm'; ?>
<h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
<div class="mt-4 grid gap-4 sm:grid-cols-4">
    <div class="<?= $card ?>">
        <p class="text-slate-500">Total leads</p>
        <p class="text-3xl font-bold text-slate-900"><?= $total ?></p>
    </div>
    <div class="<?= $card ?>">
        <p class="text-slate-500">Won</p>
        <p class="text-3xl font-bold text-slate-900"><?= $stageCounts['Won'] ?></p>
    </div>
    <div class="<?= $card ?>">
        <p class="text-slate-500">SLA breaches (&gt;<?= $sla ?>h not qualified)</p>
        <p class="text-3xl font-bold <?= count($breach) ? 'text-red-600' : 'text-slate-900' ?>"><?= count($breach) ?></p>
    </div>
    <?php if (can('ai.view')): ?><div class="<?= $card ?>">
            <p class="text-slate-500">AI this month</p>
            <p class="text-3xl font-bold text-slate-900">$<?= number_format((float)$ai['c'], 2) ?></p>
            <p class="text-xs"><?= (int)$ai['n'] ?> requests</p>
        </div><?php endif; ?>
</div>
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="<?= $card ?>">
        <h2 class="font-semibold text-slate-900">Pipeline</h2>
        <div class="mt-3 space-y-2">
            <?php foreach ($stageCounts as $s => $n): ?><div class="flex items-center gap-3"><span class="w-24"><?= e($s) ?></span>
                    <div class="h-4 flex-1 rounded bg-slate-100">
                        <div class="h-4 rounded bg-brand-600" style="width:<?= round($n / $max * 100) ?>%"></div>
                    </div><span class="w-8 text-right"><?= $n ?></span>
                </div><?php endforeach; ?></div>
    </section>
    <section class="<?= $card ?>">
        <h2 class="font-semibold text-slate-900">Lead sources</h2>
        <table class="mt-3 w-full"><?php foreach ($sources as $r): ?><tr class="border-t">
                    <td class="py-1.5 capitalize"><?= e($r['s']) ?></td>
                    <td class="text-right"><?= (int)$r['n'] ?></td>
                </tr><?php endforeach; ?><?php if (!$sources): ?><tr>
                    <td class="py-2 text-slate-400">No leads yet.</td>
                </tr><?php endif; ?></table>
    </section>
    <section class="<?= $card ?>">
        <h2 class="font-semibold text-slate-900">SLA alerts</h2>
        <ul class="mt-3 space-y-1"><?php foreach ($breach as $l): ?><li><a class="text-brand-700 hover:underline" href="<?= e(url('admin/leads/' . $l['id'])) ?>">#<?= $l['id'] ?> <?= e($l['name']) ?></a> <span class="text-slate-400">- <?= e($l['stage']) ?> since <?= e($l['created_at']) ?></span></li><?php endforeach; ?><?php if (!$breach): ?><li class="text-slate-400">None.</li><?php endif; ?></ul>
    </section>
    <section class="<?= $card ?>">
        <h2 class="font-semibold text-slate-900">Follow-ups due</h2>
        <ul class="mt-3 space-y-1"><?php foreach ($due as $l): ?><li><a class="text-brand-700 hover:underline" href="<?= e(url('admin/leads/' . $l['id'])) ?>">#<?= $l['id'] ?> <?= e($l['name']) ?></a> <span class="text-slate-400">- <?= e($l['next_followup']) ?></span></li><?php endforeach; ?><?php if (!$due): ?><li class="text-slate-400">None.</li><?php endif; ?></ul>
    </section>
    <section class="<?= $card ?> lg:col-span-2">
        <h2 class="font-semibold text-slate-900">Events, last 30 days (anonymous)</h2>
        <div class="mt-3 grid gap-x-8 sm:grid-cols-2"><?php foreach ($events as $ev): ?><div class="flex justify-between border-t py-1.5"><span><?= e($ev['name']) ?></span><strong><?= (int)$ev['n'] ?></strong></div><?php endforeach; ?><?php if (!$events): ?><p class="text-slate-400">No events yet.</p><?php endif; ?></div>
    </section>
</div>
