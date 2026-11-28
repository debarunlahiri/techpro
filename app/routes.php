<?php

declare(strict_types=1);

require_once __DIR__ . '/content.php';
require_once __DIR__ . '/leads.php';
require_once __DIR__ . '/ai_gateway.php';

/* ------------------------------------------------------------- router */
function route(string $method, string $pattern, callable $fn): void
{
    $GLOBALS['routes'][] = [$method, '#^' . $pattern . '$#', $fn];
}

function dispatch(): void
{
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'hi'], true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        setcookie('lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => base_path() ?: '/', 'samesite' => 'Lax', 'secure' => is_https()]);
        $q = $_GET;
        unset($q['lang']);
        $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        header('Location: ' . $p . ($q ? '?' . http_build_query($q) : ''), true, 302);
        exit;
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $b = base_path();
    if ($b !== '' && str_starts_with($path, $b)) $path = substr($path, strlen($b));
    $path = '/' . trim(rawurldecode($path), '/');
    $method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];

    if (!str_starts_with($path, '/admin') && !str_starts_with($path, '/api') && $method === 'GET') capture_attribution();
    if ($method === 'POST' && !str_starts_with($path, '/api/event')) csrf_check();

    foreach ($GLOBALS['routes'] as [$m, $re, $fn]) {
        if ($m === $method && preg_match($re, $path, $mm)) {
            $fn(...array_slice($mm, 1));
            return;
        }
    }
    not_found();
}

function not_found(): never
{
    http_response_code(404);
    render('pages/404', ['title' => 'Page not found', 'robots' => 'noindex']);
    exit;
}

function page(string $view, array $data): void
{
    render('pages/' . $view, $data);
}

/* ----------------------------------------------------- public pages */
route('GET', '/', fn() => page('home', [
    'title' => 'AI Chatbots, WhatsApp Automation & Business Workflows | ' . site()['name'],
    'desc' => 'AI chatbots, WhatsApp automation, voice agents and AI websites for Indian businesses - with human review built in. Book a free consultation.',
    'jsonld' => [[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => site()['name'],
        'url' => abs_url(),
        'email' => site()['email'],
        'telephone' => site()['phone'],
        'slogan' => site()['tagline'],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Aggarwal Towers, Patparganj', 'addressLocality' => 'Delhi', 'postalCode' => '110092', 'addressCountry' => 'IN'],
        'sameAs' => [site()['facebook']],
    ]],
]));

route('GET', '/ai-solutions', fn() => page('solutions', [
    'title' => 'AI Solutions for Business | ' . site()['name'],
    'desc' => 'Practical AI services for business: chatbots, WhatsApp automation, voice agents, AI websites, workflow automation, CRM and document AI.',
    'crumbs' => [['AI Solutions', 'ai-solutions']],
]));

foreach (array_keys(services()) as $__slug) route('GET', '/' . $__slug, function () use ($__slug) {
    $slug = $__slug;
    $svc = services()[$slug];
    if (!preg_match('/bot|crawl|spider/i', $_SERVER['HTTP_USER_AGENT'] ?? '')) record_event('service_page_view', ['service' => $slug], $slug);
    page('service', [
        'svc' => $svc,
        'title' => $svc['name'] . ' | ' . site()['name'],
        'desc' => $svc['short'] . ' ' . $svc['status'] . '.',
        'crumbs' => [['AI Solutions', 'ai-solutions'], [$svc['name'], $slug]],
        'jsonld' => [[
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $svc['name'],
            'description' => $svc['short'],
            'provider' => ['@type' => 'Organization', 'name' => site()['name'], 'url' => abs_url()],
            'areaServed' => 'IN',
            'url' => abs_url($slug . '/'),
        ]],
    ]);
});

route('GET', '/industries', fn() => page('industries', [
    'title' => 'AI Solutions by Industry | ' . site()['name'],
    'desc' => 'Distinct AI workflows for real estate, clinic administration and education.',
    'crumbs' => [['Industries', 'industries']],
]));
route('GET', '/industries/([a-z0-9-]+)', function (string $slug) {
    $ind = industries()[$slug] ?? null;
    if (!$ind) not_found();
    page('industry', [
        'ind' => $ind,
        'slug' => $slug,
        'title' => $ind['h1'] . ' | ' . site()['name'],
        'desc' => $ind['problem'],
        'crumbs' => [['Industries', 'industries'], [$ind['name'], 'industries/' . $slug]],
    ]);
});

