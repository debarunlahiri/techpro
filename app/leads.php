<?php

declare(strict_types=1);

const STAGES = ['New', 'Acknowledged', 'Qualified', 'Consultation', 'Proposal', 'Won', 'Lost'];
const CONSENT_VERSION = 'v1';

function consent_text(): string
{
    return 'I agree that ' . site()['name'] . ' may contact me about this enquiry using the details above, and may process them as described in the Privacy Policy. I can withdraw consent at any time by emailing ' . site()['email'] . '.';
}

function form_defs(string $type): ?array
{
    $industries = ['' => 'Select...'];
    foreach (assessment_questions()[0]['options'] as $k => $v) $industries[$k] = $v;
    $industries['other'] = 'Other';
    $svc = ['' => 'Select...'] + service_options();
    $f = fn(string $n, string $l, string $t = 'text', bool $req = false, array $extra = []) => ['name' => $n, 'label' => $l, 'type' => $t, 'required' => $req] + $extra;

    return match ($type) {
        'contact' => [
            'title' => 'Contact TechPro',
            'cta' => 'Send enquiry',
            'path' => 'contact',
            'event' => 'form_submit',
            'intro' => 'Tell us briefly what you need. We reply with a short, practical next step - not a sales script.',
            'fields' => [
                $f('name', 'Your name', 'text', true),
                $f('business', 'Business name'),
                $f('email', 'Work email', 'email', true),
                $f('phone', 'Phone / WhatsApp', 'tel'),
                $f('service', 'Service of interest', 'select', false, ['options' => $svc]),
                $f('message', 'Short requirement', 'textarea', true, ['min' => 10]),
            ],
        ],
        'brief' => [
            'title' => 'Custom solution brief',
            'cta' => 'Submit brief',
            'path' => 'custom-solution-brief',
            'event' => 'form_submit',
            'intro' => 'The more detail you share, the more useful our first reply will be. Do not include passwords, customer lists or other confidential data here.',
            'fields' => [
                $f('name', 'Your name', 'text', true),
                $f('business', 'Business name', 'text', true),
                $f('email', 'Work email', 'email', true),
                $f('phone', 'Phone / WhatsApp', 'tel'),
                $f('industry', 'Industry', 'select', true, ['options' => $industries]),
                $f('service', 'Closest service', 'select', false, ['options' => $svc]),
                $f('process', 'Current process', 'textarea', true, ['min' => 10, 'help' => 'How is this handled today, and by whom?']),
                $f('message', 'Problem to solve', 'textarea', true, ['min' => 10]),
                $f('systems', 'Systems to integrate', 'text', false, ['help' => 'e.g. Zoho CRM, WhatsApp, website, Tally']),
                $f('volume', 'Expected users / monthly volume', 'text'),
                $f('timeline', 'Timeline', 'select', false, ['options' => ['' => 'Select...', 'asap' => 'As soon as possible', '1-3m' => '1-3 months', '3-6m' => '3-6 months', 'exploring' => 'Just exploring']]),
                $f('budget', 'Budget band (optional)', 'select', false, ['options' => ['' => 'Prefer to discuss', 'lt1' => 'Under INR 1 lakh', '1-3' => 'INR 1-3 lakh', '3-10' => 'INR 3-10 lakh', 'gt10' => 'Above INR 10 lakh']]),
            ],
        ],
        'demo' => [
            'title' => 'Book a free consultation',
            'cta' => 'Request this slot',
            'path' => 'book-consultation',
            'event' => 'consultation_booked',
            'intro' => 'Pick a demo topic and a preferred slot (IST). We will confirm by email - a slot is not booked until we confirm it.',
            'fields' => [
                $f('name', 'Your name', 'text', true),
                $f('business', 'Business name'),
                $f('email', 'Work email', 'email', true),
                $f('phone', 'Phone / WhatsApp', 'tel', true),
                $f('service', 'Demo / consultation topic', 'select', true, ['options' => $svc]),
                $f('slot_date', 'Preferred date', 'date', true),
                $f('slot_window', 'Preferred time (IST)', 'select', true, ['options' => ['' => 'Select...', 'morning' => '10:00 - 12:00', 'afternoon' => '14:00 - 17:00', 'evening' => '17:00 - 19:00']]),
                $f('message', 'Anything we should know? (optional)', 'textarea'),
            ],
        ],
        'assessment' => [
            'title' => 'Assessment follow-up',
            'cta' => 'Request consultation',
            'path' => '',
            'event' => 'form_submit',
            'fields' => [
                $f('name', 'Your name', 'text', true),
                $f('business', 'Business name', 'text', true),
                $f('email', 'Work email', 'email', true),
                $f('phone', 'Phone / WhatsApp', 'tel'),
            ],
        ],
        default => null,
    };
}

function form_stamp(): string
{
    $t = (string)time();
    return $t . '.' . substr(hash_hmac('sha256', $t, app_secret()), 0, 16);
}
function form_stamp_ok(string $s): bool
{
    [$t, $h] = array_pad(explode('.', $s, 2), 2, '');
    if (!ctype_digit($t) || !hash_equals(substr(hash_hmac('sha256', $t, app_secret()), 0, 16), $h)) return false;
    $age = time() - (int)$t;
    return $age >= 3 && $age <= 7200;
}

