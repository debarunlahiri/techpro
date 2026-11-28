<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var string $doc */
$s = site();
$name = $s['name'];
$email = $s['email'];
$updated = '28 November 2026';

/* Each section: [id, title, icon, paragraphs[], bullets[], optional table [headers, rows], optional note] */
$docs = [
    'privacy' => ['Privacy Policy', 'Plain-language details of what we collect, why, who sees it and how you stay in control.', 'fa-solid fa-user-shield', 1181671, [
        ['who', 'Who we are', 'fa-regular fa-building', [
            "$name (\"we\", \"us\") operates this website and is the data controller for the personal data described in this policy.",
            'Registered contact: ' . $s['address'] . '. For any privacy question, write to ' . $email . ' or call ' . $s['phone'] . ' (' . $s['hours'] . ').'
        ], []],
        ['collect', 'What we collect', 'fa-solid fa-clipboard-list', [
            'We collect only what you give us, plus a small amount of technical data needed to run and protect the site.'
        ], [
            'Details you submit in our forms: name, business name, work email, phone / WhatsApp number, the service or industry you are interested in, your message or project details, and (for consultations) your preferred date and time.',
            'Consent record: the exact wording you agreed to and the date and time you agreed.',
            'Attribution data: UTM parameters, the website you came from (referrer host), the landing page and first / last visit pages, so we know which channel brought your enquiry.',
            'Technical data: your IP address is used only in a hashed (irreversible) form for rate-limiting and abuse prevention; a session cookie keeps forms secure.',
            'Anonymous usage events (button clicks, demo starts) - recorded only if you accept analytics in the cookie banner. They contain no name, email or phone number.',
            'Demo usage records: how many demo questions were asked today, response time, and outcome (answered / handed off). For AI features we also log token counts and cost - never the text of your question.',
            'AI Business Assessment: your answers are used to build the on-screen suggestion. They are stored only if you choose to submit the follow-up consultation form.'
        ]],
        ['not', 'What we do not collect or do', 'fa-solid fa-ban', [], [
            'We do not collect payment card details, bank information, passwords, Aadhaar / government ID numbers or any special category data through this website. Please do not type them into forms.',
            'We do not sell your personal data and we do not share it with advertisers.',
            'We do not load advertising or cross-site tracking scripts.',
            'Messages typed into the sample chatbot demo are not stored.'
        ]],
        ['why', 'Why we use your data and on what basis', 'fa-solid fa-bullseye', [
            'Our legal basis is your consent (given on each form and in the cookie banner), plus limited legitimate uses that the law permits, such as keeping the site secure.'
        ], [
            'To reply to your enquiry and schedule consultations or demos (consent).',
            'To send you a confirmation email and the follow-up you asked for (consent).',
            'To manage our sales pipeline and keep a record of our conversation (consent / legitimate use).',
            'To understand which pages and channels work, using anonymous events (consent to analytics).',
            'To prevent spam, abuse and misuse of demos, using hashed IP and rate limits (legitimate use).',
            'To meet legal, tax and regulatory obligations where they apply.'
        ]],
        ['sharing', 'Who we share data with', 'fa-solid fa-share-nodes', [
            'Only people who need your data to deal with your request can see it. We use a small number of service providers who act on our instructions.'
        ], [
            'Hosting and infrastructure providers that store the website and database.',
            'Email delivery providers that send acknowledgements and replies.',
            'CRM or workflow tools we use to track enquiries.',
            'AI providers, only if a provider-powered demo is switched on. In that case the text of the demo question is sent to the provider for that single request, together with sample FAQ text. By default the demo runs on our own retrieval engine and sends nothing outside.',
            'Authorities or courts, where we are legally required to disclose information.',
            'A successor business, if we are ever merged or acquired - with the same protections.'
        ]],
        ['thirdparty', 'Third-party content on this site', 'fa-solid fa-globe', [
            'To keep the site fast and good-looking, some resources are loaded directly from other companies. When your browser fetches them, those companies can see your IP address and basic browser details, under their own privacy policies.'
        ], [
            'Google Fonts (typefaces).',
            'cdnjs / Cloudflare (Font Awesome icons) and the Tailwind CSS content delivery network (styling).',
            'Pexels (photographs).',
            'Google Maps (map shown on the About and Contact pages).',
            'WhatsApp, if you click a WhatsApp link, and Facebook, if you click our Facebook link - these open on their own sites.'
        ]],
        ['ai', 'AI features and their limits', 'fa-solid fa-robot', [
            'The sample chatbot, workflow simulator and assessment are demonstrations that use fictional data. AI outputs can be incorrect or incomplete and are not professional, legal, medical or financial advice. Please do not enter personal or confidential information into demos.'
        ], []],
        [
            'retention',
            'How long we keep data',
            'fa-regular fa-clock',
            [
                'We keep data only as long as we need it for the purpose it was collected. Our current retention periods are:'
            ],
            [],
            [['Data', 'Kept for'], [
                ['Enquiry and consultation records', 'Up to 24 months after our last contact, then deleted or anonymised'],
                ['Consent records', 'For as long as the related enquiry record exists'],
                ['Anonymous usage events', 'Up to 12 months'],
                ['Rate-limit counters (hashed IP)', 'Up to 24 hours'],
                ['Session cookie', 'Until you close your browser'],
                ['AI usage logs (no question text)', 'Up to 12 months'],
            ]],
            'These periods are our current working defaults and will be confirmed with legal counsel.'
        ],
        ['security', 'How we protect your data', 'fa-solid fa-lock', [], [
            'HTTPS encryption in transit.',
            'CSRF protection and input validation on every form; spam traps and rate limits against abuse.',
            'Hashed IP addresses; passwords stored only as salted hashes.',
            'Role-based, least-privilege access to the admin area, with an audit log of staff actions.',
            'AI provider keys kept on the server, never in the browser; logs are minimised and redacted.',
            'Data deletion procedures and incident escalation.',
            'No method of transmission or storage is perfectly secure, so we cannot guarantee absolute security.'
        ]],
        ['rights', 'Your rights and choices', 'fa-solid fa-hand-holding-heart', [
            'Under India\'s Digital Personal Data Protection Act, 2023 and similar laws, you have rights over your personal data. To use any of them, email ' . $email . ' from the address you used with us. We may ask you to verify your identity and aim to respond within 30 days.'
        ], [
            'Access: ask for a summary of the personal data we hold about you.',
            'Correction and update: ask us to fix inaccurate or incomplete data.',
            'Erasure: ask us to delete your data from our CRM and records, unless the law requires us to keep it.',
            'Withdraw consent: at any time, as easily as you gave it - for example by emailing us or declining analytics in the cookie banner.',
            'Grievance redressal: raise a complaint with us first; if unresolved, you may approach the Data Protection Board of India.',
            'Nominate another person to exercise your rights in case of death or incapacity.'
        ]],
        ['children', 'Children', 'fa-solid fa-child', [
            'This website is meant for business users and is not directed at children under 18. For education-sector projects, where children\'s data may be involved, we work with the institution to obtain verifiable parental or guardian consent as the law requires.'
        ], []],
        ['transfers', 'Where your data is processed', 'fa-solid fa-earth-asia', [
            'Your data is stored on servers chosen by us and our hosting provider, which may be in India or another country. Where data leaves India we check that the provider offers appropriate safeguards and that the transfer is permitted by law.'
        ], []],
        ['changes', 'Changes to this policy', 'fa-solid fa-pen-to-square', [
            "We may update this policy as our services or the law change. The date at the top shows the latest version; for significant changes we will add a notice on the site."
        ], []],
    ]],

    'terms' => ['Terms of Use', 'The simple rules for using this website, the demos and the information on it.', 'fa-solid fa-file-contract', 3183150, [
        ['accept', 'Accepting these terms', 'fa-regular fa-circle-check', ["By using this website you agree to these terms and to our Privacy Policy. If you do not agree, please do not use the site."], []],
        ['use', 'Using the site', 'fa-solid fa-laptop', ['You may browse the site, try the demos and send us enquiries for lawful, business purposes.'], [
            'Do not attempt to break, overload, scrape or reverse-engineer the site or the demos.',
            'Do not submit false, misleading or unlawful content, or someone else\'s personal data without their permission.',
            'Do not type passwords, payment details, government IDs or confidential information into forms or demos.',
            'We may limit or suspend access to demos (for example daily usage limits) without notice.'
        ]],
        ['info', 'Information, not advice', 'fa-solid fa-circle-info', [
            'Content on this site is general information about our services. It is not professional, legal, medical, financial or investment advice. Demos use fictional data and show how a solution could work; they are not a promise of how your project will perform.'
        ], []],
        ['ai', 'AI outputs', 'fa-solid fa-robot', [
            'AI-generated answers, suggestions and classifications can be wrong or incomplete. Important decisions need human review. We design real projects with review steps, fallbacks and human handoff for this reason.'
        ], []],
        ['services', 'Our services', 'fa-solid fa-handshake', [
            'Descriptions of services, features and integrations on this site are summaries. Actual work is governed by a separate written proposal or agreement that sets out scope, deliverables, fees, third-party charges, support and data terms. If the two conflict, the signed agreement prevails.',
            'We do not guarantee particular savings, search rankings, traffic, leads or results.'
        ], []],
        ['ip', 'Intellectual property', 'fa-regular fa-copyright', [
            "The site design, text, graphics and code belong to $name or its licensors. Photographs are provided by Pexels and remain subject to the Pexels licence. You may view and share pages for personal or internal business use, but you may not copy or republish site content for commercial purposes without our written permission."
        ], []],
        ['links', 'Third-party links and content', 'fa-solid fa-arrow-up-right-from-square', [
            'The site links to and loads content from other services (for example WhatsApp, Facebook, Google Maps, Google Fonts). We do not control them and are not responsible for their content or privacy practices.'
        ], []],
        ['liability', 'Disclaimers and limits of liability', 'fa-solid fa-scale-balanced', [
            'The site and demos are provided "as is" and "as available". To the extent permitted by law, we are not liable for indirect or consequential loss arising from use of the site, and our total liability for any claim relating to the site is limited to the amount you paid us for it, which for free use is nil. Nothing here limits liability that cannot be limited by law.'
        ], []],
        ['law', 'Governing law', 'fa-solid fa-gavel', [
            'These terms are governed by the laws of India. Courts at Delhi have jurisdiction over any dispute, subject to any dispute-resolution clause in a signed agreement.'
        ], [], null, 'Governing-law and liability wording is a working draft to be confirmed with legal counsel.'],
        ['changes', 'Changes', 'fa-solid fa-pen-to-square', ['We may update these terms from time to time. Continued use of the site after an update means you accept the new version.'], []],
    ]],

    'cookies' => ['Cookie & Tracking Notice', 'What small files and browser storage this site uses, and how to control them.', 'fa-solid fa-cookie-bite', 5716001, [
        ['summary', 'In short', 'fa-solid fa-circle-info', [
            'We use one essential session cookie, one language cookie and a small browser-storage entry for your cookie choice. We use no advertising cookies and no third-party trackers. Anonymous usage events are recorded only if you accept them.'
        ], []],
        ['list', 'What we store on your device', 'fa-solid fa-list', [], [], [['Name', 'Type', 'Purpose', 'Lasts'], [
            ['techpro_sid', 'Essential cookie', 'Keeps forms secure (CSRF protection) and keeps staff signed in to the admin area.', 'Until you close the browser'],
            ['lang', 'Preference cookie', 'Remembers whether you chose English or Hindi.', '1 year'],
            ['tp_consent', 'Browser local storage', 'Remembers your accept / decline choice for analytics.', 'Until you clear site data'],
        ]]],
        ['analytics', 'Anonymous analytics events', 'fa-solid fa-chart-simple', [
            'If you accept, we record first-party events such as button clicks, form starts and demo starts. They contain no name, email, phone number or other personal data, and are not shared with anyone. If you decline, no events are recorded and every feature of the site still works.'
        ], []],
        ['third', 'Third-party requests', 'fa-solid fa-globe', [
            'Fonts, icon libraries, styling, photographs and the map are loaded from Google, Cloudflare / cdnjs, Tailwind and Pexels. These providers may receive your IP address and browser details when your browser fetches those files, and may set their own cookies under their own policies. The Google Maps embed on the About and Contact pages may set Google cookies.'
        ], []],
        ['control', 'How to control cookies', 'fa-solid fa-sliders', [], [
            'Use the Accept / Decline buttons on the cookie banner. To change your mind later, clear this site\'s data in your browser and the banner will appear again.',
            'Your browser settings let you block or delete cookies. Blocking the essential cookie may stop forms from submitting.',
            'You can switch the site language at any time using the EN / हिंदी toggle.'
        ]],
    ]],

    'dpa' => ['Data Processing Information', 'How we handle client and customer data when we build and run AI projects for you.', 'fa-solid fa-database', 3861958, [
        ['roles', 'Roles and responsibilities', 'fa-solid fa-people-arrows', [
            'For website enquiries, we act as the controller of your details (see the Privacy Policy). For client projects, you are normally the controller of your customers\' data and we act as your processor, acting only on your documented instructions. The exact roles are recorded in the project agreement.'
        ], []],
        ['data', 'Data we may process for a project', 'fa-solid fa-folder-open', [], [
            'Content you provide: FAQs, price lists, policies, brochures and web pages used to train or ground an assistant.',
            'End-user messages and contact details captured by chatbots, WhatsApp flows or voice agents.',
            'Business records passed through automations: enquiries, quotations, invoices, forms and CRM fields.',
            'Operational metadata: timestamps, message IDs, usage counts, latency and cost.'
        ]],
        ['ai', 'AI providers and models', 'fa-solid fa-robot', [
            'Before any AI provider is used with client data we review its data-processing terms, data retention, data residency, whether inputs are used for model training, and its sub-processors.'
        ], [
            'We select providers that allow training-use to be switched off for your data.',
            'Retrieval is limited to your own content and tenant; documents and web pages are treated as untrusted and tested for prompt injection.',
            'Prompts are minimised and personal data is redacted from logs wherever possible.',
            'Demo, production and client environments use separate credentials.'
        ]],
        ['security', 'Security measures', 'fa-solid fa-shield-halved', [], [
            'Encryption in transit and secrets stored server-side.',
            'Role-based, least-privilege access with audit logs for administrative actions.',
            'Narrow, logged permissions for every integration (CRM, WhatsApp, email, calendar).',
            'Human approval steps before consequential actions such as sending messages or changing records.',
            'Minimised and redacted logging, per-tenant data isolation, quotas and spend caps.'
        ]],
        ['sub', 'Sub-processors', 'fa-solid fa-sitemap', [
            'We use hosting, email, messaging and (where agreed) AI providers as sub-processors under written data-processing terms. We list the sub-processors for your project in the agreement and tell you before adding a new one.'
        ], []],
        ['subject', 'Helping you answer data-subject requests', 'fa-solid fa-user-check', [
            'If one of your customers asks to access, correct or delete their data, we help you locate and act on it within the timelines agreed in the project agreement.'
        ], []],
        ['retention', 'Retention and deletion', 'fa-solid fa-trash-can', [
            'We keep project data for the retention period agreed with you. On termination or on request we return or securely delete it, including backups within a defined cycle, and confirm in writing.'
        ], []],
        ['transfers', 'Cross-border transfers', 'fa-solid fa-earth-asia', [
            'The location of processing depends on the hosting and AI providers chosen. We map data-protection obligations for each jurisdiction and agree transfer safeguards with you before go-live.'
        ], []],
        ['incidents', 'Incident handling', 'fa-solid fa-triangle-exclamation', [
            'If we become aware of a personal-data breach affecting your data we escalate internally straight away and notify you without undue delay with the information you need to meet your own obligations.'
        ], [], null, 'Processor list, retention periods and transfer details are finalised per project with legal counsel.'],
    ]],
];

