<?php
function px(int $id, int $w = 800, int $h = 0): string
{
    return 'https://images.pexels.com/photos/' . $id . '/pexels-photo-' . $id . '.jpeg?auto=compress&cs=tinysrgb&w=' . $w . ($h ? '&h=' . $h . '&fit=crop' : '');
}
function hero_style(int $id): string
{
    return '--hero:url(' . px($id, 1600) . ')';
}
function btn(string $label, string $href, string $style = 'primary', string $track = ''): string
{
    $cls = $style === 'primary'
        ? 'bg-brand-600 hover:bg-brand-700 text-white shadow-brand-600/30 hover:-translate-y-0.5'
        : 'bg-white text-brand-700 ring-1 ring-inset ring-brand-200 hover:bg-brand-50';
    return '<a href="' . e(url($href)) . '" class="inline-flex items-center justify-center rounded-full px-6 py-3 text-sm font-semibold shadow-sm transition ' . $cls . '"'
        . ($track ? ' data-track="primary_cta_click" data-label="' . e($track) . '"' : '') . '>' . e($label) . ($style === 'primary' ? ' <i class="fa-solid fa-arrow-right ml-2 text-xs" aria-hidden="true"></i>' : '') . '</a>';
}
function breadcrumbs(array $crumbs): void
{
    if (!$crumbs) return;
    echo '<nav aria-label="Breadcrumb" class="text-sm text-slate-500"><ol class="flex flex-wrap gap-1"><li><a class="hover:underline" href="' . e(url()) . '">Home</a></li>';
    foreach ($crumbs as $i => [$label, $path]) {
        echo '<li aria-hidden="true">/</li><li>' . ($i === count($crumbs) - 1 ? '<span aria-current="page" class="text-slate-700">' . e($label) . '</span>' : '<a class="hover:underline" href="' . e(url($path . '/')) . '">' . e($label) . '</a>') . '</li>';
    }
    echo '</ol></nav>';
}
function crumb_jsonld(array $crumbs): array
{
    $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => abs_url()]];
    foreach ($crumbs as $i => [$label, $path]) $items[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $label, 'item' => abs_url($path . '/')];
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}
function section_open(string $title, string $sub = '', string $bg = ''): void
{
    echo '<section class="' . $bg . ' py-16 sm:py-20"><div class="mx-auto max-w-7xl px-4 sm:px-6"><h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">' . e($title) . '</h2>'
        . ($sub ? '<p class="mt-3 max-w-3xl text-lg text-slate-600">' . e($sub) . '</p>' : '') . '<div class="mt-8">';
}
function section_close(): void
{
    echo '</div></div></section>';
}
function faq_list(array $faqs): void
{
    foreach ($faqs as [$q, $a]) {
        echo '<details class="group border-b border-slate-200 py-4"><summary class="flex cursor-pointer list-none items-center justify-between font-medium text-slate-900">'
            . e($q) . '<span class="ml-4 text-brand-600 transition group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 text-slate-600">' . e($a) . '</p></details>';
    }
}
function field_html(array $f, string $val, ?string $err): void
{
    $id = 'f_' . $f['name'];
    $icons = ['name' => 'fa-regular fa-user', 'business' => 'fa-regular fa-building', 'email' => 'fa-regular fa-envelope', 'phone' => 'fa-solid fa-phone',
        'service' => 'fa-solid fa-layer-group', 'industry' => 'fa-solid fa-city', 'slot_date' => 'fa-regular fa-calendar', 'slot_window' => 'fa-regular fa-clock',
        'timeline' => 'fa-solid fa-hourglass-half', 'budget' => 'fa-solid fa-indian-rupee-sign', 'message' => 'fa-regular fa-message',
        'systems' => 'fa-solid fa-plug', 'volume' => 'fa-solid fa-chart-simple', 'process' => 'fa-solid fa-list-check'];
    $ic = $icons[$f['name']] ?? ['select' => 'fa-solid fa-list', 'textarea' => 'fa-regular fa-message', 'date' => 'fa-regular fa-calendar', 'tel' => 'fa-solid fa-phone', 'email' => 'fa-regular fa-envelope'][$f['type']] ?? 'fa-solid fa-pen';
    $isSel = $f['type'] === 'select';
    $isDate = $f['type'] === 'date';
    $base = 'peer block w-full rounded-xl border-0 bg-slate-50 py-3 pl-11 text-slate-900 ring-1 ring-inset transition placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-brand-600 '
        . ($isSel ? 'appearance-none pr-11 cursor-pointer ' : 'pr-4 ') . ($isDate ? 'date-field ' : '') . ($err ? 'ring-red-400 bg-red-50/40' : 'ring-slate-200 hover:ring-slate-300');
    $top = $f['type'] === 'textarea' ? 'top-4' : 'top-1/2 -translate-y-1/2';
    $attrs = ' data-rule="' . e($f['type'] . ($f['required'] ? ':req' : '') . (!empty($f['min']) ? ':min' . (int)$f['min'] : '')) . '" data-name="' . e($f['name']) . '"'
        . ' aria-describedby="e_' . e($f['name']) . '"' . ($err ? ' aria-invalid="true"' : '') . ($f['required'] ? ' required aria-required="true"' : '');
    $auto = ['name' => 'name', 'business' => 'organization', 'email' => 'email', 'phone' => 'tel'][$f['name']] ?? '';
    echo '<div' . ($f['type'] === 'textarea' ? ' class="sm:col-span-2"' : '') . ' data-field="' . e($f['name']) . '"><label for="' . $id . '" class="block text-sm font-semibold text-slate-800">' . e($f['label']) . ($f['required'] ? ' <span class="text-red-600" aria-hidden="true">*</span>' : '') . '</label><div class="relative mt-1.5">';
    echo '<span class="pointer-events-none absolute left-4 ' . $top . ' text-sm text-slate-400 transition peer-focus:text-brand-600"><i class="' . $ic . '" aria-hidden="true"></i></span>';
    if ($f['type'] === 'textarea') echo '<textarea id="' . $id . '" name="' . e($f['name']) . '" rows="4" maxlength="2000" class="' . $base . '"' . $attrs . '>' . e($val) . '</textarea>';
    elseif ($isSel) {
        echo '<select id="' . $id . '" name="' . e($f['name']) . '" class="' . $base . '"' . $attrs . '>';
        foreach ($f['options'] as $k => $l) echo '<option value="' . e($k) . '"' . ((string)$k === $val ? ' selected' : '') . '>' . e($l) . '</option>';
        echo '</select><span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-500"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span>';
    } else {
        $extra = $isDate ? ' min="' . date('Y-m-d') . '" max="' . date('Y-m-d', strtotime('+120 days')) . '"' : '';
        if ($f['type'] === 'tel') $extra .= ' inputmode="tel" maxlength="20" placeholder="+91 98765 43210"';
        if ($f['type'] === 'email') $extra .= ' inputmode="email" maxlength="120" placeholder="you@company.com"';
        if ($f['type'] === 'text') $extra .= ' maxlength="120"';
        if ($auto) $extra .= ' autocomplete="' . $auto . '"';
        echo '<input id="' . $id . '" type="' . e($f['type']) . '" name="' . e($f['name']) . '" value="' . e($val) . '" class="' . $base . '"' . $attrs . $extra . '>';
        if ($isDate) echo '<span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm text-slate-500"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span>';
    }
    echo '</div>';
    if (!empty($f['help'])) echo '<p class="mt-1.5 text-xs text-slate-500">' . e($f['help']) . '</p>';
    echo '<p id="e_' . e($f['name']) . '" class="field-err mt-1.5 flex items-center gap-1.5 text-sm text-red-600' . ($err ? '' : ' hidden') . '" role="alert">' . ($err ? '<i class="fa-solid fa-circle-exclamation text-xs" aria-hidden="true"></i>' . e($err) : '') . '</p>';
    echo '</div>';
}

