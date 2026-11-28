<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var array $posts */
?>
<?php page_head($crumbs, 'Learn', 'Resources, FAQs & glossary', 'Guides, FAQs and a plain-English glossary of business AI terms.', 546819, 'fa-solid fa-book-open'); ?>
<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
    <?php if ($posts): ?><section class="mb-16">
            <h2 class="text-3xl font-extrabold text-slate-900">Guides</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($posts as $p): ?><a href="<?= e(url('resources/' . $p['slug'] . '/')) ?>" class="lift zoom group overflow-hidden rounded-3xl border border-slate-200 bg-white">
                        <div class="h-40 overflow-hidden"><img src="<?= e(px(1181244, 700, 320)) ?>" alt="" loading="lazy" class="h-full w-full object-cover"></div>
                        <div class="p-6">
                            <h3 class="font-semibold text-slate-900"><?= e($p['title']) ?></h3>
                            <p class="mt-2 text-sm text-slate-600"><?= e($p['excerpt']) ?></p>
                            <p class="mt-3 text-xs font-semibold text-brand-700">Learn more <i class="fa-solid fa-arrow-right ml-1 transition group-hover:translate-x-1"></i></p>
                        </div>
                    </a><?php endforeach; ?></div>
        </section><?php endif; ?>

    <div class="grid gap-12 lg:grid-cols-5">
        <section class="lg:col-span-3">
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">FAQ</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Frequently asked questions</h2>
            <div class="mt-6 rounded-3xl bg-white px-7 py-2 shadow-xl shadow-slate-900/5 ring-1 ring-slate-200"><?php faq_list(global_faqs()); ?></div>
        </section>
        <section class="lg:col-span-2">
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Plain English</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Glossary</h2>
            <dl class="mt-6 space-y-3">
                <?php foreach (glossary() as $t => $d): ?>
                    <div class="lift rounded-2xl border border-slate-200 bg-white p-5">
                        <dt class="flex items-center gap-2 font-semibold text-slate-900"><span class="grid h-7 w-7 place-items-center rounded-lg bg-brand-50 text-xs text-brand-600"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span><?= e($t) ?></dt>
                        <dd class="mt-2 text-sm text-slate-600"><?= e($d) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
    </div>
</div>
<?php cta_band('Still have questions?', 'Talk to us - we reply with a short, practical next step.'); ?>
