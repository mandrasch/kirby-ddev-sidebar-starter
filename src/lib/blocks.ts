type BlockModule = {
  default: (el: HTMLElement) => void | Promise<void>
}

const modules = import.meta.glob<BlockModule>('../blocks/*.ts')
const initialized = new WeakSet<HTMLElement>()

/**
 * Initialise every block that renders a `data-block` mount point.
 *
 * The matching module is loaded lazily from `src/blocks/<type>.ts`, so a
 * page only downloads the JavaScript of the blocks it actually contains.
 */
export function initBlocks(root: ParentNode = document): void {
  root.querySelectorAll<HTMLElement>('[data-block]').forEach((el) => {
    if (initialized.has(el)) return
    initialized.add(el)

    const type = el.dataset.block
    const load = type ? modules[`../blocks/${type}.ts`] : undefined

    if (!load) {
      if (import.meta.env.DEV) console.warn(`[blocks] no module for "${type}"`)
      return
    }

    load()
      .then((mod) => mod.default(el))
      .catch((error) => console.error(`[blocks] failed to initialise "${type}"`, error))
  })
}
