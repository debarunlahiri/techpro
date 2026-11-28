<?php $card = 'lift group relative rounded-3xl border border-slate-200 bg-white p-7'; ?>

<!-- Hero -->
<section class="page-hero" style="<?= hero_style(8386440) ?>">
    <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 !py-20 sm:px-6 sm:!py-28 lg:grid-cols-2">
        <div>
            <p class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold text-white"><span class="h-2 w-2 rounded-full bg-emerald-400"></span> AI solutions &amp; business automation for Indian businesses</p>
            <h1 class="mt-6 !text-4xl font-extrabold !leading-[1.05] tracking-tight sm:!text-6xl">Transform Your Business with
                <span class="grad-text mt-1 grid" id="heroWords" aria-live="polite">
                    <?php foreach (['AI Chatbots', 'WhatsApp Automation', 'AI Voice Agents', 'Smart Workflows'] as $i => $w): ?>
                        <span class="hero-word col-start-1 row-start-1 <?= $i === 0 ? 'is-on' : '' ?>"><?= e($w) ?></span>
                    <?php endforeach; ?>
                </span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed !text-slate-300">From intelligent chatbots and voice agents to AI-enabled websites and workflow automation, TechPro helps businesses improve customer experience and reduce repetitive work.</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="<?= e(url('book-consultation/')) ?>" data-track="primary_cta_click" data-label="hero" class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-brand-700 shadow-xl shadow-black/20 transition hover:-translate-y-0.5 hover:bg-brand-50"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Book a Free Consultation</a>
                <a href="<?= e(url('ai-solutions/')) ?>" data-track="primary_cta_click" data-label="hero-explore" class="glass inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-sm font-semibold !text-white transition hover:bg-white/20">Explore Solutions <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
            </div>
            <ul class="mt-10 grid max-w-xl gap-3 text-sm !text-slate-200 sm:grid-cols-3">
                <li class="glass rounded-xl px-3 py-2.5"><i class="fa-solid fa-user-check mr-2 text-sky-300" aria-hidden="true"></i>Human review built in</li>
                <li class="glass rounded-xl px-3 py-2.5"><i class="fa-solid fa-lock mr-2 text-sky-300" aria-hidden="true"></i>Secure, server-side AI</li>
                <li class="glass rounded-xl px-3 py-2.5"><i class="fa-solid fa-chart-simple mr-2 text-sky-300" aria-hidden="true"></i>Measured vs. baseline</li>
            </ul>
        </div>

        <!-- illustrative product card: rotates with the heading words -->
        <div class="relative mx-auto w-full max-w-md" id="heroDemo">
            <div class="hero-card relative rounded-3xl bg-white p-5 text-slate-700 shadow-2xl shadow-black/40" style="min-height:25.5rem">

                <!-- scene 1: chatbot -->
                <div class="scene is-on" data-scene>
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3"><span class="grid h-10 w-10 place-items-center rounded-full bg-brand-600 text-white"><i class="fa-solid fa-robot" aria-hidden="true"></i></span>
                        <div>
                            <p class="text-sm font-semibold !text-slate-900">Sample assistant</p>
                            <p class="text-xs !text-green-600"><i class="fa-solid fa-circle text-[6px]" aria-hidden="true"></i> Online - demo</p>
                        </div>
                    </div>
                    <div class="space-y-3 py-4 text-sm">
                        <div class="msg max-w-[80%] rounded-2xl rounded-tl-sm bg-slate-100 px-4 py-2" style="--i:0">Do you offer same-day service?</div>
                        <div class="msg ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-brand-600 px-4 py-2 !text-white" style="--i:1">We try to arrive the same day for urgent issues when slots exist, but it isn't guaranteed.<span class="mt-1 block text-[11px] text-brand-200"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Source: FAQ #5</span></div>
                        <div class="msg max-w-[80%] rounded-2xl rounded-tl-sm bg-slate-100 px-4 py-2" style="--i:2">Can you fix my car?</div>
                        <div class="msg ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-brand-600 px-4 py-2 !text-white" style="--i:3">That isn't in my knowledge base - let me pass you to a team member.<span class="mt-1 block text-[11px] text-brand-200"><i class="fa-solid fa-headset" aria-hidden="true"></i> Human handoff</span></div>
                    </div>
                    <div class="msg absolute -bottom-6 -left-6 hidden items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl sm:flex" style="--i:4"><span class="grid h-9 w-9 place-items-center rounded-full bg-green-100 text-green-600"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></span>
                        <div class="text-xs">
                            <p class="font-semibold !text-slate-900">Lead created in CRM</p>
                            <p class="!text-slate-600">Consent &amp; source recorded</p>
                        </div>
                    </div>
                </div>

                <!-- scene 2: WhatsApp -->
                <div class="scene" data-scene>
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3"><span class="grid h-10 w-10 place-items-center rounded-full bg-green-500 text-xl text-white"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                        <div>
                            <p class="text-sm font-semibold !text-slate-900">Sharma Properties</p>
                            <p class="text-xs !text-green-600"><i class="fa-solid fa-circle text-[6px]" aria-hidden="true"></i> WhatsApp Business</p>
                        </div>
                    </div>
                    <div class="space-y-3 py-4 text-sm">
                        <div class="msg max-w-[80%] rounded-2xl rounded-tl-sm bg-slate-100 px-4 py-2" style="--i:0">Hi, is a 2BHK available? Budget around 80 lakh.</div>
                        <div class="msg ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-green-600 px-4 py-2 !text-white" style="--i:1">Yes, we have 3 options. Which area do you prefer?</div>
                        <div class="msg max-w-[80%] rounded-2xl rounded-tl-sm bg-slate-100 px-4 py-2" style="--i:2">Andheri West</div>
                        <div class="msg ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-green-600 px-4 py-2 !text-white" style="--i:3">Site visit booked for Saturday, 11:00 AM. We will send a reminder.<span class="mt-1 block text-[11px] text-green-100"><i class="fa-solid fa-check-double" aria-hidden="true"></i> Confirmed</span></div>
                    </div>
                    <div class="msg absolute -bottom-6 -left-6 hidden items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl sm:flex" style="--i:4"><span class="grid h-9 w-9 place-items-center rounded-full bg-green-100 text-green-600"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                        <div class="text-xs">
                            <p class="font-semibold !text-slate-900">Site visit booked</p>
                            <p class="!text-slate-600">Saturday, 11:00 AM</p>
                        </div>
                    </div>
                </div>

                <!-- scene 3: voice -->
                <div class="scene" data-scene>
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3"><span class="grid h-10 w-10 place-items-center rounded-full bg-violet-600 text-white"><i class="fa-solid fa-phone-volume" aria-hidden="true"></i></span>
                        <div>
                            <p class="text-sm font-semibold !text-slate-900">Clinic reception line</p>
                            <p class="text-xs !text-violet-600"><i class="fa-solid fa-circle text-[6px]" aria-hidden="true"></i> Incoming call</p>
                        </div>
                    </div>
                    <div class="wave my-4 flex h-10 items-center justify-center gap-1" aria-hidden="true"><?php for ($k = 0; $k < 24; $k++): ?><span style="--d:<?= ($k * 0.07) ?>s"></span><?php endfor; ?></div>
                    <div class="space-y-3 pb-4 text-sm">
                        <div class="msg max-w-[85%] rounded-2xl rounded-tl-sm bg-slate-100 px-4 py-2" style="--i:0"><span class="block text-[11px] font-semibold text-slate-500">Caller</span>I need an appointment for tomorrow.</div>
                        <div class="msg ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-violet-600 px-4 py-2 !text-white" style="--i:1"><span class="block text-[11px] font-semibold text-violet-200">AI receptionist</span>I have 5:30 PM free. Shall I book it?</div>
                        <div class="msg max-w-[85%] rounded-2xl rounded-tl-sm bg-slate-100 px-4 py-2" style="--i:2"><span class="block text-[11px] font-semibold text-slate-500">Caller</span>Yes, please.</div>
                    </div>
                    <div class="msg absolute -bottom-6 -left-6 hidden items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl sm:flex" style="--i:3"><span class="grid h-9 w-9 place-items-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                        <div class="text-xs">
                            <p class="font-semibold !text-slate-900">Appointment booked</p>
                            <p class="!text-slate-600">Tomorrow, 5:30 PM</p>
                        </div>
                    </div>
                </div>

                <!-- scene 4: workflow -->
                <div class="scene" data-scene>
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3"><span class="grid h-10 w-10 place-items-center rounded-full bg-amber-500 text-white"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i></span>
                        <div>
                            <p class="text-sm font-semibold !text-slate-900">Quotation request</p>
                            <p class="text-xs !text-amber-600"><i class="fa-solid fa-circle text-[6px]" aria-hidden="true"></i> Automation running</p>
                        </div>
                    </div>
                    <ol class="space-y-3 py-4 text-sm">
                        <?php foreach ([['fa-envelope', 'Enquiry received', 'Email from a new customer'], ['fa-wand-magic-sparkles', 'AI sorts it', 'Category: Quotation'], ['fa-address-card', 'Saved to CRM', 'Owner: Sales manager'], ['fa-user-check', 'Manager approves', 'Nothing is sent without a human']] as $n => [$ic, $t, $d]): ?>
                            <li class="msg flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 ring-1 ring-slate-200" style="--i:<?= $n ?>"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-amber-100 text-amber-600"><i class="fa-solid <?= $ic ?>" aria-hidden="true"></i></span>
                                <div class="flex-1">
                                    <p class="font-semibold !text-slate-900"><?= e($t) ?></p>
                                    <p class="text-xs !text-slate-600"><?= e($d) ?></p>
                                </div><i class="fa-solid fa-circle-check text-green-500" aria-hidden="true"></i>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <div class="msg absolute -bottom-6 -left-6 hidden items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl sm:flex" style="--i:4"><span class="grid h-9 w-9 place-items-center rounded-full bg-amber-100 text-amber-600"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
                        <div class="text-xs">
                            <p class="font-semibold !text-slate-900">Ready for approval</p>
                            <p class="!text-slate-600">Human stays in control</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-9 flex items-center justify-center gap-2" role="tablist" aria-label="Examples">
                <?php foreach (['Chatbot', 'WhatsApp', 'Voice', 'Workflow'] as $i => $l): ?>
                    <button type="button" role="tab" data-dot="<?= $i ?>" class="hero-dot rounded-full px-3 py-1.5 text-xs font-semibold text-white/70 ring-1 ring-white/25 transition hover:text-white <?= $i === 0 ? 'is-on' : '' ?>"><?= e($l) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Benefit strip -->
