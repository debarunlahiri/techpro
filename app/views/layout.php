<?php
/** intelephense hints: variables injected by render() */
/** @var string $content */
/** @var bool $noPrefooter */
/** @var string $robots */
require_once __DIR__ . '/_ui.php';
$s = site();
$title = $title ?? $s['name'];
$desc = $desc ?? $s['tagline'];
$crumbs = $crumbs ?? [];
$jsonld = $jsonld ?? [];
if ($crumbs) $jsonld[] = crumb_jsonld($crumbs);
$path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$b = trim(base_path(), '/');
if ($b !== '' && str_starts_with($path, $b)) $path = trim(substr($path, strlen($b)), '/');
$canonical = $canonical ?? abs_url($path === '' ? '' : $path . '/');
$nav = [['Solutions', 'ai-solutions/'], ['Industries', 'industries/'], ['Demos', 'demos/'], ['Case Studies', 'case-studies/'], ['Resources', 'resources/'], ['About', 'about/']];
?>
<!doctype html>
<html lang="<?= e(current_lang()) ?>" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($desc) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <?php if (!empty($robots)): ?>
        <meta name="robots" content="<?= e($robots) ?>"><?php endif; ?>
    <?php
$ogImage = $ogImage ?? abs_url('assets/og-image.jpg');
$ogAlt = $ogAlt ?? ($s['name'] . ' - ' . $s['tagline']);
$ogLocale = current_lang() === 'hi' ? 'hi_IN' : 'en_IN';
?>
<meta property="og:site_name" content="<?= e($s['name']) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= e($ogLocale) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:secure_url" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($ogAlt) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="theme-color" content="#1a3dba">
<meta name="author" content="<?= e($s['name']) ?>">
<link rel="icon" href="<?= e(asset('favicon.ico')) ?>" sizes="any">
<link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('icon-192.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('apple-touch-icon.png')) ?>">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Inter', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            50: '#eef4ff',
                            100: '#d9e5ff',
                            200: '#bcd2ff',
                            300: '#8eb4ff',
                            400: '#598bff',
                            500: '#3366ff',
                            600: '#1f4de6',
                            700: '#1a3dba',
                            800: '#1b3796',
                            900: '#1c3376'
                        }
                    }
                }
            }
        };
    </script>
    <style>
        h1,
        h2,
        h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -.02em
        }

        html[lang=hi] body,
        html[lang=hi] h1,
        html[lang=hi] h2,
        html[lang=hi] h3,
        html[lang=hi] .font-display {
            font-family: 'Noto Sans Devanagari', 'Inter', sans-serif;
            letter-spacing: 0
        }

        html[lang=hi] .page-hero h1 {
            line-height: 1.25
        }

        html[lang=hi] body {
            line-height: 1.7
        }

        body {
            background: #fff
        }

        ::selection {
            background: #3366ff;
            color: #fff
        }

        .page-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            color: #cbd5e1;
            background: #0b1530
        }

        .page-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background: var(--hero) center/cover no-repeat
        }

        .page-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: rgba(11, 21, 48, .84)
        }

        .page-hero>div {
            padding-top: 4.5rem !important;
            padding-bottom: 4.5rem !important
        }

        .page-hero h1 {
            color: #fff;
            font-size: clamp(2rem, 4.2vw, 3rem);
            line-height: 1.1
        }

        .page-hero p,
        .page-hero nav,
        .page-hero nav * {
            color: #cbd5e1
        }

        .page-hero nav a:hover {
            color: #fff
        }

        .page-hero nav [aria-current] {
            color: #fff
        }

        .glass {
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, .18)
        }

        .lift {
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease
        }

        .lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -16px rgba(31, 77, 230, .28);
            border-color: #8eb4ff
        }

        .zoom img {
            transition: transform .6s ease
        }

        .zoom:hover img {
            transform: scale(1.06)
        }

        .grad-text {
            color: #7dd3fc
        }

        .hero-card p {
            color: inherit
        }

        .hero-word {
            opacity: 0;
            transform: translateY(.4em);
            transition: opacity .5s ease, transform .5s ease;
            pointer-events: none
        }

        .hero-word.is-on {
            opacity: 1;
            transform: none;
            pointer-events: auto
        }

        .scene {
            position: absolute;
            inset: 1.25rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity .4s ease
        }

        .scene.is-on {
            opacity: 1;
            visibility: visible
        }

        .scene .msg {
            opacity: 0
        }

        .scene.is-on .msg {
            animation: pop .55s cubic-bezier(.2, .8, .2, 1) both;
            animation-delay: calc(var(--i)*1.05s + .25s)
        }

        @keyframes pop {
            0% {
                opacity: 0;
                transform: translateY(12px) scale(.96)
            }

            100% {
                opacity: 1;
                transform: none
            }
        }

        .wave span {
            display: block;
            width: 4px;
            height: 8px;
            border-radius: 2px;
            background: #7c3aed;
            animation: bars 1s ease-in-out infinite;
            animation-delay: var(--d)
        }

        @keyframes bars {

            0%,
            100% {
                height: 6px;
                opacity: .5
            }

            50% {
                height: 34px;
                opacity: 1
            }
        }

        .hero-dot.is-on {
            background: #fff;
            color: #1a3dba;
            box-shadow: none
        }

        @media (prefers-reduced-motion:reduce) {
            .scene .msg {
                opacity: 1 !important;
                animation: none !important
            }

            .wave span {
                animation: none
            }

            .hero-word {
                transition: none
            }
        }

        /* page transitions + scroll reveal */
        @keyframes pageIn {
            from {
                opacity: 0;
                transform: translateY(14px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        main {
            animation: pageIn .55s cubic-bezier(.2, .8, .2, 1) both
        }

        body.leaving main {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity .25s ease, transform .25s ease
        }

        #navBar {
            position: fixed;
            left: 0;
            top: 0;
            height: 3px;
            width: 0;
            background: #3366ff;
            z-index: 70;
            opacity: 0;
            pointer-events: none
        }

        body.leaving #navBar {
            opacity: 1;
            width: 85%;
            transition: width 4s cubic-bezier(.1, .7, .2, 1), opacity .1s
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(28px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .rv {
            opacity: 0
        }

        .rv.in {
            opacity: 1;
            animation: rise .7s cubic-bezier(.2, .8, .2, 1) backwards;
            animation-delay: var(--rd, 0s)
        }

        @media (prefers-reduced-motion:reduce) {
            main {
                animation: none
            }

            .rv {
                opacity: 1
            }

            .rv.in {
                animation: none
            }

            body.leaving main {
                transition: none
            }
        }

        .tdot {
            display: block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #94a3b8;
            animation: tdot 1s ease-in-out infinite
        }

        .tdot:nth-child(2) {
            animation-delay: .15s
        }

        .tdot:nth-child(3) {
            animation-delay: .3s
        }

        @keyframes tdot {

            0%,
            60%,
            100% {
                transform: translateY(0);
                opacity: .5
            }

            30% {
                transform: translateY(-5px);
                opacity: 1
            }
        }

        .chat-row {
            animation: rise .4s cubic-bezier(.2, .8, .2, 1) both
        }

        .bts-step {
            animation: rise .4s cubic-bezier(.2, .8, .2, 1) both
        }

        #mobileNav .ov{opacity:0;transition:opacity .3s ease}
#navPanel{transform:translateX(100%);transition:transform .32s cubic-bezier(.2,.8,.2,1)}
#mobileNav.is-open .ov{opacity:1}
#mobileNav.is-open #navPanel{transform:none}
body.nav-open{overflow:hidden}
@media (prefers-reduced-motion:reduce){#mobileNav .ov,#navPanel{transition:none}}
.date-field{position:relative}
.date-field::-webkit-calendar-picker-indicator{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
select option{color:#0f172a}
.field-ok{--tw-ring-color:#34d399!important}
/* success dialog */
.dlg-ov{position:fixed;inset:0;z-index:80;display:grid;place-items:center;padding:1rem;background:rgba(2,6,23,.62);opacity:0;transition:opacity .3s ease}
.dlg-ov.on{opacity:1}
.dlg{position:relative;width:100%;max-width:28rem;overflow:hidden;border-radius:2rem;background:#fff;padding:2.25rem 1.75rem 1.75rem;text-align:center;box-shadow:0 30px 80px -20px rgba(2,6,23,.5);transform:translateY(24px) scale(.94);opacity:0;transition:transform .45s cubic-bezier(.2,1.2,.3,1),opacity .3s ease}
.dlg-ov.on .dlg{transform:none;opacity:1}
.tick{width:92px;height:92px;margin:0 auto}
.tick circle{fill:#dcfce7;stroke:#22c55e;stroke-width:3;stroke-dasharray:289;stroke-dashoffset:289;transform:rotate(-90deg);transform-origin:center;animation:draw .7s .15s ease forwards}
.tick path{fill:none;stroke:#16a34a;stroke-width:6;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:60;stroke-dashoffset:60;animation:draw .45s .75s ease forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.tick{animation:tickpop .5s .1s cubic-bezier(.2,1.4,.4,1) both}
@keyframes tickpop{from{transform:scale(.4);opacity:0}to{transform:none;opacity:1}}
.confetti{position:absolute;left:50%;top:6.2rem;width:9px;height:14px;border-radius:2px;opacity:0;animation:burst 1.3s .7s cubic-bezier(.1,.7,.3,1) forwards}
@keyframes burst{0%{opacity:1;transform:translate(-50%,0) rotate(0)}100%{opacity:0;transform:translate(calc(-50% + var(--x)),var(--y)) rotate(var(--r))}}
.dlg .pop{opacity:0;animation:rise .55s cubic-bezier(.2,.8,.2,1) forwards}
@media (prefers-reduced-motion:reduce){.tick,.tick circle,.tick path,.dlg .pop,.confetti{animation:none!important;opacity:1;stroke-dashoffset:0}.confetti{display:none}.dlg,.dlg-ov{transition:none}}
@keyframes floaty {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-8px)
            }
        }

        .floaty {
            animation: floaty 6s ease-in-out infinite
        }

        @media (prefers-reduced-motion:reduce) {
            .floaty {
                animation: none
            }

            .lift,
            .zoom img {
                transition: none
            }
        }

        main section[class*="py-14"] h2,
        main section[class*="py-16"] h2 {
            font-weight: 800
        }
    </style>
    <?php foreach ($jsonld as $j): ?><script type="application/ld+json">
            <?= json_encode($j, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
        </script><?php endforeach; ?>
</head>

<body class="bg-white font-sans text-slate-700 antialiased" data-base="<?= e(base_path()) ?>">
    <div id="navBar" aria-hidden="true"></div>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Skip to content</a>

    <?php
    $lang = current_lang();
    $cur = url($path === '' ? '' : $path . '/');
    $navIcons = ['ai-solutions/' => 'fa-solid fa-microchip', 'industries/' => 'fa-solid fa-city', 'demos/' => 'fa-solid fa-circle-play', 'case-studies/' => 'fa-solid fa-chart-line', 'resources/' => 'fa-solid fa-book-open', 'about/' => 'fa-solid fa-circle-info'];
    $isActive = fn($p) => $path !== '' && str_starts_with($path, rtrim($p, '/'));
    ?>
    <!-- top utility bar -->
    <div class="hidden bg-slate-950 text-xs text-slate-300 lg:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-2">
            <div class="flex items-center gap-6">
                <a class="inline-flex items-center gap-2 hover:text-white" href="tel:<?= e(preg_replace('/[^\d+]/', '', $s['phone'])) ?>"><i class="fa-solid fa-phone text-brand-300" aria-hidden="true"></i><?= e($s['phone']) ?></a>
                <a class="inline-flex items-center gap-2 hover:text-white" href="mailto:<?= e($s['email']) ?>"><i class="fa-regular fa-envelope text-brand-300" aria-hidden="true"></i><?= e($s['email']) ?></a>
                <span class="inline-flex items-center gap-2 text-slate-400"><i class="fa-regular fa-clock text-brand-300" aria-hidden="true"></i><?= e($s['hours']) ?></span>
            </div>
            <div class="flex items-center gap-5">
                <a class="inline-flex items-center gap-2 text-emerald-300 hover:text-emerald-200" target="_blank" rel="noopener" href="https://wa.me/<?= e($s['whatsapp']) ?>"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i>WhatsApp us</a>
                <span class="inline-flex overflow-hidden rounded-full ring-1 ring-white/20" role="group" aria-label="Language">
                    <a href="<?= e($cur) ?>?lang=en" class="px-3 py-1 font-semibold <?= $lang === 'en' ? 'bg-white text-slate-900' : 'text-slate-300 hover:text-white' ?>" hreflang="en" lang="en">EN</a>
                    <a href="<?= e($cur) ?>?lang=hi" class="px-3 py-1 font-semibold <?= $lang === 'hi' ? 'bg-white text-slate-900' : 'text-slate-300 hover:text-white' ?>" hreflang="hi" lang="hi">हिंदी</a>
                </span>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 shadow-sm shadow-slate-900/5 backdrop-blur-xl">
        <div class="mx-auto flex max-w-[90rem] items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="<?= e(url()) ?>" class="flex shrink-0 items-center gap-3 whitespace-nowrap">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-600 text-lg text-white"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span>
                <span class="leading-tight"><span class="block font-display text-lg font-extrabold text-slate-900"><?= e($s['name']) ?></span><span class="hidden text-[11px] font-medium text-slate-500 2xl:block"><?= e($s['tagline']) ?></span></span></a>

            <nav class="hidden items-center gap-0.5 whitespace-nowrap text-sm font-semibold lg:flex" aria-label="Primary">
                <?php foreach ($nav as [$l, $p]): $ic = $navIcons[$p] ?? 'fa-solid fa-circle';
                    $act = $isActive($p); ?>
                    <?php if ($p === 'ai-solutions/'): ?>
                        <div class="group relative">
                            <a href="<?= e(url($p)) ?>" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3.5 py-2 transition <?= $act ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-100' ?>"><?= e($l) ?><i class="fa-solid fa-chevron-down text-[9px] opacity-60 transition group-hover:rotate-180" aria-hidden="true"></i></a>
                            <div class="invisible absolute left-1/2 top-full z-50 w-[46rem] -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                                <div class="grid grid-cols-2 gap-1 rounded-3xl bg-white p-3 shadow-2xl shadow-slate-900/20 ring-1 ring-slate-200">
                                    <?php foreach (services() as $sv): ?>
                                        <a href="<?= e(url($sv['slug'] . '/')) ?>" class="flex items-center gap-3 rounded-2xl p-3 transition hover:bg-brand-50">
                                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-600 text-white shadow shadow-brand-600/30"><i class="<?= e($sv['icon']) ?>" aria-hidden="true"></i></span>
                                            <span><span class="block text-sm font-bold text-slate-900"><?= e($sv['name']) ?></span><span class="line-clamp-1 text-xs font-normal text-slate-500"><?= e($sv['status']) ?></span></span></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3.5 py-2 transition <?= $act ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-100' ?>" href="<?= e(url($p)) ?>"><?= e($l) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <div class="flex items-center gap-2">
                <a href="<?= e(url('book-consultation/')) ?>" data-track="primary_cta_click" data-label="header" class="hidden shrink-0 items-center gap-2 whitespace-nowrap rounded-full bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-sm font-bold text-white transition hover:-translate-y-0.5 sm:inline-flex"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a Free Consultation</a>
                <button id="navBtn" class="grid h-11 w-11 place-items-center rounded-full bg-slate-100 text-slate-800 lg:hidden" aria-controls="mobileNav" aria-expanded="false" aria-label="Menu"><i class="fa-solid fa-bars text-lg" aria-hidden="true"></i></button>
            </div>
        </div>

    </header>

<!-- mobile menu drawer (outside <header> so backdrop-filter cannot trap position:fixed) -->
<div id="mobileNav" class="fixed inset-0 z-[60] hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
  <div data-nav-close class="ov absolute inset-0 bg-slate-950/60"></div>
  <nav id="navPanel" class="absolute right-0 top-0 flex h-full w-[88%] max-w-sm flex-col bg-white shadow-2xl" aria-label="Mobile">
    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
      <a href="<?= e(url()) ?>" class="flex items-center gap-3 whitespace-nowrap font-display text-lg font-extrabold text-slate-900"><span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-600 text-white"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span><?= e($s['name']) ?></a>
      <button type="button" data-nav-close class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-800" aria-label="Close menu"><i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i></button>
    </div>

    <ul class="flex-1 overflow-y-auto px-5 py-2">
      <?php foreach ($nav as [$l, $p]): ?>
      <?php if ($p === 'ai-solutions/'): ?>
      <li class="border-b border-slate-100">
        <button type="button" data-sub-toggle aria-expanded="false" class="flex w-full items-center justify-between py-4 text-left text-lg font-semibold <?= $isActive($p) ? 'text-brand-700' : 'text-slate-900' ?>"><?= e($l) ?><i class="fa-solid fa-chevron-down text-xs text-slate-400 transition" aria-hidden="true"></i></button>
        <ul data-sub class="mb-3 hidden space-y-0.5 border-l-2 border-brand-100 pl-4">
          <li><a href="<?= e(url($p)) ?>" class="block rounded-lg py-2.5 text-[15px] font-semibold text-brand-700">All solutions</a></li>
          <?php foreach (services() as $sv): ?><li><a href="<?= e(url($sv['slug'] . '/')) ?>" class="block rounded-lg py-2.5 text-[15px] text-slate-700"><?= e($sv['name']) ?></a></li><?php endforeach; ?>
        </ul>
      </li>
      <?php else: ?>
      <li class="border-b border-slate-100"><a href="<?= e(url($p)) ?>" class="flex items-center justify-between py-4 text-lg font-semibold <?= $isActive($p) ? 'text-brand-700' : 'text-slate-900' ?>"><?= e($l) ?><i class="fa-solid fa-chevron-right text-xs text-slate-400" aria-hidden="true"></i></a></li>
      <?php endif; ?>
      <?php endforeach; ?>
    </ul>

    <div class="space-y-3 border-t border-slate-200 bg-slate-50 px-5 py-5">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex overflow-hidden rounded-full bg-white text-sm ring-1 ring-slate-300" role="group" aria-label="Language">
          <a href="<?= e($cur) ?>?lang=en" class="px-4 py-2 font-semibold <?= $lang === 'en' ? 'bg-brand-600 text-white' : 'text-slate-700' ?>" lang="en">EN</a>
          <a href="<?= e($cur) ?>?lang=hi" class="px-4 py-2 font-semibold <?= $lang === 'hi' ? 'bg-brand-600 text-white' : 'text-slate-700' ?>" lang="hi">हिंदी</a>
        </span>
        <div class="flex gap-2">
          <a href="tel:<?= e(preg_replace('/[^\d+]/', '', $s['phone'])) ?>" aria-label="Call" class="grid h-11 w-11 place-items-center rounded-full bg-white text-brand-700 ring-1 ring-slate-300"><i class="fa-solid fa-phone" aria-hidden="true"></i></a>
          <a target="_blank" rel="noopener" href="https://wa.me/<?= e($s['whatsapp']) ?>" aria-label="WhatsApp" class="grid h-11 w-11 place-items-center rounded-full bg-green-500 text-xl text-white"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
        </div>
      </div>
      <a href="<?= e(url('book-consultation/')) ?>" class="flex items-center justify-center gap-2 rounded-full bg-brand-600 px-5 py-3.5 text-center font-bold text-white"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a Free Consultation</a>
    </div>
  </nav>
</div>


    <main id="main"><?= $content ?></main>

    <!-- pre-footer: easy contact -->
    <?php if (empty($noPrefooter)): ?>
        <section class="relative bg-slate-50 px-4 py-14 sm:px-6">
            <div class="mx-auto grid max-w-7xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="tel:<?= e(preg_replace('/[^\d+]/', '', $s['phone'])) ?>" data-track="call_click" class="lift flex items-center gap-4 rounded-3xl bg-white p-6 ring-1 ring-slate-200"><span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-xl text-brand-600"><i class="fa-solid fa-phone-volume" aria-hidden="true"></i></span><span><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Call</span><span class="font-display text-lg font-extrabold text-slate-900"><?= e($s['phone']) ?></span></span></a>
                <a href="https://wa.me/<?= e($s['whatsapp']) ?>" target="_blank" rel="noopener" data-track="whatsapp_click" class="lift flex items-center gap-4 rounded-3xl bg-white p-6 ring-1 ring-slate-200"><span class="grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-2xl text-green-600"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span><span><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">WhatsApp</span><span class="font-display text-lg font-extrabold text-slate-900">WhatsApp us</span></span></a>
                <a href="mailto:<?= e($s['email']) ?>" class="lift flex items-center gap-4 rounded-3xl bg-white p-6 ring-1 ring-slate-200"><span class="grid h-14 w-14 place-items-center rounded-2xl bg-amber-50 text-xl text-amber-600"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span><span><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Email</span><span class="break-words font-display text-sm font-extrabold text-slate-900"><?= e($s['email']) ?></span></span></a>
                <a href="<?= e($s['map']) ?>" target="_blank" rel="noopener" class="lift flex items-center gap-4 rounded-3xl bg-white p-6 ring-1 ring-slate-200"><span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-rose-50 text-xl text-rose-600"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Visit us</span><span class="font-display text-base font-extrabold leading-snug text-slate-900"><?= e($s['address']) ?></span></span></a>
            </div>
        </section>
    <?php endif; ?>

    <footer class="relative overflow-hidden bg-slate-950 text-slate-300">
        <div class="h-1 bg-brand-600"></div>
        <div class="relative mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <p class="flex items-center gap-3 whitespace-nowrap font-display text-xl font-extrabold text-white"><span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-600"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span><?= e($s['name']) ?></p>
                <p class="mt-4 max-w-sm leading-relaxed text-slate-400"><?= e($s['tagline']) ?></p>
                <ul class="mt-6 space-y-3 text-sm">
                    <li><a class="flex items-center gap-3 hover:text-white" href="tel:<?= e(preg_replace('/[^\d+]/', '', $s['phone'])) ?>"><span class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 text-brand-300 ring-1 ring-white/10"><i class="fa-solid fa-phone" aria-hidden="true"></i></span><?= e($s['phone']) ?></a></li>
                    <li><a class="flex items-center gap-3 hover:text-white" href="mailto:<?= e($s['email']) ?>"><span class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 text-brand-300 ring-1 ring-white/10"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span><?= e($s['email']) ?></a></li>
                    <li><a class="flex items-center gap-3 hover:text-white" target="_blank" rel="noopener" href="https://wa.me/<?= e($s['whatsapp']) ?>"><span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-400/20"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>WhatsApp us</a></li>
                    <li class="flex items-start gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white/5 text-brand-300 ring-1 ring-white/10"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><a class="pt-1.5 hover:text-white" target="_blank" rel="noopener" href="<?= e($s['map']) ?>"><?= e($s['address']) ?></a></li>
                    <li class="flex items-start gap-3"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white/5 text-brand-300 ring-1 ring-white/10"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><span class="pt-1.5"><?= e($s['hours']) ?></span></li>
                </ul>
                <div class="mt-6 flex items-center gap-3"><a href="<?= e($s['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook" class="grid h-10 w-10 place-items-center rounded-full bg-white/5 ring-1 ring-white/10 transition hover:bg-brand-600"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a><a href="<?= e($s['website']) ?>" target="_blank" rel="noopener" aria-label="Website" class="grid h-10 w-10 place-items-center rounded-full bg-white/5 ring-1 ring-white/10 transition hover:bg-brand-600"><i class="fa-solid fa-globe" aria-hidden="true"></i></a></div>
                <a href="<?= e(url('book-consultation/')) ?>" class="mt-7 inline-flex items-center gap-2 rounded-full bg-brand-600 hover:bg-brand-700 px-6 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Book a Free Consultation</a>
            </div>

            <div class="lg:col-span-4">
                <p class="font-display text-sm font-bold uppercase tracking-wider text-white">Solutions</p><span class="mt-2 block h-0.5 w-8 rounded bg-brand-500"></span>
                <ul class="mt-5 space-y-3 text-sm">
                    <?php foreach (services() as $sv): ?><li><a class="group inline-flex items-center gap-3 transition hover:text-white" href="<?= e(url($sv['slug'] . '/')) ?>"><span class="grid h-7 w-7 place-items-center rounded-lg bg-white/5 text-xs text-brand-300 ring-1 ring-white/10 transition group-hover:bg-brand-600 group-hover:text-white"><i class="<?= e($sv['icon']) ?>" aria-hidden="true"></i></span><?= e($sv['name']) ?></a></li><?php endforeach; ?></ul>
            </div>

            <div class="lg:col-span-2">
                <p class="font-display text-sm font-bold uppercase tracking-wider text-white">Explore</p><span class="mt-2 block h-0.5 w-8 rounded bg-brand-500"></span>
                <ul class="mt-5 space-y-3 text-sm">
                    <?php foreach ([['industries/', 'Industries'], ['demos/', 'Interactive demos'], ['case-studies/', 'Case studies'], ['resources/', 'Resources & FAQs'], ['contact/', 'Contact'], ['custom-solution-brief/', 'Custom solution brief']] as [$h, $l]): ?>
                        <li><a class="inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white" href="<?= e(url($h)) ?>"><i class="fa-solid fa-angle-right text-[10px] text-brand-400" aria-hidden="true"></i><?= e($l) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <p class="font-display text-sm font-bold uppercase tracking-wider text-white">Legal</p><span class="mt-2 block h-0.5 w-8 rounded bg-brand-500"></span>
                <ul class="mt-5 space-y-3 text-sm">
                    <?php foreach ([['privacy-policy/', 'Privacy Policy'], ['terms/', 'Terms'], ['cookie-notice/', 'Cookie & tracking notice'], ['data-processing/', 'Data processing'], ['admin/login', 'Staff sign in']] as [$h, $l]): ?>
                        <li><a class="inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white" href="<?= e(url($h)) ?>"><i class="fa-solid fa-angle-right text-[10px] text-brand-400" aria-hidden="true"></i><?= e($l) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="relative border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 text-xs text-slate-500 sm:px-6 md:flex-row">
                <p>&copy; <?= date('Y') ?> <?= e($s['name']) ?>. AI outputs can be wrong; important decisions need human review.</p>
                <div class="inline-flex overflow-hidden rounded-full ring-1 ring-white/20" role="group" aria-label="Language">
                    <a href="<?= e($cur) ?>?lang=en" class="px-4 py-1.5 font-semibold <?= $lang === 'en' ? 'bg-white text-slate-900' : 'text-slate-300 hover:text-white' ?>" lang="en">English</a>
                    <a href="<?= e($cur) ?>?lang=hi" class="px-4 py-1.5 font-semibold <?= $lang === 'hi' ? 'bg-white text-slate-900' : 'text-slate-300 hover:text-white' ?>" lang="hi">हिंदी</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/<?= e($s['whatsapp']) ?>" target="_blank" rel="noopener" data-track="whatsapp_click" aria-label="Chat on WhatsApp" class="fixed bottom-5 right-5 z-30 grid h-14 w-14 place-items-center rounded-full bg-green-500 text-3xl text-white shadow-lg transition hover:scale-105 hover:bg-green-600"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>

    <div id="cookieBar" class="fixed inset-x-0 bottom-0 z-50 hidden border-t border-slate-200 bg-white p-4 shadow-lg" role="dialog" aria-label="Cookie notice">
        <div class="mx-auto flex max-w-4xl flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
            <p>We use essential cookies to run this site. With your permission we also record anonymous, first-party usage events (no personal data) to improve it. <a class="text-brand-700 underline" href="<?= e(url('cookie-notice/')) ?>">Details</a></p>
            <div class="flex gap-2"><button data-consent="denied" class="rounded-lg px-4 py-2 font-medium ring-1 ring-slate-300">Decline</button><button data-consent="granted" class="rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white">Accept</button></div>
        </div>
    </div>
    <?php if (current_lang() === 'hi'): ?><script>
            window.TP_I18N = <?= json_encode(js_i18n(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
        </script><?php endif; ?>
    <script src="<?= e(asset('app.js')) ?>?v=3" defer></script>
</body>

</html>
