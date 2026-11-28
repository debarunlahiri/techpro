<?php

declare(strict_types=1);

/** Site-wide content. Keep claims factual: no guaranteed savings/rankings/accuracy. */

function site(): array
{
    return [
        'name' => env('APP_NAME', 'TechPro IT Solutions'),
        'tagline' => 'Your Trusted Technology Partner',
        'email' => env('CONTACT_EMAIL', 'info@techproitsolutions.in'),
        'phone' => env('CONTACT_PHONE', '+91 97171 29996'),
        'phone_alt' => env('CONTACT_PHONE_ALT', '011 43059996'),
        'whatsapp' => preg_replace('/\D/', '', env('WHATSAPP_NUMBER', '919717129996')),
        'address' => env('CONTACT_ADDRESS', 'Aggarwal Towers, Patparganj, Delhi - 110092'),
        'hours' => env('CONTACT_HOURS', 'Mon - Sat: 10:00 AM - 6:00 PM'),
        'facebook' => env('FACEBOOK_URL', 'https://www.facebook.com/techproitsolutions/'),
        'website' => env('SITE_WEBSITE', 'https://techproitsolutions.in'),
        'map' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(env('CONTACT_ADDRESS', 'Aggarwal Towers, Patparganj, Delhi - 110092')),
    ];
}

function process_steps(): array
{
    return [
        ['Discover', 'We map your current process, volumes, channels and pain points.'],
        ['Scope', 'Agreed deliverables, integrations, exclusions, third-party costs and success measures.'],
        ['Build', 'Iterative build on your approved content and data, with demo and staging environments.'],
        ['Integrate', 'Connect to your CRM, WhatsApp, email, calendar or internal tools with narrow, logged permissions.'],
        ['Test', 'Functional, security, prompt-injection and fallback testing before anything goes live.'],
        ['Deploy', 'Staged rollout with monitoring, quotas and a clear human-handoff path.'],
        ['Support', 'Monitoring, tuning, usage reports and maintenance under a support plan.'],
    ];
}

function service_options(): array
{
    $o = [];
    foreach (services() as $s) $o[$s['slug']] = $s['name'];
    $o['not-sure'] = 'Not sure yet - advise me';
    return $o;
}

