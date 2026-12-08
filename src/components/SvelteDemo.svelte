<script lang="ts">
  let { text = 'Svelte works' }: { text?: string } = $props()
  let count = $state(0)
</script>

<div class="rounded-lg border border-line bg-surface p-4">
  <p class="text-sm text-muted">{text}</p>
  <button
    type="button"
    class="mt-2 rounded bg-inverse px-3 py-1 text-sm font-medium text-on-inverse hover:bg-inverse/90"
    onclick={() => count++}
  >
    Count: {count}
  </button>
</div>