function icon(string $cls, string $extra = ''): string
{
    return '<i class="' . e($cls) . ' ' . e($extra) . '" aria-hidden="true"></i>';
}
function icon_tile(string $cls, string $size = 'h-12 w-12 text-xl'): string
{
    return '<span class="inline-grid ' . $size . ' place-items-center rounded-xl bg-brand-50 text-brand-700 ring-1 ring-brand-100">' . icon($cls) . '</span>';
}

/** Rich page banner: photo, eyebrow chip, big title, subtitle, decorative blobs. */
function page_head(array $crumbs, string $eyebrow, string $title, string $sub, int $img, string $icon = 'fa-solid fa-sparkles'): void
{
    echo '<section class="page-hero" style="' . hero_style($img) . '">'
        . ''
        . ''
        . '<div class="relative mx-auto max-w-7xl px-4 sm:px-6">';
    breadcrumbs($crumbs);
    echo '<p class="glass mt-6 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wider !text-white">' . icon($icon) . e($eyebrow) . '</p>'
        . '<h1 class="mt-4 max-w-3xl font-extrabold">' . e($title) . '</h1>'
        . ($sub ? '<p class="mt-5 max-w-2xl text-lg leading-relaxed">' . e($sub) . '</p>' : '')
        . '</div></section>';
}
/** Closing call-to-action band used at the bottom of inner pages. */
function cta_band(string $heading = 'Ready to find your first practical AI win?', string $sub = 'A 30-minute consultation to identify one workflow worth automating - no obligation.'): void
{
    echo '<section class="px-4 pb-20 pt-4 sm:px-6"><div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-brand-700 px-8 py-14 text-center text-white sm:px-16">'
        . ''
        . ''
        . '<h2 class="relative mx-auto max-w-2xl font-display text-3xl font-extrabold sm:text-4xl">' . e($heading) . '</h2>'
        . '<p class="relative mx-auto mt-3 max-w-xl text-brand-100">' . e($sub) . '</p>'
        . '<div class="relative mt-8 flex flex-wrap justify-center gap-3">'
        . '<a href="' . e(url('book-consultation/')) . '" class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-brand-700 shadow-xl transition hover:-translate-y-0.5">' . icon('fa-regular fa-calendar-check') . 'Book a Free Consultation</a>'
        . '<a href="' . e(url('contact/')) . '" class="glass inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-sm font-semibold !text-white hover:bg-white/20">Contact us ' . icon('fa-solid fa-arrow-right', 'text-xs') . '</a>'
        . '</div></div></section>';
}

