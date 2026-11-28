<?php
/** intelephense hints: variables injected by render() */
/** @var array $p */
?>
<?php $in = 'mt-1 block w-full rounded-lg border-0 px-3 py-2 ring-1 ring-slate-300'; ?>
<a href="<?= e(url('admin/posts')) ?>" class="text-brand-700 hover:underline">&larr; Posts</a>
<form method="post" class="mt-3 grid max-w-3xl gap-4 rounded-xl bg-white p-6 shadow-sm"><?= csrf_field() ?>
    <h1 class="text-xl font-bold text-slate-900"><?= $p['id'] ? 'Edit post' : 'New post' ?></h1>
    <label>Title<input name="title" required value="<?= e($p['title']) ?>" class="<?= $in ?>"></label>
    <label>Slug (auto from title if empty)<input name="slug" value="<?= e($p['slug']) ?>" class="<?= $in ?>"></label>
    <label>Excerpt<input name="excerpt" maxlength="300" value="<?= e($p['excerpt']) ?>" class="<?= $in ?>"></label>
    <label>Body (plain text; blank line = new paragraph)<textarea name="body" rows="14" required class="<?= $in ?>"><?= e($p['body']) ?></textarea></label>
    <label class="flex items-center gap-2"><input type="checkbox" name="published" value="1" <?= $p['published'] ? 'checked' : '' ?>> Published</label>
    <div class="flex gap-3"><button class="rounded-lg bg-brand-600 px-5 py-2 font-semibold text-white">Save</button>
        <?php if ($p['id']): ?><button name="action" value="delete" onclick="return confirm('Delete this post?')" class="rounded-lg px-5 py-2 text-red-600 ring-1 ring-red-300">Delete</button><?php endif; ?></div>
</form>
