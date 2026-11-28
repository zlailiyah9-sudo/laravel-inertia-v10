<script setup>
// Mengimpor form permintaan reset dan layout autentikasi.
import { useForm, Link } from '@inertiajs/vue3';
import Auth from '../../Layouts/Auth.vue';

// Menampilkan pesan status reset dari server.
defineProps({ status: String });
// Menyimpan alamat email yang meminta tautan reset.
const form = useForm({ email: '' });

// Mengirim permintaan tautan reset kata sandi.
function submit() {
    form.post('/forgot-password');
}
</script>

<template>
    <Auth>
        <h1 class="h3 mb-2">Lupa kata sandi?</h1>
        <p class="text-secondary mb-4">Masukkan email akunmu. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>
        <div v-if="status" class="alert alert-success" role="status">{{ status }}</div>
        <form @submit.prevent="submit">
            <div class="mb-3">
                <label for="forgot-email" class="form-label">Alamat email</label>
                <input id="forgot-email" v-model="form.email" class="form-control" type="email" autocomplete="username" required autofocus>
                <div v-if="form.errors.email" class="text-danger small mt-1" role="alert">{{ form.errors.email }}</div>
            </div>
            <button class="btn btn-primary w-100" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Mengirim...' : 'Kirim tautan reset' }}
            </button>
        </form>
        <p class="text-center small mt-4 mb-0"><Link href="/login">Kembali ke login</Link></p>
    </Auth>
</template>
