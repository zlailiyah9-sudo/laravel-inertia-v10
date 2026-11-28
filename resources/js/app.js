import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import 'bootstrap';

// Membuat aplikasi Inertia dan memuat halaman Vue berdasarkan nama halaman.
createInertiaApp({
    resolve: (name) => {
        // Mengambil semua komponen Vue pada folder Pages secara eager.
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });

        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        // Membuat aplikasi Vue, memasang plugin Inertia, lalu mount ke elemen HTML.
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
});