route('GET', '/demos', fn() => page('demos', ['title' => 'Interactive AI Demos | ' . site()['name'], 'desc' => 'Try a sample AI chatbot, a workflow simulator and the AI Business Assessment.', 'crumbs' => [['Demos', 'demos']]]));
route('GET', '/demos/chatbot', fn() => page('demo_chatbot', ['title' => 'Sample AI Chatbot Demo | ' . site()['name'], 'desc' => 'Try a sample business assistant trained on fictional FAQs.', 'crumbs' => [['Demos', 'demos'], ['Chatbot', 'demos/chatbot']]]));
route('GET', '/demos/workflow-simulator', fn() => page('demo_simulator', ['title' => 'Workflow Simulator | ' . site()['name'], 'desc' => 'See enquiry, AI classification, CRM and human follow-up in a sandbox.', 'crumbs' => [['Demos', 'demos'], ['Workflow simulator', 'demos/workflow-simulator']]]));
route('GET', '/demos/ai-business-assessment', fn() => page('demo_assessment', [
    'title' => 'AI Business Assessment | ' . site()['name'],
    'desc' => 'Answer a few questions and get a preliminary AI opportunity suggestion.',
    'crumbs' => [['Demos', 'demos'], ['AI Business Assessment', 'demos/ai-business-assessment']],
    'questions' => assessment_questions(),
]));

route('GET', '/case-studies', fn() => page('case_studies', ['title' => 'Case Studies | ' . site()['name'], 'desc' => 'How we document verified client results.', 'crumbs' => [['Case Studies', 'case-studies']]]));
route('GET', '/about', fn() => page('about', ['title' => 'About ' . site()['name'], 'desc' => 'A practical technology partner for AI, automation and web.', 'crumbs' => [['About', 'about']]]));
route('GET', '/privacy-policy', fn() => page('legal', ['doc' => 'privacy', 'title' => 'Privacy Policy | ' . site()['name'], 'desc' => 'How we collect and use personal data.']));
route('GET', '/terms', fn() => page('legal', ['doc' => 'terms', 'title' => 'Terms of Use | ' . site()['name'], 'desc' => 'Terms of use for this website.']));
route('GET', '/cookie-notice', fn() => page('legal', ['doc' => 'cookies', 'title' => 'Cookie & Tracking Notice | ' . site()['name'], 'desc' => 'How cookies and analytics are used.']));
route('GET', '/data-processing', fn() => page('legal', ['doc' => 'dpa', 'title' => 'Data Processing Information | ' . site()['name'], 'desc' => 'How client data is processed in AI projects.']));

