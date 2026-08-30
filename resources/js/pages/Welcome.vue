<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';
</script>

<template>
    <Head title="Framework Workspace" />
    <div class="bg-background min-h-screen">
        <header class="mx-auto flex max-w-5xl items-center justify-between p-6">
            <p class="font-semibold">Framework Workspace</p>
            <nav class="flex gap-3 text-sm">
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="rounded-md border px-4 py-1.5"
                >
                    Dashboard
                </Link>
                <template v-else>
                    <Link :href="login()" class="rounded-md px-4 py-1.5">
                        Masuk
                    </Link>
                    <Link
                        :href="register()"
                        class="bg-primary text-primary-foreground rounded-md px-4 py-1.5"
                    >
                        Daftar
                    </Link>
                </template>
            </nav>
        </header>
        <main class="mx-auto max-w-5xl space-y-12 px-6 pb-20">
            <section class="max-w-2xl space-y-4 pt-10">
                <p class="text-muted-foreground text-sm">
                    Learn → Apply → Connect → Compare → Improve
                </p>
                <h1 class="text-4xl font-semibold tracking-tight">
                    Workspace framework bisnis, bukan kumpulan artikel.
                </h1>
                <p class="text-muted-foreground">
                    Pelajari SWOT, SMART, OKR, BMC, dan puluhan framework lain,
                    lalu isi, simpan, bandingkan, dan hubungkan hasilnya ke
                    keputusan bisnis Anda.
                </p>
                <div class="flex flex-wrap gap-3">
                    <Link
                        :href="$page.props.auth.user ? dashboard() : register()"
                        class="bg-primary text-primary-foreground rounded-md px-5 py-2 text-sm"
                    >
                        Mulai workspace
                    </Link>
                    <Link
                        :href="$page.props.auth.user ? dashboard() : login()"
                        class="rounded-md border px-5 py-2 text-sm"
                    >
                        Lihat katalog
                    </Link>
                </div>
            </section>
            <section class="grid gap-4 md:grid-cols-3">
                <article class="rounded-xl border p-5">
                    <h2 class="font-medium">Pelajari</h2>
                    <p class="text-muted-foreground mt-2 text-sm">
                        Setiap framework punya halaman khusus: kapan dipakai,
                        cara isi, contoh sektor, dan kesalahan umum.
                    </p>
                </article>
                <article class="rounded-xl border p-5">
                    <h2 class="font-medium">Terapkan</h2>
                    <p class="text-muted-foreground mt-2 text-sm">
                        Buat banyak dokumen per framework, simpan otomatis, dan
                        bawa konteks bisnis ke setiap analisis.
                    </p>
                </article>
                <article class="rounded-xl border p-5">
                    <h2 class="font-medium">Bandingkan</h2>
                    <p class="text-muted-foreground mt-2 text-sm">
                        Bandingkan dokumen antarperiode, impor SWOT ke TOWS, dan
                        lanjutkan lewat Guided Journey.
                    </p>
                </article>
            </section>
        </main>
    </div>
</template>
