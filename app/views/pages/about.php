<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
?>
<?php page_head($crumbs, 'About us', 'About ' . site()['name'], site()['tagline'] . '.', 3182812, 'fa-solid fa-people-group'); ?>
<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
    <div class="grid items-center gap-12 lg:grid-cols-2">
        <div class="relative">
            <img src="<?= e(px(3183150, 900, 700)) ?>" alt="Team working together around a table" loading="lazy" class="h-[26rem] w-full rounded-3xl object-cover">
            <div class="absolute -bottom-6 -right-4 hidden rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-100 sm:block">
                <p class="font-display text-2xl font-extrabold text-brand-700">100%</p>
                <p class="text-xs text-slate-500">outcome-first approach</p>
            </div>
        </div>
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">How we work</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">A practical technology partner for AI, automation and web</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">We help Indian businesses pick one workflow worth automating, build it carefully, and measure whether it worked.</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <?php foreach ([['fa-bullseye', 'Outcome first'], ['fa-shield-halved', 'Secure by default'], ['fa-user-check', 'Human review']] as [$i, $t]): ?>
                    <div class="rounded-2xl bg-brand-50 p-4 text-center"><i class="fa-solid <?= $i ?> text-xl text-brand-600" aria-hidden="true"></i>
                        <p class="mt-2 text-sm font-semibold text-slate-900"><?= e($t) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="mt-20 grid gap-6 sm:grid-cols-2">
        <?php foreach ([['fa-bullseye', 'Outcome first.', 'We start with the business problem and a baseline, not the technology.'], ['fa-scale-balanced', 'Honest about limits.', 'AI can be wrong. We design for review, fallbacks and handoff.'], ['fa-lock', 'Secure by default.', 'Provider keys stay server-side; access is least-privilege and logged.'], ['fa-cubes', 'Reusable foundations.', 'A common AI gateway, integrations and admin controls keep projects fast and maintainable.']] as [$i, $t, $d]): ?>
            <div class="lift flex gap-5 rounded-3xl border border-slate-200 bg-white p-7">
                <?= icon_tile('fa-solid ' . $i, 'h-14 w-14 shrink-0 text-xl') ?>
                <div>
                    <h3 class="text-lg font-bold text-slate-900"><?= e($t) ?></h3>
                    <p class="mt-1 text-slate-600"><?= e($d) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-16 rounded-[2rem] bg-slate-50 p-8 ring-1 ring-slate-200 sm:p-10">
        <h2 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">Get in touch</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="tel:<?= e(preg_replace('/[^\d+]/', '', site()['phone'])) ?>" class="lift flex items-center gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><i class="fa-solid fa-phone" aria-hidden="true"></i></span><span><span class="block text-xs text-slate-500">Call</span><span class="font-semibold text-slate-900"><?= e(site()['phone']) ?></span><span class="block text-xs text-slate-500"><?= e(site()['phone_alt']) ?></span></span></a>
            <a href="mailto:<?= e(site()['email']) ?>" class="lift flex items-center gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span><span class="min-w-0"><span class="block text-xs text-slate-500">Email</span><span class="break-all font-semibold text-slate-900"><?= e(site()['email']) ?></span></span></a>
            <a href="https://wa.me/<?= e(site()['whatsapp']) ?>" target="_blank" rel="noopener" class="lift flex items-center gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-green-50 text-green-600"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span><span><span class="block text-xs text-slate-500">WhatsApp</span><span class="font-semibold text-slate-900">WhatsApp us</span></span></a>
            <a href="<?= e(site()['map']) ?>" target="_blank" rel="noopener" class="lift flex items-center gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-600"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span><span class="block text-xs text-slate-500">Visit us</span><span class="font-semibold leading-snug text-slate-900"><?= e(site()['address']) ?></span><span class="block text-xs text-slate-500"><?= e(site()['hours']) ?></span></span></a>
        </div>
    </div>
    <div class="mt-10">
        <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Find us</p>
        <h2 class="mb-5 mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">Visit our office</h2><?php map_embed('h-80 sm:h-96'); ?>
    </div>
</div>
<?php cta_band(); ?>
