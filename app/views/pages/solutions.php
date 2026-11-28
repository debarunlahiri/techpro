<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
?>
<?php page_head($crumbs, 'Solutions', 'AI solutions for business', 'Each solution below states who it is for, what is delivered, what it integrates with and where its limits are. Status shows how we offer it today.', 3861969, 'fa-solid fa-microchip'); ?>
<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach (services() as $sv): ?>
            <a href="<?= e(url($sv['slug'] . '/')) ?>" class="lift rounded-3xl border border-slate-200 bg-white p-7">
                <div class="flex items-center justify-between"><?= icon_tile($sv['icon']) ?><span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700"><?= e($sv['status']) ?></span></div>
                <h2 class="mt-3 text-lg font-semibold text-slate-900"><?= e($sv['name']) ?></h2>
                <p class="mt-2 text-sm text-slate-600"><?= e($sv['short']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="mt-8 text-sm text-slate-500">We do not advertise a capability as a ready product until it has a tested delivery process. "Scoped" offers begin with a pilot or paid discovery.</p>
    <div class="mt-8"><?= btn('Request a Consultation', 'book-consultation/', 'primary', 'solutions-index') ?></div>
</div>
<?php cta_band(); ?>