/** Indian mobile (10 digits, starts 6-9, optional +91 / 91 / 0 prefix) or international number (+CC, 8-15 digits). */
function valid_phone(string $v): bool
{
    if (!preg_match('/^\+?[0-9 ()\-]{7,20}$/', $v)) return false;
    $d = preg_replace('/\D/', '', $v);
    if (str_starts_with(trim($v), '+') && !str_starts_with($d, '91')) return strlen($d) >= 8 && strlen($d) <= 15;
    if (strlen($d) === 12 && str_starts_with($d, '91')) $d = substr($d, 2);
    if (strlen($d) === 11 && str_starts_with($d, '0')) $d = substr($d, 1);
    return (bool)preg_match('/^[6-9][0-9]{9}$/', $d);
}

/** Basic email verification: syntax, throw-away domains, and (when DNS is available) a real mail/A record. */
function email_deliverable(string $email): ?string
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Enter a valid email address.';
    $domain = strtolower(substr(strrchr($email, '@'), 1));
    static $throwaway = ['mailinator.com', 'guerrillamail.com', '10minutemail.com', 'tempmail.com', 'temp-mail.org', 'yopmail.com', 'trashmail.com', 'getnada.com', 'sharklasers.com', 'dispostable.com', 'maildrop.cc', 'fakeinbox.com'];
    if (in_array($domain, $throwaway, true)) return 'Please use a real work or personal email, not a temporary one.';
    if (function_exists('checkdnsrr') && strpos($domain, '.') !== false) {
        $ok = @checkdnsrr($domain . '.', 'MX') || @checkdnsrr($domain . '.', 'A') || @checkdnsrr($domain . '.', 'AAAA');
        if (!$ok && @gethostbyname($domain . '.') === $domain . '.') return 'We could not find that email domain. Please check the spelling.';
    }
    return null;
}

/** @return array{0: array<string,string>, 1: array<string,string>} [errors, clean] */
function validate_form(array $defs, array $in): array
{
    $err = [];
    $clean = [];
    foreach ($defs['fields'] as $f) {
        $n = $f['name'];
        $v = trim((string)($in[$n] ?? ''));
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $v);
        $max = $f['type'] === 'textarea' ? 2000 : 200;
        if (mb_strlen($v) > $max) $v = mb_substr($v, 0, $max);
        if ($f['required'] && $v === '') {
            $err[$n] = 'This field is required.';
        } elseif ($v !== '') {
            if ($f['type'] === 'email' && ($m = email_deliverable($v))) $err[$n] = $m;
            if ($f['type'] === 'tel' && !valid_phone($v)) $err[$n] = 'Enter a valid phone number.';
            if (in_array($n, ['name', 'business'], true)) {
                if (mb_strlen($v) < 2 || !preg_match('/\p{L}/u', $v)) $err[$n] = 'Please enter a valid name.';
                elseif (preg_match('#https?://|www\.#i', $v)) $err[$n] = 'Links are not allowed here.';
            }
            if ($f['type'] === 'textarea' && preg_match_all('#https?://|www\.#i', $v) > 2) $err[$n] = 'Please remove extra links - we cannot accept messages with many links.';
            if ($f['type'] === 'select' && !array_key_exists($v, $f['options'])) $err[$n] = 'Please choose a valid option.';
            if ($f['type'] === 'date') {
                $d = DateTime::createFromFormat('Y-m-d', $v);
                if (!$d || $d->format('Y-m-d') !== $v) $err[$n] = 'Enter a valid date.';
                elseif ($d < new DateTime('today')) $err[$n] = 'Choose today or a future date.';
                elseif ($d > new DateTime('+120 days')) $err[$n] = 'Choose a date within the next 4 months.';
                elseif ($d->format('N') === '7') $err[$n] = 'We are closed on Sundays - please pick Monday to Saturday.';
            }
            if (!empty($f['min']) && mb_strlen($v) < $f['min']) $err[$n] = 'Please add a little more detail.';
        }
        $clean[$n] = $v;
    }
    if (isset($clean['slot_date'], $clean['slot_window']) && empty($err['slot_date']) && empty($err['slot_window']) && $clean['slot_date'] === date('Y-m-d')) {
        $endHour = ['morning' => 12, 'afternoon' => 17, 'evening' => 19][$clean['slot_window']] ?? 24;
        if ((int)date('G') >= $endHour) $err['slot_window'] = 'That time has already passed today - choose a later slot or another day.';
    }
    if (empty($in['consent'])) $err['consent'] = 'Consent is required so we can contact you.';
    return [$err, $clean];
}

function normalize_phone(?string $p): string
{
    return preg_replace('/\D/', '', (string)$p) ?? '';
}