/** Visual process flow: icon nodes joined by arrows (no numbering). Steps: [icon, label, description]. */
function flow(array $steps, bool $desc = true, string $color = 'bg-brand-600'): void
{
    $n = count($steps);
    echo '<ol class="flex flex-col items-stretch lg:flex-row">';
    foreach ($steps as $i => $st) {
        [$ic, $label] = $st;
        $d = $st[2] ?? '';
        echo '<li class="relative flex flex-1 flex-col items-center text-center">';
        if ($i < $n - 1) {
            echo '<span class="absolute left-1/2 top-8 hidden h-0.5 w-full bg-brand-200 lg:block" aria-hidden="true"></span>'
                . '<span class="absolute left-[75%] top-8 z-10 hidden -translate-x-1/2 -translate-y-1/2 rounded-full bg-white px-1 text-xs text-brand-500 lg:block" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>';
        }
        echo '<span class="relative z-10 grid h-16 w-16 place-items-center rounded-full ' . $color . ' text-2xl text-white ring-8 ring-white">' . icon($ic) . '</span>'
            . '<p class="mt-3 px-2 font-display text-base font-bold text-slate-900">' . e($label) . '</p>'
            . ($desc && $d !== '' ? '<p class="mt-1 max-w-[14rem] px-2 text-sm leading-snug text-slate-500">' . e($d) . '</p>' : ($d !== '' ? '<span class="sr-only">' . e($d) . '</span>' : ''));
        echo '</li>';
        if ($i < $n - 1) echo '<li class="py-3 text-center text-brand-400 lg:hidden" aria-hidden="true"><i class="fa-solid fa-arrow-down"></i></li>';
    }
    echo '</ol>';
}

/** Vertical icon flow for dark panels. Steps: [icon, title, description]. */
function flowv(array $steps): void
{
    $n = count($steps);
    echo '<ol>';
    foreach ($steps as $i => [$ic, $t, $d]) {
        echo '<li class="relative flex gap-4 ' . ($i < $n - 1 ? 'pb-7' : '') . '">';
        if ($i < $n - 1) echo '<span class="absolute left-[1.35rem] top-11 h-[calc(100%-2.75rem)] w-0.5 bg-white/20" aria-hidden="true"></span>';
        echo '<span class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-full bg-brand-600 text-white">' . icon($ic) . '</span>'
            . '<div class="pt-0.5"><p class="font-semibold">' . e($t) . '</p><p class="text-sm text-slate-400">' . e($d) . '</p></div></li>';
    }
    echo '</ol>';
}

/** Google Map embed for the office address (no API key needed). */
function map_embed(string $class = 'h-72'): void
{
    $s = site();
    $q = rawurlencode($s['address']);
    echo '<div class="overflow-hidden rounded-3xl ring-1 ring-slate-200"><iframe title="Map: ' . e($s['address']) . '" class="block w-full ' . e($class) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=' . $q . '&z=15&output=embed"></iframe>'
        . '<a href="' . e($s['map']) . '" target="_blank" rel="noopener" class="flex items-center justify-between gap-3 bg-white px-5 py-3 text-sm font-semibold text-brand-700 hover:bg-brand-50"><span class="flex items-center gap-2"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>' . e($s['address']) . '</span><span class="shrink-0">Get directions <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs" aria-hidden="true"></i></span></a></div>';
}
