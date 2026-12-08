<?php // Item rendering shared by the blog post and channel item templates
      // (project, reference, office, product): title, optional cover, date,
      // author, tags and the blocks field, as defined in the matching page
      // blueprints. ?>

<?php $cover = $page->cover()->toFile(); ?>

<article>
  <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>

  <?php if ($page->date()->isNotEmpty()): ?>
    <time class="mt-2 block text-sm text-slate-500" datetime="<?= $page->date()->toDate('c') ?>">
      <?= $page->date()->toDate('F j, Y') ?>
    </time>
  <?php endif ?>

  <?php if ($author = $page->author()->toUser()): ?>
    <p class="mt-1 text-sm text-slate-500">By <?= $author->name()->esc() ?></p>
  <?php endif ?>

  <?php if ($page->tags()->isNotEmpty()): ?>
    <ul class="mt-4 flex flex-wrap gap-2 text-sm text-slate-400">
      <?php foreach ($page->tags()->split(',') as $tag): ?>
        <li>#<?= esc($tag) ?></li>
      <?php endforeach ?>
    </ul>
  <?php endif ?>

  <?php if ($cover): ?>
    <figure class="mt-8">
      <?php snippet('image', [
          'image'  => $cover,
          'alt'    => $cover->alt()->value(),
          'srcset' => 'article',
          'sizes'  => '(min-width: 896px) 848px, 100vw',
          'width'  => 1200,
          'height' => 675,
          'class'  => 'aspect-[16/9] w-full rounded-xl object-cover',
      ]) ?>
    </figure>
  <?php endif ?>

  <div class="mt-8">
    <?= $page->blocks()->toBlocks() ?>
  </div>
</article>
