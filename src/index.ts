import './index.css'
import { initBlocks } from './lib/blocks'

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initBlocks(), { once: true })
} else {
  initBlocks()
}
