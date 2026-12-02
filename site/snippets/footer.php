  </main>
  <footer class="border-t border-slate-800">
    <div class="mx-auto max-w-4xl px-6 py-6 text-sm text-slate-500">
      © <?= date('Y') ?> <?= $site->title()->or('Site')->esc() ?>
    </div>
  </footer>
  <?php // Schema.org / JSON-LD output (a no-op unless spatie/schema-org is installed) ?>
  <?= snippet('seo/schemas') ?>
</body>
</html>
