<script setup>
// Mengimpor form Inertia, data pengguna, komponen judul, dan tautan.
import { useForm, usePage, Head, Link } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Mengambil data pengguna saat ini untuk mengisi form profil.
const page = usePage();
// Membuat form terpisah untuk profil, kata sandi, dan penghapusan akun.
const profile = useForm({
    name: page.props.auth.user.name,
    email: page.props.auth.user.email,
});
const password = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});
const deletion = useForm({ password: '' });

// Meminta konfirmasi terakhir sebelum menghapus akun permanen.
function deleteAccount() {
    if (window.confirm('Hapus akun ini secara permanen? Tindakan ini tidak dapat dibatalkan.')) {
        deletion.delete('/profile');
    }
}
</script>

<template>
    <Head title="Profil — ruangkata" />
    <Layout>
        <div class="mx-auto" style="max-width: 760px">
            <h1 class="h2 mb-4">Pengaturan profil</h1>
            <div v-if="$page.props.flash.message === 'profile-updated'" class="alert alert-success" role="status">
                Profil berhasil diperbarui.
            </div>
            <section class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5">Informasi profil</h2>
                    <p class="text-secondary">Perbarui nama dan alamat email akunmu.</p>
                    <form @submit.prevent="profile.patch('/profile')">
                        <div class="mb-3">
                            <label for="profile-name" class="form-label">Nama</label>
                            <input id="profile-name" v-model="profile.name" class="form-control" type="text" autocomplete="name" required>
                            <div v-if="profile.errors.name" class="text-danger small mt-1">{{ profile.errors.name }}</div>
                        </div>
                        <div class="mb-3">
                            <label for="profile-email" class="form-label">Alamat email</label>
                            <input id="profile-email" v-model="profile.email" class="form-control" type="email" autocomplete="username" required>
                            <div v-if="profile.errors.email" class="text-danger small mt-1">{{ profile.errors.email }}</div>
                        </div>
                        <button class="btn btn-primary" type="submit" :disabled="profile.processing">Simpan profil</button>
                    </form>
                </div>
            </section>
            <section class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h5">Ubah kata sandi</h2>
                    <div v-if="$page.props.flash.message === 'password-updated'" class="alert alert-success" role="status">
                        Kata sandi berhasil diperbarui.
                    </div>
                    <form @submit.prevent="password.put('/password', { onSuccess: () => password.reset() })">
                        <div class="mb-3">
                            <label for="current-password" class="form-label">Kata sandi saat ini</label>
                            <input id="current-password" v-model="password.current_password" class="form-control" type="password" autocomplete="current-password" required>
                            <div v-if="password.errors.current_password" class="text-danger small mt-1">{{ password.errors.current_password }}</div>
                        </div>
                        <div class="mb-3">
                            <label for="new-password" class="form-label">Kata sandi baru</label>
                            <input id="new-password" v-model="password.password" class="form-control" type="password" autocomplete="new-password" required>
                            <div v-if="password.errors.password" class="text-danger small mt-1">{{ password.errors.password }}</div>
                        </div>
                        <div class="mb-3">
                            <label for="new-password-confirmation" class="form-label">Ulangi kata sandi baru</label>
                            <input id="new-password-confirmation" v-model="password.password_confirmation" class="form-control" type="password" autocomplete="new-password" required>
                        </div>
                        <button class="btn btn-primary" type="submit" :disabled="password.processing">Ubah kata sandi</button>
                    </form>
                </div>
            </section>
            <section class="card border-danger shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 text-danger">Hapus akun</h2>
                    <p class="text-secondary">Akun dan data terkait akan dihapus secara permanen.</p>
                    <div class="mb-3">
                        <label for="delete-password" class="form-label">Konfirmasi kata sandi</label>
                        <input id="delete-password" v-model="deletion.password" class="form-control" type="password" autocomplete="current-password">
                        <div v-if="deletion.errors.password" class="text-danger small mt-1">{{ deletion.errors.password }}</div>
                    </div>
                    <button class="btn btn-outline-danger" type="button" :disabled="deletion.processing" @click="deleteAccount">
                        Hapus akun secara permanen
                    </button>
                </div>
            </section>
            <p class="mt-4"><Link href="/dashboard">Kembali ke dashboard</Link></p>
        </div>
    </Layout>
</template>