function services(): array
{
    static $s = null;
    if ($s !== null) return $s;
    $std = [
        'responsibilities' => [
            'Provide approved source content (FAQs, price lists, policies) and a named content owner.',
            'Give timely access to the systems we integrate with (CRM, WhatsApp Business account, calendar, etc.).',
            'Nominate a person to review conversations/outputs during pilot and sign off before go-live.',
        ],
        'pricing' => 'Priced per scope: setup plus monthly support and usage. We publish no fixed price until your volumes, integrations and support needs are known - request a scoped quote.',
    ];
    $list = [
        [
            'slug' => 'ai-chatbot-development',
            'name' => 'AI Chatbot Development',
            'icon' => 'fa-solid fa-comments',
            'priority' => 'P1',
            'status' => 'Launch offer',
            'h1' => 'AI chatbots that answer customers from your own content and hand over to your team',
            'short' => 'Website and knowledge-base assistants that answer from approved content, capture leads and escalate to a human.',
            'for' => 'Businesses that lose enquiries to slow replies or repeat the same answers daily - clinics, real-estate agents, schools, distributors, retailers and service firms.',
            'problem' => 'Visitors leave when nobody answers after hours, and staff spend hours on questions already answered on the website or in PDFs.',
            'usecases' => [
                'Answer product, pricing-policy, timing and eligibility questions from your approved FAQ and documents, with source references.',
                'Collect name, need and contact details, then create a lead in your CRM.',
                'Offer multilingual answers (for example English and Hindi) where your content is available in those languages.',
                'Hand the conversation to a person with the full transcript when confidence is low or the visitor asks.',
            ],
            'features' => ['Retrieval over your documents (RAG) with citations', 'Says "I don\'t know" and offers handoff when evidence is missing', 'Lead capture and CRM sync', 'Conversation analytics and unanswered-question reports', 'Daily usage quotas and spend caps', 'Admin view of conversations and AI cost'],
            'integrations' => ['Website embed', 'Zoho CRM / HubSpot / webhook', 'Email notifications', 'WhatsApp (as a separate channel)', 'Calendar booking'],
            'security' => 'Provider keys stay server-side. Retrieval is limited to your own content and tenant. Uploaded documents and web content are treated as untrusted and tested for prompt injection. Prompts are minimised and redacted in logs.',
            'limits' => 'The assistant answers only from supplied content. It can be wrong or incomplete, so we configure fallbacks, review samples with you and never present it as 100% accurate or as a replacement for professional advice.',
            'faqs' => [
                ['Will the chatbot make things up?', 'Language models can produce incorrect text. We reduce this by answering only from retrieved content, showing sources, refusing when evidence is missing and testing with your real questions. No system is error-free, so we also set up human handoff.'],
                ['What content do you need from us?', 'FAQs, brochures, price/policy documents and any approved web pages. We help structure them and agree who keeps them up to date.'],
            ],
            'demo' => 'chatbot',
            'cta' => 'Get a Custom Quote',
        ],
        [
            'slug' => 'whatsapp-ai-automation',
            'name' => 'WhatsApp AI Automation',
            'icon' => 'fa-brands fa-whatsapp',
            'priority' => 'P1',
            'status' => 'Launch offer',
            'h1' => 'WhatsApp enquiry automation with approved templates, opt-in tracking and CRM sync',
            'short' => 'WhatsApp Business Platform flows that capture enquiries, send approved updates and keep your CRM current.',
            'for' => 'Businesses whose customers already message on WhatsApp - appointments, orders, admissions, property and service enquiries.',
            'problem' => 'Enquiries arrive on personal phones, replies are inconsistent, and nothing reaches the CRM.',
            'usecases' => [
                'Greet new enquiries, ask qualifying questions and create a lead with the conversation attached.',
                'Send appointment or order updates through pre-approved templates.',
                'Route to the right team member with SLA reminders.',
                'Record opt-in and process opt-out requests.',
            ],
            'features' => ['WhatsApp Business Platform integration', 'Enquiry and FAQ flows', 'Approved message templates', 'Opt-in / opt-out handling', 'CRM sync and lead routing', 'Webhook retries and message audit log'],
            'integrations' => ['WhatsApp Business Platform (Meta or a Business Solution Provider)', 'Zoho CRM / HubSpot', 'Email', 'Calendar / booking tools'],
            'security' => 'Messages are only sent to numbers with recorded opt-in and only with approved templates or inside the permitted service window. Message IDs are logged. Credentials are stored server-side per client.',
            'limits' => 'Template approval is controlled by Meta and can take time. Per-conversation or per-message charges from Meta/BSPs are separate from our fees and depend on volume and category.',
            'faqs' => [
                ['Do you need our WhatsApp Business account?', 'Yes. We help you set up or connect a WhatsApp Business Platform account; you stay the owner of the account and number.'],
                ['Can the bot send bulk promotions?', 'We do not build spam-style bulk sending. Business-initiated messages must use approved templates, to opted-in contacts, for the declared purpose.'],
            ],
            'demo' => 'simulator',
            'cta' => 'Book a Demo',
        ],
        [
            'slug' => 'ai-voice-agents',
            'name' => 'AI Voice Agents / Virtual Receptionist',
            'icon' => 'fa-solid fa-microphone-lines',
            'priority' => 'P1/P2',
            'status' => 'Scoped pilot',
            'h1' => 'AI voice receptionist pilots for call answering, booking and call summaries',
            'short' => 'Inbound call answering, appointment booking and enquiry qualification, delivered as a scoped pilot with human handoff.',
            'for' => 'Businesses missing calls or paying for reception cover for routine questions - clinics (administrative only), salons, service companies, schools.',
            'problem' => 'Missed calls are missed revenue, but staff cannot answer every call while serving customers.',
            'usecases' => [
                'Answer common questions and take messages out of hours.',
                'Book appointments into your calendar after reading back and confirming details.',
                'Qualify enquiries and send a written call summary to your team.',
                'Transfer to a person when the caller asks or the system is unsure.',
            ],
            'features' => ['Inbound call handling', 'Appointment booking with confirmation', 'Call summaries to email/CRM', 'Human transfer', 'Per-minute usage reporting', 'Outbound calling only after governance review'],
            'integrations' => ['Telephony provider (SIP / cloud telephony)', 'Calendar', 'CRM', 'Email / WhatsApp summaries'],
            'security' => 'Call recording is off unless you require it and callers are told. Recording/transcript storage has a defined retention period. Outbound calls require consent and compliance review for your jurisdiction.',
            'limits' => 'Voice quality and accuracy depend on language, accents, line quality and latency. We recommend a limited pilot first. It does not give medical, legal or financial advice.',
            'faqs' => [
                ['Is this ready to buy off the shelf?', 'No - it is delivered as a scoped pilot so we can test telephony, languages, costs and compliance with your calls before wider rollout.'],
                ['Can it make outbound sales calls?', 'Only after a separate review of consent, do-not-disturb rules and call-time restrictions. We do not do unsolicited outbound calling.'],
            ],
            'demo' => null,
            'cta' => 'Request a Consultation',
        ],
        [
            'slug' => 'ai-website-development',
            'name' => 'AI Website Development',
            'icon' => 'fa-solid fa-globe',
            'priority' => 'P1',
            'status' => 'Launch offer',
            'h1' => 'Business websites with an AI assistant, smart search and built-in lead capture',
            'short' => 'Fast, SEO-ready business websites with an AI assistant, smart search and CRM-connected forms.',
            'for' => 'Businesses that need a new or refreshed website that actually captures and routes enquiries.',
            'problem' => 'Brochure sites look fine but visitors cannot find answers quickly and enquiries get lost.',
            'usecases' => [
                'Smart site search that understands natural-language questions.',
                'An assistant that answers from your own pages and brochures.',
                'Product or service recommendation based on a few questions.',
                'Lead forms feeding your CRM with source and UTM attribution.',
            ],
            'features' => ['Responsive, accessible design', 'SEO foundations: metadata, sitemap, structured data', 'AI assistant and smart search', 'CRM-connected forms with consent capture', 'Multilingual content structure', 'Analytics with consent-aware tracking'],
            'integrations' => ['CMS', 'CRM', 'Google Analytics 4 / Search Console', 'Payment gateway or booking tool where scoped'],
            'security' => 'HTTPS, CSRF-protected forms, validated input, role-based CMS access and server-side AI keys.',
            'limits' => 'We follow search best practice but do not guarantee rankings or traffic. Content quality and ownership are shared responsibilities.',
            'faqs' => [
                ['Do you guarantee Google rankings?', 'No. We build the technical and content foundations and measure qualified leads, but nobody can guarantee rankings.'],
                ['Who owns the website?', 'You do. Ownership of code, content and accounts is transferred on handover as stated in the proposal.'],
            ],
            'demo' => 'chatbot',
            'cta' => 'Get a Custom Quote',
        ],
        [
            'slug' => 'business-process-automation',
            'name' => 'AI Business Process Automation',
            'icon' => 'fa-solid fa-gears',
            'priority' => 'P1',
            'status' => 'Launch offer',
            'h1' => 'Workflow automation that routes leads, documents and approvals with a human in the loop',
            'short' => 'Lead routing, email and document workflows, quotation intake and approvals using n8n or custom orchestration.',
            'for' => 'Teams re-typing data between email, spreadsheets and CRM, or chasing approvals manually.',
            'problem' => 'Repetitive hand-offs cause delays and errors, and nobody has a clear view of where a request is stuck.',
            'usecases' => [
                'Classify incoming enquiry emails and route them to the right owner.',
                'Quotation request intake: extract details, draft a quote, wait for approval.',
                'Create CRM records and tasks from forms, WhatsApp or email.',
                'Send reminders when an approval or follow-up is overdue.',
            ],
            'features' => ['n8n or custom orchestration', 'AI classification and extraction with schema validation', 'Approval steps before consequential actions', 'Notifications and reminders', 'Error handling, retries and audit trail'],
            'integrations' => ['Email', 'CRM', 'Google Workspace / Microsoft 365', 'Accounting or ERP via API where available', 'Slack / WhatsApp notifications'],
            'security' => 'Each workflow uses narrow credentials. Actions with external effect (sending emails, updating records) require approval or are restricted to validated fields, and every run is logged.',
            'limits' => 'Automation quality depends on how consistent your process is. Exceptions go to a review queue rather than being guessed.',
            'faqs' => [
                ['Which processes are a good first candidate?', 'High-volume, rule-based and low-risk: lead routing, intake forms, status notifications. We avoid starting with irreversible financial or legal actions.'],
                ['n8n or custom?', 'n8n is usually faster to deliver and easier for your team to inspect. We use custom code where performance, security or complexity requires it.'],
            ],
            'demo' => 'simulator',
            'cta' => 'Request a Consultation',
        ],
        [
            'slug' => 'ai-crm-automation',
            'name' => 'AI CRM & Sales Automation',
            'icon' => 'fa-solid fa-chart-line',
            'priority' => 'P1/P2',
            'status' => 'Launch offer',
            'h1' => 'AI-assisted CRM workflows: lead summaries, scoring suggestions and follow-up prompts',
            'short' => 'Lead summaries, assisted scoring, follow-up suggestions and proposal drafting inside the CRM you already use.',
            'for' => 'Sales teams on Zoho CRM, HubSpot or similar that want consistent follow-up and cleaner pipeline data.',
            'problem' => 'Leads go cold because follow-up is inconsistent and notes are scattered.',
            'usecases' => [
                'Summarise a lead\'s enquiry and history into a few lines for the owner.',
                'Suggest priority and next action for human review.',
                'Draft follow-up emails and proposals for approval - never auto-sent.',
                'Summarise sales call notes and update fields after confirmation.',
            ],
            'features' => ['Lead summaries', 'Assisted scoring (explainable, reviewable)', 'Follow-up reminders and SLA alerts', 'Proposal drafting', 'Pipeline reporting'],
            'integrations' => ['Zoho CRM', 'HubSpot', 'Email', 'Calendar', 'Call-recording tools where permitted'],
            'security' => 'AI can read only the fields needed and can write only to restricted fields. Old and new values are audit-logged. Outbound messages are drafted, not sent, until a person approves.',
            'limits' => 'Scores and suggestions are decision support, not decisions. We integrate with an existing CRM rather than building a replacement.',
            'faqs' => [
                ['Do you build a new CRM?', 'Generally no. We integrate with Zoho CRM or HubSpot (or your current tool) so you keep a mature system of record.'],
                ['Will it email customers automatically?', 'Not without your approval. Drafts are reviewed by your team before anything is sent.'],
            ],
            'demo' => 'assessment',
            'cta' => 'Request a Consultation',
        ],
        [
            'slug' => 'document-ai',
            'name' => 'AI Document Processing',
            'icon' => 'fa-solid fa-file-lines',
            'priority' => 'P2',
            'status' => 'Scoped project',
            'h1' => 'Document AI for extraction, classification and PDF Q&A with a human review queue',
            'short' => 'OCR, invoice and PO extraction, document classification and PDF Q&A with a review queue.',
            'for' => 'Finance, operations and admin teams processing invoices, purchase orders, forms or contracts by hand.',
            'problem' => 'Re-typing data from PDFs and scans is slow, error-prone and hard to audit.',
            'usecases' => [
                'Extract supplier, date, line items and totals from invoices into a structured export.',
                'Classify incoming documents and route them.',
                'Ask questions of a long PDF and get answers with page references.',
                'Send low-confidence fields to a human review queue.',
            ],
            'features' => ['OCR and layout-aware extraction', 'Schema-validated output (CSV/JSON/API)', 'Confidence scores and review queue', 'Document classification', 'PDF Q&A with page citations', 'Retention and deletion controls'],
            'integrations' => ['Accounting / ERP via API or export', 'Cloud storage', 'Email inbox', 'CRM'],
            'security' => 'Files are stored privately, scanned and deleted per the agreed retention period. Extracted values are validated before being passed downstream.',
            'limits' => 'Accuracy varies with scan quality and document layout. We measure accuracy on your samples during discovery and design for human review.',
            'faqs' => [
                ['What accuracy can we expect?', 'It depends on your documents. We test on a representative sample and report field-level results before committing to a scope.'],
                ['Where are documents stored?', 'In private storage with access controls and a retention policy agreed with you, with provider data-handling terms reviewed before use.'],
            ],
            'demo' => null,
            'cta' => 'Get a Custom Quote',
        ],
        [
            'slug' => 'custom-ai-agent-development',
            'name' => 'Custom AI Agent Development',
            'icon' => 'fa-solid fa-robot',
            'priority' => 'P3',
            'status' => 'Custom-scoped',
            'h1' => 'Custom AI agents with narrow, permissioned tools and mandatory human approval',
            'short' => 'Purpose-built agents that use a small set of authenticated, logged tools - scoped project by project.',
            'for' => 'Organisations with a specific workflow that off-the-shelf tools do not cover and the appetite for a paid discovery phase.',
            'problem' => 'Generic assistants cannot safely act inside your systems.',
            'usecases' => [
                'An agent that checks availability and books appointments after user confirmation.',
                'An agent that drafts quotations from internal price data for manager approval.',
                'An internal knowledge assistant restricted by team and document permissions.',
            ],
            'features' => ['Narrow tool design with permission checks', 'Human approval for consequential actions', 'Per-tenant data isolation', 'Evaluation test sets and prompt versioning', 'Cost and quota controls'],
            'integrations' => ['CRM', 'Calendar', 'Email / WhatsApp', 'Internal APIs', 'Private deployments where required'],
            'security' => 'Agents never get unrestricted access. Each tool validates fields, checks permissions and logs old/new values. Refunds, payments and contract actions are not automated without explicit controls.',
            'limits' => 'Agents are probabilistic. We design for supervised operation and do not promise fully autonomous behaviour.',
            'faqs' => [
                ['Can the agent run fully on its own?', 'Not for external communication, financial/legal commitments, sensitive records or irreversible actions - those always get human approval.'],
                ['How do you price this?', 'Paid discovery first, then milestone-based delivery and an SLA - see engagement models below.'],
            ],
            'demo' => null,
            'cta' => 'Request a Consultation',
        ],
        [
            'slug' => 'ai-integration-api-development',
            'name' => 'AI Integration & API Development',
            'icon' => 'fa-solid fa-plug',
            'priority' => 'P1',
            'status' => 'Launch offer',
            'h1' => 'Provider-agnostic AI integration and API development for your existing systems',
            'short' => 'A secure server-side AI gateway and APIs that connect language models to your apps with quotas, logging and fallbacks.',
            'for' => 'Teams that already have software and want to add AI features safely.',
            'problem' => 'Calling an AI provider directly from an app exposes keys, creates cost surprises and locks you to one vendor.',
            'usecases' => [
                'Wrap one or more AI providers behind a single versioned API.',
                'Add per-user and per-tenant quotas and monthly spend caps.',
                'Return schema-validated JSON for downstream workflows.',
                'Add retrieval over your documents with tenant isolation.',
            ],
            'features' => ['Provider/model adapters', 'Timeouts, retries with backoff and fallbacks', 'Usage, latency and cost logging', 'Prompt versioning and regression tests', 'Structured output validation'],
            'integrations' => ['OpenAI-compatible and other LLM providers', 'Your REST/webhook APIs', 'PostgreSQL / pgvector or managed vector DB', 'Queue / cache'],
            'security' => 'API keys live in server-side secrets, never in browser code or repositories. Logs minimise or redact prompt content, with separate credentials per environment/client.',
            'limits' => 'Provider behaviour, pricing and terms change; we document the configuration and review vendor data-processing terms with you.',
            'faqs' => [
                ['Can we switch AI providers later?', 'That is the purpose of the adapter layer: model and provider are configuration, not code changes spread through your app.'],
                ['How is cost controlled?', 'Per-user/IP/tenant quotas, monthly spend caps with alerts, and per-feature cost reporting.'],
            ],
            'demo' => null,
            'cta' => 'Get a Custom Quote',
        ],
    ];
    $s = [];
    foreach ($list as $x) $s[$x['slug']] = $x + $std;
    return $s;
}

