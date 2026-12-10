<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174d3a">

    <title>Login | Survei Kepuasan Masyarakat Bapenda Tanah Laut</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        forest: '#174d3a',
                        leaf: '#287354',
                        cream: '#f7f8f2',
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-cream font-sans text-slate-800">

    <main class="mx-auto flex min-h-screen max-w-6xl flex-col px-5 sm:px-8">

        <!-- HEADER -->
        <header class="flex items-center justify-between border-b border-slate-200/80 py-5">
            {{-- <a href="{{ route('skm.home') }}" class="flex items-center gap-3"> --}}
            <a href="/" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-forest text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 21h18M5 21V8l7-5 7 5v13" />
                        <path d="M9 21v-7h6v7M9 9h.01M15 9h.01" />
                    </svg>
                </div>

                <div>
                    <p class="font-heading text-sm font-bold tracking-wide text-forest">
                        BAPENDA
                    </p>
                    <p class="text-xs text-slate-500">
                        Kabupaten Tanah Laut
                    </p>
                </div>
            </a>

            <a class="inline-flex items-center gap-2 rounded-lg border border-[#1b5742] px-4 py-2 text-sm font-semibold text-[#1b5742] transition-colors hover:bg-[#7fd7b8] focus-visible:ring-4 focus-visible:ring-indigo-200 focus-visible:outline-hidden"
                href="/">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="size-4 rtl:rotate-180">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                </svg>

                <span>beranda</span>
            </a>
        </header>

        <!-- LOGIN -->
        <section class="flex flex-1 items-center justify-center py-10 sm:py-14">

            <div class="w-full max-w-md">

                <div class="mb-7 text-center">
                    <div
                        class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#e5efe7] text-forest">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="10.5" width="16" height="10" rx="2" />
                            <path d="M8 10.5V7.5a4 4 0 0 1 8 0v3M12 15v2" />
                        </svg>
                    </div>

                    <h1 class="font-heading text-2xl font-bold tracking-tight text-forest sm:text-3xl">
                        Login Petugas
                    </h1>

                    <p class="mx-auto mt-3 max-w-sm text-sm leading-6 text-slate-500">
                        Masuk untuk melihat dan mengelola hasil Survei Kepuasan Masyarakat.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                    {{-- Pesan sukses, misalnya setelah logout --}}
                    @if (session('status'))
                        <div class="mb-6 rounded-xl bg-[#f2f7f2] px-4 py-3 text-xs leading-5 text-forest">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Pesan gagal login --}}
                    @if ($errors->any())
                        <div role="alert"
                            class="mb-6 flex gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v4M12 16h.01" />
                            </svg>
                            <p class="text-xs leading-5 text-red-700">
                                {{ $errors->first() }}
                            </p>
                        </div>
                    @endif

                    {{-- <form action="{{ route('skm.login.submit') }}" method="POST" id="loginForm" class="space-y-5" novalidate> --}}
                    <form action="#" method="POST" id="loginForm" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Email
                            </label>

                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="nama@email.com"
                                class="w-full rounded-xl border bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-leaf focus:ring-4 focus:ring-[#B8DCCB] @error('email') border-red-300 @else border-slate-200 @enderror">

                            @error('email')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Kata sandi
                            </label>

                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                    autocomplete="current-password" placeholder="Masukkan kata sandi"
                                    class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-4 pr-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-leaf focus:ring-4 focus:ring-green-50">

                                <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-slate-400 transition hover:text-forest focus:outline-none focus-visible:text-forest focus-visible:ring-2 focus-visible:ring-leaf">

                                    <!-- mata terbuka -->
                                    <svg id="iconShow" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                    <!-- mata tercoret -->
                                    <svg id="iconHide" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 3l18 18" />
                                        <path d="M10.6 5.1A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1" />
                                        <path d="M6.6 6.7A17 17 0 0 0 2 12s3.6 7 10 7a9.6 9.6 0 0 0 4.4-1.1" />
                                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                                    </svg>
                                </button>
                            </div>

                            @error('password')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input type="checkbox" id="remember" name="remember"
                                {{ old('remember') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 text-forest accent-[#174d3a] focus:ring-2 focus:ring-leaf">
                            Ingat saya di perangkat ini
                        </label>

                        <button type="submit" id="submitButton"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-forest px-5 py-4 text-sm font-bold text-white shadow-lg shadow-forest/15 transition hover:bg-leaf focus:outline-none focus:ring-4 focus:ring-green-200 disabled:cursor-not-allowed disabled:opacity-70">
                            <svg id="spinner" class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24"
                                fill="none">
                                <circle cx="12" cy="12" r="9" stroke="currentColor"
                                    stroke-opacity=".3" stroke-width="3" />
                                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3"
                                    stroke-linecap="round" />
                            </svg>
                            <span id="submitLabel">Masuk</span>
                        </button>
                    </form>
                </div>

                <p class="mt-6 text-center text-xs leading-5 text-slate-500">
                    Halaman ini khusus untuk petugas Bapenda.<br class="hidden sm:block">
                    Responden tidak perlu login untuk mengisi survei.
                </p>

            </div>
        </section>

        <!-- FOOTER -->
        <footer
            class="flex flex-col items-center justify-between gap-2 border-t border-slate-200 py-5 text-center text-xs text-slate-400 sm:flex-row">
            <p>© {{ date('Y') }} Bapenda Kabupaten Tanah Laut</p>
            <p>Terima kasih atas partisipasi Anda.</p>
        </footer>

    </main>

    <script>
        const form = document.getElementById('loginForm');
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const iconShow = document.getElementById('iconShow');
        const iconHide = document.getElementById('iconHide');
        const submitButton = document.getElementById('submitButton');
        const submitLabel = document.getElementById('submitLabel');
        const spinner = document.getElementById('spinner');

        // Tampilkan / sembunyikan kata sandi
        toggleButton.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            iconShow.classList.toggle('hidden', isHidden);
            iconHide.classList.toggle('hidden', !isHidden);

            toggleButton.setAttribute('aria-pressed', String(isHidden));
            toggleButton.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
        });

        // Cegah klik ganda saat proses login
        form.addEventListener('submit', () => {
            if (!form.checkValidity()) return;

            submitButton.disabled = true;
            spinner.classList.remove('hidden');
            submitLabel.textContent = 'Memproses...';
        });

        // Aktifkan kembali tombol jika halaman dimuat dari cache (tombol Back)
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                submitButton.disabled = false;
                spinner.classList.add('hidden');
                submitLabel.textContent = 'Masuk';
            }
        });
    </script>

</body>

</html>
