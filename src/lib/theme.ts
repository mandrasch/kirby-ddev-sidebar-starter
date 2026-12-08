const STORAGE_KEY = 'theme'

/**
 * Apply the theme and keep every toggle button in sync.
 *
 * The initial class is set by the inline script in `site/snippets/header.php`
 * before the first paint; this only handles user clicks after hydration.
 */
function setDark(dark: boolean): void {
  document.documentElement.classList.toggle('dark', dark)

  document.querySelectorAll<HTMLButtonElement>('[data-theme-toggle]').forEach((button) => {
    button.setAttribute('aria-pressed', String(dark))
  })
}

export function initTheme(): void {
  setDark(document.documentElement.classList.contains('dark'))

  document.querySelectorAll<HTMLButtonElement>('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      const dark = !document.documentElement.classList.contains('dark')
      setDark(dark)

      try {
        localStorage.setItem(STORAGE_KEY, dark ? 'dark' : 'light')
      } catch {
        // Storage can be unavailable (privacy mode); the page still switches.
      }
    })
  })
}
