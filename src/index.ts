import './index.css'
import { initBlocks } from './lib/blocks'
import { initNav } from './lib/nav'
import { initTheme } from './lib/theme'

function init(): void {
  initTheme()
  initNav()
  initBlocks()
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init, { once: true })
} else {
  init()
}