[$title, $intro, $icon, $img, $sections] = $docs[$doc];
$others = ['privacy' => ['privacy-policy/', 'Privacy Policy', 'fa-solid fa-user-shield'], 'terms' => ['terms/', 'Terms of Use', 'fa-solid fa-file-contract'], 'cookies' => ['cookie-notice/', 'Cookie & Tracking Notice', 'fa-solid fa-cookie-bite'], 'dpa' => ['data-processing/', 'Data Processing Information', 'fa-solid fa-database']];
page_head($crumbs ?? [], 'Last updated: ' . $updated, $title, $intro, $img, $icon);
?>
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6">

    <?php if ($doc === 'privacy'): ?>
        <div class="mb-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ([['fa-hand-holding', 'text-brand-600 bg-brand-50', 'Only what you send us', 'Forms plus minimal technical data.'], ['fa-ban', 'text-rose-600 bg-rose-50', 'No ads, no selling', 'No advertising trackers. Ever.'], ['fa-comment-slash', 'text-amber-600 bg-amber-50', 'Demo chats not stored', 'Only usage counts are logged.'], ['fa-user-check', 'text-emerald-600 bg-emerald-50', 'You are in control', 'Access, correct or delete on request.']] as [$ic, $c, $t, $d]): ?>
                <div class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl text-lg <?= $c ?>"><i class="fa-solid <?= $ic ?>" aria-hidden="true"></i></span>
                    <div>
                        <p class="font-display font-bold text-slate-900"><?= e($t) ?></p>
                        <p class="mt-0.5 text-sm text-slate-600"><?= e($d) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="grid items-start gap-10 lg:grid-cols-4">
        <!-- table of contents -->
        <aside class="min-w-0 lg:sticky lg:top-28">
            <nav aria-label="On this page" class="rounded-3xl border border-slate-200 bg-white p-4">
                <p class="px-3 pb-2 pt-1 text-xs font-bold uppercase tracking-wider text-slate-500">On this page</p>
                <ul class="max-h-[60vh] space-y-0.5 overflow-y-auto">
                    <?php foreach ($sections as $sec): ?><li><a href="#<?= e($sec[0]) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-brand-50 hover:text-brand-700"><i class="<?= e($sec[2]) ?> w-4 text-center text-brand-500" aria-hidden="true"></i><?= e($sec[1]) ?></a></li><?php endforeach; ?>
                </ul>
            </nav>
            <div class="mt-5 rounded-3xl border border-slate-200 bg-white p-4">
                <p class="px-3 pb-2 pt-1 text-xs font-bold uppercase tracking-wider text-slate-500">Related policies</p>
                <?php foreach ($others as $k => [$h, $l, $ic]): if ($k === $doc) continue; ?><a href="<?= e(url($h)) ?>" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-brand-50 hover:text-brand-700"><i class="<?= $ic ?> w-4 text-center text-brand-500" aria-hidden="true"></i><?= e($l) ?></a><?php endforeach; ?>
            </div>
        </aside>

        <!-- content -->
        <div class="min-w-0 space-y-6 lg:col-span-3">
            <?php foreach ($sections as $sec): [$id, $t, $ic, $paras, $bul] = $sec;
                $tbl = $sec[5] ?? null;
                $note = $sec[6] ?? null; ?>
                <section id="<?= e($id) ?>" class="scroll-mt-28 rounded-3xl border border-slate-200 bg-white p-7 sm:p-9">
                    <div class="flex items-center gap-4"><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-lg text-brand-600"><i class="<?= e($ic) ?>" aria-hidden="true"></i></span>
                        <h2 class="font-display text-2xl font-extrabold text-slate-900"><?= e($t) ?></h2>
                    </div>
                    <?php foreach ($paras as $p): ?><p class="mt-5 leading-relaxed text-slate-600"><?= e($p) ?></p><?php endforeach; ?>
                    <?php if ($bul): ?><ul class="mt-5 space-y-3"><?php foreach ($bul as $b): ?><li class="flex gap-3 leading-relaxed text-slate-700"><span class="mt-1.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-100 text-[10px] text-emerald-600"><i class="fa-solid fa-check" aria-hidden="true"></i></span><span><?= e($b) ?></span></li><?php endforeach; ?></ul><?php endif; ?>
                    <?php if ($tbl): [$head, $rows] = $tbl; ?>
                        <div class="mt-5 overflow-x-auto rounded-2xl ring-1 ring-slate-200">
                            <table class="w-full min-w-[34rem] text-left text-sm">
                                <thead class="bg-slate-50 text-slate-900">
                                    <tr><?php foreach ($head as $h): ?><th class="p-4 font-semibold"><?= e($h) ?></th><?php endforeach; ?></tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100"><?php foreach ($rows as $r): ?><tr><?php foreach ($r as $n => $c): ?><td class="p-4 align-top <?= $n === 0 ? 'font-semibold text-slate-900' : 'text-slate-600' ?>"><?= e($c) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    <?php if ($note): ?><p class="mt-5 flex items-start gap-3 rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200"><i class="fa-solid fa-circle-info mt-0.5" aria-hidden="true"></i><span><?= e($note) ?></span></p><?php endif; ?>
                </section>
            <?php endforeach; ?>

            <!-- contact -->
            <section class="rounded-3xl bg-slate-950 p-7 text-white sm:p-9">
                <h2 class="font-display text-2xl font-extrabold">Questions or requests?</h2>
                <p class="mt-2 text-slate-300">Write to us about privacy, data requests or complaints and we will reply as soon as we can.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <a href="mailto:<?= e($email) ?>" class="flex items-center gap-3 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 transition hover:bg-white/10"><i class="fa-regular fa-envelope text-brand-300" aria-hidden="true"></i><span class="break-all text-sm"><?= e($email) ?></span></a>
                    <a href="tel:<?= e(preg_replace('/[^\d+]/', '', $s['phone'])) ?>" class="flex items-center gap-3 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 transition hover:bg-white/10"><i class="fa-solid fa-phone text-brand-300" aria-hidden="true"></i><span class="text-sm"><?= e($s['phone']) ?></span></a>
                    <a href="<?= e($s['map']) ?>" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 transition hover:bg-white/10"><i class="fa-solid fa-location-dot text-brand-300" aria-hidden="true"></i><span class="text-sm"><?= e($s['address']) ?></span></a>
                </div>
            </section>
        </div>
    </div>
</div>
