<script setup>
// Mengimpor komponen navigasi dan form Inertia untuk proses login.
import { Head, Link, useForm } from '@inertiajs/vue3';

// Menerima kemampuan reset, status, dan kredensial demo dari server.
const props = defineProps({
    canResetPassword: Boolean,
    status: String,
    demoCredentials: {
        type: Object,
        default: null,
    },
});

// Mengisi form dengan kredensial demo bila tersedia.
const form = useForm({
    email: props.demoCredentials?.email ?? '',
    password: props.demoCredentials?.password ?? '',
    remember: false,
});

// Mengirim data login dan mengosongkan kata sandi setelah proses selesai.
function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Log in" />

    <main class="breeze-login-page">
        <div class="breeze-login-content">
            <Link href="/" class="breeze-login-logo" aria-label="Laravel">
                <svg viewBox="0 0 316 316" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M305.8 81.125C305.77 80.995 305.69 80.885 305.65 80.755C305.56 80.525 305.49 80.285 305.37 80.075C305.29 79.935 305.17 79.815 305.07 79.685C304.94 79.515 304.83 79.325 304.68 79.175C304.55 79.045 304.39 78.955 304.25 78.845C304.09 78.715 303.95 78.575 303.77 78.475L251.32 48.275C249.97 47.495 248.31 47.495 246.96 48.275L194.51 78.475C194.33 78.575 194.19 78.725 194.03 78.845C193.89 78.955 193.73 79.045 193.6 79.175C193.45 79.325 193.34 79.515 193.21 79.685C193.11 79.815 192.99 79.935 192.91 80.075C192.79 80.285 192.71 80.525 192.63 80.755C192.58 80.875 192.51 80.995 192.48 81.125C192.38 81.495 192.33 81.875 192.33 82.265V139.625L148.62 164.795V52.575C148.62 52.185 148.57 51.805 148.47 51.435C148.44 51.305 148.36 51.195 148.32 51.065C148.23 50.835 148.16 50.595 148.04 50.385C147.96 50.245 147.84 50.125 147.74 49.995C147.61 49.825 147.5 49.635 147.35 49.485C147.22 49.355 147.06 49.265 146.92 49.155C146.76 49.025 146.62 48.885 146.44 48.785L93.99 18.585C92.64 17.805 90.98 17.805 89.63 18.585L37.18 48.785C37 48.885 36.86 49.035 36.7 49.155C36.56 49.265 36.4 49.355 36.27 49.485C36.12 49.635 36.01 49.825 35.88 49.995C35.78 50.125 35.66 50.245 35.58 50.385C35.46 50.595 35.38 50.835 35.3 51.065C35.25 51.185 35.18 51.305 35.15 51.435C35.05 51.805 35 52.185 35 52.575V232.235C35 233.795 35.84 235.245 37.19 236.025L142.1 296.425C142.33 296.555 142.58 296.635 142.82 296.725C142.93 296.765 143.04 296.835 143.16 296.865C143.53 296.965 143.9 297.015 144.28 297.015C144.66 297.015 145.03 296.965 145.4 296.865C145.5 296.835 145.59 296.775 145.69 296.745C145.95 296.655 146.21 296.565 146.45 296.435L251.36 236.035C252.72 235.255 253.55 233.815 253.55 232.245V174.885L303.81 145.945C305.17 145.165 306 143.725 306 142.155V82.265C305.95 81.875 305.89 81.495 305.8 81.125ZM144.2 227.205L100.57 202.515L146.39 176.135L196.66 147.195L240.33 172.335L208.29 190.625L144.2 227.205ZM244.75 114.995V164.795L226.39 154.225L201.03 139.625V89.825L219.39 100.395L244.75 114.995ZM249.12 57.105L292.81 82.265L249.12 107.425L205.43 82.265L249.12 57.105ZM114.49 184.425L96.13 194.995V85.305L121.49 70.705L139.85 60.135V169.815L114.49 184.425ZM91.76 27.425L135.45 52.585L91.76 77.745L48.07 52.585L91.76 27.425ZM43.67 60.135L62.03 70.705L87.39 85.305V202.545V202.555V202.565C87.39 202.735 87.44 202.895 87.46 203.055C87.49 203.265 87.49 203.485 87.55 203.695V203.705C87.6 203.875 87.69 204.035 87.76 204.195C87.84 204.375 87.89 204.575 87.99 204.745C87.99 204.745 87.99 204.755 88 204.755C88.09 204.905 88.22 205.035 88.33 205.175C88.45 205.335 88.55 205.495 88.69 205.635L88.7 205.645C88.82 205.765 88.98 205.855 89.12 205.965C89.28 206.085 89.42 206.225 89.59 206.325C89.6 206.325 89.6 206.335 89.61 206.335C89.62 206.335 89.62 206.345 89.63 206.345L139.87 234.775V285.065L43.67 229.705V60.135ZM244.75 229.705L148.58 285.075V234.775L219.8 194.115L244.75 179.875V229.705ZM297.2 139.625L253.49 164.795V114.995L278.85 100.395L297.21 89.825V139.625H297.2Z" />
                </svg>
            </Link>

            <section class="breeze-login-card">
                <div v-if="status" class="breeze-login-status" role="status">{{ status }}</div>
                <form @submit.prevent="submit">
                    <div class="breeze-login-field">
                        <label for="login-email">Email</label>
                        <input id="login-email" v-model="form.email" type="email" autocomplete="username" required autofocus>
                        <div v-if="form.errors.email" class="breeze-login-error" role="alert">{{ form.errors.email }}</div>
                    </div>

                    <div class="breeze-login-field">
                        <label for="login-password">Password</label>
                        <input id="login-password" v-model="form.password" type="password" autocomplete="current-password" required>
                        <div v-if="form.errors.password" class="breeze-login-error" role="alert">{{ form.errors.password }}</div>
                    </div>

                    <div class="breeze-login-remember">
                        <input id="remember" v-model="form.remember" type="checkbox">
                        <label for="remember">Remember me</label>
                    </div>

                    <div class="breeze-login-actions">
                        <Link v-if="canResetPassword" href="/forgot-password">Forgot your password?</Link>
                        <button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Logging in...' : 'LOGIN' }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</template>

