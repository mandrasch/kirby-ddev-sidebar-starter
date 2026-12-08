const DESKTOP_QUERY = '(min-width: 48rem)'

/**
 * Menu behaviour for the header (see `site/snippets/header.php`).
 *
 * The Menu button is a disclosure for the whole navigation below the `md`
 * breakpoint; every item with children has its own chevron disclosure. The
 * panels' visibility is driven by `aria-expanded` in `src/index.css`, so this
 * module only manages the state, the focus and the full-screen scroll lock.
 *
 * The controls ship with the `hidden` attribute so they do not appear without
 * JavaScript; they are revealed here once the listeners are attached.
 */
export function initNav(): void {
  const toggle = document.querySelector<HTMLButtonElement>('[data-nav-toggle]')
  const header = toggle?.closest('header')
  const submenuToggles = Array.from(
    document.querySelectorAll<HTMLButtonElement>('[data-submenu-toggle]'),
  )

  if (!toggle || !header) return

  const isExpanded = (button: HTMLButtonElement): boolean =>
    button.getAttribute('aria-expanded') === 'true'

  const setExpanded = (button: HTMLButtonElement, expanded: boolean): void => {
    button.setAttribute('aria-expanded', String(expanded))
  }

  const setOpen = (open: boolean): void => {
    setExpanded(toggle, open)
    // Locks the page behind the full-screen mobile panel. The CSS only acts
    // below the md breakpoint, so the class is harmless on desktop.
    document.documentElement.classList.toggle('nav-open', open)

    if (!open) {
      submenuToggles.forEach((button) => setExpanded(button, false))
    }
  }

  // The mobile panel fills the viewport below the header; keep that offset in
  // sync when the header wraps or the viewport changes.
  const setHeaderHeight = (): void => {
    header.style.setProperty('--nav-header-height', `${header.offsetHeight}px`)
  }

  setHeaderHeight()
  if ('ResizeObserver' in window) {
    new ResizeObserver(setHeaderHeight).observe(header)
  }

  toggle.hidden = false
  submenuToggles.forEach((button) => {
    button.hidden = false
  })

  toggle.addEventListener('click', () => {
    setOpen(!isExpanded(toggle))
  })

  submenuToggles.forEach((button) => {
    button.addEventListener('click', () => {
      setExpanded(button, !isExpanded(button))
    })
  })

  // Following a link closes the menu; the browser still navigates.
  header.addEventListener('click', (event) => {
    if ((event.target as Element).closest('a')) setOpen(false)
  })

  // Escape closes the innermost open part and returns focus to its control.
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return

    const focused = document.activeElement
    // Prefer the submenu around the focused element, then fall back to the
    // innermost expanded one: pointer clicks do not always move focus to the
    // button (e.g. Safari), and Escape should still close the dropdown.
    const openSubmenus = submenuToggles.filter(isExpanded)
    const submenu =
      openSubmenus.find((button) => {
        if (focused === button) return true

        const panelId = button.getAttribute('aria-controls')
        const panel = panelId ? document.getElementById(panelId) : null
        return panel !== null && panel.contains(focused)
      }) ?? openSubmenus.at(-1)

    if (submenu) {
      setExpanded(submenu, false)
      submenu.focus()
      return
    }

    if (isExpanded(toggle)) {
      setOpen(false)
      toggle.focus()
    }
  })

  // APG: moving focus out of the navigation also closes an open dropdown.
  // This keeps 1.4.13 satisfied and the panel from obscuring the content the
  // user tabs into (2.4.11).
  header.addEventListener('focusout', (event) => {
    if (event.relatedTarget instanceof Node && header.contains(event.relatedTarget)) {
      return
    }

    setOpen(false)
  })

  // Tapping the page dismisses the open panel.
  document.addEventListener('pointerdown', (event) => {
    if (!(event.target instanceof Node) || header.contains(event.target)) return
    if (isExpanded(toggle)) setOpen(false)
  })

  // Above the breakpoint the list is permanently visible: close the mobile
  // state so aria-expanded never contradicts what is rendered.
  const desktop = window.matchMedia(DESKTOP_QUERY)
  const closeOnDesktop = (): void => {
    if (desktop.matches) setOpen(false)
  }

  desktop.addEventListener('change', closeOnDesktop)
  closeOnDesktop()
}
