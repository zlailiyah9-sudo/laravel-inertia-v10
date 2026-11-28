<script setup>
// Mengimpor reaktivitas Vue dan komponen navigasi Inertia.
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

// Mengontrol apakah menu navigasi responsif sedang terbuka.
const menuOpen = ref(false);

// Menyimpan daftar fitur yang ditampilkan pada halaman landing.
const highlights = [
    {
        number: '01',
        title: 'Ruang untuk ide',
        description: 'Catat gagasan, cerita, dan hal-hal menarik yang ingin kamu bagikan.',
    },
    {
        number: '02',
        title: 'Tampilan yang nyaman',
        description: 'Fokus membaca konten dengan pengalaman yang sederhana dan rapi.',
    },
    {
        number: '03',
        title: 'Mudah dikelola',
        description: 'Buat, perbarui, dan rapikan tulisanmu dari satu tempat.',
    },
];
</script>

<template>
    <div class="landing-page">
        <Head title="ruangkata — setiap cerita punya ruang" />

        <header class="landing-nav">
            <div class="landing-nav-inner">
                <Link href="/" class="landing-brand" aria-label="Kembali ke beranda">
                    <span class="brand-mark">b.</span>
                    <span>ruang<span class="brand-highlight">kata</span></span>
                </Link>

                <button
                    class="menu-toggle"
                    type="button"
                    :aria-expanded="menuOpen"
                    aria-controls="landing-menu"
                    aria-label="Buka menu navigasi"
                    @click="menuOpen = !menuOpen"
                >
                    <span></span>
                    <span></span>
                </button>

                <nav id="landing-menu" class="landing-menu" :class="{ 'is-open': menuOpen }">
                    <a href="#tentang" @click="menuOpen = false">Tentang</a>
                    <a href="#fitur" @click="menuOpen = false">Fitur</a>
                    <Link
                        :href="$page.props.auth.user ? '/posts' : '/login'"
                        class="menu-posts"
                        @click="menuOpen = false"
                    >
                        {{ $page.props.auth.user ? 'Kelola post' : 'Masuk untuk kelola post' }}
                    </Link>
                    <Link v-if="!$page.props.auth.user" href="/login" class="menu-login" @click="menuOpen = false">
                        Login
                    </Link>
                    <Link
                        v-else
                        href="/logout"
                        method="post"
                        as="button"
                        class="menu-login"
                        @click="menuOpen = false"
                    >
                        Logout
                    </Link>
                </nav>
            </div>
        </header>

        <main>
            <section id="tentang" class="hero-section">
                <div class="hero-copy">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> TEMPAT KECIL UNTUK CERITA BESAR</div>
                    <h1>Setiap cerita<br>layak punya <span>ruang.</span></h1>
                    <p class="hero-description">
                        Selamat datang di ruangkata—tempat untuk menyimpan ide, berbagi cerita, dan menemukan
                        inspirasi baru, satu tulisan dalam satu waktu.
                    </p>
                    <div class="hero-actions">
                        <Link :href="$page.props.auth.user ? '/posts' : '/login'" class="button-primary">
                            {{ $page.props.auth.user ? 'Kelola post' : 'Masuk untuk membuat post' }}
                            <span aria-hidden="true">↗</span>
                        </Link>
                        <Link v-if="!$page.props.auth.user" href="/register" class="button-login">
                            Daftar <span class="lock-icon" aria-hidden="true">✳</span>
                        </Link>
                    </div>
                    <p v-if="$page.props.auth.user" class="login-note">
                        Selamat datang kembali, {{ $page.props.auth.user.name }}.
                    </p>
                    <p v-else class="login-note">Masuk untuk mengelola tulisanmu.</p>
                </div>

                <div class="hero-art" aria-label="Ilustrasi abstrak berwarna pink dan burgundy" role="img">
                    <div class="art-halo"></div>
                    <div class="art-disc"></div>
                    <div class="art-petal art-petal-one"></div>
                    <div class="art-petal art-petal-two"></div>
                    <div class="art-petal art-petal-three"></div>
                    <div class="art-spark art-spark-one">✳</div>
                    <div class="art-spark art-spark-two">✳</div>
                    <div class="art-caption">
                        <span class="caption-line"></span>
                        <span>KATA-KATA, DENGAN RASA</span>
                    </div>
                    <div class="art-note">tulis<br>yang kamu<br>rasakan<span>.</span></div>
                </div>

                <a class="scroll-cue" href="#fitur">
                    <span class="scroll-icon">↓</span>
                    <span>GULIR UNTUK MENJELAJAH</span>
                </a>
                <div class="hero-index"><span>01</span> / 03</div>
            </section>

            <section id="ruang-pribadi" class="dashboard-login-section">
                <div class="dashboard-login-copy">
                    <div class="eyebrow features-eyebrow">
                        {{ $page.props.auth.user ? 'HALO, ' + $page.props.auth.user.name.toUpperCase() : 'RUANG PRIBADIMU' }}
                    </div>
                    <h2>{{ $page.props.auth.user ? 'Lanjutkan ceritamu.' : 'Masuk ke ruangmu.' }}</h2>
                    <p>
                        {{
                            $page.props.auth.user
                                ? 'Dashboard post menunggumu. Kelola tulisan dan ide yang sudah kamu bagikan.'
                                : 'Masuk melalui Laravel Breeze untuk membuat, mengubah, dan menghapus post.'
                        }}
                    </p>
                    <Link v-if="$page.props.auth.user" href="/dashboard" class="button-primary">
                        Buka dashboard <span aria-hidden="true">↗</span>
                    </Link>
                    <div v-else class="landing-auth-actions">
                        <Link href="/login" class="button-primary">
                            Login <span aria-hidden="true">↗</span>
                        </Link>
                        <Link href="/register" class="button-login">
                            Buat akun baru
                        </Link>
                    </div>
                </div>

                <div v-if="$page.props.auth.user" class="dashboard-signed-in">
                    <div class="signed-in-mark" aria-hidden="true">✓</div>
                    <div>
                        <strong>Kamu sudah masuk.</strong>
                        <p>{{ $page.props.auth.user.email }}</p>
                    </div>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="dashboard-logout"
                    >
                        Keluar
                    </Link>
                </div>
            </section>

            <section id="fitur" class="features-section">
                <div class="features-heading">
                    <div>
                        <div class="eyebrow features-eyebrow">SEDERHANA, SEPERTI SEHARUSNYA</div>
                        <h2>Mulai dari satu <span>kata.</span></h2>
                    </div>
                    <p>Tempat sederhana untuk mengelola post dan memberi ruang bagi ceritamu.</p>
                </div>

                <div class="feature-grid">
                    <article v-for="feature in highlights" :key="feature.number" class="feature-card">
                        <span class="feature-number">{{ feature.number }}</span>
                        <div class="feature-rule"></div>
                        <h3>{{ feature.title }}</h3>
                        <p>{{ feature.description }}</p>
                    </article>
                </div>

                <div class="bottom-cta">
                    <div>
                        <span class="bottom-cta-label">SIAP MENEMUKAN CERITA BARU?</span>
                        <h2>Mulai dengan menjelajah.</h2>
                    </div>
                    <Link :href="$page.props.auth.user ? '/posts' : '/login'" class="button-light">
                        Lihat semua post <span aria-hidden="true">↗</span>
                    </Link>
                </div>
            </section>
        </main>

        <footer class="landing-footer">
            <Link href="/" class="footer-brand">ruang<span>kata</span></Link>
            <span>DIBUAT UNTUK CERITA YANG BERARTI</span>
            <span>© {{ new Date().getFullYear() }} RUANGKATA</span>
        </footer>
    </div>