/* resources */
route('GET', '/resources', function () {
    $posts = db()->query('SELECT slug,title,excerpt,created_at FROM posts WHERE published=1 ORDER BY id DESC')->fetchAll();
    page('resources', [
        'title' => 'Resources, FAQs & Glossary | ' . site()['name'],
        'desc' => 'Guides, FAQs and a plain-English glossary of business AI terms.',
        'posts' => $posts,
        'crumbs' => [['Resources', 'resources']],
        'jsonld' => [[
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], global_faqs()),
        ]]
    ]);
});
route('GET', '/resources/([a-z0-9-]+)', function (string $slug) {
    $st = db()->prepare('SELECT * FROM posts WHERE slug=? AND published=1');
    $st->execute([$slug]);
    $p = $st->fetch();
    if (!$p) not_found();
    page('post', [
        'post' => $p,
        'title' => $p['title'] . ' | ' . site()['name'],
        'desc' => $p['excerpt'],
        'crumbs' => [['Resources', 'resources'], [$p['title'], 'resources/' . $slug]],
        'jsonld' => [['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $p['title'], 'datePublished' => $p['created_at'], 'publisher' => ['@type' => 'Organization', 'name' => site()['name']]]]
    ]);
});

/* SEO files */
route('GET', '/robots.txt', function () {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /admin\nDisallow: /api/\nAllow: /\n\nSitemap: " . abs_url('sitemap.xml') . "\n";
});
route('GET', '/sitemap.xml', function () {
    $urls = ['', 'ai-solutions', 'industries', 'demos', 'demos/chatbot', 'demos/workflow-simulator', 'demos/ai-business-assessment', 'case-studies', 'resources', 'about', 'contact', 'book-consultation', 'custom-solution-brief', 'privacy-policy', 'terms', 'cookie-notice', 'data-processing'];
    foreach (array_keys(services()) as $s) $urls[] = $s;
    foreach (array_keys(industries()) as $s) $urls[] = 'industries/' . $s;
    foreach (db()->query('SELECT slug FROM posts WHERE published=1') as $p) $urls[] = 'resources/' . $p['slug'];
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) echo '  <url><loc>' . e(abs_url($u === '' ? '' : $u . '/')) . "</loc></url>\n";
    echo '</urlset>';
});

/* ------------------------------------------------------- lead forms */
function show_form(string $type, array $old = [], array $err = [], int $code = 200): void
{
    $defs = form_defs($type);
    http_response_code($code);
    page('form', [
        'defs' => $defs,
        'type' => $type,
        'old' => $old,
        'err' => $err,
        'title' => $defs['title'] . ' | ' . site()['name'],
        'desc' => $defs['intro'] ?? '',
        'stamp' => form_stamp(),
        'crumbs' => [[$defs['title'], $defs['path']]],
    ]);
}
foreach (['contact' => 'contact', 'brief' => 'custom-solution-brief', 'demo' => 'book-consultation'] as $type => $path) {
    route('GET', '/' . $path, function () use ($type) {
        $old = [];
        if (!empty($_GET['service'])) $old['service'] = (string)$_GET['service'];
        show_form($type, $old);
    });
    route('POST', '/' . $path, function () use ($type) {
        $defs = form_defs($type);
        $ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
        // spam defences: honeypot, time trap, rate limit
        if (!empty($_POST['website_url']) || !form_stamp_ok((string)($_POST['_stamp'] ?? ''))) {
            usleep(300000);
            if ($ajax) json_out(['ok' => true, 'type' => $type, 'title' => $defs['title']]); // neutral reply for bots
            redirect('thank-you'); // silently drop bots; humans re-submitting after <3s see thanks, so keep message neutral
        }
        if (!rate_limit('form:' . ip_hash(), 5, 3600)) {
            $e = ['_form' => 'Too many submissions from your network. Please try again later.'];
            if ($ajax) json_out(['ok' => false, 'errors' => $e], 429);
            show_form($type, $_POST, $e, 429);
            return;
        }
        [$err, $clean] = validate_form($defs, $_POST);
        if ($err) {
            if ($ajax) json_out(['ok' => false, 'errors' => $err], 422);
            show_form($type, $_POST, $err, 422);
            return;
        }
        [$id, $repeat] = create_lead($type, $clean);
        record_event($defs['event'], ['form' => $type, 'repeat' => $repeat]);
        if ($type === 'demo') record_event('form_submit', ['form' => $type]);
        $_SESSION['thanks'] = $type;
        if ($ajax) {
            json_out(['ok' => true, 'type' => $type, 'title' => $defs['title'], 'name' => (string)($clean['name'] ?? ''), 'email' => (string)($clean['email'] ?? ''),
                'slot_date' => (string)($clean['slot_date'] ?? ''), 'slot_window' => (string)($clean['slot_window'] ?? '')]);
        }
        redirect('thank-you');
    });
}
route('GET', '/thank-you', fn() => page('thanks', ['title' => 'Thank you | ' . site()['name'], 'robots' => 'noindex', 'type' => $_SESSION['thanks'] ?? 'contact']));

/* ----------------------------------------------------------- JSON APIs */
route('POST', '/api/chat', function () {
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    if (!hash_equals(csrf_token(), (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) json_out(['ok' => false, 'error' => 'Session expired. Refresh the page.'], 419);
    $r = ai_chat_demo((string)($in['message'] ?? ''), isset($in['faq']) ? (int)$in['faq'] : null);
    if (!empty($in['first'])) record_event('demo_start', ['demo' => 'chatbot']);
    json_out($r, !empty($r['quota']) ? 429 : 200);
});
route('POST', '/api/assessment', function () {
    if (!hash_equals(csrf_token(), (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) json_out(['ok' => false], 419);
    if (!rate_limit('assess:' . ip_hash(), 30, 3600)) json_out(['ok' => false, 'error' => 'Too many requests.'], 429);
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $answers = [];
    foreach (assessment_questions() as $q) {   // whitelist answers against definition
        $v = $in['answers'][$q['id']] ?? ($q['type'] === 'multi' ? [] : '');
        if ($q['type'] === 'multi') $answers[$q['id']] = array_values(array_intersect(array_map('strval', (array)$v), array_keys($q['options'])));
        else $answers[$q['id']] = array_key_exists((string)$v, $q['options']) ? (string)$v : '';
    }
    record_event('assessment_complete', []);
    json_out(['ok' => true, 'report' => assessment_report($answers), 'answers' => $answers]);
});
route('POST', '/api/assessment-lead', function () {
    if (!hash_equals(csrf_token(), (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) json_out(['ok' => false], 419);
    if (!rate_limit('form:' . ip_hash(), 5, 3600)) json_out(['ok' => false, 'errors' => ['_form' => 'Too many submissions. Try later.']], 429);
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $defs = form_defs('assessment');
    [$err, $clean] = validate_form($defs, $in);
    if ($err) json_out(['ok' => false, 'errors' => $err], 422);
    $answers = is_array($in['answers'] ?? null) ? $in['answers'] : [];
    $clean['message'] = 'AI Business Assessment completed. See details.';
    $report = assessment_report($answers);
    $clean['service'] = $report['recommendations'][0]['slug'] ?? 'not-sure';
    [, $repeat] = create_lead('assessment', $clean, ['assessment_answers' => $answers, 'assessment_top' => array_column($report['recommendations'], 'slug')]);
    record_event('form_submit', ['form' => 'assessment']);
    json_out(['ok' => true]);
});
route('POST', '/api/event', function () {
    $allowed = ['primary_cta_click', 'form_start', 'demo_start', 'demo_complete', 'whatsapp_click', 'call_click'];
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $n = (string)($in['name'] ?? '');
    if (in_array($n, $allowed, true) && rate_limit('evt:' . ip_hash(), 120, 3600)) {
        $props = array_intersect_key((array)($in['props'] ?? []), ['label' => 1, 'demo' => 1, 'form' => 1]);
        $props = array_map(fn($v) => mb_substr((string)$v, 0, 60), $props);
        record_event($n, $props, mb_substr((string)($in['page'] ?? ''), 0, 120));
    }
    http_response_code(204);
});

/* ============================================================= ADMIN */
route('GET', '/admin/login', function () {
    if (current_user()) redirect('admin');
    render('admin/login', ['title' => 'Sign in', 'robots' => 'noindex'], 'admin/bare');
});
route('POST', '/admin/login', function () {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (!rate_limit('login-ip:' . ip_hash(), 10, 900) || !rate_limit('login-acct:' . sha1($email), 5, 900)) {
        render('admin/login', ['title' => 'Sign in', 'error' => 'Too many attempts. Try again in 15 minutes.'], 'admin/bare');
        return;
    }
    $st = db()->prepare('SELECT * FROM users WHERE email=? AND active=1');
    $st->execute([$email]);
    $u = $st->fetch();
    $hash = $u['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG'; // constant-time-ish
    if ($u && password_verify((string)($_POST['password'] ?? ''), $hash)) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT))
            db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash((string)$_POST['password'], PASSWORD_DEFAULT), $u['id']]);
        audit('login', 'user', $u['id']);
        redirect('admin');
    }
    password_verify('x', $hash);
    audit('login_failed', 'user', '', substr($email, 0, 100));
    render('admin/login', ['title' => 'Sign in', 'error' => 'Invalid email or password.'], 'admin/bare');
});
route('POST', '/admin/logout', function () {
    audit('logout');
    $_SESSION = [];
    session_regenerate_id(true);
    redirect('admin/login');
});

function adm(string $view, array $d = []): void
{
    render('admin/' . $view, $d + ['robots' => 'noindex'], 'admin/layout');
}

route('GET', '/admin', function () {
    $u = require_perm('dashboard');
    $pdo = db();
    $own = $u['role'] === 'sales_executive' || !can('leads.all');
    $w = $own ? ' AND owner_id=' . (int)$u['id'] : '';
    $stageCounts = array_fill_keys(STAGES, 0);
    foreach ($pdo->query("SELECT stage, COUNT(*) n FROM leads WHERE erased=0 $w GROUP BY stage") as $r) $stageCounts[$r['stage']] = (int)$r['n'];
    $sources = $pdo->query("SELECT COALESCE(NULLIF(source,''),'direct') s, COUNT(*) n FROM leads WHERE erased=0 $w GROUP BY s ORDER BY n DESC")->fetchAll();
    $sla = (int)env('SLA_HOURS', '24');
    $breach = $pdo->query("SELECT id,name,business,stage,created_at FROM leads WHERE erased=0 $w AND stage IN ('New','Acknowledged') AND created_at <= datetime('now','-$sla hours') ORDER BY created_at LIMIT 20")->fetchAll();
    $due = $pdo->query("SELECT id,name,business,next_followup,stage FROM leads WHERE erased=0 $w AND next_followup IS NOT NULL AND next_followup<>'' AND next_followup<=date('now','+1 day') AND stage NOT IN ('Won','Lost') ORDER BY next_followup LIMIT 20")->fetchAll();
    $events = $pdo->query("SELECT name, COUNT(*) n FROM events WHERE created_at >= datetime('now','-30 days') GROUP BY name ORDER BY n DESC")->fetchAll();
    $ai = $pdo->query("SELECT COUNT(*) n, COALESCE(SUM(cost),0) c FROM ai_requests WHERE created_at >= date('now','start of month')")->fetch();
    adm('dashboard', ['title' => 'Dashboard', 'stageCounts' => $stageCounts, 'sources' => $sources, 'breach' => $breach, 'due' => $due, 'events' => $events, 'ai' => $ai, 'sla' => $sla, 'u' => $u]);
});

function lead_where(array $u, array &$params): string
{
    $w = ' WHERE erased=0';
    if (!can('leads.all')) {
        $w .= ' AND owner_id=?';
        $params[] = $u['id'];
    }
    return $w;
}

route('GET', '/admin/leads', function () {
    $u = require_perm('leads.view');
    $p = [];
    $w = lead_where($u, $p);
    if (!empty($_GET['stage']) && in_array($_GET['stage'], STAGES, true)) {
        $w .= ' AND stage=?';
        $p[] = $_GET['stage'];
    }
    if (!empty($_GET['source'])) {
        $w .= ' AND source=?';
        $p[] = $_GET['source'];
    }
    if (!empty($_GET['q'])) {
        $w .= ' AND (name LIKE ? OR business LIKE ? OR email LIKE ? OR phone LIKE ?)';
        $q = '%' . str_replace(['%', '_'], ['\%', '\_'], (string)$_GET['q']) . '%';
        array_push($p, $q, $q, $q, $q);
    }
    $st = db()->prepare("SELECT l.*, (SELECT name FROM users WHERE id=l.owner_id) owner FROM leads l $w ORDER BY l.id DESC LIMIT 200");
    $st->execute($p);
    adm('leads', ['title' => 'Leads', 'leads' => $st->fetchAll(), 'u' => $u]);
});

function find_lead(array $u, int $id): array
{
    $p = [$id];
    $w = ' WHERE id=?';
    if (!can('leads.all')) {
        $w .= ' AND owner_id=?';
        $p[] = $u['id'];
    }
    $st = db()->prepare("SELECT * FROM leads $w");
    $st->execute($p);
    $l = $st->fetch();
    if (!$l) {
        http_response_code(404);
        adm('forbidden', ['title' => 'Not found']);
        exit;
    }
    return $l;
}

route('GET', '/admin/leads/(\d+)', function (string $id) {
    $u = require_perm('leads.view');
    $lead = find_lead($u, (int)$id);
    $acts = db()->prepare('SELECT a.*, u.name uname FROM lead_activities a LEFT JOIN users u ON u.id=a.user_id WHERE lead_id=? ORDER BY a.id DESC');
    $acts->execute([$id]);
    $owners = db()->query("SELECT id,name,role FROM users WHERE active=1 AND role IN ('sales_executive','sales_manager','admin') ORDER BY name")->fetchAll();
    adm('lead', ['title' => 'Lead #' . $id, 'lead' => $lead, 'acts' => $acts->fetchAll(), 'owners' => $owners, 'u' => $u]);
});
route('POST', '/admin/leads/(\d+)', function (string $id) {
    $u = require_perm('leads.edit');
    $lead = find_lead($u, (int)$id);
    $pdo = db();
    if (($_POST['action'] ?? '') === 'note') {
        $type = in_array($_POST['type'] ?? '', ['note', 'call', 'email', 'meeting'], true) ? $_POST['type'] : 'note';
        $note = trim((string)($_POST['note'] ?? ''));
        if ($note !== '') add_activity((int)$id, $type, mb_substr($note, 0, 2000), null, null, (int)$u['id']);
        flash('Activity added.');
        redirect('admin/leads/' . $id);
    }
    $new = [
        'stage' => in_array($_POST['stage'] ?? '', STAGES, true) ? $_POST['stage'] : $lead['stage'],
        'value' => ($_POST['value'] ?? '') === '' ? null : max(0, (float)$_POST['value']),
        'next_followup' => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($_POST['next_followup'] ?? '')) ? $_POST['next_followup'] : null,
        'lost_reason' => trim((string)($_POST['lost_reason'] ?? '')) ?: null,
        'owner_id' => can('leads.assign') && !empty($_POST['owner_id']) ? (int)$_POST['owner_id'] : $lead['owner_id'],
    ];
    if ($new['stage'] === 'Lost' && !$new['lost_reason']) {
        flash('A reason is required when marking a lead as Lost.', 'err');
        redirect('admin/leads/' . $id);
    }
    foreach ($new as $k => $v) {
        if ((string)$v !== (string)$lead[$k]) {
            add_activity((int)$id, $k === 'stage' ? 'stage_change' : 'field_change', $k === 'stage' ? '' : $k, (string)$lead[$k], (string)$v, (int)$u['id']);
            audit('lead_update', 'lead', $id, "$k: {$lead[$k]} -> $v");
        }
    }
    $pdo->prepare('UPDATE leads SET stage=?,value=?,next_followup=?,lost_reason=?,owner_id=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')
        ->execute([$new['stage'], $new['value'], $new['next_followup'], $new['lost_reason'], $new['owner_id'], $id]);
    if ($new['stage'] !== $lead['stage']) {
        $ev = ['Qualified' => 'qualified_lead', 'Proposal' => 'proposal_sent', 'Won' => 'deal_won'][$new['stage']] ?? null;
        if ($ev) record_event($ev, []);
    }
    flash('Lead updated.');
    redirect('admin/leads/' . $id);
});
route('POST', '/admin/leads/(\d+)/erase', function (string $id) {
    $u = require_perm('leads.erase');   // admin only (wildcard)
    $pdo = db();
    $pdo->prepare("UPDATE leads SET name='Erased', business='', email='', phone='', message='', details=NULL, first_touch=NULL,last_touch=NULL, erased=1, updated_at=CURRENT_TIMESTAMP WHERE id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM lead_activities WHERE lead_id=? AND type IN ('note','call','email','meeting','repeat_enquiry')")->execute([$id]);
    add_activity((int)$id, 'erased', 'Personal data erased on request', null, null, (int)$u['id']);
    audit('lead_erase', 'lead', $id);
    flash('Personal data erased.');
    redirect('admin/leads');
});
route('GET', '/admin/export', function () {
    $u = require_perm('leads.export');
    audit('lead_export', 'leads', '', 'csv');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="leads-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    $cols = ['id', 'created_at', 'form_type', 'name', 'business', 'email', 'phone', 'service', 'industry', 'stage', 'source', 'utm_source', 'utm_medium', 'utm_campaign', 'landing_page', 'value', 'next_followup', 'consent_at'];
    fputcsv($out, $cols);
    foreach (db()->query('SELECT * FROM leads WHERE erased=0 ORDER BY id') as $r) {
        fputcsv($out, array_map(fn($c) => preg_match('/^[=+\-@\t\r]/', (string)$r[$c]) ? "'" . $r[$c] : $r[$c], $cols));
    }
    fclose($out);
});
route('GET', '/admin/ai', function () {
    $u = require_perm('ai.view');
    $pdo = db();
    $totals = $pdo->query("SELECT feature, provider, COUNT(*) n, COALESCE(SUM(cost),0) cost, COALESCE(AVG(latency_ms),0) lat, SUM(outcome='error') errs, SUM(outcome='quota') quotas, SUM(outcome='no_evidence') noev FROM ai_requests WHERE created_at >= date('now','start of month') GROUP BY feature, provider")->fetchAll();
    $recent = $pdo->query('SELECT * FROM ai_requests ORDER BY id DESC LIMIT 50')->fetchAll();
    adm('ai', ['title' => 'AI usage & cost', 'totals' => $totals, 'recent' => $recent, 'spend' => ai_month_spend(), 'cap' => (float)env('AI_MONTHLY_SPEND_CAP_USD', '25')]);
});
route('GET', '/admin/audit', function () {
    require_perm('audit.view');
    $rows = db()->query('SELECT a.*, u.email FROM audit_log a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 300')->fetchAll();
    adm('audit', ['title' => 'Audit log', 'rows' => $rows]);
});

/* users (admin only) */
route('GET', '/admin/users', function () {
    require_perm('users.manage');
    adm('users', ['title' => 'Users', 'users' => db()->query('SELECT id,name,email,role,active,created_at FROM users ORDER BY id')->fetchAll()]);
});
route('POST', '/admin/users', function () {
    $me = require_perm('users.manage');
    $act = $_POST['action'] ?? '';
    if ($act === 'create') {
        $name = trim((string)$_POST['name']);
        $email = strtolower(trim((string)$_POST['email']));
        $role = (string)$_POST['role'];
        $pw = (string)$_POST['password'];
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !isset(ROLES[$role]) || strlen($pw) < 12) {
            flash('Name, valid email, role and a password of 12+ characters are required.', 'err');
            redirect('admin/users');
        }
        try {
            db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)')->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT), $role]);
            audit('user_create', 'user', $email, $role);
            flash('User created.');
        } catch (PDOException) {
            flash('That email is already in use.', 'err');
        }
    } elseif ($act === 'toggle' && (int)$_POST['id'] !== (int)$me['id']) {
        db()->prepare('UPDATE users SET active=1-active WHERE id=?')->execute([$_POST['id']]);
        audit('user_toggle', 'user', (string)$_POST['id']);
        flash('User updated.');
    }
    redirect('admin/users');
});

