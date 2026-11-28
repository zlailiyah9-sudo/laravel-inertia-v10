<script setup>
// Mengimpor komponen Link agar navigasi Inertia dapat digunakan pada layout.
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container">
            <Link class="navbar-brand" href="/">LARAVEL + VUE + INERTIA.JS</Link>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="navbarCollapse" class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <Link
                            v-if="$page.props.auth.user"
                            class="nav-link"
                            :class="{ active: $page.url.startsWith('/dashboard') }"
                            href="/dashboard"
                        >
                            DASHBOARD
                        </Link>
                    </li>
                    <li class="nav-item">
                        <Link
                            class="nav-link"
                            :class="{ active: $page.url.startsWith('/posts') }"
                            href="/posts"
                        >
                            POSTS
                        </Link>
                    </li>
                    <li v-if="$page.props.auth.user" class="nav-item">
                        <Link
                            class="nav-link"
                            :class="{ active: $page.url.startsWith('/profile') }"
                            href="/profile"
                        >
                            PROFIL
                        </Link>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://santrikoding.com/ebook" target="_blank" rel="noreferrer">EBOOK</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://santrikoding.com/tutorial-set" target="_blank" rel="noreferrer">TUTORIAL SET</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span v-if="$page.props.auth.user" class="navbar-text text-white">
                        {{ $page.props.auth.user.name }}
                    </span>
                    <Link v-else href="/login" class="btn btn-success">LOGIN</Link>
                    <Link
                        v-if="$page.props.auth.user"
                        href="/logout"
                        method="post"
                        as="button"
                        class="btn btn-outline-light"
                    >
                        LOGOUT
                    </Link>
                </div>
            </div>
        </div>
    </nav>

    <main class="container page-shell">
        <slot />
    </main>
</template>