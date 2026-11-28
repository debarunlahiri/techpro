<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var array $svc */
$ctaPath = $svc['cta'] === 'Book a Demo' || $svc['cta'] === 'Request a Consultation' ? 'book-consultation/?service=' . $svc['slug'] : 'contact/?service=' . $svc['slug'];
$demoLinks = ['chatbot' => ['Try the sample chatbot', 'demos/chatbot/'], 'simulator' => ['See the workflow simulator', 'demos/workflow-simulator/'], 'assessment' => ['Take the AI Business Assessment', 'demos/ai-business-assessment/']];
?>
<?php $svcImg = ['ai-chatbot-development' => 8386440, 'whatsapp-ai-automation' => 267350, 'ai-voice-agents' => 3861969, 'ai-website-development' => 546819, 'business-process-automation' => 3183150, 'ai-crm-automation' => 7567443, 'document-ai' => 4065876, 'custom-ai-agent-development' => 8439093, 'ai-integration-api-development' => 1181675]; ?>
<?php $ogImage = px($svcImg[$svc['slug']] ?? 3861958, 1200, 630); $ogAlt = $svc['name']; ?>
<section class="page-hero" style="<?= hero_style($svcImg[$svc['slug']] ?? 3861958) ?>">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <?php breadcrumbs($crumbs); ?>
        <p class="glass mt-6 inline-block rounded-full px-4 py-1 text-xs font-semibold !text-white"><?= e($svc['status']) ?></p>
        <h1 class="mt-4 max-w-3xl font-extrabold tracking-tight"><?= e($svc['h1']) ?></h1>
        <p class="mt-5 max-w-2xl text-lg"><?= e($svc['short']) ?></p>
        <div class="mt-8 flex flex-wrap gap-3">
            <?= btn($svc['cta'], $ctaPath, 'primary', 'service-' . $svc['slug']) ?>
            <?php if ($svc['demo']): [$dl, $dp] = $demoLinks[$svc['demo']];
                echo '<span class="glass rounded-full">' . btn($dl, $dp, 'secondary') . '</span>';
            endif; ?>
        </div>
    </div>
</section>
<!-- quick facts -->
<section class="relative z-10 -mt-8 px-4 sm:px-6">
    <div class="mx-auto grid max-w-7xl divide-slate-200 overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 sm:grid-cols-2 sm:divide-x lg:grid-cols-4">
        <?php foreach ([['fa-flag', 'Status', $svc['status']], ['fa-plug', 'Works with', count($svc['integrations']) . ' tools'], ['fa-user-check', 'Safety', 'Human review built in'], ['fa-receipt', 'Pricing', 'Quoted after scoping']] as [$ic, $k, $v]): ?>
            <div class="flex items-center gap-4 p-5"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600"><i class="fa-solid <?= $ic ?>" aria-hidden="true"></i></span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?= e($k) ?></p>
                    <p class="font-semibold text-slate-900"><?= e($v) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- overview -->
<section class="py-20">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Overview</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Who it is for</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600"><?= e($svc['for']) ?></p>
            <div class="mt-8 border-l-4 border-rose-400 bg-rose-50 p-6">
                <h3 class="font-display text-lg font-bold text-slate-900">The problem it solves</h3>
                <p class="mt-2 leading-relaxed text-slate-700"><?= e($svc['problem']) ?></p>
            </div>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-2 shadow-sm">
            <h3 class="px-6 pb-2 pt-5 font-display text-lg font-bold text-slate-900">Use cases &amp; workflows</h3>
            <ol class="divide-y divide-slate-100">
                <?php foreach ($svc['usecases'] as $n => $u): ?>
                    <li class="flex gap-4 px-6 py-4"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white"><?= $n + 1 ?></span>
                        <p class="pt-0.5 text-slate-700"><?= e($u) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- features + integrations -->
<section class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <p class="text-sm font-bold uppercase tracking-wider text-brand-600">What you get</p>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Features &amp; deliverables</h2>
        <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($svc['features'] as $f): ?>
                <li class="flex items-center gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-emerald-100 text-sm text-emerald-700"><i class="fa-solid fa-check" aria-hidden="true"></i></span><span class="font-medium leading-snug text-slate-800"><?= e($f) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <div class="mt-12 flex flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200 lg:flex-row lg:items-center">
            <p class="flex shrink-0 items-center gap-2 font-display font-bold text-slate-900"><i class="fa-solid fa-plug text-brand-600" aria-hidden="true"></i>Integrations</p>
            <div class="flex flex-wrap gap-2"><?php foreach ($svc['integrations'] as $i): ?><span class="rounded-full bg-slate-100 px-4 py-1.5 text-sm font-medium text-slate-700"><?= e($i) ?></span><?php endforeach; ?></div>
        </div>
    </div>
</section>

<!-- implementation -->
<section class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Step by step</p>
        <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">How implementation works</h2>
        <?php $picons = ['fa-magnifying-glass', 'fa-bullseye', 'fa-code', 'fa-plug-circle-bolt', 'fa-vial-circle-check', 'fa-rocket', 'fa-headset']; ?>
        <div class="mt-12 rounded-3xl bg-slate-50 px-4 py-12 ring-1 ring-slate-200 sm:px-6">
            <?php flow(array_map(fn($st, $ic) => ['fa-solid ' . $ic, $st[0], $st[1]], process_steps(), $picons), false); ?>
        </div>
        <div class="mt-8 rounded-2xl bg-slate-50 p-7 ring-1 ring-slate-200">
            <h3 class="flex items-center gap-3 font-display text-lg font-bold text-slate-900"><span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-600"><i class="fa-solid fa-handshake" aria-hidden="true"></i></span>What we need from you</h3>
            <ul class="mt-5 grid gap-4 md:grid-cols-3"><?php foreach ($svc['responsibilities'] as $r): ?><li class="flex gap-3 rounded-xl bg-white p-4 text-sm text-slate-700 ring-1 ring-slate-200"><i class="fa-solid fa-circle-check mt-0.5 text-emerald-500" aria-hidden="true"></i><span><?= e($r) ?></span></li><?php endforeach; ?></ul>
        </div>
    </div>
</section>

<!-- trust -->
<section class="bg-slate-950 py-20 text-white">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3">
        <?php foreach ([['fa-shield-halved', 'text-emerald-300', 'Security, privacy & human review', $svc['security']], ['fa-circle-exclamation', 'text-amber-300', 'Limitations', $svc['limits']], ['fa-indian-rupee-sign', 'text-sky-300', 'Pricing approach', $svc['pricing']]] as [$ic, $c, $t, $d]): ?>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-7"><i class="fa-solid <?= $ic ?> text-2xl <?= $c ?>" aria-hidden="true"></i>
                <h2 class="mt-4 font-display text-xl font-bold"><?= e($t) ?></h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300"><?= e($d) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- faq -->
<section class="py-20">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Questions</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">FAQ</h2>
            <p class="mt-4 text-slate-600">Tell us your use case and volumes and we will reply with a scoped plan.</p>
            <div class="mt-6"><?= btn($svc['cta'], $ctaPath, 'primary', 'faq-' . $svc['slug']) ?></div>
        </div>
        <div class="rounded-3xl bg-white px-7 py-2 ring-1 ring-slate-200 lg:col-span-2"><?php faq_list($svc['faqs']); ?></div>
    </div>
</section>
<?php cta_band(); ?>