function industries(): array
{
    return [
        'real-estate' => [
            'name' => 'Real Estate',
            'icon' => 'fa-solid fa-house-chimney',
            'kw' => 'real estate AI chatbot and property lead automation',
            'h1' => 'AI lead qualification and site-visit scheduling for real-estate teams',
            'problem' => 'Property portals, ads and walk-ins generate many low-detail enquiries. Agents lose time on repeat questions and coordinating visits.',
            'workflow' => [
                ['Enquiry arrives', 'Website chat, WhatsApp or a portal lead form.'],
                ['Assistant answers', 'Project, location, configuration and availability answers from your approved property sheet.'],
                ['Qualify', 'Budget band, timeline, preferred area and financing intent captured as structured fields.'],
                ['Book a visit', 'Reads agent availability and asks the buyer to confirm before creating the booking.'],
                ['Hand over', 'CRM lead with summary goes to the assigned agent; reminders and SLA alerts follow.'],
            ],
            'usecases' => ['Property knowledge assistant with stock and price "as of" dates', 'Lead scoring suggestions for the sales manager', 'Site-visit reminders by approved WhatsApp template'],
            'guardrails' => 'Availability and price change quickly; answers show their "as of" date and never promise a price or booking without confirmation. No investment advice.',
            'services' => ['ai-chatbot-development', 'whatsapp-ai-automation', 'ai-crm-automation'],
        ],
        'healthcare-administration' => [
            'name' => 'Clinics & Healthcare Administration',
            'icon' => 'fa-solid fa-stethoscope',
            'kw' => 'clinic appointment chatbot and front-desk automation',
            'h1' => 'Appointment and front-desk automation for clinics - administrative only',
            'problem' => 'Front desks spend the day answering the same timing, fee-structure and appointment questions, and missed calls mean missed bookings.',
            'workflow' => [
                ['Patient asks', 'Website chat, WhatsApp or phone (voice pilot).'],
                ['Admin answers', 'Opening hours, doctors available, location, documents to bring, from approved content.'],
                ['Triage to human', 'Any symptom, emergency or clinical question is not answered; the assistant shows emergency guidance and offers a callback.'],
                ['Book appointment', 'Checks the calendar and confirms details with the patient before booking.'],
                ['Reminders', 'Approved reminder templates to opted-in patients; reschedule requests go to staff.'],
            ],
            'usecases' => ['Appointment booking and rescheduling', 'Admin FAQ assistant', 'Reminder and follow-up notifications'],
            'guardrails' => 'No diagnosis, treatment advice or interpretation of medical records. Health data is sensitive: we minimise collection, restrict access and agree retention and consent with your counsel before launch.',
            'services' => ['ai-chatbot-development', 'whatsapp-ai-automation', 'ai-voice-agents'],
        ],
        'education' => [
            'name' => 'Education & Coaching',
            'icon' => 'fa-solid fa-graduation-cap',
            'kw' => 'admission enquiry chatbot for institutes',
            'h1' => 'Admission enquiry automation for schools, colleges and coaching institutes',
            'problem' => 'Admission season floods staff with course, fee-process and eligibility questions and follow-ups slip through.',
            'workflow' => [
                ['Enquiry', 'Parent or student asks on the website or WhatsApp.'],
                ['Course answers', 'Eligibility, batches, documents and process answered from the current prospectus.'],
                ['Capture', 'Course interest, city and contact preference recorded with consent.'],
                ['Counsellor routing', 'Lead assigned by course or city; callback slot offered.'],
                ['Follow-up', 'Drafted follow-up reminders for the counsellor; approved templates for opted-in contacts.'],
            ],
            'usecases' => ['Knowledge chatbot for prospectus and FAQs', 'Counsellor lead routing', 'Admission follow-up tracking'],
            'guardrails' => 'Fees, dates and seats are shown only from approved current data. Where minors are involved, collect guardian contact and consent appropriately - review with your counsel.',
            'services' => ['ai-chatbot-development', 'business-process-automation', 'ai-crm-automation'],
        ],
    ];
}

