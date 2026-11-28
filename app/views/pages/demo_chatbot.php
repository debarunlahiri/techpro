<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
?>
<?php page_head($crumbs, 'Live demo', 'Sample AI chatbot', 'Meet the assistant for BrightPath Home Services, a fictional company. It answers only from a sample FAQ and says so when it does not know.', 8439093, 'fa-solid fa-comments'); ?>
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <p class="flex items-start gap-3 rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200"><i class="fa-solid fa-flask mt-0.5" aria-hidden="true"></i><span><strong>DEMO</strong> - fictional data. Don't enter personal or confidential information. Daily usage limits apply. Questions are not stored; only usage counts are logged.</span></p>

    <div class="mt-8 grid items-start gap-8 lg:grid-cols-5">
        <!-- chat window -->
        <div class="lg:col-span-3">
            <div id="chat" class="overflow-hidden rounded-[1.75rem] bg-white shadow-2xl shadow-slate-900/10 ring-1 ring-slate-200">
                <div class="flex items-center gap-3 bg-slate-900 px-5 py-4 text-white">
                    <span class="relative grid h-11 w-11 place-items-center rounded-full bg-brand-600 text-lg"><i class="fa-solid fa-house-chimney-window" aria-hidden="true"></i><span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-emerald-400 ring-2 ring-slate-900"></span></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-display font-bold leading-tight">BrightPath Home Services</p>
                        <p class="text-xs text-slate-300">AI assistant · Online - demo</p>
                    </div>
                    <button type="button" id="chatReset" class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/20"><i class="fa-solid fa-rotate-right mr-1" aria-hidden="true"></i>Restart</button>
                </div>
                <div id="chatLog" class="h-[30rem] space-y-4 overflow-y-auto bg-slate-50 p-5" aria-live="polite">
                    <div class="chat-row flex items-end gap-2">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-600 text-xs text-white"><i class="fa-solid fa-robot" aria-hidden="true"></i></span>
                        <div class="max-w-[85%] rounded-2xl rounded-bl-sm bg-white px-4 py-2.5 text-sm text-slate-800 shadow-sm ring-1 ring-slate-200">Hi! I'm the BrightPath sample assistant. Ask about services, hours, booking, pricing policy, areas or warranty.</div>
                    </div>
                </div>
                <div id="chatChips" class="flex flex-wrap gap-2 border-t border-slate-200 bg-white px-4 pt-3">
                    <?php foreach ([[2, 'What are your opening hours?'], [3, 'How do I book a service visit?'], [8, 'Is there a warranty on repairs?'], [0, 'Do you fix cars?']] as [$fid, $q]): ?><button type="button" data-suggest="<?= e($q) ?>" <?= $fid ? ' data-faq="' . $fid . '"' : '' ?> class="rounded-full bg-brand-50 px-3.5 py-1.5 text-sm font-medium text-brand-700 ring-1 ring-brand-100 transition hover:bg-brand-100"><?= e($q) ?></button><?php endforeach; ?>
                </div>
                <form id="chatForm" class="flex items-center gap-2 bg-white p-4">
                    <label class="sr-only" for="chatInput">Your question</label>
                    <input id="chatInput" maxlength="300" autocomplete="off" placeholder="e.g. Do you offer same-day service?" class="min-w-0 flex-1 rounded-full border-0 bg-slate-100 px-5 py-3 text-sm text-slate-900 ring-1 ring-transparent transition focus:bg-white focus:ring-2 focus:ring-brand-600">
                    <button class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-brand-600 text-white transition hover:bg-brand-700" aria-label="Send"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>
                </form>
            </div>
            <div id="chatCta" class="mt-6 hidden flex-col gap-4 rounded-3xl bg-brand-700 p-6 text-white sm:flex-row sm:items-center sm:justify-between">
                <p class="font-display text-lg font-bold">Want an assistant like this trained on your own content?</p>
                <?= btn('Get a Custom Quote', 'contact/?service=ai-chatbot-development', 'secondary', 'chatbot-demo') ?>
            </div>
        </div>

        <!-- behind the scenes -->
        <aside class="space-y-5 lg:col-span-2 lg:sticky lg:top-28">
            <div class="rounded-3xl bg-slate-950 p-6 text-white">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 font-display text-lg font-bold"><i class="fa-solid fa-microscope text-brand-300" aria-hidden="true"></i>Behind the scenes</h2><span id="btsTime" class="hidden rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300"></span>
                </div>
                <p id="btsEmpty" class="mt-4 text-sm text-slate-400">Ask a question and watch how the assistant finds the answer - live.</p>
                <ol id="btsSteps" class="mt-4 space-y-3"></ol>
                <div id="btsConf" class="mt-5 hidden">
                    <div class="flex justify-between text-xs text-slate-400"><span>Match confidence</span><span id="btsConfVal"></span></div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10">
                        <div id="btsConfBar" class="h-full w-0 rounded-full bg-emerald-400 transition-all duration-700"></div>
                    </div>
                </div>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="font-display text-lg font-bold text-slate-900">What a real deployment adds</h2>
                <ul class="mt-4 space-y-3 text-sm text-slate-700">
                    <?php foreach ([['fa-file-pdf', 'Learns from your PDFs, price lists and website'], ['fa-language', 'Answers in many languages - Hindi, English and more'], ['fa-address-card', 'Captures leads straight into your CRM'], ['fa-brands fa-whatsapp', 'Works on WhatsApp and phone too'], ['fa-user-check', 'Hands over to your team with the full chat'], ['fa-chart-column', 'Shows which questions it could not answer']] as [$ic, $t]): ?>
                        <li class="flex items-center gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><i class="<?= str_contains($ic, 'brands') ? '' : 'fa-solid ' ?><?= $ic ?>" aria-hidden="true"></i></span><?= e($t) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>
<?php cta_band(); ?>
