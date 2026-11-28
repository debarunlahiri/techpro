<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var array $questions */
?>
<section class="page-hero" style="<?= hero_style(8439093) ?>">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6"><?php breadcrumbs($crumbs); ?>
        <h1 class="mt-4 text-3xl font-extrabold text-slate-900">AI Business Assessment</h1>
        <p class="mt-2 text-slate-600">Answer a few questions for a <strong>preliminary</strong> suggestion of where AI and automation might help. It is not an audit or a quotation.</p>
    </div>
</section>
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
    <div id="assess" data-questions="<?= e(json_encode(tr_deep($questions), JSON_UNESCAPED_UNICODE)) ?>">
        <form id="assessForm" class="space-y-6"></form>
        <div class="mt-6"><button id="assessGo" class="rounded-lg bg-brand-600 px-5 py-3 font-semibold text-white hover:bg-brand-700">See my suggestion</button></div>
        <div id="assessResult" class="mt-10 hidden" aria-live="polite"></div>
    </div>
</div>