<section class="relative z-10 -mt-10 px-4 sm:px-6">
    <div class="mx-auto grid max-w-5xl gap-4 rounded-3xl bg-white p-5 ring-1 ring-slate-100 sm:grid-cols-3 sm:p-6">
        <?php foreach ([['fa-clock', 'text-brand-600 bg-brand-50', '24x7', 'Replies to customers any time'], ['fa-language', 'text-orange-600 bg-orange-50', 'Multilingual', 'Hindi, English and more languages'], ['fa-user-shield', 'text-emerald-600 bg-emerald-50', '100%', 'You stay in control']] as [$i, $c, $big, $t]): ?>
            <div class="flex items-center gap-4"><span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-2xl <?= $c ?>"><i class="fa-solid <?= $i ?>" aria-hidden="true"></i></span>
                <div>
                    <p class="font-display text-2xl font-extrabold text-slate-900"><?= e($big) ?></p>
                    <p class="text-sm text-slate-600"><?= e($t) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Trust strip -->
<section class="border-b border-slate-200 bg-white py-7">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-8 gap-y-3 px-4 text-sm text-slate-500 sm:px-6">
        <span class="font-semibold text-slate-800">Built for</span>
        <?php foreach ([['fa-house-chimney', 'Real estate'], ['fa-stethoscope', 'Clinics (admin)'], ['fa-graduation-cap', 'Education'], ['fa-cart-shopping', 'Retail & e-commerce'], ['fa-truck-field', 'Distributors'], ['fa-briefcase', 'Professional services']] as [$i, $l]): ?>
            <span class="inline-flex items-center gap-2"><i class="fa-solid <?= $i ?> text-brand-500" aria-hidden="true"></i><?= e($l) ?></span>
        <?php endforeach; ?>
    </div>
