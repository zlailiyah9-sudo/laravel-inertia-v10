<script setup>
// Mengimpor komponen judul, tautan, router, dan layout utama dashboard.
import { Head, Link, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

// Menerima jumlah post dan daftar post terbaru dari DashboardController.
defineProps({
    postCount: {
        type: Number,
        required: true,
    },
    posts: {
        type: Array,
        required: true,
    },
});

// Mengonfirmasi dan mengirim permintaan penghapusan post dari dashboard.
function deletePost(post) {
    if (window.confirm(`Hapus post "${post.title}"? Tindakan ini tidak dapat dibatalkan.`)) {
        router.delete(`/posts/${post.id}`);
    }
}
</script>

<template>
    <Head title="Dashboard — ruangkata" />

    <Layout>
        <section class="dashboard-page">
            <header class="dashboard-heading">
                <div>
                    <div class="dashboard-eyebrow">RUANG KERJAMU</div>
                    <h1>Dashboard</h1>
                    <p>Selamat datang kembali, {{ $page.props.auth.user.name }}. Dashboard dan semua post-mu ada di sini.</p>
                </div>
                <Link href="/posts/create" class="dashboard-add-button">
                    <span aria-hidden="true">+</span>
                    Tambah post
                </Link>
            </header>

            <div class="dashboard-summary">
                <article class="summary-card summary-primary">
                    <div class="summary-icon" aria-hidden="true">✎</div>
                    <div>
                        <span class="summary-label">TOTAL POST</span>
                        <strong>{{ postCount }}</strong>
                        <span class="summary-caption">tulisan tersimpan</span>
                    </div>
                    <span class="summary-watermark" aria-hidden="true">✳</span>
                </article>

                <article class="summary-card summary-soft">
                    <div class="summary-icon" aria-hidden="true">✦</div>
                    <div>
                        <span class="summary-label">STATUS AKUN</span>
                        <strong class="account-status">Aktif</strong>
                        <span class="summary-caption">masuk sebagai {{ $page.props.auth.user.email }}</span>
                    </div>
                </article>
            </div>

            <section class="recent-posts-card">
                <header class="recent-posts-header">
                    <div>
                        <div class="dashboard-eyebrow">RINGKASAN KONTEN</div>
                        <h2>Semua post</h2>
                    </div>
                    <Link href="/posts" class="all-posts-link">
                        Buka halaman Posts <span aria-hidden="true">↗</span>
                    </Link>
                </header>

                <div v-if="posts.length" class="table-responsive">
                    <table class="table dashboard-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">JUDUL</th>
                                <th scope="col">KONTEN</th>
                                <th scope="col" class="text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="post in posts" :key="post.id">
                                <td class="post-title-cell">{{ post.title }}</td>
                                <td class="post-excerpt-cell">{{ post.content }}</td>
                                <td class="text-end text-nowrap">
                                    <Link :href="`/posts/${post.id}/edit`" class="post-edit-link me-2">Edit</Link>
                                    <button
                                        type="button"
                                        class="post-delete-link"
                                        @click="deletePost(post)"
                                    >
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="dashboard-empty-state">
                    <div class="empty-icon" aria-hidden="true">✎</div>
                    <h3>Mulai ceritamu dari sini</h3>
                    <p>Belum ada post. Buat tulisan pertamamu dan post itu akan muncul di dashboard ini.</p>
                    <Link href="/posts/create" class="dashboard-add-button">Buat post pertama</Link>
                </div>
            </section>
        </section>
    </Layout>
</template>

<style scoped>
.dashboard-page {
    --burgundy: #601d38;
    --deep-burgundy: #421329;
    --pink: #f3c6d4;
    --muted: #856d77;
    color: var(--deep-burgundy);
}

.dashboard-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 26px;
}

.dashboard-eyebrow {
    color: #a2637b;
    font-size: .64rem;
    font-weight: 750;
    letter-spacing: .15em;
}

.dashboard-heading h1 {
    margin: 7px 0 5px;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(2.2rem, 4vw, 3rem);
    font-weight: 400;
    letter-spacing: -.055em;
}

.dashboard-heading p {
    margin: 0;
    color: var(--muted);
    font-size: .86rem;
    line-height: 1.7;
}

.dashboard-add-button {
    display: inline-flex;
    min-height: 43px;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 0;
    border-radius: 8px;
    background: var(--burgundy);
    padding: 0 16px;
    color: #fff;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s ease, transform .2s ease;
}

.dashboard-add-button:hover {
    transform: translateY(-1px);
    background: #7b284a;
    color: #fff;
}

.dashboard-add-button > span {
    font-size: 1.2rem;
    font-weight: 400;
}

