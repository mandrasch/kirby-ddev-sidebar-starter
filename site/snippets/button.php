<?php
$text  = trim((string) ($text ?? ''));
$url   = (string) ($url ?? '');
$style = $style ?? 'primary';

if ($text === '' || $url === '') {
    return;
}

$classes = match ($style) {
    'secondary' => 'border border-slate-700 text-slate-100 hover:bg-slate-800',
    default     => 'bg-slate-100 text-slate-900 hover:bg-white',
};
?>
<a
  href="<?= esc($url, 'attr') ?>"
  class="inline-flex items-center justify-center rounded-lg px-5 py-3 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950 <?= $classes ?>"
>
  <?= esc($text) ?>
</a>
