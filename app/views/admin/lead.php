<?php
/** intelephense hints: variables injected by render() */
/** @var array $acts */
/** @var array $lead */
/** @var array $owners */
?>
<?php $in = 'mt-1 block w-full rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300';
$d = json_decode($lead['details'] ?? 'null', true) ?: []; ?>
<a href="<?= e(url('admin/leads')) ?>" class="text-brand-700 hover:underline">&larr; Leads</a>
<h1 class="mt-2 text-2xl font-bold text-slate-900">#<?= $lead['id'] ?> <?= e($lead['name']) ?> <span class="ml-2 rounded-full bg-brand-100 px-3 py-1 text-sm text-brand-700"><?= e($lead['stage']) ?></span></h1>
<div class="mt-4 grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <section class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-slate-900">Details</h2>
            <dl class="mt-3 grid gap-x-6 gap-y-2 sm:grid-cols-2">
                <?php foreach (['business' => 'Business', 'email' => 'Email', 'phone' => 'Phone', 'service' => 'Service', 'industry' => 'Industry', 'form_type' => 'Form', 'source' => 'Source', 'landing_page' => 'Landing page', 'utm_source' => 'UTM source', 'utm_medium' => 'UTM medium', 'utm_campaign' => 'UTM campaign', 'created_at' => 'Created', 'consent_at' => 'Consent at'] as $k => $l): ?>
                    <div>
                        <dt class="text-xs text-slate-400"><?= e($l) ?></dt>
                        <dd><?= e($lead[$k] ?: '-') ?></dd>
                    </div><?php endforeach; ?>
            </dl>
            <h3 class="mt-4 text-xs text-slate-400">Message</h3>
            <p class="whitespace-pre-wrap"><?= e($lead['message']) ?></p>
            <?php if ($d): ?><h3 class="mt-4 text-xs text-slate-400">More details</h3>
                <pre class="overflow-x-auto rounded bg-slate-50 p-3 text-xs"><?= e(json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre><?php endif; ?>
            <p class="mt-3 text-xs text-slate-400">Consent: <?= e($lead['consent_text']) ?></p>
        </section>
        <section class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-slate-900">Activity timeline</h2>
            <form method="post" class="mt-3 flex flex-wrap gap-2"><?= csrf_field() ?><input type="hidden" name="action" value="note">
                <select name="type" class="rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300"><?php foreach (['note', 'call', 'email', 'meeting'] as $t): ?><option><?= $t ?></option><?php endforeach; ?></select>
                <input name="note" required maxlength="2000" placeholder="Add a note..." class="min-w-[12rem] flex-1 rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300"><button class="rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white">Add</button>
            </form>
            <ul class="mt-4 space-y-3"><?php foreach ($acts as $a): ?><li class="border-l-2 border-slate-200 pl-3">
                        <p class="text-xs text-slate-400"><?= e($a['created_at']) ?> · <?= e($a['uname'] ?? 'system') ?> · <?= e($a['type']) ?></p>
                        <p><?= e($a['note']) ?><?php if ($a['old_value'] !== null || $a['new_value'] !== null): ?> <span class="text-slate-500"><?= e($a['old_value']) ?> &rarr; <?= e($a['new_value']) ?></span><?php endif; ?></p>
                    </li><?php endforeach; ?></ul>
        </section>
    </div>
    <aside class="space-y-6">
        <form method="post" class="rounded-xl bg-white p-5 shadow-sm"><?= csrf_field() ?><h2 class="font-semibold text-slate-900">Manage</h2>
            <label class="mt-3 block">Stage<select name="stage" class="<?= $in ?>"><?php foreach (STAGES as $s): ?><option <?= $s === $lead['stage'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
            <label class="mt-3 block">Lost reason (required if Lost)<input name="lost_reason" value="<?= e($lead['lost_reason']) ?>" class="<?= $in ?>"></label>
            <label class="mt-3 block">Deal value (INR)<input name="value" type="number" min="0" step="1" value="<?= e($lead['value']) ?>" class="<?= $in ?>"></label>
            <label class="mt-3 block">Next follow-up<input name="next_followup" type="date" value="<?= e($lead['next_followup']) ?>" class="<?= $in ?>"></label>
            <?php if (can('leads.assign')): ?><label class="mt-3 block">Owner<select name="owner_id" class="<?= $in ?>"><?php foreach ($owners as $o): ?><option value="<?= $o['id'] ?>" <?= (int)$o['id'] === (int)$lead['owner_id'] ? 'selected' : '' ?>><?= e($o['name']) ?> (<?= e(ROLES[$o['role']]) ?>)</option><?php endforeach; ?></select></label><?php endif; ?>
            <button class="mt-4 w-full rounded-lg bg-brand-600 py-2 font-semibold text-white">Save changes</button>
        </form>
        <?php if (can('leads.erase')): ?><form method="post" action="<?= e(url('admin/leads/' . $lead['id'] . '/erase')) ?>" onsubmit="return confirm('Permanently erase this person\'s personal data? This cannot be undone.')" class="rounded-xl bg-white p-5 shadow-sm"><?= csrf_field() ?><h2 class="font-semibold text-slate-900">Privacy</h2>
                <p class="mt-1 text-xs">Erase personal data on a verified deletion request.</p><button class="mt-3 w-full rounded-lg bg-red-600 py-2 font-semibold text-white">Erase personal data</button>
            </form><?php endif; ?>
    </aside>
</div>
