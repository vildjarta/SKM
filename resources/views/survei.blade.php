<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#176b50">

    <title>Login SKM - Bapenda Tanah Laut</title>

    <!-- Tailwind CSS tanpa Vite -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#176b50',
                            dark: '#104b39',
                            light: '#e2f4e9'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#f4f7f4] font-sans text-slate-800">

    <main class="mx-auto flex min-h-screen max-w-7xl flex-col px-5 sm:px-8 lg:px-12">

        <!-- Navbar -->
        <header class="flex min-h-[84px] items-center justify-between border-b border-slate-200">
            <a href="/login" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-white shadow-sm">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 21h18M5 21V8l7-5 7 5v13" />
                        <path d="M9 21v-7h6v7M9 9h.01M15 9h.01" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold tracking-wide text-slate-900">BAPENDA</h2>
                    <p class="text-xs text-slate-500">Kabupaten Tanah Laut</p>
                </div>
            </a>

            <div
                class="flex items-center gap-2 rounded-full border border-green-100 bg-white px-3 py-2 text-xs font-semibold text-primary">
                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                Portal SKM
            </div>
        </header>

        <!-- Konten utama -->
        <section class="grid flex-1 items-center gap-12 py-12 lg:grid-cols-2 lg:gap-20 lg:py-16">

            <!-- Bagian informasi -->
            <div class="relative">
                <span
                    class="inline-block rounded-lg border border-green-100 bg-green-50 px-3 py-2 text-[10px] font-bold tracking-[0.15em] text-primary sm:text-xs">
                    SURVEI KEPUASAN MASYARAKAT
                </span>

                <h1
                    class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-[52px]">
                    Suara Anda,<br>
                    <span class="text-primary">Pelayanan Lebih Baik.</span>
                </h1>

                <p class="mt-5 max-w-lg text-sm leading-7 text-slate-500 sm:text-base">
                    Bantu kami meningkatkan kualitas pelayanan pajak daerah.
                    Pendapat Anda berarti untuk pelayanan yang lebih baik,
                    mudah, dan nyaman bagi masyarakat.
                </p>

                <div class="mt-9 space-y-5">
                    <div class="flex items-center gap-4">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-green-100 bg-white text-lg text-primary">
                            ✓
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Mudah dan praktis</h3>
                            <p class="mt-1 text-xs text-slate-500">Langkah pengisian sederhana.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-green-100 bg-white text-lg text-primary">
                            ◷
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Hemat waktu</h3>
                            <p class="mt-1 text-xs text-slate-500">Dirancang agar nyaman digunakan.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-green-100 bg-white text-lg text-primary">
                            ♡
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Suara Anda berarti</h3>
                            <p class="mt-1 text-xs text-slate-500">Masukan untuk peningkatan pelayanan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu login -->
            <div
                class="mx-auto w-full max-w-md rounded-3xl border border-slate-100 bg-white p-6 shadow-xl shadow-green-900/[0.06] sm:p-9">

                <div class="mb-8">
                    <div
                        class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-light text-primary">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v8M8 12h8" />
                        </svg>
                    </div>

                    <p class="text-[10px] font-bold tracking-[0.16em] text-primary">
                        SELAMAT DATANG
                    </p>

                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        Mulai Survei
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Masukkan Nomor Objek Pajak (NOP) untuk melanjutkan
                        ke survei kepuasan masyarakat.
                    </p>
                </div>

                <form id="nop-form" action="{{ route('skm.check') }}" method="POST">
                    @csrf

                    <label for="nop" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nomor Objek Pajak (NOP)
                    </label>

                    <div id="nop-wrapper"
                        class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 transition focus-within:border-primary focus-within:ring-4 focus-within:ring-green-50">
                        <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M7 9h10M7 13h6" />
                        </svg>

                        <input type="text" id="nop" name="nop" value="{{ old('nop') }}"
                            placeholder="Masukkan nomor NOP" autocomplete="off" inputmode="numeric" maxlength="30"
                            required aria-describedby="nop-help nop-error"
                            class="h-14 w-full min-w-0 bg-transparent text-sm text-slate-800 outline-none placeholder:text-slate-400">
                    </div>

                    <p id="nop-help" class="mt-2 text-xs leading-5 text-slate-500">
                        NOP dapat ditemukan pada dokumen PBB-P2 Anda.
                    </p>

                    <p id="nop-error" role="alert" class="mt-2 text-xs text-red-600">
                        @error('nop')
                            {{ $message }}
                        @enderror
                    </p>

                    <button id="submit-btn" type="submit"
                        class="mt-6 flex w-full items-center justify-center gap-3 rounded-xl bg-primary px-5 py-4 text-sm font-bold text-white shadow-lg shadow-green-900/10 transition hover:-translate-y-0.5 hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-green-100 disabled:cursor-wait disabled:opacity-70">
                        <span>Lanjutkan</span>
                        <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </form>

                <!-- Informasi privasi -->
                <div class="mt-6 flex gap-3 rounded-xl bg-green-50 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-primary" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>

                    <div>
                        <h3 class="text-xs font-bold text-slate-700">Privasi Anda penting</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Data diproses sesuai kebijakan privasi dan kebutuhan survei.
                        </p>
                    </div>
                </div>

                <p class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-400">
                    Mengalami kendala? Hubungi petugas Bapenda.
                </p>
            </div>
        </section>

        <!-- Footer -->
        <footer
            class="flex flex-col items-center justify-between gap-2 border-t border-slate-200 py-5 text-center text-xs text-slate-400 sm:flex-row">
            <p>© {{ date('Y') }} Bapenda Kabupaten Tanah Laut</p>
            <p>Survei Kepuasan Masyarakat</p>
        </footer>
    </main>

    <script>
        const form = document.getElementById('nop-form');
        const input = document.getElementById('nop');
        const errorBox = document.getElementById('nop-error');
        const button = document.getElementById('submit-btn');

        input.addEventListener('input', () => {
            errorBox.textContent = '';
            input.removeAttribute('aria-invalid');
        });

        form.addEventListener('submit', (event) => {
            if (!input.value.trim()) {
                event.preventDefault();
                errorBox.textContent = 'Silakan masukkan Nomor Objek Pajak Anda.';
                input.setAttribute('aria-invalid', 'true');
                input.focus();
                return;
            }

            button.disabled = true;
            button.querySelector('span').textContent = 'Memproses...';
        });
    </script>
</body>

</html>