function other_segments(): array
{
    return [
        ['SMEs / local businesses', 'Missed enquiries, repetitive FAQs, slow response', 'Website chatbot + WhatsApp enquiry capture + CRM notifications'],
        ['Manufacturers / distributors', 'Product catalogue questions, RFQs, document handling', 'Product assistant + RFQ intake + document extraction'],
        ['E-commerce / retail', 'Product discovery, order FAQs, abandoned enquiries', 'Shopping assistant + order support + CRM integration'],
        ['Professional services', 'Document search, intake, scheduling, proposals', 'Private knowledge assistant + intake forms + workflow automation'],
    ];
}

function engagement_models(): array
{
    return [
        ['Starter website chatbot', 'Setup + monthly support/usage', 'Knowledge volume, monthly conversations, model, hosting, support'],
        ['WhatsApp automation', 'Setup + platform usage + support', 'Meta message charges as applicable, templates, provider, volume'],
        ['Voice agent pilot', 'Setup + per-minute usage / monthly minimum', 'Telephony, speech-to-text, text-to-speech, LLM, concurrency, storage'],
        ['AI-enabled website', 'Project fee + maintenance', 'Pages, integrations, content migration, custom functions, hosting'],
        ['Workflow automation', 'Discovery + implementation + support', 'Number of workflows, apps, exceptions, execution volume'],
        ['Enterprise custom AI', 'Paid discovery + milestones + SLA', 'Security, integrations, data volume, deployment, uptime, support'],
    ];
}

