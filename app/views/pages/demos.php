<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
?>
<?php page_head($crumbs, 'Sandbox', 'Interactive demos', 'All demos use fictional or sandbox data and are clearly labelled. Nothing here sends messages to real customers.', 8386440, 'fa-solid fa-flask'); ?>
<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
    <div class="grid gap-6 md:grid-cols-3">
        <?php foreach ([['fa-solid fa-comments', 'Sample AI chatbot', 'Ask a fictional home-services business about hours, booking, pricing policy and warranty. Answers cite their source; unknown questions trigger a handoff.', 'demos/chatbot/', 'Daily quota applies', 3861958], ['fa-solid fa-diagram-project', 'Workflow simulator', 'Enquiry → AI classification → CRM → human follow-up, using sandbox data.', 'demos/workflow-simulator/', 'Sandbox only', 3183150], ['fa-solid fa-clipboard-check', 'AI Business Assessment', 'A short, conditional questionnaire that produces a preliminary suggestion and an optional consultation request.', 'demos/ai-business-assessment/', 'Preliminary, not an audit', 5716001]] as [$i, $t, $d, $h, $n, $img]): ?>
            <a href="<?= e(url($h)) ?>" class="lift zoom group overflow-hidden rounded-3xl border border-slate-200 bg-white">
                <div class="relative h-48 overflow-hidden"><img src="<?= e(px($img, 700, 420)) ?>" alt="<?= e($t) ?>" loading="lazy" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent"></div><span class="absolute bottom-4 left-4"><?= icon_tile($i, 'h-11 w-11 text-lg') ?></span><span class="glass absolute right-4 top-4 rounded-full px-3 py-1 text-xs font-semibold text-white"><?= e($n) ?></span>
                </div>
                <div class="p-6">
                    <h2 class="text-lg font-bold text-slate-900"><?= e($t) ?></h2>
                    <p class="mt-2 text-sm text-slate-600"><?= e($d) ?></p>
                    <p class="mt-4 text-sm font-semibold text-brand-700">Open demo <i class="fa-solid fa-arrow-right ml-1 transition group-hover:translate-x-1"></i></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="mt-10 rounded-2xl bg-slate-50 p-5 text-sm text-slate-600 ring-1 ring-slate-200"><i class="fa-solid fa-circle-info mr-2 text-brand-600" aria-hidden="true"></i>Voice and document-summariser demos will be added after privacy, rate limits and running costs have been tested.</p>
</div>
<?php cta_band(); ?>