</template>

<style scoped>
:global(html:has(.landing-page)),
:global(body:has(.landing-page)) {
    overflow-x: hidden;
}

.landing-page {
    --burgundy: #601d38;
    --deep-burgundy: #421329;
    --pink: #f3c6d4;
    --soft-pink: #fbedf1;
    --blush: #f7e5e9;
    --ink: #311a24;
    --muted: #806b74;
    min-height: 100vh;
    width: 100vw;
    margin: 0 calc(50% - 50vw);
    overflow: clip;
    background: #fffaf9;
    color: var(--ink);
    font-family: "Inter", "Segoe UI", sans-serif;
}

.landing-page a {
    text-decoration: none;
}

.landing-nav {
    position: relative;
    z-index: 2;
    border-bottom: 1px solid rgb(96 29 56 / 8%);
}

.landing-nav-inner {
    display: flex;
    width: min(1160px, calc(100% - 64px));
    min-height: 84px;
    align-items: center;
    justify-content: space-between;
    margin: 0 auto;
}

.landing-brand,
.footer-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--burgundy);
    font-size: 1.25rem;
    font-weight: 750;
    letter-spacing: -.055em;
}

.brand-highlight,
.footer-brand span {
    color: #c35d80;
}

.brand-mark {
    display: grid;
    width: 37px;
    height: 37px;
    place-items: center;
    border-radius: 13px 13px 13px 4px;
    background: var(--burgundy);
    color: white;
    font-size: 1.2rem;
    letter-spacing: -.08em;
}

