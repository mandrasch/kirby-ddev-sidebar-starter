import PhotoSwipeLightbox from 'photoswipe/lightbox'
import 'photoswipe/style.css'

export default function initGallery(root: HTMLElement): void {
  const lightbox = new PhotoSwipeLightbox({
    gallery: root,
    children: 'a[data-gallery-item]',
    pswpModule: () => import('photoswipe'),
  })

  lightbox.on('uiRegister', () => {
    const pswp = lightbox.pswp
    const ui = pswp?.ui
    if (!pswp || !ui) return

    ui.registerElement({
      name: 'custom-caption',
      order: 9,
      isButton: false,
      appendTo: 'root',
      onInit: (el, pswp) => {
        pswp.on('change', () => {
          const trigger = pswp.currSlide?.data.element
          el.textContent = trigger?.dataset.caption ?? ''
        })
      },
    })
  })

  lightbox.init()
}
