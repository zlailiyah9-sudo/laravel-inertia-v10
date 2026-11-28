<script setup>
// Mengimpor komponen navigasi dan router untuk pindah halaman serta menghapus data.
import { Link, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Menerima daftar post sebagai data dari controller Laravel.
defineProps({
    posts: {
        type: Array,
        required: true,
    },
});

// Meminta konfirmasi pengguna sebelum mengirim permintaan penghapusan post.
function deletePost(post) {
    if (window.confirm(`Hapus post "${post.title}"? Tindakan ini tidak dapat dibatalkan.`)) {
        router.delete(`/posts/${post.id}`);
    }
}
</script>

<template>
    <Layout>
        <div class="mb-3">
            <Link href="/posts/create" class="btn btn-md btn-primary">TAMBAH DATA</Link>
        </div>

        <div v-if="$page.props.flash.message" class="alert alert-success" role="status">
            {{ $page.props.flash.message }}
        </div>

        <div class="card border-0 rounded shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">TITLE</th>
                                <th scope="col">CONTENT</th>
                                <th scope="col">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="post in posts" :key="post.id">
                                <td>{{ post.title }}</td>
                                <td>{{ post.content }}</td>
                                <td class="text-center text-nowrap">
                                    <Link :href="`/posts/${post.id}/edit`" class="btn btn-sm btn-primary me-2">
                                        EDIT
                                    </Link>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger"
                                        @click="deletePost(post)"
                                    >
                                        DELETE
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </Layout>
</template>