</section>

<!-- Problems (visual) -->
<section class="bg-slate-50 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Sound familiar?</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Every business owner faces these problems</h2>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ([['fa-moon', 'bg-indigo-600', 'Customers message at night - nobody replies', 1181263], ['fa-repeat', 'bg-amber-500', 'Same questions answered 50 times a day', 3769021], ['fa-book', 'bg-rose-600', 'Leads lost in notebooks and Excel sheets', 4065876], ['fa-phone-slash', 'bg-sky-600', 'Phone calls missed while you are busy', 7567443]] as [$i, $g, $t, $img]): ?>
                <div class="lift relative rounded-3xl bg-white ring-1 ring-slate-200">
                    <div class="zoom relative h-40 overflow-hidden rounded-t-3xl"><img src="<?= e(px($img, 600, 320)) ?>" alt="" loading="lazy" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                    </div>
                    <span class="absolute left-5 top-32 grid h-16 w-16 place-items-center rounded-2xl <?= $g ?> text-2xl text-white shadow-xl ring-4 ring-white"><i class="fa-solid <?= $i ?>" aria-hidden="true"></i></span>
                    <p class="px-5 pb-6 pt-12 text-base font-semibold leading-snug text-slate-900"><?= e($t) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-10 flex justify-center"><span class="inline-flex items-center gap-3 rounded-full bg-brand-600 px-6 py-3 text-sm font-bold text-white"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>TechPro fixes all of these<i class="fa-solid fa-arrow-down" aria-hidden="true"></i></span></div>
    </div>
