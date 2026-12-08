import './index.css'
import { initBlocks } from './lib/blocks'
import { initTheme } from './lib/theme'

function init(): void {
  initTheme()
  initBlocks()
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init, { once: true })
} else {
  init()
}
