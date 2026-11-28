<script setup>
// Mengimpor form Inertia dan layout autentikasi untuk konfirmasi kata sandi.
import { useForm } from '@inertiajs/vue3';
import Auth from '../../Layouts/Auth.vue';

// Menyimpan kata sandi yang digunakan sebagai konfirmasi akses sensitif.
const form = useForm({ password: '' });

// Mengirim kata sandi untuk konfirmasi dan melanjutkan ke tujuan semula.
</script>

<template>
    <Auth>
        <h1 class="h3 mb-2">Konfirmasi kata sandi</h1>
        <p class="text-secondary mb-4">Untuk keamanan, konfirmasikan kata sandimu sebelum melanjutkan.</p>
        <form @submit.prevent="form.post('/confirm-password', { onFinish: () => form.reset() })">
            <div class="mb-3">
                <label for="confirm-password" class="form-label">Kata sandi</label>
                <input id="confirm-password" v-model="form.password" class="form-control" type="password" autocomplete="current-password" required autofocus>
                <div v-if="form.errors.password" class="text-danger small mt-1" role="alert">{{ form.errors.password }}</div>
            </div>
            <button class="btn btn-primary w-100" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Memeriksa...' : 'Konfirmasi' }}
            </button>
        </form>
    </Auth>
</template>
