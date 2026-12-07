<?php $text = $block->text()->value() ?? ''; ?>
<div data-block="svelte-demo" data-text="<?= esc($text, 'attr') ?>"></div>
