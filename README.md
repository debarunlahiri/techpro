# TechPro IT Solutions - AI Solutions & Business Automation Portal

Conversion-first lead-generation portal built from the Developer Blueprint.
Stack: **PHP 8+ (no framework), SQLite via PDO, Tailwind CSS (CDN), vanilla JS.** No Composer, no build step.

## Run (when you are ready)
```bash
cp .env.example .env          # then edit contact details
php -S localhost:8000 router.php
```
Or place the folder under XAMPP `htdocs` (Apache `.htaccess` rewrites are included).
On first request the database `storage/techpro.sqlite` is created and an admin user is seeded.
If `ADMIN_PASSWORD` is empty, a random password is written to `storage/initial-admin.txt` - delete it after first login.
Admin: `/admin/login`.

## Deploy
See [DEPLOY.md](DEPLOY.md) for cPanel (full site) and Vercel (preview) instructions.

## Structure
| Path | Purpose |
|---|---|
| `index.php`, `router.php`, `.htaccess` | Front controller, dev-server router, Apache rewrites |
| `app/bootstrap.php` | env, sessions, security headers, CSRF, rate limiter, DB + schema, RBAC, audit, attribution |
| `app/content.php` | Services, industries, FAQs, process, demo FAQ data, assessment questions + rules |
| `app/leads.php` | Form definitions, validation, de-duplication, round-robin assignment, acknowledgement mail |
| `app/ai_gateway.php` | Server-side AI gateway: local/OpenAI adapters, quotas, spend cap, retries, circuit breaker, cost log |
| `app/routes.php` | All public, API and admin routes |
| `app/views/` | Templates (public in `pages/`, staff in `admin/`) |
| `assets/app.js` | Consent banner, event tracking, chatbot demo, workflow simulator, assessment |

## Blueprint coverage
- **Pages:** home (section 5 blueprint), AI Solutions index, 9 service pages with the required structure, 3 industry pages with distinct workflows, demos, case-study page (no invented results), resources/FAQ/glossary, about, contact, consultation, solution brief, legal drafts, `sitemap.xml`, `robots.txt`, JSON-LD (Organization, Service, Breadcrumb, FAQ, Article).
- **Demos:** sample chatbot (fictional FAQ, citations, "I don't know" + handoff, daily quotas), workflow simulator (sandbox), AI Business Assessment (conditional questions, preliminary report, lead capture).
- **Leads/CRM:** 4 form types, consent record, honeypot + time trap + rate limit, dedupe by email/phone with merge history, UTM first/last-touch + source classification, stages New to Won/Lost, activity timeline, SLA alerts, follow-up dates, CSV export (formula-injection safe), role-based access, audit log, erase-personal-data action.
- **AI gateway:** keys server-side only; per-IP/global quotas; monthly spend cap; timeout/retry/circuit breaker; falls back to local retrieval; logs request id, feature, provider/model, prompt version, latency, tokens, cost, outcome - **never prompt text**.
- **Analytics:** consent-gated anonymous first-party events (no PII) with the blueprint event names; dashboard shows them.

## AI provider
Default `AI_PROVIDER=local` (no key, no cost). To use OpenAI set `AI_PROVIDER=openai` and `OPENAI_API_KEY` in `.env`. Answers are still restricted to retrieved FAQ context.

## Not done / needs your decisions
- **Placeholders:** contact email, phone, WhatsApp number (`.env`), legal text (marked "working draft" - needs counsel, incl. DPDP mapping), retention periods, processor list.
- **MFA** for admins is not implemented (blueprint requires it) - add TOTP before production.
- **Real integrations** (Zoho/HubSpot, WhatsApp Business Platform, booking, GA4) are not wired; mail goes to `storage/mail.log` unless `MAIL_DRIVER=mail`. Lead records are structured so a CRM webhook can be added in `create_lead()`.
- **Voice, PDF-summariser demos, full RAG over uploaded documents/pgvector** are out of this MVP (the blueprint also defers them).
- **Tailwind via CDN** is fine for development; for production compile CSS with the Tailwind CLI.
- Production: HTTPS, move `storage/` outside the web root, backups, monitoring, staging/production split.
- Blog drafts seeded in the CMS are unpublished and need expert review.
- This code has **not been run or tested** yet.
