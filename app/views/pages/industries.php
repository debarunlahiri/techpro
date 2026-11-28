<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
page_head($crumbs, 'Industries', 'AI solutions by industry', 'We start with three verticals where we can show a distinct, realistic workflow, rather than publishing thin pages for every sector.', 5716001, 'fa-solid fa-building');
$indImg = ['real-estate' => 106399, 'healthcare-administration' => 305568, 'education' => 3769021];
$segIcons = ['fa-store', 'fa-industry', 'fa-cart-shopping', 'fa-briefcase', 'fa-building-columns'];
?>

<!-- three main verticals: alternating photo / text rows -->
<section class="py-20">
  <div class="mx-auto max-w-7xl space-y-24 px-4 sm:px-6">
    <?php $n = 0; foreach (industries() as $sl => $in): $flip = $n++ % 2 === 1; ?>
    <article class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
      <a href="<?= e(url('industries/' . $sl . '/')) ?>" class="zoom group relative block overflow-hidden rounded-[2rem] shadow-xl shadow-slate-900/10 <?= $flip ? 'lg:order-2' : '' ?>">
        <img src="<?= e(px($indImg[$sl] ?? 5716001, 1000, 760)) ?>" alt="<?= e($in['name']) ?>" loading="lazy" class="h-80 w-full object-cover sm:h-[26rem]">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
        <span class="absolute bottom-5 left-5 inline-flex items-center gap-3 rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-900 shadow-lg"><i class="<?= e($in['icon']) ?> text-brand-600" aria-hidden="true"></i><?= e($in['name']) ?></span>
      </a>

      <div>
        <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-brand-600"><i class="<?= e($in['icon']) ?>" aria-hidden="true"></i><?= e($in['name']) ?></p>
        <h2 class="mt-3 text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl"><?= e($in['h1']) ?></h2>
        <p class="mt-4 text-lg leading-relaxed text-slate-600"><?= e($in['problem']) ?></p>

        <ul class="mt-6 grid gap-3 sm:grid-cols-2">
          <?php foreach (array_slice($in['usecases'], 0, 4) as $u): ?>
          <li class="flex items-start gap-3 text-sm font-medium leading-snug text-slate-700"><span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-100 text-[10px] text-emerald-600"><i class="fa-solid fa-check" aria-hidden="true"></i></span><?= e($u) ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="mt-7 flex flex-wrap items-center gap-2">
          <?php foreach ($in['workflow'] as $i => $w): ?>
          <span class="inline-flex items-center gap-2 whitespace-nowrap"><?php if ($i > 0): ?><i class="fa-solid fa-arrow-right-long text-xs text-brand-400" aria-hidden="true"></i><?php endif; ?><span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700"><?= e($w[0]) ?></span></span>
          <?php endforeach; ?>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
          <?= btn('See the workflow', 'industries/' . $sl . '/', 'primary', 'industries-' . $sl) ?>
          <?= btn('Request a Consultation', 'book-consultation/', 'secondary', 'industries-consult-' . $sl) ?>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- other segments -->
<section class="bg-slate-50 py-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6">
    <p class="text-sm font-bold uppercase tracking-wider text-brand-600">More sectors</p>
    <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Other segments we scope on request</h2>
    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach (other_segments() as $k => [$seg, $prob, $bundle]): ?>
      <div class="lift flex flex-col rounded-3xl border border-slate-200 bg-white p-7">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-lg text-brand-600"><i class="fa-solid <?= $segIcons[$k % count($segIcons)] ?>" aria-hidden="true"></i></span>
        <h3 class="mt-4 font-display text-lg font-bold text-slate-900"><?= e($seg) ?></h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= e($prob) ?></p>
        <div class="mt-5 border-t border-slate-100 pt-4">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Suggested bundle</p>
          <div class="mt-2 flex flex-wrap gap-1.5"><?php foreach (explode(' + ', $bundle) as $b): ?><span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700"><?= e($b) ?></span><?php endforeach; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-10 text-center"><?= btn('Discuss your industry', 'custom-solution-brief/', 'primary', 'industries-index') ?></div>
  </div>
</section>
<?php cta_band(); ?>
