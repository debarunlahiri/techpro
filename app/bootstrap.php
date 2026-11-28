<?php

declare(strict_types=1);

define('ROOT', dirname(__DIR__));
date_default_timezone_set('Asia/Kolkata');
mb_internal_encoding('UTF-8');

/* ------------------------------------------------------------------ env */
function env(string $key, ?string $default = null): ?string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $f = ROOT . '/.env';
        if (is_file($f)) {
            foreach (file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $v = preg_replace('/\s+#.*$/', '', $v);
                $vars[trim($k)] = trim($v, " \t\"'");
            }
        }
    }
    $v = $vars[$key] ?? getenv($key);
    return ($v === false || $v === null || $v === '') ? $default : (string)$v;
}


/* ------------------------------------------------------------ i18n (en / hi) */
function current_lang(): string
{
    static $l = null;
    if ($l === null) {
        $c = $_COOKIE['lang'] ?? 'en';
        $l = in_array($c, ['en', 'hi'], true) ? $c : 'en';
    }
    return $l;
}
/** English => Hindi map loaded from app/lang/hi.txt ("English ||| Hindi" per line). */
function lang_map(): array
{
    static $m = null;
    if ($m === null) {
        $m = [];
        foreach (['hi.txt', 'hi_js.txt'] as $name) $m += read_lang_file(ROOT . '/app/lang/' . $name);
    }
    return $m;
}
function read_lang_file(string $f): array
{
    $m = [];
    if (is_file($f)) {
        foreach (file($f, FILE_IGNORE_NEW_LINES) as $line) {
            if ($line === '' || $line[0] === '#' || !str_contains($line, ' ||| ')) continue;
            [$en, $hi] = explode(' ||| ', $line, 2);
            $m[trim($en)] = trim($hi);
        }
    }
    return $m;
}
/** Strings used by assets/app.js, exposed to the browser only when Hindi is active. */
function js_i18n(): array
{
    return current_lang() === 'hi' ? read_lang_file(ROOT . '/app/lang/hi_js.txt') : [];
}
/** Translate a plain (already-decoded) string; returns the input when no translation exists. */
function tr(string $s): string
{
    if (current_lang() !== 'hi') return $s;
    $key = trim(preg_replace('/\s+/u', ' ', $s));
    if ($key === '') return $s;
    $m = lang_map();
    if (isset($m[$key])) return $m[$key];
    if (str_contains($key, ' | ')) {
        $parts = array_map(fn($p) => $m[$p] ?? $p, explode(' | ', $key));
        $out = implode(' | ', $parts);
        if ($out !== $key) return $out;
    }
    if (preg_match('/^Last updated: (.+)$/', $key, $mm)) return 'अंतिम अपडेट: ' . $mm[1];
    // fallback: replace long known phrases embedded in a larger string
    $out = $key;
    foreach ($m as $en => $hi) {
        if (strlen($en) >= 30 && str_contains($out, $en)) $out = str_replace($en, $hi, $out);
    }
    return $out !== $key ? $out : $s;
}
function t(string $s): string
{
    return e(tr($s));
}
function tr_deep(mixed $v): mixed
{
    if (is_string($v)) return tr($v);
    if (is_array($v)) return array_map('tr_deep', $v);
    return $v;
}
function translate_html(string $html): string
{
    if (current_lang() !== 'hi') return $html;
    $seg = function (string $raw): string {
        $dec = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $core = trim($dec);
        if ($core === '') return $raw;
        $t = tr($core);
        if ($t === $core) return $raw;
        preg_match('/^\s*/u', $dec, $a);
        preg_match('/\s*$/u', $dec, $b);
        return ($a[0] ?? '') . htmlspecialchars($t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ($b[0] ?? '');
    };
    $parts = preg_split('#(<script\b.*?</script>|<style\b.*?</style>|<!--.*?-->)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $i => $p) {
        if ($i % 2 === 1) continue;
        $p = preg_replace_callback('/>([^<>]+)(?=<)/', fn($m) => '>' . $seg($m[1]), $p);
        $p = preg_replace_callback('/\b(alt|title|aria-label|placeholder|content)="([^"]*)"/', fn($m) => $m[1] . '="' . $seg($m[2]) . '"', $p);
        $parts[$i] = $p;
    }
    return implode('', $parts);
}


/* ------------------------------------------------------------ hosting helpers */
/** True on serverless hosts (Vercel) or when STATELESS=1: no persistent disk, no shared PHP sessions. */
function stateless(): bool
{
    return getenv('VERCEL') !== false || env('STATELESS') === '1';
}
/** Writable folder for the SQLite file, logs and secrets. STORAGE_PATH overrides; serverless uses the temp dir. */
function storage_dir(): string
{
    static $d = null;
    if ($d === null) {
        $d = env('STORAGE_PATH') ?: (stateless() ? sys_get_temp_dir() . '/techpro-storage' : ROOT . '/storage');
        if (!is_dir($d)) @mkdir($d, 0775, true);
    }
    return $d;
}

/* ----------------------------------------------------------- url helpers */
function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}
function base_path(): string
{
    static $b = null;
    if ($b === null) {
        $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $b = ($d === '/' || $d === '.') ? '' : rtrim($d, '/');
    }
    return $b;
}
function url(string $p = ''): string
{
    return base_path() . '/' . ltrim($p, '/');
}
function asset(string $p): string
{
    return url('assets/' . $p);
}
function abs_url(string $p = ''): string
{
    $root = rtrim(env('APP_URL') ?: ((is_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . base_path()), '/');
    return $root . '/' . ltrim($p, '/');
}
function e(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $to, int $code = 302): never
{
    header('Location: ' . (str_starts_with($to, 'http') ? $to : url($to)), true, $code);
    exit;
}
function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    if (current_lang() === 'hi') $data = tr_deep($data);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/* --------------------------------------------------------------- session */
if (PHP_SAPI !== 'cli') {
    session_name('techpro_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => base_path() ?: '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => is_https(),
    ]);
    session_start();
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), geolocation=(), microphone=(self)');
    if (is_https()) header('Strict-Transport-Security: max-age=31536000');
}

