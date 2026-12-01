window.panel.plugin('kirby-v6-ddev-demo/pages-area', {
    components: {
        'k-pages-area-view': {
            props: {
                pages: {
                    type: Array,
                    default: () => []
                }
            },
            methods: {
                create() {
                    window.panel.dialog.open('pages/create?field=pages');
                }
            },
            template: `
                <k-panel-inside>
                    <k-header>Pages</k-header>

                    <div class="k-pages-area-toolbar">
                        <k-button icon="add" @click="create">Add page</k-button>
                    </div>

                    <p v-if="pages.length === 0">No pages yet.</p>
                    <ul v-else class="k-pages-area-list">
                        <li v-for="page in pages" :key="page.id">
                            <a :href="page.link">
                                <span>{{ page.title }}</span>
                                <small>{{ page.status }} · {{ page.template }}</small>
                            </a>
                        </li>
                    </ul>
                </k-panel-inside>
            `
        }
    }
});
