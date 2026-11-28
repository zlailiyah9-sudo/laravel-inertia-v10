<script setup>
// Mengimpor form Inertia dan layout autentikasi untuk pengaturan ulang kata sandi.
import { useForm, Link } from '@inertiajs/vue3';
import Auth from '../../Layouts/Auth.vue';

// Mengambil email dan token reset dari controller.
const props = defineProps({
    email: String,
    token: String,
});

// Menyimpan token, email, dan kata sandi baru pada form reset.
const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

// Mengirim token, email, dan kata sandi baru ke endpoint reset.

function submit() {
    form.post('/reset-password', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Auth>
        <h1 class="h3 mb-2">Atur ulang kata sandi</h1>
        <p class="text-secondary mb-4">Pilih kata sandi baru untuk akunmu.</p>
        <form @submit.prevent="submit">
            <div class="mb-3">
                <label for="reset-email" class="form-label">Alamat email</label>
                <input id="reset-email" v-model="form.email" class="form-control" type="email" autocomplete="username" required>
                <div v-if="form.errors.email" class="text-danger small mt-1" role="alert">{{ form.errors.email }}</div>
            </div>
            <div class="mb-3">
                <label for="reset-password" class="form-label">Kata sandi baru</label>
                <input id="reset-password" v-model="form.password" class="form-control" type="password" autocomplete="new-password" required autofocus>
                <div v-if="form.errors.password" class="text-danger small mt-1" role="alert">{{ form.errors.password }}</div>
            </div>
            <div class="mb-4">
                <label for="reset-password-confirmation" class="form-label">Ulangi kata sandi baru</label>
                <input id="reset-password-confirmation" v-model="form.password_confirmation" class="form-control" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : 'Simpan kata sandi baru' }}
            </button>
        </form>
        <p class="text-center small mt-4 mb-0"><Link href="/login">Kembali ke login</Link></p>
    </Auth>
</template>