/* ----------------------------------------------------------- error handling */
set_exception_handler(function (Throwable $t) {
    @file_put_contents(storage_dir() . '/error.log', date('c') . ' ' . $t . "\n", FILE_APPEND);
    while (ob_get_level() > 0) ob_end_clean(); // drop half-rendered page
    http_response_code(500);
    if (env('APP_DEBUG') === '1') {
        echo '<pre>' . e((string)$t) . '</pre>';
        return;
    }
    echo 'Something went wrong. Please try again shortly.';
});

/* -------------------------------------------------------------- security */
function app_secret(): string
{
    static $s = null;
    if ($s === null) {
        $s = env('APP_SECRET');
        if (!$s) {
            $f = storage_dir() . '/.secret';
            if (!is_file($f)) file_put_contents($f, bin2hex(random_bytes(32)));
            $s = trim((string)file_get_contents($f));
        }
    }
    return $s;
}
function csrf_token(): string
{
    if (stateless()) {
        // No shared sessions across serverless instances: bind the token to a cookie id instead.
        $id = (string)($_COOKIE['tp_csrf'] ?? '');
        if (!preg_match('/^[a-f0-9]{32}$/', $id)) {
            $id = bin2hex(random_bytes(16));
            $_COOKIE['tp_csrf'] = $id;
            if (!headers_sent()) {
                setcookie('tp_csrf', $id, ['expires' => 0, 'path' => base_path() ?: '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()]);
            }
        }
        return hash_hmac('sha256', $id, app_secret());
    }
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(419);
        exit('Session expired. Please go back, refresh the page and try again.');
    }
}
function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
function ip_hash(): string
{
    return substr(hash_hmac('sha256', client_ip(), app_secret()), 0, 24);
}

/** Fixed-window limiter. Returns true when the action is allowed. */
function rate_limit(string $key, int $max, int $window): bool
{
    $now = time();
    $k = $key . ':' . intdiv($now, $window);
    $pdo = db();
    $pdo->prepare('INSERT INTO rate_limits(k,n,expires) VALUES(?,1,?) ON CONFLICT(k) DO UPDATE SET n=n+1')
        ->execute([$k, $now + $window]);
    $st = $pdo->prepare('SELECT n FROM rate_limits WHERE k=?');
    $st->execute([$k]);
    if (random_int(1, 50) === 1) $pdo->prepare('DELETE FROM rate_limits WHERE expires<?')->execute([$now]);
    return (int)$st->fetchColumn() <= $max;
}

/* -------------------------------------------------------------------- db */
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . storage_dir() . '/techpro.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA foreign_keys=ON; PRAGMA busy_timeout=5000;');
    migrate($pdo);
    seed($pdo);
    return $pdo;
}