function global_faqs(): array
{
    return [
        ['Do you publish fixed prices?', 'Not until we understand your volumes, integrations and support needs - AI services have real usage costs (model, telephony, messaging) that vary. We provide a written, scoped quote with inclusions, exclusions, usage caps and overage rates.'],
        ['Can AI guarantee savings or 100% accuracy?', 'No. Results depend on your process, data and adoption. We measure against a baseline agreed up front and never promise guaranteed savings or perfect accuracy.'],
        ['Where is our data processed?', 'It depends on the AI provider and hosting chosen. We review provider data-processing terms, retention and training-use settings with you before selecting one, and keep demo, production and client environments separate.'],
        ['Does a human stay in the loop?', 'Yes for external communications, financial or legal commitments, sensitive records, irreversible actions and low-confidence outputs.'],
        ['Can I try something before committing?', 'You can use the sample chatbot, workflow simulator and AI Business Assessment on this site. Pilots are available for some services after scoping.'],
        ['Do you work outside India?', 'We start with Indian businesses and are architected to serve international clients; data-protection obligations are mapped per jurisdiction.'],
    ];
}

function glossary(): array
{
    return [
        'RAG (retrieval-augmented generation)' => 'The assistant first retrieves relevant passages from your approved content, then writes an answer based on them - and can cite the source.',
        'Prompt injection' => 'Text (in a message, file or web page) that tries to trick an AI into ignoring its instructions. We treat all such content as untrusted.',
        'Human handoff' => 'Passing a conversation to a person, with context, when the AI is unsure or the customer asks.',
        'Message template (WhatsApp)' => 'A pre-approved message format that businesses must use to start a conversation outside the customer-service window.',
        'Opt-in' => 'A recorded permission from a person to receive messages from you.',
        'AI gateway' => 'A server-side layer that sits between your app and AI providers, handling keys, quotas, logging, retries and fallbacks.',
        'Confidence score' => 'An estimate of how sure the system is about an extracted value or answer; low-confidence items go to human review.',
    ];
}