.dashboard-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.summary-card {
    position: relative;
    display: flex;
    min-height: 142px;
    align-items: flex-start;
    gap: 16px;
    overflow: hidden;
    border: 1px solid #f0dfe5;
    border-radius: 13px;
    background: #fff;
    padding: 22px;
}

.summary-primary {
    border-color: #6c2943;
    background: linear-gradient(125deg, #68213d 0%, #803452 100%);
    color: #fff;
}

.summary-soft {
    background: #fff9fa;
}

.summary-icon {
    display: grid;
    width: 41px;
    height: 41px;
    flex: 0 0 auto;
    place-items: center;
    border: 1px solid rgb(255 255 255 / 30%);
    border-radius: 11px;
    background: rgb(255 255 255 / 12%);
    color: #fff;
    font-size: 1.2rem;
}

.summary-soft .summary-icon {
    border-color: #f1dbe2;
    background: #fbedf1;
    color: #a34e6c;
}

.summary-card > div:nth-child(2) {
    display: grid;
    gap: 4px;
    min-width: 0;
}

.summary-label {
    color: #f0c8d5;
    font-size: .59rem;
    font-weight: 750;
    letter-spacing: .13em;
}

.summary-soft .summary-label {
    color: #a2637b;
}

.summary-card strong {
    color: #fff;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 2rem;
    font-weight: 400;
    line-height: 1.1;
}

.summary-card .account-status {
    color: var(--burgundy);
    font-size: 1.6rem;
}

.summary-caption {
    overflow: hidden;
    color: #f0dbe2;
    font-size: .69rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.summary-soft .summary-caption {
    color: var(--muted);
}

.summary-watermark {
    position: absolute;
    right: 17px;
    bottom: -25px;
    color: rgb(255 255 255 / 10%);
    font-size: 7rem;
    line-height: 1;
}

.recent-posts-card {
    overflow: hidden;
    border: 1px solid #f0dfe5;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 10px 28px rgb(66 19 41 / 4%);
}

.recent-posts-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 23px;
}

.recent-posts-header h2 {
    margin: 5px 0 0;
    color: var(--deep-burgundy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 1.45rem;
    font-weight: 400;
}

.all-posts-link {
    color: var(--burgundy);
    font-size: .75rem;
    font-weight: 700;
    text-decoration: none;
}

.all-posts-link span {
    margin-left: 5px;
}

.dashboard-table thead th {
    border-top: 1px solid #f0e2e7;
    border-bottom: 1px solid #f0e2e7;
    background: #fff9fa;
    padding: 11px 23px;
    color: #936c7c;
    font-size: .58rem;
    font-weight: 750;
    letter-spacing: .11em;
}

.dashboard-table tbody td {
    border-color: #f4e9ed;
    padding: 14px 23px;
    color: #6b5360;
    font-size: .78rem;
}

.dashboard-table .post-title-cell {
    color: var(--burgundy);
    font-weight: 700;
}

.post-excerpt-cell {
    max-width: 450px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.post-edit-link {
    display: inline-block;
    border-radius: 6px;
    background: #fbedf1;
    padding: 6px 11px;
    color: var(--burgundy);
    font-size: .69rem;
    font-weight: 700;
    text-decoration: none;
}

.post-edit-link:hover {
    background: #f4dce4;
}

.post-delete-link {
    border: 0;
    border-radius: 6px;
    background: #f9e6e9;
    padding: 6px 11px;
    color: #a5304d;
    font: inherit;
    font-size: .69rem;
    font-weight: 700;
}

.post-delete-link:hover {
    background: #f3cdd6;
}

.dashboard-empty-state {
    display: grid;
    justify-items: center;
    padding: 42px 20px;
    text-align: center;
}

.empty-icon {
    display: grid;
    width: 48px;
    height: 48px;
    place-items: center;
    border-radius: 50%;
    background: #fbedf1;
    color: var(--burgundy);
    font-size: 1.3rem;
}

.dashboard-empty-state h3 {
    margin: 15px 0 5px;
    color: var(--burgundy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 1.3rem;
    font-weight: 400;
}

.dashboard-empty-state p {
    max-width: 370px;
    margin: 0 0 17px;
    color: var(--muted);
    font-size: .77rem;
    line-height: 1.7;
}

@media (max-width: 575.98px) {
    .dashboard-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-summary {
        grid-template-columns: 1fr;
    }

    .summary-card {
        min-height: 125px;
    }

    .recent-posts-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 18px;
    }

    .dashboard-table thead th,
    .dashboard-table tbody td {
        padding-right: 14px;
        padding-left: 14px;
    }

    .post-excerpt-cell {
        max-width: 160px;
    }
}
</style>