<style scoped>
.breeze-login-page {
    display: grid;
    min-height: 100vh;
    min-height: 100svh;
    place-items: center;
    padding: 2rem 1rem;
    background: #f3f4f6;
    color: #374151;
    font-family: Figtree, ui-sans-serif, system-ui, sans-serif;
}

.breeze-login-content {
    width: min(100%, 28rem);
}

.breeze-login-logo {
    display: block;
    width: 5rem;
    height: 5rem;
    margin: 0 auto 1.75rem;
    color: #6b7280;
}

.breeze-login-logo svg {
    display: block;
    width: 100%;
    height: 100%;
    fill: currentColor;
}

.breeze-login-card {
    padding: 1.5rem;
    border-radius: .5rem;
    background: #fff;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 10%), 0 2px 4px -2px rgb(0 0 0 / 10%);
}

.breeze-login-field + .breeze-login-field {
    margin-top: 1rem;
}

.breeze-login-field label {
    display: block;
    margin-bottom: .375rem;
    color: #4b5563;
    font-size: .875rem;
}

.breeze-login-field input {
    display: block;
    box-sizing: border-box;
    width: 100%;
    height: 2.7rem;
    padding: .5rem .75rem;
    border: 1px solid #cbd5e1;
    border-radius: .375rem;
    background: #fff;
    color: #111827;
    font: inherit;
    font-size: .875rem;
    box-shadow: 0 1px 2px rgb(0 0 0 / 5%);
}

.breeze-login-field input:focus {
    border-color: #6366f1;
    outline: 2px solid transparent;
    box-shadow: 0 0 0 2px rgb(99 102 241 / 25%);
}

.breeze-login-remember {
    display: flex;
    align-items: center;
    gap: .5rem;
    margin-top: 1rem;
}

.breeze-login-remember input {
    width: 1rem;
    height: 1rem;
    margin: 0;
    accent-color: #4f46e5;
}

.breeze-login-remember label,
.breeze-login-actions a {
    color: #4b5563;
    font-size: .875rem;
}

.breeze-login-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: .75rem;
    margin-top: 1.25rem;
}

.breeze-login-actions a {
    text-decoration: underline;
}

.breeze-login-actions button {
    min-height: 2.25rem;
    padding: .5rem 1rem;
    border: 0;
    border-radius: .375rem;
    background: #1f2937;
    color: #fff;
    font-size: .75rem;
    font-weight: 700;
    cursor: pointer;
}

.breeze-login-actions button:hover:not(:disabled) {
    background: #374151;
}

.breeze-login-actions button:disabled {
    cursor: wait;
    opacity: .6;
}

.breeze-login-error {
    margin-top: .375rem;
    color: #dc2626;
    font-size: .8rem;
}

.breeze-login-status {
    margin-bottom: 1rem;
    color: #15803d;
    font-size: .875rem;
}
</style>
