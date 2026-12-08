<?php
snippet('button', [
    'text'  => $block->text()->value(),
    'url'   => $block->link()->toUrl(),
    'style' => $block->style()->or('primary')->value(),
]);