</section>

<!-- Core solutions -->
<?php section_open('Six core solutions', 'Start with the problem that costs you most. Each service page explains deliverables, integrations, limits and how engagement works.'); ?>
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach (['ai-chatbot-development', 'whatsapp-ai-automation', 'ai-voice-agents', 'ai-website-development', 'business-process-automation', 'custom-ai-agent-development'] as $sl): $sv = services()[$sl]; ?>
        <a href="<?= e(url($sl . '/')) ?>" class="<?= $card ?>">
            <?= icon_tile($sv['icon']) ?>
            <h3 class="mt-4 text-lg font-semibold text-slate-900"><?= e($sv['name']) ?></h3>
            <p class="mt-2 text-sm text-slate-600"><?= e($sv['short']) ?></p>
            <p class="mt-4 flex items-center justify-between text-xs font-semibold text-brand-700"><span class="rounded-full bg-brand-50 px-2.5 py-1"><?= e($sv['status']) ?></span><span class="transition group-hover:translate-x-1">Learn more <i class="fa-solid fa-arrow-right ml-1"></i></span></p>
        </a>
    <?php endforeach; ?>
</div>
<?php section_close(); ?>

<!-- Outcomes -->
<?php section_open('What you can expect', 'Outcomes we design for and measure - not promises of specific numbers.', 'bg-slate-50'); ?>
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ([['fa-bolt', 'Faster first response', 'Enquiries get an immediate, useful reply even outside office hours.'], ['fa-hourglass-half', 'Less repetitive work', "Routine questions and data entry move off your team's plate."], ['fa-address-card', 'Structured lead capture', 'Every enquiry lands in your CRM with source and consent recorded.'], ['fa-chart-pie', 'Better visibility', 'Dashboards show pipeline, response times and AI cost.']] as [$i, $t, $d]): ?>
        <div class="lift rounded-3xl bg-white p-7 shadow-sm ring-1 ring-slate-200">
            <span class="grid h-11 w-11 place-items-center rounded-full bg-brand-50 text-brand-600"><i class="fa-solid <?= $i ?>" aria-hidden="true"></i></span>
            <h3 class="mt-4 font-semibold text-slate-900"><?= e($t) ?></h3>
            <p class="mt-2 text-sm text-slate-600"><?= e($d) ?></p>
        </div>
    <?php endforeach; ?>
</div>
<?php section_close(); ?>

<!-- Industries -->
<?php section_open('Solutions by industry', 'We begin with a few verticals where we can show a distinct workflow.'); ?>
<?php $indImg = ['real-estate' => 106399, 'healthcare-administration' => 305568, 'education' => 3769021]; ?>
<div class="grid gap-6 sm:grid-cols-3">
    <?php foreach (industries() as $sl => $in): $img = $indImg[$sl] ?? 5716001; ?>
        <a href="<?= e(url('industries/' . $sl . '/')) ?>" class="lift zoom group overflow-hidden rounded-3xl border border-slate-200 bg-white">
            <div class="relative h-48 overflow-hidden"><img src="<?= e(px($img, 700, 420)) ?>" alt="<?= e($in['name']) ?>" loading="lazy" class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent"></div>
                <span class="absolute bottom-4 left-4"><?= icon_tile($in['icon'], 'h-11 w-11 text-lg') ?></span>
            </div>
            <div class="p-6">
                <h3 class="font-semibold text-slate-900"><?= e($in['name']) ?></h3>
                <p class="mt-2 text-sm text-slate-600"><?= e($in['problem']) ?></p>
                <p class="mt-4 text-xs font-semibold text-brand-700">See the workflow <i class="fa-solid fa-arrow-right ml-1 transition group-hover:translate-x-1"></i></p>
            </div>
        </a>
    <?php endforeach; ?>
