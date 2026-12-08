<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chapter 20 — Digital Time Capsule</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FDFBF7',
                        sand: '#EAE3D9',
                        linen: '#F4EFE6',
                        charcoal: '#2D2A26',
                        taupe: '#6B5E51',
                        terracotta: '#D8A48F',
                        'terracotta-dark': '#C48A73',
                    },
                    fontFamily: {
                        serif: ['"Poppins"', 'Arial', 'sans-serif'],
                        sans: ['"Poppins"', 'Arial', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #FDFBF7;
            color: #2D2A26;
        }
        .polaroid-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .polaroid-card:hover {
            transform: translateY(-4px) rotate(0deg) !important;
            box-shadow: 0 18px 35px -12px rgba(45, 42, 38, 0.14);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="font-sans antialiased selection:bg-terracotta/30 selection:text-charcoal">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-40 border-b border-sand/80 bg-cream/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-3.5 sm:px-8">
            <a href="#hero" class="font-serif text-lg font-semibold tracking-tight text-charcoal">
                Chapter <span class="italic text-terracotta-dark">20</span>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-taupe sm:flex">
                <a href="#timeline" class="transition hover:text-charcoal">Timeline</a>
                <a href="#lessons" class="transition hover:text-charcoal">20 Lessons</a>
                <a href="#guestbook" class="transition hover:text-charcoal">Guestbook</a>
            </nav>

            <button
                type="button"
                onclick="openGiftModal(false)"
                class="inline-flex items-center gap-1.5 rounded-full border border-terracotta bg-terracotta/15 px-4 py-1.5 text-xs font-semibold text-charcoal transition hover:bg-terracotta hover:text-cream sm:text-sm"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                </svg>
                Send Gift
            </button>
        </div>
    </header>

    <main>
        <!-- F1. Hero Section -->
        <section id="hero" class="relative overflow-hidden px-5 pb-16 pt-14 sm:px-8 sm:pb-24 sm:pt-20">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-terracotta/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-sand/70 blur-3xl"></div>

            <div class="relative mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-sand bg-linen px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-taupe">
                    <span class="h-1.5 w-1.5 rounded-full bg-terracotta"></span>
                    Chapter 20 &bull; Digital Time Capsule
                </span>

                <h1 class="mt-6 font-serif text-4xl font-semibold leading-tight tracking-tight text-charcoal sm:text-5xl md:text-6xl">
                    Dua Dekade Bertumbuh, <span class="italic font-normal text-terracotta-dark">Menyimpan Cerita</span> untuk Masa Depan.
                </h1>

                <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-taupe sm:text-lg">
                    Selamat datang di kapsul waktu digital ulang tahunku yang ke-20. Ruang kecil ini merangkum perjalanan singkat, pelajaran hidup, serta doa dan jejak hangat dari orang-orang tersayang.
                </p>

                <div class="mt-9 flex flex-col items-center justify-center gap-3.5 sm:flex-row">
                    <a
                        href="#timeline"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-charcoal px-7 py-3.5 text-sm font-semibold text-cream shadow-sm transition hover:bg-taupe sm:w-auto"
                    >
                        Buka Kapsul Waktu
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                    <a
                        href="#guestbook"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-sand bg-linen px-7 py-3.5 text-sm font-semibold text-charcoal transition hover:border-terracotta hover:bg-sand/60 sm:w-auto"
                    >
                        Tulis Ucapan &amp; Kado
                    </a>
                </div>
            </div>
        </section>

        <!-- F2. Digital Time Capsule: Milestone Photo Slider / Carousel -->
        <section id="timeline" class="border-t border-sand/70 bg-linen/60 px-5 py-16 sm:px-8 sm:py-24">
            <div class="mx-auto max-w-5xl">
                <div class="flex flex-col items-center justify-between gap-4 text-center md:flex-row md:items-end md:text-left">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-widest text-terracotta-dark">Kilas Balik</p>
                        <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                            Galeri Perjalanan Hidup
                        </h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-taupe sm:text-base">
                            Geser ke samping untuk melihat potongan memori dari masa kecil hingga resmi menginjak usia 20.
                        </p>
                    </div>

                    <!-- Desktop & Mobile Controls + Slide Counter -->
                    <div class="flex items-center gap-3">
                        <span id="slider-counter" class="rounded-full border border-sand bg-cream px-3.5 py-1.5 text-xs font-semibold text-taupe">
                            1 / 10
                        </span>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                id="slider-prev"
                                aria-label="Foto sebelumnya"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-sand bg-cream text-charcoal shadow-xs transition hover:border-terracotta hover:bg-terracotta/15 disabled:cursor-not-allowed disabled:opacity-40"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button
                                type="button"
                                id="slider-next"
                                aria-label="Foto berikutnya"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-sand bg-cream text-charcoal shadow-xs transition hover:border-terracotta hover:bg-terracotta/15 disabled:cursor-not-allowed disabled:opacity-40"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                @php
                    $resolvePhoto = function (int $slot): string {
                        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                            $relative = "images/foto-{$slot}.{$ext}";
                            if (file_exists(public_path($relative))) {
                                return asset($relative) . '?v=' . filemtime(public_path($relative));
                            }
                        }
                        $fallbacks = [
                            'images/milestone-childhood.png',
                            'images/milestone-school.png',
                            'images/milestone-twenty.png',
                        ];
                        return asset($fallbacks[($slot - 1) % 3]);
                    };

                    $milestones = [
                        [
                            'period' => '2006 – 2008',
                            'title' => 'Langkah Pertama',
                            'caption' => 'Awal mula cerita di dunia. Masih kecil, polos, dan selalu penasaran dengan hal-hal baru di sekitar.',
                            'image' => $resolvePhoto(1),
                        ],
                        [
                            'period' => '2009 – 2011',
                            'title' => 'Masa TK & Bermain',
                            'caption' => 'Sore yang dihabiskan bermain tanpa kenal waktu, pulang dengan tawa dan cerita lucu setiap hari.',
                            'image' => $resolvePhoto(2),
                        ],
                        [
                            'period' => '2012 – 2015',
                            'title' => 'Awal Sekolah Dasar',
                            'caption' => 'Seragam merah putih pertama, belajar membaca, menulis, dan mengenal arti teman sebangku.',
                            'image' => $resolvePhoto(3),
                        ],
                        [
                            'period' => '2016 – 2018',
                            'title' => 'Lulus SD & Masuk SMP',
                            'caption' => 'Mulai beranjak remaja, belajar mandiri, dan menemukan hobi-hobi kecil yang bikin betah seharian.',
                            'image' => $resolvePhoto(4),
                        ],
                        [
                            'period' => '2019 – 2020',
                            'title' => 'Masa Putih Biru',
                            'caption' => 'Banyak cerita di koridor sekolah, tugas kelompok mendadak, dan tawa yang masih hangat diingat.',
                            'image' => $resolvePhoto(5),
                        ],
                        [
                            'period' => '2021 – 2022',
                            'title' => 'Babak Putih Abu-Abu',
                            'caption' => 'Bertumbuh bersama sahabat SMA, belajar menghadapi tantangan, dan mulai memikirkan masa depan.',
                            'image' => $resolvePhoto(6),
                        ],
                        [
                            'period' => '2023',
                            'title' => 'Kelulusan & Langkah Baru',
                            'caption' => 'Melepas masa sekolah dengan penuh syukur, siap membuka lembaran baru yang lebih luas.',
                            'image' => $resolvePhoto(7),
                        ],
                        [
                            'period' => '2024',
                            'title' => 'Dunia Perkuliahan',
                            'caption' => 'Lingkungan baru, teman-teman baru, dan pelajaran hidup tentang tanggung jawab serta manajemen waktu.',
                            'image' => $resolvePhoto(8),
                        ],
                        [
                            'period' => '2025',
                            'title' => 'Menjelang Kepala Dua',
                            'caption' => 'Belajar lebih tenang menghadapi perubahan, mensyukuri proses, dan merayakan hal-hal sederhana.',
                            'image' => $resolvePhoto(9),
                        ],
                        [
                            'period' => '2026',
                            'title' => 'Selamat Datang, Usia 20',
                            'caption' => 'Babak baru resmi dimulai! Semoga selalu sehat, bahagia, dan dikelilingi orang-orang yang tulus.',
                            'image' => $resolvePhoto(10),
                        ],
                    ];
                @endphp

                <!-- Horizontal Scroll-Snap Carousel -->
                <div
                    id="milestone-slider"
                    class="no-scrollbar mt-10 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-4"
                    tabindex="0"
                    aria-label="Galeri foto perjalanan hidup"
                >
                    @foreach ($milestones as $index => $milestone)
                        <article
                            data-slide-index="{{ $index }}"
                            class="polaroid-card w-[82%] shrink-0 snap-start rounded-2xl border border-sand bg-cream p-4 shadow-md sm:w-[62%] lg:w-[calc((100%-3rem)/3)]"
                        >
                            <div class="aspect-[4/5] overflow-hidden rounded-xl bg-sand/50">
                                <img
                                    src="{{ $milestone['image'] }}"
                                    alt="{{ $milestone['title'] }}"
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                >
                            </div>
                            <div class="px-1 pb-2 pt-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-block rounded-full bg-sand/80 px-3 py-0.5 text-[11px] font-semibold tracking-wider text-taupe">
                                        {{ $milestone['period'] }}
                                    </span>
                                    <span class="text-[11px] font-medium text-taupe/70">
                                        #{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                                <h3 class="mt-2.5 font-serif text-xl font-semibold text-charcoal">
                                    {{ $milestone['title'] }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-taupe">
                                    {{ $milestone['caption'] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Dot Indicators -->
                <div id="slider-dots" class="mt-5 flex flex-wrap items-center justify-center gap-2" aria-label="Navigasi slide">
                    @foreach ($milestones as $index => $milestone)
                        <button
                            type="button"
                            data-dot-index="{{ $index }}"
                            aria-label="Lihat foto {{ $index + 1 }}"
                            class="h-2.5 rounded-full transition-all {{ $index === 0 ? 'w-6 bg-terracotta-dark' : 'w-2.5 bg-sand hover:bg-terracotta/70' }}"
                        ></button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- F2. 20 Lessons Learned -->
        <section id="lessons" class="px-5 py-16 sm:px-8 sm:py-24">
            <div class="mx-auto max-w-5xl">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-terracotta-dark">Refleksi Diri</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                        20 Pelajaran Sebelum Usia 20
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-taupe sm:text-base">
                        Catatan kecil yang ingin selalu diingat ke mana pun langkah membawa pergi.
                    </p>
                </div>

                @php
                    $lessons = [
                        'Tidak apa-apa berjalan pelan, selama arahnya tetap jujur pada diri sendiri.',
                        'Kesehatan mental dan tidur yang cukup jauh lebih berharga daripada validasi siapa pun.',
                        'Lingkaran pertemanan yang kecil namun tulus jauh lebih menenangkan.',
                        'Belajar bilang "tidak" tanpa rasa bersalah adalah bentuk self-respect.',
                        'Orang tua juga sedang menjalani hidup untuk pertama kalinya; beri mereka ruang dan sabar.',
                        'Konsistensi kecil setiap hari mengalahkan semangat besar yang hanya sesaat.',
                        'Jangan membandingkan bab 1 hidupmu dengan bab 20 milik orang lain.',
                        'Menangis bukan tanda lemah, melainkan cara tubuh melepaskan beban.',
                        'Momen paling berharga sering kali terjadi tanpa rencana dan tanpa kamera.',
                        'Kegagalan hanya terasa menakutkan sebelum dicoba; setelahnya selalu ada pelajaran.',
                        'Uang bisa dicari lagi, tapi waktu bersama orang tersayang tidak pernah berulang.',
                        'Merayakan pencapaian kecil membuat perjalanan panjang terasa jauh lebih ringan.',
                        'Tidak semua orang harus mengerti pilihan hidupmu, dan itu wajar.',
                        'Berbaik hati pada diri sendiri saat keadaan tidak berjalan sesuai rencana.',
                        'Jurnal dan catatan kecil membantu merapikan pikiran yang berisik.',
                        'Kualitas istirahat menentukan kualitas keputusan yang kita ambil esok hari.',
                        'Bersyukur atas hal-hal biasa membuat hidup terasa cukup setiap hari.',
                        'Bertumbuh berarti berani melepaskan versi diri yang sudah tidak lagi sejalan.',
                        'Doa yang tulus dan usaha yang tenang selalu menemukan jalannya sendiri.',
                        'Usia 20 bukan garis akhir kedewasaan, melainkan halaman pertama yang baru dimulai.',
                    ];
                @endphp

                <ol class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($lessons as $index => $lesson)
                        <li class="flex items-start gap-4 rounded-2xl border border-sand bg-linen/70 p-4 transition hover:border-terracotta/70 hover:bg-linen">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-terracotta/25 font-serif text-sm font-semibold text-charcoal">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="pt-0.5 text-sm leading-relaxed text-charcoal sm:text-[15px]">
                                {{ $lesson }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <!-- F3. Interactive Guestbook & Time-Lock Mechanism -->
        <section id="guestbook" class="border-t border-sand/70 bg-linen/50 px-5 py-16 sm:px-8 sm:py-24">
            <div class="mx-auto max-w-5xl">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-terracotta-dark">Buku Tamu Digital</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-charcoal sm:text-4xl">
                        Tinggalkan Jejak di Kapsul Waktu
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-taupe sm:text-base">
                        Tulis ucapan ulang tahun, kenangan lucu, atau pesan rahasia yang baru akan kubuka saat ulang tahun ke-21 nanti.
                    </p>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start">
                    <!-- Guestbook Form -->
                    <div class="rounded-3xl border border-sand bg-cream p-6 shadow-sm sm:p-8 lg:col-span-5">
                        <h3 class="font-serif text-2xl font-semibold text-charcoal">Tulis Ucapan</h3>
                        <p class="mt-1 text-xs text-taupe">Semua pesan tersimpan hangat di kapsul waktu.</p>

                        <!-- Alert Banner (Success / Error) -->
                        @if (session('success'))
                            <div class="mt-4 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div id="form-alert" class="mt-4 hidden rounded-xl border px-4 py-3 text-sm" role="alert"></div>

                        <form id="guestbook-form" action="{{ route('birthday.store') }}" method="POST" class="mt-5 space-y-4">
                            @csrf

                            <div>
                                <label for="sender_name" class="block text-xs font-semibold uppercase tracking-wider text-taupe">
                                    Nama Pengirim <span class="text-terracotta-dark">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="sender_name"
                                    name="sender_name"
                                    maxlength="100"
                                    required
                                    value="{{ old('sender_name') }}"
                                    placeholder="Misal: Nadya Putri"
                                    class="mt-1.5 w-full rounded-xl border border-sand bg-cream px-4 py-2.5 text-sm text-charcoal placeholder:text-taupe/50 focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                                >
                                <p id="error-sender_name" class="mt-1 hidden text-xs text-red-600"></p>
                                @error('sender_name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="relation" class="block text-xs font-semibold uppercase tracking-wider text-taupe">
                                    Kenal Dari Mana? <span class="font-normal lowercase text-taupe/70">(opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="relation"
                                    name="relation"
                                    maxlength="50"
                                    value="{{ old('relation') }}"
                                    placeholder="Misal: Teman Kuliah, Bestie SMA"
                                    class="mt-1.5 w-full rounded-xl border border-sand bg-cream px-4 py-2.5 text-sm text-charcoal placeholder:text-taupe/50 focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                                >
                                <p id="error-relation" class="mt-1 hidden text-xs text-red-600"></p>
                                @error('relation')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-taupe">
                                        Ucapan / Pesan <span class="text-terracotta-dark">*</span>
                                    </label>
                                    <span id="char-count" class="text-[11px] text-taupe/70">0 / 1000</span>
                                </div>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    maxlength="1000"
                                    required
                                    placeholder="Tulis doa, pesan, atau kenangan favoritmu..."
                                    class="mt-1.5 w-full rounded-xl border border-sand bg-cream px-4 py-2.5 text-sm text-charcoal placeholder:text-taupe/50 focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-terracotta/30"
                                >{{ old('message') }}</textarea>
                                <p id="error-message" class="mt-1 hidden text-xs text-red-600"></p>
                                @error('message')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Time-Lock Checkbox -->
                            <label for="is_time_locked" class="flex cursor-pointer items-start gap-3 rounded-2xl border border-sand bg-linen/70 p-3.5 transition hover:border-terracotta/60">
                                <input
                                    type="checkbox"
                                    id="is_time_locked"
                                    name="is_time_locked"
                                    value="1"
                                    {{ old('is_time_locked') ? 'checked' : '' }}
                                    class="mt-0.5 h-4 w-4 rounded border-taupe/40 text-terracotta-dark focus:ring-terracotta"
                                >
                                <span class="text-xs leading-relaxed text-taupe">
                                    <strong class="block font-semibold text-charcoal">Kunci sebagai Time Capsule (Rahasia)</strong>
                                    Pesan tetap tersimpan, namun disembunyikan dari publik sampai kubuka di ulang tahun ke-21 nanti.
                                </span>
                            </label>

                            <!-- Dual Submit Buttons -->
                            <div class="space-y-2.5 pt-2">
                                <button
                                    type="button"
                                    id="btn-submit-gift"
                                    onclick="submitGuestbook('gift')"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-terracotta px-5 py-3 text-sm font-semibold text-charcoal shadow-sm transition hover:bg-terracotta-dark hover:text-cream disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                    </svg>
                                    <span>Kirim Ucapan &amp; Send Gift</span>
                                </button>

                                <button
                                    type="submit"
                                    id="btn-submit-only"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-sand bg-linen px-5 py-3 text-sm font-semibold text-charcoal transition hover:border-charcoal hover:bg-sand/70 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <span>Kirim Ucapan Saja</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Public Message Wall -->
                    <div class="lg:col-span-7">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="font-serif text-2xl font-semibold text-charcoal">Dinding Ucapan</h3>
                                <p class="text-xs text-taupe">
                                    Menampilkan <span id="message-count" class="font-semibold text-charcoal">{{ $messages->count() }}</span> ucapan publik terbaru
                                </p>
                            </div>
                            <button
                                type="button"
                                onclick="openGiftModal(false)"
                                class="inline-flex items-center gap-1.5 rounded-full border border-sand bg-cream px-4 py-2 text-xs font-semibold text-charcoal transition hover:border-terracotta hover:bg-terracotta/15"
                            >
                                Traktir Kopi via QRIS &rarr;
                            </button>
                        </div>

                        <div id="message-wall" class="mt-6 space-y-4">
                            @forelse ($messages as $msg)
                                <article class="rounded-2xl border border-sand bg-cream p-5 shadow-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="font-serif text-lg font-semibold text-charcoal">{{ $msg->sender_name }}</h4>
                                            @if ($msg->relation)
                                                <span class="rounded-full bg-sand/80 px-2.5 py-0.5 text-[11px] font-medium text-taupe">
                                                    {{ $msg->relation }}
                                                </span>
                                            @endif
                                        </div>
                                        <time class="text-xs text-taupe/80" datetime="{{ $msg->created_at?->toIso8601String() }}">
                                            {{ $msg->created_at?->diffForHumans() }}
                                        </time>
                                    </div>
                                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-charcoal/90">{{ $msg->message }}</p>
                                </article>
                            @empty
                                <div id="empty-wall-state" class="rounded-2xl border border-dashed border-sand bg-cream/60 p-10 text-center">
                                    <p class="font-serif text-lg text-charcoal">Belum ada ucapan publik.</p>
                                    <p class="mt-1 text-sm text-taupe">Jadilah yang pertama mengisi dinding kapsul waktu ini!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-sand bg-cream px-5 py-8 text-center text-xs text-taupe">
        <p class="font-serif text-sm text-charcoal">Chapter 20 &mdash; Digital Time Capsule</p>
        <p class="mt-1">Dibuat dengan hangat untuk merayakan usia ke-20.</p>
    </footer>

    <!-- F4. Digital Traktiran / QRIS Gift Modal -->
    <div
        id="qris-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-charcoal/60 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
        aria-labelledby="qris-modal-title"
    >
        <div class="relative w-full max-w-md rounded-3xl border border-sand bg-cream p-6 shadow-2xl sm:p-7">
            <button
                type="button"
                onclick="closeGiftModal()"
                aria-label="Tutup modal"
                class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-linen text-taupe transition hover:bg-sand hover:text-charcoal"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="text-center">
                <span class="inline-block rounded-full bg-terracotta/20 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-terracotta-dark">
                    Digital Traktiran
                </span>
                <h3 id="qris-modal-title" class="mt-2.5 font-serif text-2xl font-semibold text-charcoal">
                    Terima Kasih Banyak!
                </h3>
                <p class="mt-1.5 text-sm leading-relaxed text-taupe">
                    Doa dan ucapanmu saja sudah sangat berarti. Kalau mau titip kado atau traktiran kopi kecil, bisa scan QRIS di bawah ini ya!
                </p>

                <div class="mx-auto mt-5 max-w-[240px] overflow-hidden rounded-2xl border border-sand bg-white p-3 shadow-sm">
                    <img
                        src="{{ asset('images/qris.jpeg') }}?v={{ file_exists(public_path('images/qris.jpeg')) ? filemtime(public_path('images/qris.jpeg')) : time() }}"
                        alt="QRIS Chapter 20"
                        class="h-auto w-full rounded-xl object-contain"
                    >
                </div>

                <div class="mt-6 space-y-2.5">
                    <a
                        href="{{ asset('images/qris.jpeg') }}"
                        download="QRIS-Chapter-20.jpeg"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-charcoal px-5 py-3 text-sm font-semibold text-cream transition hover:bg-taupe"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/>
                        </svg>
                        Download Gambar QRIS
                    </a>

                    <a
                        href="https://wa.me/6281234567890?text={{ urlencode('Selamat ulang tahun ke-20! Aku baru saja mengisi kapsul waktu dan kirim kado kecil lewat QRIS 🎉') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-terracotta bg-terracotta/20 px-5 py-3 text-sm font-semibold text-charcoal transition hover:bg-terracotta hover:text-cream"
                    >
                        Konfirmasi via WhatsApp
                    </a>

                    <button
                        type="button"
                        onclick="closeGiftModal()"
                        class="inline-flex w-full items-center justify-center rounded-full px-5 py-2.5 text-xs font-semibold text-taupe transition hover:bg-linen hover:text-charcoal"
                    >
                        Tutup &amp; Lihat Dinding Ucapan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Vanilla JavaScript: Fetch API & Modal Controls -->
    <script>
        const form = document.getElementById('guestbook-form');
        const messageInput = document.getElementById('message');
        const charCountEl = document.getElementById('char-count');
        const formAlert = document.getElementById('form-alert');
        const btnSubmitGift = document.getElementById('btn-submit-gift');
        const btnSubmitOnly = document.getElementById('btn-submit-only');
        const qrisModal = document.getElementById('qris-modal');
        const messageWall = document.getElementById('message-wall');
        const messageCountEl = document.getElementById('message-count');

        let shouldReloadOnModalClose = false;

        if (messageInput && charCountEl) {
            const updateCounter = () => {
                charCountEl.textContent = `${messageInput.value.length} / 1000`;
            };
            messageInput.addEventListener('input', updateCounter);
            updateCounter();
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            submitGuestbook('only');
        });

        function clearValidationErrors() {
            ['sender_name', 'relation', 'message'].forEach((field) => {
                const el = document.getElementById(`error-${field}`);
                if (el) {
                    el.textContent = '';
                    el.classList.add('hidden');
                }
            });
            formAlert.classList.add('hidden');
            formAlert.textContent = '';
        }

        function showAlert(type, text) {
            formAlert.classList.remove(
                'hidden',
                'border-emerald-300', 'bg-emerald-50', 'text-emerald-800',
                'border-red-300', 'bg-red-50', 'text-red-800'
            );

            if (type === 'success') {
                formAlert.classList.add('border-emerald-300', 'bg-emerald-50', 'text-emerald-800');
            } else {
                formAlert.classList.add('border-red-300', 'bg-red-50', 'text-red-800');
            }
            formAlert.textContent = text;
        }

        function setLoading(isLoading) {
            btnSubmitGift.disabled = isLoading;
            btnSubmitOnly.disabled = isLoading;
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function prependMessageToWall(data) {
            const emptyState = document.getElementById('empty-wall-state');
            if (emptyState) {
                emptyState.remove();
            }

            const relationBadge = data.relation
                ? `<span class="rounded-full bg-sand/80 px-2.5 py-0.5 text-[11px] font-medium text-taupe">${escapeHtml(data.relation)}</span>`
                : '';

            const cardHtml = `
                <article class="rounded-2xl border border-terracotta/60 bg-cream p-5 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="font-serif text-lg font-semibold text-charcoal">${escapeHtml(data.sender_name)}</h4>
                            ${relationBadge}
                        </div>
                        <time class="text-xs text-taupe/80">${escapeHtml(data.created_at_human || 'Baru saja')}</time>
                    </div>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-charcoal/90">${escapeHtml(data.message)}</p>
                </article>
            `;

            messageWall.insertAdjacentHTML('afterbegin', cardHtml);

            if (messageCountEl) {
                const current = parseInt(messageCountEl.textContent, 10) || 0;
                messageCountEl.textContent = String(current + 1);
            }
        }

        async function submitGuestbook(mode) {
            clearValidationErrors();
            setLoading(true);

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const payload = {
                sender_name: document.getElementById('sender_name').value,
                relation: document.getElementById('relation').value,
                message: document.getElementById('message').value,
                is_time_locked: document.getElementById('is_time_locked').checked,
            };

            try {
                const response = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();

                if (!response.ok) {
                    if (response.status === 422 && result.errors) {
                        Object.entries(result.errors).forEach(([field, messages]) => {
                            const errEl = document.getElementById(`error-${field}`);
                            if (errEl && messages.length > 0) {
                                errEl.textContent = messages[0];
                                errEl.classList.remove('hidden');
                            }
                        });
                        showAlert('error', 'Mohon periksa kembali isian formulir kamu.');
                    } else {
                        showAlert('error', result.message || 'Terjadi kesalahan saat menyimpan ucapan.');
                    }
                    return;
                }

                form.reset();
                if (charCountEl) {
                    charCountEl.textContent = '0 / 1000';
                }

                showAlert('success', result.message || 'Ucapan berhasil dikirim!');

                if (mode === 'gift') {
                    openGiftModal(true);
                } else if (result.data && !result.data.is_time_locked) {
                    prependMessageToWall(result.data);
                }
            } catch (error) {
                showAlert('error', 'Gagal terhubung ke server. Silakan coba lagi.');
            } finally {
                setLoading(false);
            }
        }

        function openGiftModal(reloadOnClose = false) {
            shouldReloadOnModalClose = reloadOnClose;
            qrisModal.classList.remove('hidden');
            qrisModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeGiftModal() {
            qrisModal.classList.add('hidden');
            qrisModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');

            if (shouldReloadOnModalClose) {
                window.location.reload();
            }
        }

        qrisModal.addEventListener('click', function (event) {
            if (event.target === qrisModal) {
                closeGiftModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !qrisModal.classList.contains('hidden')) {
                closeGiftModal();
            }
        });

        // Milestone Photo Slider / Carousel Logic
        (function initMilestoneSlider() {
            const slider = document.getElementById('milestone-slider');
            const prevBtn = document.getElementById('slider-prev');
            const nextBtn = document.getElementById('slider-next');
            const counterEl = document.getElementById('slider-counter');
            const dotsContainer = document.getElementById('slider-dots');

            if (!slider || !prevBtn || !nextBtn || !counterEl || !dotsContainer) {
                return;
            }

            const slides = Array.from(slider.querySelectorAll('[data-slide-index]'));
            const dots = Array.from(dotsContainer.querySelectorAll('[data-dot-index]'));
            const totalSlides = slides.length;
            let activeIndex = 0;
            let scrollRaf = null;

            function getSlideStep() {
                if (slides.length < 2) {
                    return slides[0] ? slides[0].offsetWidth : 300;
                }
                return slides[1].offsetLeft - slides[0].offsetLeft;
            }

            function updateUI(index) {
                activeIndex = Math.max(0, Math.min(index, totalSlides - 1));
                counterEl.textContent = `${activeIndex + 1} / ${totalSlides}`;

                dots.forEach((dot, i) => {
                    if (i === activeIndex) {
                        dot.classList.remove('w-2.5', 'bg-sand', 'hover:bg-terracotta/70');
                        dot.classList.add('w-6', 'bg-terracotta-dark');
                    } else {
                        dot.classList.remove('w-6', 'bg-terracotta-dark');
                        dot.classList.add('w-2.5', 'bg-sand', 'hover:bg-terracotta/70');
                    }
                });

                const maxScroll = slider.scrollWidth - slider.clientWidth;
                prevBtn.disabled = slider.scrollLeft <= 4;
                nextBtn.disabled = slider.scrollLeft >= maxScroll - 4;
            }

            function goToSlide(index) {
                const clamped = Math.max(0, Math.min(index, totalSlides - 1));
                const target = slides[clamped];
                if (target) {
                    slider.scrollTo({
                        left: target.offsetLeft - slider.offsetLeft,
                        behavior: 'smooth',
                    });
                    updateUI(clamped);
                }
            }

            prevBtn.addEventListener('click', () => {
                const step = getSlideStep();
                slider.scrollBy({ left: -step, behavior: 'smooth' });
            });

            nextBtn.addEventListener('click', () => {
                const step = getSlideStep();
                slider.scrollBy({ left: step, behavior: 'smooth' });
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.getAttribute('data-dot-index'), 10);
                    if (!Number.isNaN(idx)) {
                        goToSlide(idx);
                    }
                });
            });

            slider.addEventListener('scroll', () => {
                if (scrollRaf) {
                    cancelAnimationFrame(scrollRaf);
                }
                scrollRaf = requestAnimationFrame(() => {
                    const step = getSlideStep();
                    const current = step > 0 ? Math.round(slider.scrollLeft / step) : 0;
                    updateUI(current);
                });
            }, { passive: true });

            window.addEventListener('resize', () => updateUI(activeIndex));
            updateUI(0);
        })();
    </script>
</body>
</html>
