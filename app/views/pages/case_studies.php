<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
?>
<?php page_head($crumbs, 'Proof, not promises', 'Case studies', 'We only publish results that are real, measured and approved by the client.', 3183150, 'fa-solid fa-chart-line'); ?>
<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
    <div class="relative grid items-center gap-10 overflow-hidden rounded-[2rem] bg-slate-950 p-8 text-white shadow-2xl sm:p-12 lg:grid-cols-2">
        <div class="relative">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-amber-400/15 text-2xl text-amber-300"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
            <h2 class="mt-5 text-3xl font-extrabold sm:text-4xl">First case studies in preparation</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-300">No client results are published here yet, and we will not substitute invented figures or anonymous testimonials. This page will fill as engagements complete and clients give permission.</p>
            <div class="mt-7"><?= btn('Discuss a pilot with us', 'book-consultation/', 'primary', 'case-studies') ?></div>
        </div>
        <img src="<?= e(px(7567443, 900, 640)) ?>" alt="Analytics on a phone and printed charts" loading="lazy" class="relative h-72 w-full rounded-3xl object-cover ring-1 ring-white/10 lg:h-80">
    </div>

    <p class="mt-16 text-sm font-bold uppercase tracking-wider text-brand-600">Our standard</p>
    <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">What every case study will contain</h2>
    <div class="mt-14 rounded-3xl bg-slate-50 px-4 py-12 ring-1 ring-slate-200 sm:px-8">
        <?php flow([['fa-solid fa-gauge-simple', 'Baseline', 'how the process performed before (volumes, response time, effort).'], ['fa-solid fa-screwdriver-wrench', 'Method', 'what was built, which integrations, what stayed human-reviewed.'], ['fa-solid fa-bullseye', 'Result', 'measured change, with how it was measured.'], ['fa-solid fa-clock', 'Timeframe', 'build and measurement period.'], ['fa-solid fa-handshake', 'Permission', 'explicit client approval to publish.']]); ?>
    </div>
</div>
<?php cta_band(); ?>
