<script lang="ts">
  let { text = 'Svelte works' }: { text?: string } = $props()
  let count = $state(0)
</script>

<div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
  <p class="text-sm text-slate-400">{text}</p>
  <button
    type="button"
    class="mt-2 rounded bg-white px-3 py-1 text-sm font-medium text-slate-900 hover:bg-slate-200"
    onclick={() => count++}
  >
    Count: {count}
  </button>
</div>
