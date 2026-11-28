<script setup>
// Mengimpor komponen judul dan tautan untuk layout autentikasi.
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Akun — ruangkata" />
    <main class="auth-page">
        <div class="auth-orbit auth-orbit-one" aria-hidden="true"></div>
        <div class="auth-orbit auth-orbit-two" aria-hidden="true"></div>

        <div class="auth-layout">
            <Link href="/" class="auth-brand" aria-label="Kembali ke beranda">
                <span class="brand-mark">b.</span>
                <span>ruang<span>kata</span></span>
            </Link>

            <section class="auth-card">
                <slot />
            </section>

            <footer class="auth-footer">
                <span>Ruang aman untuk setiap cerita.</span>
                <Link href="/">Kembali ke beranda</Link>
            </footer>
        </div>
    </main>
</template>
