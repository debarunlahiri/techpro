<?php
/** intelephense hints: variables injected by render() */
/** @var array $posts */
?>
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Resources CMS</h1><a class="rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white" href="<?= e(url('admin/posts/new')) ?>">New post</a>
</div>
<div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left">
        <thead class="bg-slate-50">
            <tr>
                <th class="p-3">Title</th>
                <th class="p-3">Slug</th>
                <th class="p-3">Status</th>
                <th class="p-3">Updated</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $p): ?><tr class="border-t">
                    <td class="p-3"><a class="text-brand-700 hover:underline" href="<?= e(url('admin/posts/' . $p['id'])) ?>"><?= e($p['title']) ?></a></td>
                    <td class="p-3"><?= e($p['slug']) ?></td>
                    <td class="p-3"><?= $p['published'] ? 'Published' : 'Draft' ?></td>
                    <td class="p-3"><?= e($p['updated_at']) ?></td>
                </tr><?php endforeach; ?></tbody>
    </table>
</div>
<p class="mt-3 text-xs text-slate-500">Publish only after a human has fact-checked the post and added original value.</p>
