<?php
/** intelephense hints: variables injected by render() */
/** @var array $crumbs */
/** @var array $post */
?>
<article class="mx-auto max-w-3xl px-4 py-14 sm:px-6"><?php breadcrumbs($crumbs); ?>
    <h1 class="mt-4 text-3xl font-extrabold text-slate-900"><?= e($post['title']) ?></h1>
    <p class="mt-2 text-sm text-slate-500"><?= e(date('j F Y', strtotime($post['created_at']))) ?></p>
    <div class="mt-6 space-y-4"><?php foreach (preg_split('/\R{2,}/', trim($post['body'])) as $para): ?><p><?= nl2br(e($para)) ?></p><?php endforeach; ?></div>
    <div class="mt-10"><?= btn('Talk to us about this', 'contact/', 'primary', 'post') ?></div>
</article>