.landing-menu {
    display: flex;
    align-items: center;
    gap: 34px;
}

.landing-menu > a {
    color: var(--muted);
    font-size: .85rem;
    font-weight: 550;
    transition: color .2s ease;
}

.landing-menu > a:hover {
    color: var(--burgundy);
}

.landing-menu .menu-posts {
    color: var(--burgundy);
    font-weight: 700;
}

.menu-login,
.button-login {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 1px solid #e8c8d2;
    border-radius: 999px;
    background: transparent;
    color: var(--burgundy);
    cursor: pointer;
    opacity: .86;
}

.menu-login:hover,
.button-login:hover {
    border-color: #d39bad;
    background: #fff3f6;
    color: var(--burgundy);
    opacity: 1;
}

.menu-login {
    padding: 10px 15px;
    font-size: .8rem;
    font-weight: 700;
}

.menu-toggle {
    display: none;
}

.hero-section {
    position: relative;
    display: grid;
    width: min(1160px, calc(100% - 64px));
    min-height: 605px;
    grid-template-columns: 1.06fr .94fr;
    align-items: center;
    gap: 34px;
    margin: 0 auto;
    padding: 48px 0 83px;
}

.hero-copy {
    position: relative;
    z-index: 1;
    padding-bottom: 15px;
    animation: rise-in .7s ease-out both;
}

.eyebrow {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #9a6377;
    font-size: .67rem;
    font-weight: 750;
    letter-spacing: .16em;
}

.eyebrow-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #cb6b8c;
    box-shadow: 0 0 0 4px #f8e5eb;
}

.hero-copy h1 {
    margin: 24px 0 20px;
    color: var(--deep-burgundy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(3.5rem, 6.8vw, 5.7rem);
    font-weight: 400;
    letter-spacing: -.075em;
    line-height: .99;
}

.hero-copy h1 span,
.features-heading h2 span {
    color: #be5c7a;
    font-style: italic;
}

.hero-description {
    max-width: 450px;
    margin: 0;
    color: var(--muted);
    font-size: .99rem;
    line-height: 1.85;
}

.hero-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 30px;
}

.button-primary,
.button-light {
    display: inline-flex;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: 25px;
    border: 0;
    border-radius: 999px;
    background: var(--burgundy);
    padding: 0 22px;
    color: white;
    font-size: .85rem;
    font-weight: 650;
    transition: background .2s ease, transform .2s ease;
}

.button-primary:hover {
    transform: translateY(-2px);
    background: #7b284a;
    color: white;
}

.button-primary span,
.button-light span {
    font-size: 1rem;
}

.button-login {
    min-height: 46px;
    padding: 0 19px;
    font-size: .83rem;
    font-weight: 650;
}

.lock-icon {
    color: #ba607d;
    font-size: .8rem;
}

.login-note {
    margin: 12px 0 0 8px;
    color: #a18891;
    font-size: .72rem;
}

.hero-art {
    position: relative;
    width: min(100%, 470px);
    height: 435px;
    justify-self: end;
    isolation: isolate;
    animation: rise-in .85s .08s ease-out both;
}

.art-halo {
    position: absolute;
    z-index: -2;
    inset: 18px 10px 12px 20px;
    border: 1px solid #f0d8df;
    border-radius: 49% 51% 47% 53% / 47% 43% 57% 53%;
    transform: rotate(-12deg);
}

.art-halo::before,
.art-halo::after {
    position: absolute;
    inset: 28px -16px -21px 24px;
    border: 1px solid #f3e5e7;
    border-radius: 50%;
    content: "";
    transform: rotate(24deg);
}

.art-halo::after {
    inset: -12px 38px 38px -26px;
    transform: rotate(-28deg);
}

