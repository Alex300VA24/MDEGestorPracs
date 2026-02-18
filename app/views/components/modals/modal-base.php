<?php
function render_modal($id, $title, $content, $size = 'md') {
    $sizes = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
?>
<div id="<?= htmlspecialchars($id) ?>" class="modal-overlay hidden">
    <div class="modal-content <?= $sizeClass ?>">
        <div class="modal-header">
            <h3 class="modal-title"><?= $title ?></h3>
        </div>
        <div class="modal-body">
            <?= $content ?>
        </div>
    </div>
</div>
<?php
}

function render_modal_with_footer($id, $title, $content, $footer, $size = 'md') {
    $sizes = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
?>
<div id="<?= htmlspecialchars($id) ?>" class="modal-overlay hidden">
    <div class="modal-content <?= $sizeClass ?>">
        <div class="modal-header flex justify-between items-center">
            <h3 class="modal-title"><?= $title ?></h3>
            <button type="button" class="modal-close text-slate-400 hover:text-slate-600 transition-colors text-2xl leading-none">&times;</button>
        </div>
        <div class="modal-body">
            <?= $content ?>
        </div>
        <div class="modal-footer">
            <?= $footer ?>
        </div>
    </div>
</div>
<?php
}
