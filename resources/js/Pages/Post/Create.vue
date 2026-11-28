<script setup>
// Mengimpor form Inertia dan layout aplikasi.
import { useForm } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Menyimpan nilai input dan status proses form post.
const form = useForm({
    title: '',
    content: '',
});

// Mengirim data form ke route POST /posts.
function submit() {
    form.post('/posts');
}
</script>

<template>
    <Layout>
        <div class="card border-0 rounded shadow">
            <div class="card-body">
                <h4>TAMBAH POST</h4>
                <hr>
            <form @submit.prevent="submit">
                <div class="mb-3">
                    <label for="title" class="form-label">TITLE POST</label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        class="form-control"
                        :class="{ 'is-invalid': form.errors.title }"
                        placeholder="Masukkan Title Post"
                        maxlength="255"
                        autocomplete="off"
                        autofocus
                    >
                    <div v-if="form.errors.title" class="invalid-feedback">{{ form.errors.title }}</div>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">CONTENT</label>
                    <textarea
                        id="content"
                        v-model="form.content"
                        class="form-control"
                        :class="{ 'is-invalid': form.errors.content }"
                        rows="5"
                        placeholder="Masukkan Content Post"
                    ></textarea>
                    <div v-if="form.errors.content" class="invalid-feedback">{{ form.errors.content }}</div>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary btn-md shadow-sm me-2" :disabled="form.processing">
                        {{ form.processing ? 'MENYIMPAN...' : 'SIMPAN' }}
                    </button>
                    <button type="reset" class="btn btn-warning btn-md shadow-sm" :disabled="form.processing" @click="form.reset()">
                        RESET
                    </button>
                </div>
            </form>
            </div>
        </div>
    </Layout>
</template>