.art-disc {
    position: absolute;
    z-index: -1;
    inset: 42px 40px 36px 34px;
    border-radius: 48% 52% 46% 54% / 43% 43% 57% 57%;
    background:
        radial-gradient(ellipse at 64% 27%, rgb(255 242 242 / 76%), transparent 25%),
        linear-gradient(143deg, #f5d7df 1%, #e7aebe 41%, #ba637f 100%);
    box-shadow: 0 30px 70px rgb(108 30 60 / 15%);
    transform: rotate(-7deg);
}

.art-disc::before {
    position: absolute;
    inset: 14% 16% 13% 13%;
    border: 1px solid rgb(255 250 251 / 52%);
    border-radius: inherit;
    content: "";
}

.art-petal {
    position: absolute;
    z-index: 1;
    width: 110px;
    height: 230px;
    border: 1px solid rgb(255 249 249 / 57%);
    border-radius: 100% 0 100% 0;
    background: linear-gradient(150deg, #efc4d0 0%, #a94064 87%);
    box-shadow: 13px 16px 34px rgb(91 18 48 / 15%);
    transform-origin: bottom center;
}

.art-petal-one {
    top: 56px;
    left: 184px;
    transform: rotate(39deg);
}

.art-petal-two {
    top: 113px;
    left: 113px;
    height: 197px;
    background: linear-gradient(158deg, #f8dbe2 0%, #cc7791 85%);
    transform: rotate(-33deg);
}

.art-petal-three {
    top: 171px;
    left: 199px;
    height: 155px;
    background: linear-gradient(140deg, #f1c5d2 0%, #81304e 100%);
    transform: rotate(83deg);
}

.art-spark {
    position: absolute;
    z-index: 1;
    color: #a74c6c;
}

.art-spark-one {
    top: 58px;
    right: 47px;
    font-size: 1.4rem;
}

.art-spark-two {
    bottom: 51px;
    left: 49px;
    color: #ca7890;
    font-size: 1rem;
}

.art-caption {
    position: absolute;
    right: 0;
    bottom: 47px;
    display: flex;
    align-items: center;
    gap: 9px;
    color: #986879;
    font-size: .58rem;
    font-weight: 750;
    letter-spacing: .14em;
}

.caption-line {
    width: 23px;
    height: 1px;
    background: #ba7189;
}

.art-note {
    position: absolute;
    top: 153px;
    left: 127px;
    z-index: 2;
    color: #fff7f5;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 1.56rem;
    font-style: italic;
    line-height: 1.1;
    text-shadow: 0 2px 12px rgb(86 22 44 / 18%);
    transform: rotate(-8deg);
}

.art-note span {
    color: #ffe7c9;
}

.scroll-cue {
    position: absolute;
    bottom: 26px;
    left: 0;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #9a7a86;
    font-size: .59rem;
    font-weight: 750;
    letter-spacing: .13em;
}

.scroll-icon {
    display: grid;
    width: 26px;
    height: 26px;
    place-items: center;
    border: 1px solid #e9d5dc;
    border-radius: 50%;
    color: var(--burgundy);
    font-size: .9rem;
}

.hero-index {
    position: absolute;
    right: 0;
    bottom: 33px;
    color: #b59ca5;
    font-size: .68rem;
    letter-spacing: .06em;
}

.hero-index span {
    color: var(--burgundy);
    font-weight: 750;
}

.dashboard-login-section {
    display: grid;
    grid-template-columns: .85fr 1.15fr;
    align-items: center;
    gap: 60px;
    padding: 76px max(32px, calc((100% - 1160px) / 2));
    background: #fbedf1;
}

.dashboard-login-copy h2 {
    margin: 14px 0 12px;
    color: var(--deep-burgundy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(2.15rem, 4vw, 3rem);
    font-weight: 400;
    letter-spacing: -.055em;
}

.dashboard-login-copy > p {
    max-width: 380px;
    margin: 0 0 22px;
    color: var(--muted);
    font-size: .88rem;
    line-height: 1.8;
}

.landing-auth-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    border: 1px solid #efdde2;
    border-radius: 15px;
    background: rgb(255 255 255 / 82%);
    padding: 23px;
}

.dashboard-signed-in {
    display: flex;
    align-items: center;
    gap: 14px;
    border: 1px solid #efdde2;
    border-radius: 15px;
    background: rgb(255 255 255 / 82%);
    padding: 21px 23px;
}

.signed-in-mark {
    display: grid;
    width: 38px;
    height: 38px;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 50%;
    background: #f4dce4;
    color: var(--burgundy);
    font-size: 1.1rem;
    font-weight: 750;
}

.dashboard-signed-in strong {
    color: var(--burgundy);
    font-size: .85rem;
}

.dashboard-signed-in p {
    margin: 4px 0 0;
    color: var(--muted);
    font-size: .75rem;
}

.dashboard-logout {
    margin-left: auto;
    border: 1px solid #e8c8d2;
    border-radius: 999px;
    background: transparent;
    padding: 9px 15px;
    color: var(--burgundy);
    font: inherit;
    font-size: .75rem;
    font-weight: 700;
}

.dashboard-logout:hover {
    background: #fff3f6;
}

.features-section {
    padding: 85px max(32px, calc((100% - 1160px) / 2)) 80px;
    background: #fbedf1;
}

.features-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 30px;
    margin-bottom: 35px;
}

.features-eyebrow {
    color: #a7637a;
}

.features-heading h2 {
    margin: 12px 0 0;
    color: var(--deep-burgundy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(2.3rem, 4.5vw, 3.5rem);
    font-weight: 400;
    letter-spacing: -.055em;
}

.features-heading > p {
    max-width: 320px;
    margin: 0 0 6px;
    color: var(--muted);
    font-size: .88rem;
    line-height: 1.75;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.feature-card {
    min-height: 194px;
    border: 1px solid #efdde2;
    border-radius: 14px;
    background: rgb(255 255 255 / 66%);
    padding: 22px 23px;
    transition: transform .2s ease, box-shadow .2s ease;
}

.feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 34px rgb(96 29 56 / 8%);
}

.feature-number {
    color: #bc6f88;
    font-size: .69rem;
    font-weight: 750;
    letter-spacing: .13em;
}

.feature-rule {
    width: 35px;
    height: 1px;
    margin: 20px 0 15px;
    background: #cd8ca0;
}

.feature-card h3 {
    margin: 0 0 8px;
    color: var(--burgundy);
    font-family: Georgia, "Times New Roman", serif;
    font-size: 1.2rem;
    font-weight: 500;
}

.feature-card p {
    margin: 0;
    color: var(--muted);
    font-size: .78rem;
    line-height: 1.7;
}

.bottom-cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    margin-top: 48px;
    border-radius: 16px;
    background: var(--burgundy);
    padding: 27px 31px;
    color: white;
}

.bottom-cta-label {
    color: #e5b5c4;
    font-size: .6rem;
    font-weight: 750;
    letter-spacing: .14em;
}

.bottom-cta h2 {
    margin: 8px 0 0;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 1.75rem;
    font-weight: 400;
    letter-spacing: -.035em;
}

.button-light {
    flex-shrink: 0;
    background: #fff8f7;
    color: var(--burgundy);
}

.button-light:hover {
    transform: translateY(-2px);
    background: white;
    color: var(--burgundy);
}

.landing-footer {
    display: flex;
    min-height: 76px;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: min(1160px, calc(100% - 64px));
    margin: 0 auto;
}

.footer-brand {
    font-size: 1rem;
}

.landing-footer > span {
    color: #a18b93;
    font-size: .57rem;
    font-weight: 700;
    letter-spacing: .11em;
}

@keyframes rise-in {
    from {
        opacity: 0;
        transform: translateY(16px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 767.98px) {
    .landing-nav-inner,
    .landing-footer {
        width: calc(100% - 40px);
    }

    .landing-nav-inner {
        min-height: 70px;
        flex-wrap: wrap;
    }

    .menu-toggle {
        display: flex;
        width: 40px;
        height: 40px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        border: 1px solid #ead2db;
        border-radius: 50%;
        background: transparent;
    }

    .menu-toggle span {
        width: 15px;
        height: 1.5px;
        background: var(--burgundy);
    }

    .landing-menu {
        position: static;
        display: none;
        align-items: stretch;
        gap: 19px;
        flex-basis: 100%;
        order: 3;
        padding: 0 0 20px;
    }

    .landing-menu.is-open {
        display: flex;
        flex-direction: column;
    }

    .landing-menu .menu-login {
        align-self: flex-start;
    }

    .hero-section {
        width: calc(100% - 40px);
        min-height: auto;
        grid-template-columns: 1fr;
        gap: 10px;
        padding: 65px 0 76px;
    }

    .hero-copy {
        padding: 0;
    }

    .hero-copy h1 {
        font-size: clamp(3.5rem, 13vw, 5.3rem);
    }

    .hero-art {
        width: min(100%, 440px);
        height: min(88vw, 400px);
        justify-self: center;
        margin-top: 20px;
    }

    .art-petal-one {
        left: 43%;
    }

    .art-petal-two {
        left: 25%;
    }

    .art-petal-three {
        left: 45%;
    }

    .art-note {
        left: 31%;
    }

    .scroll-cue {
        bottom: 24px;
    }

    .hero-index {
        bottom: 30px;
    }

    .features-section {
        padding: 64px 20px;
    }

    .dashboard-login-section {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 58px 20px;
    }

    .features-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
    }

    .feature-grid {
        grid-template-columns: 1fr;
    }

    .feature-card {
        min-height: auto;
    }

    .bottom-cta {
        align-items: flex-start;
        flex-direction: column;
        padding: 25px 23px;
    }
}

@media (max-width: 420px) {
    .hero-actions {
        align-items: flex-start;
        flex-direction: column;
    }



    .landing-footer > span:nth-child(2) {
        display: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
    }
}
</style>
