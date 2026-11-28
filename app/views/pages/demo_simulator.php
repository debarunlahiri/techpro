<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
?>
<section class="page-hero" style="<?= hero_style(8439093) ?>">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6"><?php breadcrumbs($crumbs); ?>
        <h1 class="mt-4 text-3xl font-extrabold text-slate-900">Workflow simulator</h1>
        <p class="mt-2 text-slate-600">Pick a sample enquiry and watch it move through a typical automation. Everything runs in your browser with sandbox data - no real messages are sent.</p>
    </div>
</section>
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
    <div class="rounded-2xl border border-amber-300 bg-amber-50 px-4 py-2 text-sm text-amber-900"><strong>SANDBOX</strong> - illustrative only. Real classification is configured and tested against your data.</div>
    <div class="mt-5 grid gap-3 sm:grid-cols-3" id="simPresets">
        <button class="rounded-xl border border-slate-200 p-4 text-left hover:border-brand-400" data-sim="0"><span class="text-xs font-bold text-brand-600">SAMPLE 1</span>
            <p class="mt-1 text-sm">"Hi, I want to visit a 2BHK this weekend. Budget around 80 lakh."</p>
        </button>
        <button class="rounded-xl border border-slate-200 p-4 text-left hover:border-brand-400" data-sim="1"><span class="text-xs font-bold text-brand-600">SAMPLE 2</span>
            <p class="mt-1 text-sm">"Please send a quotation for 200 units of part #A-114."</p>
        </button>
        <button class="rounded-xl border border-slate-200 p-4 text-left hover:border-brand-400" data-sim="2"><span class="text-xs font-bold text-brand-600">SAMPLE 3</span>
            <p class="mt-1 text-sm">"My refund hasn't arrived and I'm very unhappy."</p>
        </button>
    </div>
    <ol id="simSteps" class="mt-8 space-y-3" aria-live="polite"></ol>
    <div id="simCta" class="mt-8 hidden rounded-2xl bg-brand-50 p-5 ring-1 ring-brand-200">
        <p class="font-semibold text-slate-900">Want this wired to your CRM and channels?</p>
        <div class="mt-3"><?= btn('Request a Consultation', 'book-consultation/?service=business-process-automation', 'primary', 'simulator-demo') ?></div>
    </div>
</div>
