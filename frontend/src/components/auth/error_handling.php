<?php if (!empty($error)): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 flex items-start gap-3 text-red-400 text-sm animate-fade-in break-words">
        <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0"></i>
        <span><?= htmlspecialchars(is_array($error) ? json_encode($error) : $error) ?></span>
    </div>
<?php endif; ?>