/* CMS posts */
route('GET', '/admin/posts', function () {
    require_perm('posts');
    adm('posts', ['title' => 'Resources CMS', 'posts' => db()->query('SELECT id,slug,title,published,updated_at FROM posts ORDER BY id DESC')->fetchAll()]);
});
route('GET', '/admin/posts/(new|\d+)', function (string $id) {
    require_perm('posts');
    $p = ['id' => 0, 'slug' => '', 'title' => '', 'excerpt' => '', 'body' => '', 'published' => 0];
    if ($id !== 'new') {
        $st = db()->prepare('SELECT * FROM posts WHERE id=?');
        $st->execute([$id]);
        $p = $st->fetch() ?: not_found();
    }
    adm('post_edit', ['title' => $id === 'new' ? 'New post' : 'Edit post', 'p' => $p]);
});
route('POST', '/admin/posts/(new|\d+)', function (string $id) {
    require_perm('posts');
    if (($_POST['action'] ?? '') === 'delete' && $id !== 'new') {
        db()->prepare('DELETE FROM posts WHERE id=?')->execute([$id]);
        audit('post_delete', 'post', $id);
        flash('Post deleted.');
        redirect('admin/posts');
    }
    $title = trim((string)$_POST['title']);
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)($_POST['slug'] ?: $title))), '-');
    $body = trim((string)$_POST['body']);
    if ($title === '' || $slug === '' || $body === '') {
        flash('Title, slug and body are required.', 'err');
        redirect('admin/posts/' . $id);
    }
    $pub = !empty($_POST['published']) ? 1 : 0;
    try {
        if ($id === 'new') {
            db()->prepare('INSERT INTO posts(slug,title,excerpt,body,published,author_id) VALUES(?,?,?,?,?,?)')->execute([$slug, $title, mb_substr((string)$_POST['excerpt'], 0, 300), $body, $pub, current_user()['id']]);
            $id = (string)db()->lastInsertId();
        } else {
            db()->prepare('UPDATE posts SET slug=?,title=?,excerpt=?,body=?,published=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')->execute([$slug, $title, mb_substr((string)$_POST['excerpt'], 0, 300), $body, $pub, $id]);
        }
        audit('post_save', 'post', $id, $pub ? 'published' : 'draft');
        flash('Saved.');
    } catch (PDOException) {
        flash('That slug is already used.', 'err');
    }
    redirect('admin/posts/' . $id);
});