/* ----------------------------- chatbot demo knowledge (fictional sample) */
function demo_faqs(): array
{
    return [
        ['id' => 1, 'q' => 'What services does BrightPath Home Services offer?', 'a' => 'BrightPath (a fictional sample company) offers plumbing, electrical repairs, deep cleaning and AC servicing for homes and small offices.'],
        ['id' => 2, 'q' => 'What are your opening hours?', 'a' => 'Our sample hours are Monday to Saturday, 9:00 am to 7:00 pm. We are closed on Sundays and public holidays.'],
        ['id' => 3, 'q' => 'How do I book a service visit?', 'a' => 'Share your name, address area, service needed and a preferred time slot. A coordinator confirms the booking by message. Bookings are not final until confirmed.'],
        ['id' => 4, 'q' => 'How much does a visit cost?', 'a' => 'Sample policy: a visit/inspection fee applies and is adjusted against the job if you proceed. Exact job prices depend on the work and are quoted before we start.'],
        ['id' => 5, 'q' => 'Do you offer same-day emergency service?', 'a' => 'For urgent issues such as leaks or power faults we try to arrive the same day when slots exist, but same-day service is not guaranteed.'],
        ['id' => 6, 'q' => 'Which areas do you serve?', 'a' => 'In this sample we serve the central and south zones of the fictional city. Please share your pin code and a coordinator will confirm coverage.'],
        ['id' => 7, 'q' => 'What payment methods do you accept?', 'a' => 'Sample policy: UPI, cards and cash are accepted after the job is completed. An invoice is sent by email or WhatsApp.'],
        ['id' => 8, 'q' => 'Is there a warranty on repairs?', 'a' => 'Sample policy: repair work carries a 30-day service warranty on the work performed. Parts carry the manufacturer warranty where applicable.'],
        ['id' => 9, 'q' => 'How can I reschedule or cancel a booking?', 'a' => 'Reply to your confirmation message at least 4 hours before the slot to reschedule or cancel at no charge.'],
        ['id' => 10, 'q' => 'Are your technicians background verified?', 'a' => 'In this sample company, technicians carry an ID card and are employed staff who complete an onboarding check.'],
    ];
}

