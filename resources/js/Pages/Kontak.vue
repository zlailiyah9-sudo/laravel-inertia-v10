<script setup>
// Mengimpor judul halaman dan layout aplikasi untuk halaman kontak.
import { Head } from '@inertiajs/vue3';
import Layout from '../Layouts/App.vue';
</script>

<template>
    <Head title="Kontak — ruangkata" />

    <Layout>
        <section class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-2">Kontak ruangkata</h1>
                <p class="text-secondary mb-4">Silakan hubungi kami jika ada pertanyaan.</p>
                <div class="border-top pt-3">
                    <p><strong>Email:</strong> support@ruangkata.com</p>
                    <p class="mb-0"><strong>WhatsApp:</strong> +62 812-3456-7890</p>
                </div>
            </div>
        </section>
    </Layout>
</template>