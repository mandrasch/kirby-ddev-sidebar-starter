  </main>
  <footer class="border-t border-slate-800">
  	<div class="mx-auto max-w-4xl px-6 py-6 text-sm text-slate-500">
  		© <?= date('Y') ?> <?= $site->title()->or('Site')->esc() ?> ·
  		Made with Kirby CMS, based on
  		<a
  			href="https://github.com/mandrasch/kirby-ddev-sidebar-starter"
  			class="underline underline-offset-2 hover:text-slate-300"
  			target="_blank"
  			rel="noopener noreferrer">mandrasch/kirby-ddev-sidebar-starter</a>. · Hosted on <a
  			href="https://www.manitu.de/webhosting/"
  			class="underline underline-offset-2 hover:text-slate-300"
  			target="_blank"
  			rel="noopener noreferrer">manitu</a>.
  	</div>
  </footer>
  <?php // Schema.org / JSON-LD output (a no-op unless spatie/schema-org is installed)
	?>
  <?= snippet('seo/schemas') ?>
  </body>

  </html>