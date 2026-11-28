<script setup>
// Mengimpor form Inertia, tautan, dan layout autentikasi.
import { useForm, Link } from '@inertiajs/vue3';
import Auth from '../../Layouts/Auth.vue';

// Menyimpan nilai seluruh field formulir pendaftaran.
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

// Mengirim pendaftaran dan membersihkan kata sandi setelah proses selesai.
function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Auth>
        <h1 class="h3 mb-2">Buat akun</h1>
        <p class="text-secondary mb-4">Mulai kelola tulisanmu di ruangkata.</p>
        <form @submit.prevent="submit">
            <div class="mb-3">
                <label for="register-name" class="form-label">Nama</label>
                <input id="register-name" v-model="form.name" class="form-control" type="text" autocomplete="name" required autofocus>
                <div v-if="form.errors.name" class="text-danger small mt-1" role="alert">{{ form.errors.name }}</div>
            </div>
            <div class="mb-3">
                <label for="register-email" class="form-label">Alamat email</label>
                <input id="register-email" v-model="form.email" class="form-control" type="email" autocomplete="username" required>
                <div v-if="form.errors.email" class="text-danger small mt-1" role="alert">{{ form.errors.email }}</div>
            </div>
            <div class="mb-3">
                <label for="register-password" class="form-label">Kata sandi</label>
                <input id="register-password" v-model="form.password" class="form-control" type="password" autocomplete="new-password" required>
                <div v-if="form.errors.password" class="text-danger small mt-1" role="alert">{{ form.errors.password }}</div>
            </div>
            <div class="mb-4">
                <label for="register-password-confirmation" class="form-label">Ulangi kata sandi</label>
                <input id="register-password-confirmation" v-model="form.password_confirmation" class="form-control" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Membuat akun...' : 'Daftar' }}
            </button>
        </form>
        <p class="text-center text-secondary small mt-4 mb-0">
            Sudah punya akun? <Link href="/login">Masuk</Link>
        </p>
    </Auth>
</template>