</div>
<?php section_close(); ?>

<!-- Why TechPro (photo split) -->
<section class="bg-white py-4 sm:py-8">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2">
        <div class="relative">
            <img src="<?= e(px(3182812, 900, 700)) ?>" alt="Team collaborating around a laptop" loading="lazy" class="h-[26rem] w-full rounded-3xl object-cover">
            <div class="absolute -bottom-6 -right-4 hidden rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-100 sm:block">
                <p class="font-display text-2xl font-extrabold text-brand-700">30 min</p>
                <p class="text-xs text-slate-500">free scoping consultation</p>
            </div>
        </div>
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">Why TechPro</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Practical AI, built around your team</h2>
            <p class="mt-4 text-lg text-slate-600">We start with one workflow worth automating, measure it against a baseline, and keep people in the loop where it matters.</p>
            <ul class="mt-6 space-y-4">
                <?php foreach ([['fa-bullseye', 'Outcome first', 'Business problem and baseline before technology.'], ['fa-shield-halved', 'Secure by default', 'Provider keys stay server-side; access is logged.'], ['fa-user-check', 'Human in the loop', 'Review, fallbacks and handoff are designed in.']] as [$i, $t, $d]): ?>
                    <li class="flex gap-4"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><i class="fa-solid <?= $i ?>" aria-hidden="true"></i></span>
                        <div>
                            <p class="font-semibold text-slate-900"><?= e($t) ?></p>
                            <p class="text-sm text-slate-600"><?= e($d) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- Demos -->
<section class="page-hero mt-8 !py-0" style="<?= hero_style(546819) ?>">
    <div class="py-20 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-3xl font-extrabold !text-white sm:text-4xl">Try it yourself</h2>
            <p class="mt-2 max-w-3xl text-slate-300">Sandbox demos using fictional data - nothing you type triggers real messages.</p>
            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                <?php foreach ([['fa-solid fa-comments', 'Sample AI chatbot', 'Ask a fictional home-services company questions and see answers with sources.', 'demos/chatbot/'], ['fa-solid fa-diagram-project', 'Workflow simulator', 'Watch an enquiry move through AI classification, CRM and human follow-up.', 'demos/workflow-simulator/'], ['fa-solid fa-clipboard-check', 'AI Business Assessment', 'Answer a few questions for a preliminary suggestion of where AI could help.', 'demos/ai-business-assessment/']] as [$i, $t, $d, $h]): ?>
                    <a href="<?= e(url($h)) ?>" class="group glass rounded-3xl p-7 transition hover:-translate-y-1 hover:bg-white/15">
                        <?= icon_tile($i) ?><h3 class="mt-4 font-semibold"><?= e($t) ?></h3>
                        <p class="mt-2 text-sm text-slate-300"><?= e($d) ?></p>
                        <p class="mt-4 text-sm font-semibold text-sky-300">Open demo <i class="fa-solid fa-arrow-right ml-1 transition group-hover:translate-x-1"></i></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Process -->
<section class="py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">In three easy steps</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">How TechPro works</h2>
        </div>
        <div class="relative mt-12 grid gap-8 md:grid-cols-3">
            <div class="pointer-events-none absolute left-[16%] right-[16%] top-14 hidden border-t-2 border-dashed border-brand-200 md:block"></div>
            <?php foreach ([['fa-comments', 'Tell us your problem', 'A free 30-minute chat. No technical words.', 'bg-brand-600'], ['fa-screwdriver-wrench', 'We build it for you', 'Chatbot, WhatsApp or website - tested before it goes live.', 'bg-indigo-600'], ['fa-sack-dollar', 'You get more customers', 'Faster replies, no lost leads, less daily work.', 'bg-emerald-600']] as $n => [$i, $t, $d, $g]): ?>
                <div class="relative text-center">
                    <span class="relative mx-auto grid h-28 w-28 place-items-center rounded-full <?= $g ?> text-4xl text-white shadow-xl ring-8 ring-white"><i class="fa-solid <?= $i ?>" aria-hidden="true"></i></span>
                    <h3 class="mt-6 text-xl font-extrabold text-slate-900"><?= e($t) ?></h3>
                    <p class="mx-auto mt-2 max-w-xs text-slate-600"><?= e($d) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-14 text-center text-sm font-bold uppercase tracking-wider text-slate-400">Step by step</p>
        <?php $picons = ['fa-magnifying-glass', 'fa-bullseye', 'fa-code', 'fa-plug-circle-bolt', 'fa-vial-circle-check', 'fa-rocket', 'fa-headset']; ?>
        <ol class="mt-5 flex flex-wrap justify-center gap-3">
            <?php foreach (process_steps() as $i => [$t, $d]): ?>
                <li class="inline-flex items-center gap-3 rounded-full bg-white py-2 pl-2 pr-5 shadow-sm ring-1 ring-slate-200"><span class="grid h-9 w-9 place-items-center rounded-full bg-brand-50 text-brand-600"><i class="fa-solid <?= $picons[$i] ?>" aria-hidden="true"></i></span><span class="text-sm font-semibold text-slate-800"><?= e($t) ?></span></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Case studies -->