function migrate(PDO $pdo): void
{
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users(
  id INTEGER PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL, role TEXT NOT NULL, active INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS leads(
  id INTEGER PRIMARY KEY, form_type TEXT NOT NULL, name TEXT NOT NULL, business TEXT, email TEXT, phone TEXT,
  service TEXT, industry TEXT, message TEXT, details TEXT,
  stage TEXT NOT NULL DEFAULT 'New', owner_id INTEGER REFERENCES users(id),
  value REAL, next_followup TEXT, lost_reason TEXT,
  source TEXT, landing_page TEXT, utm_source TEXT, utm_medium TEXT, utm_campaign TEXT,
  first_touch TEXT, last_touch TEXT,
  consent INTEGER NOT NULL DEFAULT 0, consent_at TEXT, consent_text TEXT,
  acknowledged_at TEXT, repeat_count INTEGER NOT NULL DEFAULT 0,
  erased INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE INDEX IF NOT EXISTS idx_leads_email ON leads(email);
CREATE INDEX IF NOT EXISTS idx_leads_phone ON leads(phone);
CREATE INDEX IF NOT EXISTS idx_leads_stage ON leads(stage);
CREATE TABLE IF NOT EXISTS lead_activities(
  id INTEGER PRIMARY KEY, lead_id INTEGER NOT NULL REFERENCES leads(id) ON DELETE CASCADE,
  user_id INTEGER, type TEXT NOT NULL, note TEXT, old_value TEXT, new_value TEXT,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS audit_log(
  id INTEGER PRIMARY KEY, user_id INTEGER, action TEXT NOT NULL, entity TEXT, entity_id TEXT, detail TEXT,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS ai_requests(
  id INTEGER PRIMARY KEY, request_id TEXT NOT NULL, feature TEXT NOT NULL, provider TEXT NOT NULL, model TEXT,
  prompt_version TEXT, latency_ms INTEGER, tokens_in INTEGER DEFAULT 0, tokens_out INTEGER DEFAULT 0,
  cost REAL NOT NULL DEFAULT 0, outcome TEXT NOT NULL, ip_hash TEXT,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS events(
  id INTEGER PRIMARY KEY, name TEXT NOT NULL, page TEXT, props TEXT,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
CREATE INDEX IF NOT EXISTS idx_events_name ON events(name, created_at);
CREATE TABLE IF NOT EXISTS rate_limits(k TEXT PRIMARY KEY, n INTEGER NOT NULL, expires INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS posts(
  id INTEGER PRIMARY KEY, slug TEXT NOT NULL UNIQUE, title TEXT NOT NULL, excerpt TEXT, body TEXT NOT NULL,
  published INTEGER NOT NULL DEFAULT 0, author_id INTEGER,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);
SQL);
}

function seed(PDO $pdo): void
{
    if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        $email = env('ADMIN_EMAIL', 'admin@techpro.local');
        $pass = env('ADMIN_PASSWORD');
        if (!$pass) {
            $pass = bin2hex(random_bytes(9));
            @file_put_contents(storage_dir() . '/initial-admin.txt', "email: $email\npassword: $pass\n(delete this file after first login)\n");
            @chmod(storage_dir() . '/initial-admin.txt', 0600);
        }
        $pdo->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)')
            ->execute(['Administrator', strtolower($email), password_hash($pass, PASSWORD_DEFAULT), 'admin']);
    }
    if ((int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn() === 0) {
        $ins = $pdo->prepare('INSERT INTO posts(slug,title,excerpt,body,published) VALUES(?,?,?,?,0)');
        $ins->execute([
            'preparing-a-knowledge-base-for-an-ai-chatbot',
            'Preparing a knowledge base for an AI chatbot',
            'What content to gather, how to structure it, and what to leave out.',
            "DRAFT - needs expert review before publishing.\n\nA chatbot is only as reliable as the content behind it. Start with the questions customers actually ask: pull them from email, WhatsApp and call notes.\n\nWrite one clear answer per question, note the owner and the last review date, and remove anything that is out of date or legally sensitive.\n\nDecide up front what the assistant must not answer and when it should hand over to a person."
        ]);
        $ins->execute([
            'whatsapp-business-automation-checklist',
            'WhatsApp Business automation: a pre-launch checklist',
            'Opt-in, templates, handoff and logging - the basics to settle before going live.',
            "DRAFT - needs expert review before publishing.\n\nConfirm how customers opt in and how they opt out. Prepare message templates for business-initiated messages and wait for approval.\n\nDefine when a human takes over, who is on the rota, and how every message is logged against the lead record."
        ]);
    }
}

/* ------------------------------------------------------------ audit / events */
function audit(string $action, string $entity = '', string|int $id = '', string $detail = ''): void
{
    $u = current_user();
    db()->prepare('INSERT INTO audit_log(user_id,action,entity,entity_id,detail) VALUES(?,?,?,?,?)')
        ->execute([$u['id'] ?? null, $action, $entity, (string)$id, $detail]);
}
function record_event(string $name, array $props = [], ?string $page = null): void
{
    // Never put personal data in event names/props.
    db()->prepare('INSERT INTO events(name,page,props) VALUES(?,?,?)')
        ->execute([$name, $page, $props ? json_encode($props) : null]);
}

/* ------------------------------------------------------------------ auth */
const ROLES = [
    'admin' => 'Admin',
    'sales_manager' => 'Sales Manager',
    'sales_executive' => 'Sales Executive',
    'content_editor' => 'Content Editor',
];
const PERMS = [
    'admin' => ['*'],
    'sales_manager' => ['dashboard', 'leads.view', 'leads.all', 'leads.edit', 'leads.assign', 'leads.export', 'ai.view'],
    'sales_executive' => ['dashboard', 'leads.view', 'leads.edit'],
    'content_editor' => ['posts'],
];
function current_user(): ?array
{
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) {
            $st = db()->prepare('SELECT id,name,email,role FROM users WHERE id=? AND active=1');
            $st->execute([$_SESSION['uid']]);
            $u = $st->fetch() ?: null;
        }
    }
    return $u;
}
function can(string $perm): bool
{
    $u = current_user();
    if (!$u) return false;
    $p = PERMS[$u['role']] ?? [];
    return in_array('*', $p, true) || in_array($perm, $p, true);
}
function require_perm(string $perm): array
{
    $u = current_user();
    if (!$u) redirect('admin/login');
    if (!can($perm)) {
        http_response_code(403);
        render('admin/forbidden', ['title' => 'Forbidden'], 'admin/layout');
        exit;
    }
    return $u;
}

/* ----------------------------------------------------------------- views */
function render(string $view, array $data = [], string $layout = 'layout'): void
{
    require_once ROOT . '/app/views/_ui.php';
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . "/app/views/$view.php";
    $content = ob_get_clean();
    ob_start();
    require ROOT . "/app/views/$layout.php";
    $html = ob_get_clean();
    echo translate_html($html);
}
function flash(?string $msg = null, string $type = 'ok'): ?array
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ------------------------------------------------------------------ mail */
function send_mail(string $to, string $subject, string $body): void
{
    $line = date('c') . " TO:$to SUBJECT:" . str_replace(["\r", "\n"], ' ', $subject) . "\n$body\n----\n";
    @file_put_contents(storage_dir() . '/mail.log', $line, FILE_APPEND);
    if (env('MAIL_DRIVER', 'log') === 'mail') {
        $from = env('MAIL_FROM', 'no-reply@localhost');
        @mail($to, str_replace(["\r", "\n"], ' ', $subject), $body, "From: $from\r\nContent-Type: text/plain; charset=utf-8");
    }
}

/* --------------------------------------------------------- attribution */
function capture_attribution(): void
{
    if (PHP_SAPI === 'cli') return;
    $q = $_GET;
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    $refHost = $ref ? (string)parse_url($ref, PHP_URL_HOST) : '';
    $myHost = $_SERVER['HTTP_HOST'] ?? '';
    $hasUtm = isset($q['utm_source']) || isset($q['utm_medium']) || isset($q['utm_campaign']);
    $external = $refHost && !str_starts_with($myHost, $refHost) && !str_starts_with($refHost, explode(':', $myHost)[0]);
    $touch = [
        'utm_source' => substr((string)($q['utm_source'] ?? ''), 0, 80),
        'utm_medium' => substr((string)($q['utm_medium'] ?? ''), 0, 80),
        'utm_campaign' => substr((string)($q['utm_campaign'] ?? ''), 0, 120),
        'referrer_host' => $external ? substr($refHost, 0, 120) : '',
        'landing' => substr((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), 0, 200),
        'at' => date('c'),
    ];
    if (!isset($_SESSION['first_touch'])) $_SESSION['first_touch'] = $touch;
    if ($hasUtm || $external) $_SESSION['last_touch'] = $touch;
}
function classify_source(array $t, string $formType): string
{
    if ($formType === 'assessment') return 'demo';
    $s = strtolower($t['utm_source'] ?? '');
    $m = strtolower($t['utm_medium'] ?? '');
    $r = strtolower($t['referrer_host'] ?? '');
    if (str_contains($s, 'whatsapp')) return 'whatsapp';
    if (in_array($m, ['cpc', 'ppc', 'paid', 'paidsearch'], true)) return 'paid search';
    if (in_array($m, ['social', 'paid_social'], true) || preg_match('/facebook|instagram|linkedin|twitter|t\.co|x\.com/', $s . $r)) return 'social';
    if ($m === 'referral' || ($r && !preg_match('/google|bing|duckduckgo|yahoo/', $r))) return 'referral';
    if ($m === 'organic' || preg_match('/google|bing|duckduckgo|yahoo/', $r)) return 'organic';
    return 'direct';
}
