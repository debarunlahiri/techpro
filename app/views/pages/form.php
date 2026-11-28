<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var array $defs */
/** @var array $err */
/** @var array $old */
/** @var string $stamp */
/** @var string $type */
$meta = [
    'demo' => ['Free consultation', 'fa-solid fa-calendar-check', 3182812],
    'contact' => ['Get in touch', 'fa-solid fa-paper-plane', 3184418],
    'brief' => ['Tell us your idea', 'fa-solid fa-lightbulb', 3183150],
];
[$eyebrow, $eIcon, $heroImg] = $meta[$type] ?? ['Get in touch', 'fa-solid fa-paper-plane', 3184418];
page_head($crumbs, $eyebrow, $defs['title'], $defs['intro'], $heroImg, $eIcon);
$s = site();
$noPrefooter = true;
?>
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
    <div class="grid items-start gap-10 lg:grid-cols-5">

        <!-- form -->
        <div class="lg:col-span-3">
            <div class="rounded-[1.75rem] bg-white p-6 shadow-2xl shadow-slate-900/10 ring-1 ring-slate-200 sm:p-9">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5">
                    <div class="flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-50 text-brand-600"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i></span>
                        <h2 class="font-display text-xl font-extrabold text-slate-900">Tell us about your needs</h2>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700"><i class="fa-regular fa-clock" aria-hidden="true"></i>Takes about a minute</span>
                </div>

                <?php if (!empty($err['_form'])): ?><p class="mt-5 flex items-center gap-2 rounded-xl bg-red-50 p-3 text-sm text-red-700" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><?= e($err['_form']) ?></p><?php endif; ?>
                <?php if ($err && empty($err['_form'])): ?><p class="mt-5 flex items-center gap-2 rounded-xl bg-red-50 p-3 text-sm text-red-700" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>Please fix the highlighted fields.</p><?php endif; ?>

                <form method="post" action="<?= e(url($defs['path'] . '/')) ?>" class="mt-6 grid gap-5 sm:grid-cols-2" data-form="<?= e($type) ?>" novalidate>
                    <?= csrf_field() ?><input type="hidden" name="_stamp" value="<?= e($stamp) ?>">
                    <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
                    <?php foreach ($defs['fields'] as $f) field_html($f, (string)($old[$f['name']] ?? ''), $err[$f['name']] ?? null); ?>
                    <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200 sm:col-span-2">
                        <label class="flex items-start gap-3 text-sm leading-relaxed text-slate-600"><input type="checkbox" name="consent" value="1" class="mt-1 h-5 w-5 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-600" <?= !empty($old['consent']) ? 'checked' : '' ?>><span><?= e(consent_text()) ?> <a class="font-semibold text-brand-700 underline" href="<?= e(url('privacy-policy/')) ?>" target="_blank">Privacy Policy</a></span></label>
                        <?php if (!empty($err['consent'])): ?><p class="mt-2 flex items-center gap-1.5 text-sm text-red-600" role="alert"><i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i><?= e($err['consent']) ?></p><?php endif; ?>
                    </div>
                    <div class="sm:col-span-2">
                        <button class="group inline-flex w-full items-center justify-center gap-3 rounded-full bg-brand-600 px-8 py-4 text-base font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-brand-700"><?= e($defs['cta']) ?><i class="fa-solid fa-arrow-right text-sm transition group-hover:translate-x-1" aria-hidden="true"></i></button>
                        <p class="mt-3 flex items-center justify-center gap-2 text-xs text-slate-500"><i class="fa-solid fa-lock" aria-hidden="true"></i>Your details are private. No spam, ever.</p>
                    </div>
                </form>
            </div>
        </div>

        <!-- side panel -->
        <aside class="space-y-6 lg:col-span-2 lg:sticky lg:top-28">
            <div class="rounded-3xl bg-slate-950 p-7 text-white">
                <h2 class="font-display text-xl font-extrabold">What happens next</h2>
                <div class="mt-6">
                    <?php flowv([['fa-solid fa-paper-plane', 'You send this form', 'Takes about a minute.'], ['fa-regular fa-envelope-open', 'We reply', 'Within one business day.'], ['fa-solid fa-headset', 'Short friendly call', '30 minutes, no obligation.'], ['fa-solid fa-file-signature', 'You get a clear plan', 'Scope, timeline and cost.']]); ?>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-4">
                <?php foreach ([['tel:' . preg_replace('/[^\d+]/', '', $s['phone']), 'fa-solid fa-phone', 'bg-brand-50 text-brand-600', 'Call', $s['phone'], '', ''], ['https://wa.me/' . $s['whatsapp'], 'fa-brands fa-whatsapp', 'bg-green-50 text-green-600', 'WhatsApp', 'WhatsApp us', '', ' target="_blank" rel="noopener"'], ['mailto:' . $s['email'], 'fa-regular fa-envelope', 'bg-amber-50 text-amber-600', 'Email', $s['email'], '', ''], [$s['map'], 'fa-solid fa-location-dot', 'bg-rose-50 text-rose-600', 'Visit us', $s['address'], $s['hours'], ' target="_blank" rel="noopener"']] as [$href, $ic, $tone, $k, $v, $sub, $attr]): ?>
                    <a href="<?= e($href) ?>" <?= $attr ?> class="flex items-center gap-4 rounded-2xl p-3 transition hover:bg-slate-50"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl <?= $tone ?>"><i class="<?= $ic ?>" aria-hidden="true"></i></span><span class="min-w-0"><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500"><?= e($k) ?></span><span class="block break-words font-semibold leading-snug text-slate-900"><?= e($v) ?></span><?php if ($sub): ?><span class="block text-xs text-slate-500"><?= e($sub) ?></span><?php endif; ?></span></a>
                <?php endforeach; ?>
            </div>

            <?php map_embed('h-56'); ?>

            <div class="flex flex-wrap gap-2">
                <?php foreach ([['fa-ban', 'No spam'], ['fa-user-check', 'Human review'], ['fa-shield-halved', 'Private & secure']] as [$ic, $t]): ?><span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700"><i class="fa-solid <?= $ic ?> text-brand-600" aria-hidden="true"></i><?= e($t) ?></span><?php endforeach; ?>
            </div>
        </aside>
    </div>
</div>
