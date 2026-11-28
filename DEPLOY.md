# Deploying TechPro IT Solutions

The site is plain PHP 8.2+ with SQLite. It needs **PHP extensions** `pdo_sqlite`, `mbstring` and `curl` (all are standard on cPanel).

---

## A. cPanel (recommended for the real site)

cPanel gives you a normal PHP server with a persistent disk, so forms, the CRM admin area, the SQLite database and sessions all work.

1. **Build the upload package** on your computer:
   ```bash
   ./bin/package-cpanel.sh        # creates techpro-cpanel.zip (no secrets, no local database)
   ```
2. In cPanel open **File Manager**, go to the folder for your site (`public_html` for the main domain, or the add-on domain / subdomain folder). Click **Upload**, upload `techpro-cpanel.zip`, then right-click it and choose **Extract**.
3. Open **MultiPHP Manager** and set this domain to **PHP 8.2 or newer**. Under **Select PHP Version → Extensions** make sure `pdo_sqlite`, `mbstring` and `curl` are ticked.
4. In File Manager copy `.env.example` to `.env` and edit it:
   - `APP_URL=https://your-domain.com` (no trailing slash)
   - contact details, `ADMIN_EMAIL`, a strong `ADMIN_PASSWORD`
   - `MAIL_FROM=no-reply@your-domain.com`
5. Make sure the `storage/` folder is **writable** (permission `755`, or `775` if the site shows an error). The database `storage/techpro.sqlite` is created on the first visit.
6. Turn on **SSL** (cPanel → *SSL/TLS Status → Run AutoSSL*) and visit `https://your-domain.com`.
7. Admin login is at `/admin/login`. If you left `ADMIN_PASSWORD` empty, the generated password is in `storage/initial-admin.txt` - copy it, then delete that file.

**Installing in a sub-folder** (for example `https://example.com/techpro/`) works with no changes; the site detects its base path.

**Updating later:** upload the new zip and extract over the old files. `.env` and everything inside `storage/` is left alone because the zip does not contain them.

**Backups:** download `storage/techpro.sqlite` regularly - it holds every lead.

---

## B. Vercel (preview / demo only)

Vercel does not run PHP natively, so this uses the community `vercel-php` runtime (config is already in `vercel.json` and `api/index.php`). Everything visual works: pages, animations, demos, the language switch and the map.

**Important limits of serverless hosting - read before using it for real customers:**
- The disk is temporary. The SQLite database is recreated on cold starts, so **leads submitted through forms are not kept**, and the admin area is not reliable. Use cPanel for the live site.
- Form protection uses a cookie-based token on Vercel so forms still submit, but nothing is stored long term.
- Email (`mail()`) is not available, so acknowledgement emails are only written to a temporary log.

Steps:
1. Install the CLI: `npm i -g vercel`
2. From the project folder run `vercel` and accept the defaults (framework: **Other**, no build command).
3. Add environment variables in the Vercel dashboard (**Settings → Environment Variables**):
   - `APP_SECRET` - a long random string (`openssl rand -hex 32`). **Required.**
   - `APP_URL` - your Vercel URL, for example `https://techpro.vercel.app`
   - `CONTACT_EMAIL`, `CONTACT_PHONE`, `WHATSAPP_NUMBER` (optional, defaults are already set)
4. Deploy to production with `vercel --prod`.

If you want a durable Vercel deployment later, the database layer needs to move from SQLite to a hosted database (for example Vercel Postgres, Neon or PlanetScale).
