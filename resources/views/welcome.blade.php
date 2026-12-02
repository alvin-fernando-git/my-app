<!DOCTYPE html>
<html lang="id" class="dark">
    <head>
        @include('partials.head', ['title' => 'Portal Tempat Les'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <header class="border-b border-zinc-200 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/90">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-6 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold tracking-tight">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-900 text-white dark:bg-white dark:text-zinc-900">
                        <x-app-logo-icon class="size-5 fill-current" />
                    </span>
                    <span class="text-base">{{ config('app.name', 'Aplikasi Les') }}</span>
                </a>

                @if (Route::has('login'))
                    <nav aria-label="Navigasi utama" class="flex items-center gap-2.5 text-sm">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex min-h-10 items-center rounded-lg bg-zinc-900 px-4 py-2 font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                            >
                                Buka Dashboard
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-10 items-center rounded-lg border border-zinc-300 px-4 py-2 font-medium text-zinc-800 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800"
                            >
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex min-h-10 items-center rounded-lg bg-zinc-900 px-4 py-2 font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                                >
                                    Daftar Peserta
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <main class="mx-auto flex max-w-5xl flex-col gap-10 px-6 py-12">
            <section class="grid gap-8 lg:grid-cols-[1.25fr_1fr] lg:items-center">
                <div class="flex flex-col gap-5">
                    <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl dark:text-white">
                        Kelola Kelas Les, Jadwal, dan Presensi dalam Satu Tempat
                    </h1>
                    <p class="max-w-xl text-base leading-relaxed text-zinc-600 dark:text-zinc-300">
                        Aplikasi Les membantu pengelola tempat les mengatur peserta, pengajar, kelas bimbingan,
                        jadwal pertemuan online maupun tatap muka, serta rekap kehadiran secara tertib.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-1">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex min-h-11 items-center rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                            >
                                Lanjutkan ke Dashboard
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-11 items-center rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                            >
                                Masuk ke Akun
                            </a>
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex min-h-11 items-center rounded-lg border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-800 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:bg-zinc-800"
                                >
                                    Daftar sebagai Peserta
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Alur Kegiatan Belajar</h2>
                    <ol class="mt-4 flex flex-col gap-4 text-sm text-zinc-600 dark:text-zinc-300">
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-zinc-900 text-xs font-semibold text-white dark:bg-white dark:text-zinc-900">1</span>
                            <div>
                                <div class="font-medium text-zinc-900 dark:text-white">Admin menyiapkan kelas &amp; jadwal</div>
                                <p class="mt-0.5 text-zinc-500 dark:text-zinc-400">Kelola data mahasiswa peserta, dosen pengajar, kelas les, serta jadwal online atau tatap muka.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-zinc-900 text-xs font-semibold text-white dark:bg-white dark:text-zinc-900">2</span>
                            <div>
                                <div class="font-medium text-zinc-900 dark:text-white">Pengajar membuka presensi sesi</div>
                                <p class="mt-0.5 text-zinc-500 dark:text-zinc-400">Buka absensi saat kelas dimulai, perbaiki status izin/sakit bila perlu, dan tutup saat sesi selesai.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-zinc-900 text-xs font-semibold text-white dark:bg-white dark:text-zinc-900">3</span>
                            <div>
                                <div class="font-medium text-zinc-900 dark:text-white">Peserta memantau jadwal &amp; absen</div>
                                <p class="mt-0.5 text-zinc-500 dark:text-zinc-400">Akses link meeting atau lokasi ruang kelas, lalu klik hadir selama presensi dibuka.</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>

            <section aria-labelledby="peran-heading" class="flex flex-col gap-4">
                <h2 id="peran-heading" class="text-lg font-semibold text-zinc-900 dark:text-white">Akses Sesuai Peran</h2>
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Admin Tempat Les</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
                            Mengelola akun dan profil mahasiswa maupun dosen, membuat kelas les, menyusun jadwal, dan memantau rekap kehadiran.
                        </p>
                    </div>
                    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Pengajar (Dosen)</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
                            Melihat jadwal kelas yang diampu, membuka atau menutup presensi, serta memperbarui status hadir, izin, sakit, atau alpa.
                        </p>
                    </div>
                    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Peserta (Mahasiswa)</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
                            Melihat kelas yang diikuti, jadwal pertemuan online maupun tatap muka, serta melakukan absensi mandiri saat sesi dibuka.
                        </p>
                    </div>
                </div>
            </section>

            @if (app()->isLocal())
                <section aria-labelledby="demo-heading" class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="demo-heading" class="text-sm font-semibold text-zinc-900 dark:text-white">Akun Demo (Mode Lokal)</h2>
                        <span class="text-xs text-zinc-500 dark:text-zinc-400">Password semua akun: <code class="rounded bg-zinc-100 px-1.5 py-0.5 font-mono text-zinc-800 dark:bg-zinc-800 dark:text-zinc-200">password</code></span>
                    </div>
                    <div class="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-800">
                            <div class="font-medium text-zinc-900 dark:text-white">Admin</div>
                            <div class="mt-0.5 font-mono text-xs text-zinc-600 dark:text-zinc-400">admin@les.test</div>
                        </div>
                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-800">
                            <div class="font-medium text-zinc-900 dark:text-white">Pengajar (Dosen)</div>
                            <div class="mt-0.5 font-mono text-xs text-zinc-600 dark:text-zinc-400">dosen1@les.test</div>
                        </div>
                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-800">
                            <div class="font-medium text-zinc-900 dark:text-white">Peserta (Mahasiswa)</div>
                            <div class="mt-0.5 font-mono text-xs text-zinc-600 dark:text-zinc-400">mahasiswa1@les.test</div>
                        </div>
                    </div>
                </section>
            @endif
        </main>

        <footer class="border-t border-zinc-200 py-6 text-center text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
            {{ config('app.name', 'Aplikasi Les') }} &middot; Sistem Manajemen Kelas &amp; Presensi Tempat Les
        </footer>
    </body>
</html>
