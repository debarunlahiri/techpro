<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var array $ind */
/** @var string $slug */
?>
<?php $indImg = ['real-estate' => 106399, 'healthcare-administration' => 305568, 'education' => 3769021];
$heroImg = $indImg[$slug] ?? 5716001; ?>
<?php $ogImage = px($heroImg, 1200, 630); $ogAlt = $ind['name']; ?>
<section class="page-hero" style="<?= hero_style($heroImg) ?>">
    <div class="mx-auto max-w-7xl px-4 sm:px-6"><?php breadcrumbs($crumbs); ?>
        <p class="glass mt-6 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wider !text-white"><i class="<?= e($ind['icon']) ?>" aria-hidden="true"></i><?= e($ind['name']) ?></p>
        <h1 class="mt-4 max-w-3xl font-extrabold"><?= e($ind['h1']) ?></h1>
        <div class="mt-8"><?= btn('Request a Consultation', 'book-consultation/', 'primary', 'industry-' . $slug) ?></div>
    </div>
</section>

<!-- problem + photo -->
<section class="py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">The challenge</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Where time gets lost today</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600"><?= e($ind['problem']) ?></p>
            <div class="mt-8 flex flex-wrap gap-2"><?php foreach ($ind['services'] as $sv): ?><a class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-4 py-2 text-sm font-semibold text-brand-700 transition hover:bg-brand-100" href="<?= e(url($sv . '/')) ?>"><i class="<?= e(services()[$sv]['icon']) ?> text-xs" aria-hidden="true"></i><?= e(services()[$sv]['name']) ?></a><?php endforeach; ?></div>
        </div>
        <img src="<?= e(px($heroImg, 900, 640)) ?>" alt="<?= e($ind['name']) ?>" loading="lazy" class="h-80 w-full rounded-3xl object-cover shadow-xl lg:h-96">
    </div>
</section>

<!-- workflow -->
<section class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Step by step</p>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Example workflow</h2>
        <div class="mt-12 rounded-3xl bg-white px-4 py-12 ring-1 ring-slate-200 sm:px-6">
            <?php $wi = ['fa-comment-dots', 'fa-robot', 'fa-list-check', 'fa-calendar-check', 'fa-handshake-angle', 'fa-bell'];
            flow(array_map(fn($w, $k) => ['fa-solid ' . $wi[$k % count($wi)], $w[0], $w[1]], $ind['workflow'], array_keys($ind['workflow']))); ?>
        </div>
    </div>
</section>

<!-- use cases -->
<section class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <p class="text-sm font-bold uppercase tracking-wider text-brand-600">What it can do</p>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Typical use cases</h2>
        <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($ind['usecases'] as $u): ?>
                <li class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-emerald-100 text-sm text-emerald-700"><i class="fa-solid fa-check" aria-hidden="true"></i></span><span class="font-medium leading-snug text-slate-800"><?= e($u) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- guardrails -->
<section class="bg-slate-950 py-16 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 md:flex-row md:items-start">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-emerald-400/15 text-2xl text-emerald-300"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
        <div>
            <h2 class="font-display text-2xl font-extrabold">Guardrails</h2>
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-300"><?= e($ind['guardrails']) ?></p>
        </div>
    </div>
</section>
<?php cta_band(); ?>