/* ---------------------------------------------------- assessment definition */
function assessment_questions(): array
{
    return [
        ['id' => 'industry', 'q' => 'Which best describes your business?', 'type' => 'single', 'options' => [
            'real-estate' => 'Real estate',
            'healthcare' => 'Clinic / healthcare admin',
            'education' => 'Education / coaching',
            'retail' => 'Retail / e-commerce',
            'manufacturing' => 'Manufacturing / distribution',
            'services' => 'Professional / other services'
        ]],
        ['id' => 'pains', 'q' => 'What slows your team down most? (choose any)', 'type' => 'multi', 'options' => [
            'missed' => 'Missed or slow replies to enquiries',
            'faq' => 'Answering the same questions repeatedly',
            'entry' => 'Manual data entry between tools',
            'followup' => 'Inconsistent lead follow-up',
            'docs' => 'Reading and typing in documents (invoices, forms)',
            'calls' => 'Phone calls we cannot always answer'
        ]],
        ['id' => 'channels', 'q' => 'Where do customers contact you today?', 'type' => 'multi', 'options' => [
            'website' => 'Website',
            'whatsapp' => 'WhatsApp',
            'phone' => 'Phone',
            'email' => 'Email',
            'walkin' => 'In person'
        ]],
        ['id' => 'volume', 'q' => 'Roughly how many enquiries do you get per month?', 'type' => 'single', 'options' => [
            'lt100' => 'Under 100',
            '100_1000' => '100 - 1,000',
            'gt1000' => 'More than 1,000'
        ]],
        ['id' => 'crm', 'q' => 'How do you track leads today?', 'type' => 'single', 'options' => [
            'crm' => 'A CRM (Zoho, HubSpot, etc.)',
            'sheet' => 'Spreadsheets',
            'none' => 'We don\'t track them consistently'
        ]],
        ['id' => 'doctypes', 'q' => 'Which documents take the most effort?', 'type' => 'multi', 'showIf' => [['pains', 'docs']], 'options' => [
            'invoices' => 'Invoices / purchase orders',
            'forms' => 'Application / intake forms',
            'contracts' => 'Contracts / long PDFs'
        ]],
        ['id' => 'callvol', 'q' => 'About how many calls do you receive per day?', 'type' => 'single', 'showIf' => [['pains', 'calls'], ['channels', 'phone']], 'options' => [
            'lt20' => 'Under 20',
            '20_100' => '20 - 100',
            'gt100' => 'More than 100'
        ]],
    ];
}

