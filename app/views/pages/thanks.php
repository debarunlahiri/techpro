<?php
/** intelephense hints: variables injected by render() */
/** @var string $type */
?>
<div class="mx-auto max-w-2xl px-4 py-24 text-center sm:px-6">
    <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-green-100 text-2xl text-green-700" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
    <h1 class="mt-5 text-3xl font-extrabold text-slate-900">Thank you - we've got it</h1>
    <p class="mt-3 text-slate-600">We sent a confirmation to your email. A member of our team will reply within one business day<?= $type === 'demo' ? ' to confirm your slot (it is not booked until we confirm)' : '' ?>.</p>
    <div class="mt-8 flex justify-center gap-3"><?= btn('Back to home', '', 'secondary') ?><?= btn('Try the demos', 'demos/', 'primary') ?></div>
</div>