<?php section_open('Case studies', 'We publish results only with baseline, method, timeframe and client permission.', 'bg-slate-50'); ?>
<div class="flex flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200 sm:flex-row sm:items-center">
    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600"><i class="fa-solid fa-hourglass-start" aria-hidden="true"></i></span>
    <p class="flex-1">Our first verified case studies are being prepared with clients. Until they are published, we will not show invented numbers or unnamed "success stories".</p>
    <a class="font-semibold text-brand-700 hover:underline" href="<?= e(url('case-studies/')) ?>">How we document results <i class="fa-solid fa-arrow-right ml-1"></i></a>
</div>
<?php section_close(); ?>

<!-- Engagement -->
<section class="py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-wider text-brand-600">What you get</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Pay only for what you need</h2>
            <p class="mx-auto mt-3 max-w-2xl text-lg text-slate-600">Clear pricing - we quote after a free chat.</p>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php $eic = ['fa-comments', 'fa-brands fa-whatsapp', 'fa-microphone-lines', 'fa-globe', 'fa-gears', 'fa-robot'];
            foreach (engagement_models() as $k => [$o, $b, $c]): $ic = $eic[$k] ?? 'fa-star'; ?>
                <div class="lift rounded-3xl border border-slate-200 bg-white p-7">
                    <?= icon_tile((str_starts_with($ic, 'fa-brands') ? '' : 'fa-solid ') . $ic) ?>
                    <h3 class="mt-4 text-lg font-bold text-slate-900"><?= e($o) ?></h3>
                    <p class="mt-2 inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700"><i class="fa-solid fa-receipt" aria-hidden="true"></i><?= e($b) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-8 text-center text-sm text-slate-500"><i class="fa-solid fa-circle-info mr-1" aria-hidden="true"></i>Every proposal states inclusions, exclusions, third-party charges, usage caps, overage rates, data ownership, support hours, SLA, change-request process and renewal terms.</p>
    </div>
</section>

<!-- FAQ -->
<?php section_open('Frequently asked questions', '', 'bg-slate-50'); ?>
<div class="max-w-3xl rounded-2xl bg-white px-6 ring-1 ring-slate-200"><?php faq_list(array_slice(global_faqs(), 0, 4)); ?></div>
<p class="mt-4"><a class="font-semibold text-brand-700 hover:underline" href="<?= e(url('resources/')) ?>">More questions and glossary <i class="fa-solid fa-arrow-right ml-1"></i></a></p>
<?php section_close(); ?>

<!-- Final CTA -->
<section class="page-hero text-center" style="<?= hero_style(3184418) ?>">
    <div class="relative mx-auto max-w-3xl px-4">
        <h2 class="text-3xl font-extrabold !text-white sm:text-5xl">Ready to find your first practical AI win?</h2>
        <p class="mt-4 text-lg !text-slate-200">A 30-minute consultation to identify one workflow worth automating - no obligation.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a data-track="primary_cta_click" data-label="final" href="<?= e(url('book-consultation/')) ?>" class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 font-bold text-brand-700 shadow-xl transition hover:-translate-y-0.5"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> Book a Free Consultation</a>
            <a href="<?= e(url('custom-solution-brief/')) ?>" class="glass inline-flex items-center gap-2 rounded-full px-7 py-3.5 font-semibold !text-white hover:bg-white/20"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Send a solution brief</a>
        </div>
    </div>
</section>
