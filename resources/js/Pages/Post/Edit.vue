<script setup>
// Mengimpor form Inertia dan layout aplikasi.
import { useForm } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Menerima data post lama dari controller sebagai props.
const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
});

// Mengisi form dengan data post lama agar dapat diedit.
const form = useForm({
    title: props.post.title,
    content: props.post.content,
});

// Mengirim perubahan melalui metode PUT ke post yang dipilih.
function submit() {
    form.put(`/posts/${props.post.id}`);
}
</script>

<template>
    <Layout>
        <div class="card border-0 rounded shadow">
            <div class="card-body">
                <h4>EDIT POST</h4>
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
                        {{ form.processing ? 'MENYIMPAN...' : 'UPDATE' }}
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