function next_owner(): ?int
{
    foreach (['sales_executive', 'sales_manager', 'admin'] as $role) {
        $st = db()->prepare("SELECT u.id FROM users u WHERE u.active=1 AND u.role=?
            ORDER BY (SELECT COUNT(*) FROM leads l WHERE l.owner_id=u.id AND l.stage NOT IN ('Won','Lost')) ASC, u.id ASC LIMIT 1");
        $st->execute([$role]);
        if ($id = $st->fetchColumn()) return (int)$id;
    }
    return null;
}

function add_activity(int $leadId, string $type, string $note = '', ?string $old = null, ?string $new = null, ?int $userId = null): void
{
    db()->prepare('INSERT INTO lead_activities(lead_id,user_id,type,note,old_value,new_value) VALUES(?,?,?,?,?,?)')
        ->execute([$leadId, $userId, $type, $note, $old, $new]);
}

/** Creates a lead (or merges into an existing one). Returns [leadId, isRepeat]. */
function create_lead(string $type, array $c, array $extraDetails = []): array
{
    $pdo = db();
    $email = strtolower($c['email'] ?? '');
    $phoneN = normalize_phone($c['phone'] ?? '');
    $core = ['name', 'business', 'email', 'phone', 'service', 'industry', 'message'];
    $details = array_filter(array_diff_key($c, array_flip($core)), fn($v) => $v !== '') + $extraDetails;

    // de-duplicate by email or phone
    $existing = null;
    $st = $pdo->prepare("SELECT * FROM leads WHERE erased=0 AND ((email<>'' AND email=?) OR (?<>'' AND REPLACE(REPLACE(REPLACE(phone,' ',''),'+',''),'-','')=?)) ORDER BY id LIMIT 1");
    $st->execute([$email, $phoneN, $phoneN]);
    $existing = $st->fetch() ?: null;
    if ($existing) {
        $pdo->prepare('UPDATE leads SET repeat_count=repeat_count+1, updated_at=CURRENT_TIMESTAMP WHERE id=?')->execute([$existing['id']]);
        add_activity((int)$existing['id'], 'repeat_enquiry', "Repeat enquiry via '$type' form (merged into this record). Service: " . ($c['service'] ?? '-') . '. Message: ' . mb_substr($c['message'] ?? '', 0, 500));
        notify_owner($existing, 'Repeat enquiry from existing lead');
        return [(int)$existing['id'], true];
    }

    $ft = $_SESSION['first_touch'] ?? [];
    $lt = $_SESSION['last_touch'] ?? $ft;
    $owner = next_owner();
    $pdo->prepare('INSERT INTO leads(form_type,name,business,email,phone,service,industry,message,details,owner_id,source,landing_page,utm_source,utm_medium,utm_campaign,first_touch,last_touch,consent,consent_at,consent_text)
        VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,CURRENT_TIMESTAMP,?)')
        ->execute([
            $type,
            $c['name'],
            $c['business'] ?? '',
            $email,
            $c['phone'] ?? '',
            $c['service'] ?? '',
            $c['industry'] ?? '',
            $c['message'] ?? '',
            $details ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
            $owner,
            classify_source($ft, $type),
            $ft['landing'] ?? '',
            $ft['utm_source'] ?? '',
            $ft['utm_medium'] ?? '',
            $ft['utm_campaign'] ?? '',
            $ft ? json_encode($ft) : null,
            $lt ? json_encode($lt) : null,
            CONSENT_VERSION . ': ' . consent_text(),
        ]);
    $id = (int)$pdo->lastInsertId();
    add_activity($id, 'created', "Lead created via '$type' form. Consent recorded (" . CONSENT_VERSION . ').');

    // transactional acknowledgement + owner notification
    $s = site();
    send_mail(
        $email,
        'We received your enquiry - ' . $s['name'],
        "Hello {$c['name']},\n\nThank you for contacting {$s['name']}. We have received your enquiry and a member of our team will reply within one business day.\n\nYou are receiving this message because you submitted a form on our website. To withdraw consent or request deletion of your details, write to {$s['email']}.\n\n{$s['name']}"
    );
    $pdo->prepare("UPDATE leads SET stage='Acknowledged', acknowledged_at=CURRENT_TIMESTAMP WHERE id=?")->execute([$id]);
    add_activity($id, 'stage_change', 'Acknowledgement email sent', 'New', 'Acknowledged');
    $lead = $pdo->query("SELECT * FROM leads WHERE id=$id")->fetch();
    notify_owner($lead, 'New lead');
    return [$id, false];
}

function notify_owner(array $lead, string $subject): void
{
    $to = site()['email'];
    if (!empty($lead['owner_id'])) {
        $st = db()->prepare('SELECT email FROM users WHERE id=?');
        $st->execute([$lead['owner_id']]);
        $to = $st->fetchColumn() ?: $to;
    }
    send_mail(
        $to,
        "[$subject] " . $lead['name'] . ($lead['business'] ? ' - ' . $lead['business'] : ''),
        "Lead #{$lead['id']} ({$lead['form_type']})\nService: {$lead['service']}\nOpen: " . abs_url('admin/leads/' . $lead['id'])
    );
}
