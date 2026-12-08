<?php
$text  = trim((string) ($text ?? ''));
$url   = (string) ($url ?? '');
$style = $style ?? 'primary';

if ($text === '' || $url === '') {
    return;
}

$classes = match ($style) {
    'secondary' => 'border border-line-strong text-ink hover:bg-subtle',
    default     => 'bg-inverse text-on-inverse hover:bg-inverse/90',
};
?>
<a
  href="<?= esc($url, 'attr') ?>"
  class="inline-flex items-center justify-center rounded-lg px-5 py-3 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-page <?= $classes ?>"
>
  <?= esc($text) ?>
</a>
