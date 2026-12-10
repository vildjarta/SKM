<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174d3a">

    <title>Survei Kepuasan Masyarakat | Bapenda Tanah Laut</title>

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
            <div class="flex items-center gap-3">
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
            </div>

            <div class="flex flex-col items-end gap-2">
                <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Survei Pelayanan
                    <a href="/login" <a
                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#216B50] bg-[#216B50] px-4 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#19563F] hover:border-[#19563F] focus-visible:ring-4 focus-visible:ring-[#B8DCCB] focus-visible:outline-hidden"
                        href="#">
                        <span>Login</span>

                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                    </a>
                </div>



            </div>
        </header>

        <!-- HERO -->
        <section class="flex flex-1 flex-col items-center justify-center py-12 sm:py-16">

            <div class="w-full max-w-2xl text-center">

                <div
                    class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#e5efe7] text-forest">
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M21 11.5a8.5 8.5 0 0 1-12.8 7.3L3 20l1.2-4.2A8.5 8.5 0 1 1 21 11.5Z" />
                        <path d="M8 11h8M8 14h5" />
                    </svg>
                </div>

                <p class="mb-3 text-xs font-bold tracking-[0.18em] text-leaf">
                    SURVEI KEPUASAN MASYARAKAT
                </p>

                <h1 class="font-heading text-3xl font-bold leading-tight tracking-tight text-forest sm:text-5xl">
                    Bagaimana Pengalaman
                    <span class="text-leaf">Pelayanan Kami?</span>
                </h1>

                <p class="mx-auto mt-5 max-w-xl text-sm leading-7 text-slate-500 sm:text-base">
                    Pendapat Anda membantu kami memberikan pelayanan
                    yang lebih baik. Luangkan sedikit waktu untuk
                    menyampaikan penilaian dan masukan Anda.
                </p>

                <!-- CTA -->
                <div class="mt-9">
                    <a href="/survei" <a
                        class="inline-flex items-center gap-1.5 rounded-lg border border-[#216B50] bg-[#216B50] px-16 py-5 text-base font-semibold text-white shadow-sm transition-colors hover:bg-[#19563F] hover:border-[#19563F] focus-visible:ring-4 focus-visible:ring-[#B8DCCB] focus-visible:outline-hidden"
                        href="#">
                        <span>mulai survei</span>
                    </a>
                    </a>
                </div>
            </div>

            <!-- FORM IDENTITAS -->
            <section id="respondentSection"
                class="mt-12 hidden w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-7">
                    <button id="backButton" type="button"
                        class="mb-5 flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-forest">
                        <span aria-hidden="true">←</span>
                        Kembali
                    </button>

                    <p class="text-xs font-bold tracking-widest text-leaf">
                        SEBELUM MEMULAI
                    </p>

                    <h2 class="mt-2 font-heading text-2xl font-bold text-forest">
                        Informasi Responden
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Silakan isi informasi berikut. Nama boleh
                        dikosongkan jika Anda ingin memberikan penilaian
                        secara anonim.
                    </p>
                </div>

                {{-- <form action="{{ route('survei.mulai') }}" method="POST" class="space-y-6"> --}}
                <form action="#" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="nama" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama
                            <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>

                        <input type="text" id="nama" name="nama" maxlength="100" autocomplete="name"
                            placeholder="Masukkan nama Anda" value="{{ old('nama') }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-leaf focus:ring-4 focus:ring-green-50">

                        @error('nama')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jenis_pelayanan" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jenis Pelayanan
                        </label>

                        <select id="jenis_pelayanan" name="jenis_pelayanan" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-700 outline-none transition focus:border-leaf focus:ring-4 focus:ring-green-50">
                            <option value="">Pilih pelayanan yang Anda terima</option>
                            <option value="PBB-P2" {{ old('jenis_pelayanan') == 'PBB-P2' ? 'selected' : '' }}>
                                Pelayanan PBB-P2
                            </option>
                            <option value="Pajak Daerah Lainnya"
                                {{ old('jenis_pelayanan') == 'Pajak Daerah Lainnya' ? 'selected' : '' }}>
                                Pelayanan Pajak Daerah Lainnya
                            </option>
                            <option value="Konsultasi" {{ old('jenis_pelayanan') == 'Konsultasi' ? 'selected' : '' }}>
                                Konsultasi
                            </option>
                            <option value="Lainnya" {{ old('jenis_pelayanan') == 'Lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>
                        </select>

                        @error('jenis_pelayanan')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-xl bg-[#f2f7f2] p-4">
                        <div class="flex gap-3">
                            <svg class="h-5 w-5 shrink-0 text-leaf" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 11v5M12 8h.01" />
                            </svg>

                            <p class="text-xs leading-5 text-slate-600">
                                Masukan Anda akan digunakan sebagai bahan
                                evaluasi untuk meningkatkan kualitas
                                pelayanan Bapenda.
                            </p>
                        </div>
                    </div>

                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-forest px-5 py-4 text-sm font-bold text-white transition hover:bg-leaf focus:outline-none focus:ring-4 focus:ring-green-100">
                        Lanjutkan ke Survei
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </section>

        </section>

        <!-- FOOTER -->
        <footer
            class="flex flex-col items-center justify-between gap-2 border-t border-slate-200 py-5 text-center text-xs text-slate-400 sm:flex-row">
            <p>© {{ date('Y') }} Bapenda Kabupaten Tanah Laut</p>
            <p>Terima kasih atas partisipasi Anda.</p>
        </footer>

    </main>

    <!-- INTERAKSI -->
    <script>
        const startButton = document.getElementById('startButton');
        const backButton = document.getElementById('backButton');
        const respondentSection = document.getElementById('respondentSection');

        function showRespondentForm() {
            respondentSection.classList.remove('hidden');
            respondentSection.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        startButton.addEventListener('click', showRespondentForm);

        backButton.addEventListener('click', () => {
            respondentSection.classList.add('hidden');
            startButton.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });

        // Jika validasi Laravel gagal, buka kembali formulir.
        @if ($errors->any())
            showRespondentForm();
        @endif
    </script>

</body>

</html>