function assessment_report(array $a): array
{
    $has = fn(string $k, string $v) => in_array($v, (array)($a[$k] ?? []), true);
    $sc = [];
    $add = function (string $slug, int $n) use (&$sc) {
        $sc[$slug] = ($sc[$slug] ?? 0) + $n;
    };
    if ($has('pains', 'missed')) {
        $add('ai-chatbot-development', 3);
        $add('whatsapp-ai-automation', 2);
    }
    if ($has('pains', 'faq')) {
        $add('ai-chatbot-development', 3);
        $add('ai-website-development', 1);
    }
    if ($has('pains', 'entry')) {
        $add('business-process-automation', 3);
        $add('ai-integration-api-development', 1);
    }
    if ($has('pains', 'followup')) {
        $add('ai-crm-automation', 3);
        $add('business-process-automation', 2);
    }
    if ($has('pains', 'docs')) {
        $add('document-ai', 3);
        $add('business-process-automation', 1);
    }
    if ($has('pains', 'calls')) {
        $add('ai-voice-agents', 3);
    }
    if ($has('channels', 'whatsapp')) $add('whatsapp-ai-automation', 2);
    if ($has('channels', 'phone')) $add('ai-voice-agents', 1);
    if ($has('channels', 'website')) $add('ai-website-development', 1);
    if ($has('volume', 'gt1000')) {
        $add('business-process-automation', 1);
        $add('ai-chatbot-development', 1);
    }
    arsort($sc);
    $top = array_slice(array_keys($sc), 0, 3);
    $svc = services();
    $flows = [
        'ai-chatbot-development' => 'Visitor asks a question -> assistant answers from approved content (with source) -> captures contact details -> lead created -> human follows up.',
        'whatsapp-ai-automation' => 'Customer messages on WhatsApp -> flow asks qualifying questions -> opted-in lead created in CRM -> owner notified with SLA timer.',
        'ai-voice-agents' => 'Call arrives -> assistant answers routine questions or takes details -> booking confirmed with caller -> summary sent -> transfer to staff if needed.',
        'ai-website-development' => 'Visitor searches or asks the site assistant -> recommended page/service -> consent-based enquiry form -> attributed lead in CRM.',
        'business-process-automation' => 'Request arrives (form/email) -> AI classifies and extracts fields -> routed to owner -> approval step -> CRM/tool updated -> reminder if overdue.',
        'ai-crm-automation' => 'New lead -> summary and suggested priority for a human -> follow-up task and reminder -> drafted message approved before sending.',
        'document-ai' => 'Document received -> OCR/extraction -> confidence check -> low-confidence fields to review queue -> validated export to your system.',
        'ai-integration-api-development' => 'Your app calls one secure gateway -> quotas and logging applied -> provider answers -> validated output returned.',
    ];
    $recs = [];
    foreach ($top as $slug) $recs[] = ['slug' => $slug, 'name' => $svc[$slug]['name'], 'status' => $svc[$slug]['status'], 'why' => $svc[$slug]['short'], 'flow' => $flows[$slug] ?? ''];
    $notes = [];
    if (($a['crm'] ?? '') === 'none') $notes[] = 'Set up a basic CRM or shared lead sheet first - automation needs a place to put leads.';
    if (($a['volume'] ?? '') === 'lt100') $notes[] = 'At under 100 enquiries a month, start light (FAQ assistant plus a good enquiry form). Heavier automation may not pay back yet.';
    if ($has('pains', 'docs')) $notes[] = 'Document extraction should include a human review queue; accuracy must be measured on your own documents.';
    if ($has('pains', 'calls')) $notes[] = 'Voice is best started as a limited pilot: telephony costs, languages and compliance need testing.';
    if (($a['industry'] ?? '') === 'healthcare') $notes[] = 'For healthcare we limit automation to administrative tasks - no diagnosis or clinical advice.';
    if (!$recs) $notes[] = 'Your answers did not point to one clear starting point - a short consultation will help identify one.';
    return [
        'recommendations' => $recs,
        'notes' => $notes,
        'disclaimer' => 'This is a preliminary, rule-based suggestion based on a few answers. It is not an audit, a quotation or a guarantee of results.',
    ];
}
