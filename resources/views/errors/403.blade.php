<!DOCTYPE html>
<html lang="id" class="dark">
    <head>
        @include('partials.head', ['title' => 'Akses Ditolak'])
    </head>
    <body class="flex min-h-screen items-center justify-center bg-zinc-50 p-6 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <main class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-8 text-center shadow-xs dark:border-zinc-800 dark:bg-zinc-900">
            <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                <span class="text-lg font-bold">403</span>
            </div>
            <h1 class="mt-4 text-xl font-semibold">Akses Tidak Diizinkan</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                {{ $exception->getMessage() ?: 'Halaman ini tidak dapat diakses oleh akun Anda.' }}
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex min-h-10 items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                    >
                        Kembali ke Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex min-h-10 items-center rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                    >
                        Masuk
                    </a>
                @endauth
                <a
                    href="{{ route('home') }}"
                    class="inline-flex min-h-10 items-center rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                >
                    Halaman Depan
                </a>
            </div>
        </main>
    </body>
</html>
