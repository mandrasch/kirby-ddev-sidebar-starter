import { mount } from 'svelte'
import SvelteDemo from '../components/SvelteDemo.svelte'

export default function initSvelteDemo(el: HTMLElement): void {
  mount(SvelteDemo, {
    target: el,
    props: { text: el.dataset.text ?? 'Svelte works' },
  })
}
