<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        {{ $setting->app_name }}
        @if($setting->village_name)
        | {{ $setting->village_name }}
        @endif
    </title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0ea5e9",
                        "primary-dark": "#0284c7",
                        "secondary": "#6366f1",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1e293b",
                    },
                    fontFamily: {
                        "display": ["Public Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.375rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "2xl": "1.5rem",
                        "full": "9999px"
                    },
                    boxShadow: {
                        'glow': '0 0 20px -5px rgba(14, 165, 233, 0.3)',
                        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                    }
                },
            },
        }

    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

    </style>
</head>

<body
    class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased overflow-x-hidden transition-colors duration-300">
    <div class="relative flex min-h-screen flex-col">
        <header
            class="sticky top-0 z-50 w-full border-b border-slate-200/80 dark:border-slate-800/80 bg-white/90 dark:bg-background-dark/90 backdrop-blur-xl transition-all">
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <!-- Logo Dinamis -->
                    @if($setting->logo)
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-white shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700 transition-transform group-hover:scale-105">
                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo {{ $setting->village_name }}"
                            class="w-full h-full object-contain">
                    </div>
                    @else
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-gradient-to-tr from-primary to-secondary text-white shadow-lg shadow-primary/20 transition-transform group-hover:scale-105">
                        <span class="material-symbols-outlined text-2xl">account_balance</span>
                    </div>
                    @endif

                    <!-- Nama Aplikasi & Tagline Dinamis -->
                    <div class="flex flex-col">
                        <span class="text-xl font-bold tracking-tight text-slate-900 dark:text-white leading-none">
                            {{ $setting->app_name }}
                        </span>
                        @if($setting->tagline)
                        <span class="text-[0.65rem] font-medium text-slate-500 uppercase tracking-widest mt-1">
                            {{ $setting->tagline }}
                        </span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}"
                        class="group relative inline-flex h-11 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-r from-primary to-primary-dark px-7 text-sm font-bold text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:shadow-primary/30 hover:-translate-y-0.5 active:translate-y-0 active:scale-98">

                        <!-- Background Shine Effect (halus saat hover) -->
                        <span
                            class="absolute inset-0 translate-x-full bg-white/20 skew-x-12 transition-transform duration-700 group-hover:translate-x-0"></span>

                        <!-- Icon + Text -->
                        <span class="relative z-10 mr-2.5 flex items-center">
                            <span
                                class="material-symbols-outlined text-[1.35rem] transition-transform group-hover:scale-110">login</span>
                        </span>
                        <span class="relative z-10">Login</span>

                        <!-- Ring Pulse saat hover -->
                        <span
                            class="absolute inset-0 -z-10 rounded-xl ring-4 ring-primary/30 opacity-0 transition-opacity duration-500 group-hover:opacity-100"></span>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-grow">
            <!-- Hero Section -->
            <section class="relative overflow-hidden pt-12 pb-20 sm:pt-24 sm:pb-32">
                <div
                    class="absolute top-0 right-0 -z-10 w-1/2 h-full bg-gradient-to-l from-primary/5 to-transparent blur-3xl opacity-50">
                </div>
                <div
                    class="absolute bottom-0 left-0 -z-10 w-1/2 h-1/2 bg-gradient-to-t from-secondary/5 to-transparent blur-3xl opacity-50">
                </div>

                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid gap-16 lg:grid-cols-2 lg:gap-12 items-center">
                        <div class="flex flex-col items-start gap-8 text-left">
                            <!-- Badge Tahun Anggaran -->
                            <div
                                class="inline-flex items-center rounded-full border border-primary/20 bg-primary/5 px-4 py-1.5 text-sm font-semibold text-primary dark:border-primary/30 dark:bg-primary/10 dark:text-sky-300 shadow-sm backdrop-blur-sm">
                                <span class="relative flex h-2.5 w-2.5 mr-2.5">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-primary"></span>
                                </span>
                                Anggaran Aktif: TA {{ $currentYear }}
                            </div>

                            <!-- Judul Hero Dinamis -->
                            <h1
                                class="text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-6xl lg:text-7xl leading-[1.1]">
                                {{ $setting->app_name }} <br />
                                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">
                                    {{ $setting->village_name }}
                                </span>
                            </h1>

                            <!-- Deskripsi Dinamis -->
                            <p class="max-w-xl text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                                Platform transparansi keuangan desa yang akuntabel. Pantau realisasi APBDes secara
                                real-time demi kemajuan pembangunan
                                <strong>{{ $setting->village_name }}</strong> yang terbuka dan partisipatif.
                            </p>

                            <!-- Tombol Aksi -->
                            <div class="flex flex-wrap gap-4 w-full sm:w-auto mt-2">
                                <a href="#ringkasan"
                                    class="flex h-14 w-full sm:w-auto min-w-[200px] items-center justify-center rounded-xl bg-gradient-to-r from-primary to-secondary px-8 text-base font-bold text-white shadow-xl shadow-primary/25 transition-all hover:shadow-primary/40 hover:-translate-y-1 active:translate-y-0 active:scale-[0.98]">
                                    <span class="material-symbols-outlined mr-2.5">analytics</span>
                                    Lihat Keuangan Desa
                                </a>
                                <button
                                    class="flex h-14 w-full sm:w-auto min-w-[160px] items-center justify-center rounded-xl border-2 border-slate-200 bg-transparent px-8 text-base font-bold text-slate-700 dark:text-slate-200 dark:border-slate-700 transition-all hover:bg-slate-50 dark:hover:bg-slate-800 hover:border-slate-300 dark:hover:border-slate-600 active:scale-[0.98]">
                                    Pelajari Lebih Lanjut
                                </button>
                            </div>

                            <!-- Badge Fitur -->
                            <div
                                class="flex items-center gap-6 text-sm font-medium text-slate-500 dark:text-slate-400 pt-4 border-t border-slate-200 dark:border-slate-800 w-full">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="material-symbols-outlined text-green-500 text-[1.25rem]">verified_user</span>
                                    <span>Data Terverifikasi</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-blue-500 text-[1.25rem]">sync</span>
                                    <span>Update Berkala</span>
                                </div>
                            </div>
                        </div>

                        <!-- Gambar Ilustrasi Hero (tetap statis, bisa diganti nanti dengan foto desa) -->
                        <div class="relative w-full lg:h-full flex justify-center lg:justify-end">
                            <div class="relative w-full max-w-lg perspective-1000 group">
                                <div
                                    class="absolute -inset-1 bg-gradient-to-r from-primary to-secondary rounded-3xl blur opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt">
                                </div>
                                <div
                                    class="relative aspect-[4/3] w-full rounded-2xl overflow-hidden shadow-2xl ring-1 ring-slate-900/5 dark:ring-white/10 bg-slate-200 dark:bg-slate-800 transform transition-transform duration-500 hover:rotate-1 hover:scale-[1.01]">
                                    <div class="absolute inset-0 bg-cover bg-center"
                                        style="background-image: url('https://www.mdpi.com/sustainability/sustainability-15-16706/article_deploy/html/images/sustainability-15-16706-g002.png');">
                                        <div
                                            class="absolute inset-0 bg-slate-900/20 dark:bg-slate-900/40 backdrop-contrast-125">
                                        </div>
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent">
                                        </div>
                                    </div>
                                    <div
                                        class="absolute bottom-6 left-6 right-6 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-xl p-4 shadow-lg border border-white/20">
                                        <div class="flex justify-between items-center mb-2">
                                            <span
                                                class="text-xs font-bold uppercase tracking-wider text-slate-500">Total
                                                Realisasi</span>
                                            <span
                                                class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900/40 px-2 py-0.5 text-xs font-bold text-green-700 dark:text-green-400">+12.5%
                                                YoY</span>
                                        </div>
                                        <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2 mb-2">
                                            <div class="bg-gradient-to-r from-primary to-secondary h-2 rounded-full"
                                                style="width: 78%"></div>
                                        </div>
                                        <div
                                            class="flex justify-between text-xs font-medium text-slate-600 dark:text-slate-300">
                                            <span>Jan</span><span>Jun</span><span>Des</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Keuangan -->
                <section id="ringkasan" class="bg-white dark:bg-slate-900 py-20 relative z-10">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="mb-12 text-center sm:text-left">
                            <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Ringkasan Keuangan Desa</h2>
                            <p class="mt-2 text-lg text-slate-600 dark:text-slate-400 max-w-2xl">Ikhtisar transparansi
                                realisasi APBDes Tahun Anggaran {{ $currentYear }} yang dapat dipertanggungjawabkan.</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div
                                class="group relative overflow-hidden rounded-2xl bg-gradient-to-b from-slate-50 to-white dark:from-slate-800 dark:to-slate-800/50 p-1 shadow-sm hover:shadow-glow transition-all duration-300">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                                <div
                                    class="relative h-full rounded-xl bg-white dark:bg-slate-900 p-6 flex flex-col border border-slate-100 dark:border-slate-700/50">
                                    <div class="flex items-center justify-between mb-6">
                                        <div
                                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 dark:bg-green-500/20 text-green-600 dark:text-green-400 group-hover:scale-110 transition-transform">
                                            <span class="material-symbols-outlined">payments</span>
                                        </div>
                                        <span
                                            class="flex items-center text-xs font-bold text-green-600 bg-green-50 dark:bg-green-900/30 px-2 py-1 rounded-full">
                                            <span class="material-symbols-outlined text-sm mr-1">arrow_upward</span>
                                            {{ number_format($incomePercentage, 1) }}%
                                        </span>
                                    </div>
                                    <h3
                                        class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Total Pendapatan</h3>
                                    <p
                                        class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                        {{ $totalIncomeFormatted }}</p>
                                    <div class="mt-auto pt-4">
                                        <div
                                            class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-green-500 h-1.5 rounded-full"
                                                style="width: {{ $incomePercentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="group relative overflow-hidden rounded-2xl bg-gradient-to-b from-slate-50 to-white dark:from-slate-800 dark:to-slate-800/50 p-1 shadow-sm hover:shadow-glow transition-all duration-300">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                                <div
                                    class="relative h-full rounded-xl bg-white dark:bg-slate-900 p-6 flex flex-col border border-slate-100 dark:border-slate-700/50">
                                    <div class="flex items-center justify-between mb-6">
                                        <div
                                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
                                            <span class="material-symbols-outlined">shopping_cart</span>
                                        </div>
                                        <span
                                            class="flex items-center text-xs font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2 py-1 rounded-full">
                                            <span class="material-symbols-outlined text-sm mr-1">analytics</span>
                                            {{ number_format($expensePercentage, 1) }}%
                                        </span>
                                    </div>
                                    <h3
                                        class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Total Belanja</h3>
                                    <p
                                        class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                        {{ $totalExpenseFormatted }}</p>
                                    <div class="mt-auto pt-4">
                                        <div
                                            class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-blue-500 h-1.5 rounded-full"
                                                style="width: {{ $expensePercentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="group relative overflow-hidden rounded-2xl bg-gradient-to-b from-slate-50 to-white dark:from-slate-800 dark:to-slate-800/50 p-1 shadow-sm hover:shadow-glow transition-all duration-300">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                                <div
                                    class="relative h-full rounded-xl bg-white dark:bg-slate-900 p-6 flex flex-col border border-slate-100 dark:border-slate-700/50">
                                    <div class="flex items-center justify-between mb-6">
                                        <div
                                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
                                            <span class="material-symbols-outlined">account_balance_wallet</span>
                                        </div>
                                        <span
                                            class="flex items-center text-xs font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-full">Sisa
                                            Lebih</span>
                                    </div>
                                    <h3
                                        class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Sisa Anggaran</h3>
                                    <p
                                        class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                        {{ $saldoFormatted }}</p>
                                    <div class="mt-auto pt-4">
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Saldo kas efektif yang
                                            tersedia saat ini.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Grafik Bulanan -->
                <section class="bg-background-light dark:bg-slate-950 pb-16 pt-8">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-col sm:flex-row items-center justify-between mb-8 gap-4">
                            <div class="text-center sm:text-left">
                                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Grafik Realisasi Keuangan
                                </h2>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Tren Pendapatan vs Belanja
                                    (Bulanan)</p>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 rounded-2xl p-6 sm:p-8 shadow-card border border-slate-200 dark:border-slate-800">
                            <div
                                class="flex flex-wrap items-center justify-end gap-6 mb-8 text-xs font-semibold uppercase tracking-wide">
                                <div class="flex items-center gap-2"><span
                                        class="w-3 h-3 rounded-full bg-green-500"></span><span
                                        class="text-slate-600 dark:text-slate-300">Pendapatan</span></div>
                                <div class="flex items-center gap-2"><span
                                        class="w-3 h-3 rounded-full bg-blue-500"></span><span
                                        class="text-slate-600 dark:text-slate-300">Belanja</span></div>
                            </div>
                            <div class="relative h-80 w-full select-none">
                                <div
                                    class="absolute inset-0 flex items-end justify-between px-2 sm:px-8 pb-0 z-10 pt-6">
                                    @php $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep',
                                    'Okt',
                                    'Nov', 'Des']; @endphp
                                    @foreach($months as $index => $month)
                                    <div class="flex flex-col items-center justify-end h-full flex-1 gap-2">
                                        <div class="flex items-end justify-center gap-1 sm:gap-2 h-full w-full">
                                            <div class="w-2 sm:w-5 bg-green-500 rounded-t-sm transition-all duration-500 hover:bg-green-400 hover:scale-y-105 origin-bottom"
                                                style="height: {{ $incomePercentages[$index] }}%"></div>
                                            <div class="w-2 sm:w-5 bg-blue-500 rounded-t-sm transition-all duration-500 hover:bg-blue-400 hover:scale-y-105 origin-bottom"
                                                style="height: {{ $expensePercentages[$index] }}%"></div>
                                        </div>
                                        <span
                                            class="text-[10px] sm:text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">{{ $month }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Pengumuman -->
                <section class="bg-white dark:bg-slate-900 py-16 border-t border-slate-100 dark:border-slate-800">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                            <div>
                                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Pengumuman Terbaru</h2>
                                <p class="mt-2 text-slate-600 dark:text-slate-400">Berita resmi dan agenda kegiatan desa
                                </p>
                            </div>
                        </div>
                        <div class="grid gap-6">
                            @foreach($announcements as $ann)
                            <div
                                class="group relative flex flex-col gap-6 sm:flex-row items-center sm:items-start bg-background-light dark:bg-slate-800/50 p-6 rounded-2xl hover:bg-white dark:hover:bg-slate-800 hover:shadow-lg transition-all border border-transparent hover:border-slate-200 dark:hover:border-slate-700">
                                <div class="flex-shrink-0">
                                    <div
                                        class="flex flex-col items-center justify-center w-20 h-20 rounded-2xl bg-white dark:bg-slate-700 text-slate-800 dark:text-white font-bold shadow-sm border border-slate-100 dark:border-slate-600">
                                        <span
                                            class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $ann->month }}</span>
                                        <span class="text-3xl">{{ $ann->day }}</span>
                                    </div>
                                </div>
                                <div class="flex-1 text-center sm:text-left">
                                    <div class="flex items-center justify-center sm:justify-start gap-3 mb-2">
                                        <span
                                            class="inline-flex items-center rounded-md bg-blue-100 dark:bg-blue-900/30 px-2.5 py-0.5 text-xs font-bold text-blue-700 dark:text-blue-300">
                                            {{ $ann->category ?? 'Pengumuman' }}
                                        </span>
                                    </div>
                                    <h3
                                        class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                                        <a href="#"><span class="absolute inset-0"></span>{{ $ann->title }}</a>
                                    </h3>
                                    <p class="mt-2 text-slate-600 dark:text-slate-400 line-clamp-2">
                                        {{ $ann->excerpt ?? Str::limit(strip_tags($ann->content), 150) }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0 self-center">
                                    <span
                                        class="material-symbols-outlined text-slate-300 group-hover:text-primary group-hover:translate-x-1 transition-all">chevron_right</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- CTA Login Warga -->
                <section class="bg-gradient-to-br from-primary to-secondary relative overflow-hidden py-16">
                    <div
                        class="absolute inset-0 bg-white/5 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] mix-blend-overlay opacity-20">
                    </div>
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                        <div class="max-w-3xl mx-auto">
                            <span
                                class="inline-block py-1 px-3 rounded-full bg-white/20 text-white text-xs font-bold mb-4 border border-white/20 backdrop-blur-sm">Akses
                                Khusus Warga</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-6">Akses Detail Transaksi Desa
                            </h2>
                            <p class="text-blue-50 text-lg mb-10 leading-relaxed font-medium">Detail transaksi dapat
                                diakses
                                oleh warga desa setelah login.</p>
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center justify-center h-14 px-8 font-bold text-primary bg-white rounded-xl shadow-xl hover:bg-slate-50 hover:scale-105 transition-all active:scale-95 group">
                                <span
                                    class="material-symbols-outlined mr-2 group-hover:rotate-12 transition-transform">person</span>
                                Login Warga
                            </a>
                        </div>
                    </div>
                </section>

                <!-- Informasi Desa -->
                <section
                    class="bg-background-light dark:bg-slate-950 py-20 border-t border-slate-200 dark:border-slate-800">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-col lg:flex-row items-start justify-between gap-12">
                            <!-- Deskripsi Kiri -->
                            <div class="w-full lg:w-1/3">
                                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Informasi Singkat
                                    Desa
                                </h2>
                                <div class="h-1.5 w-24 bg-gradient-to-r from-primary to-secondary rounded-full mb-6">
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed">
                                    Pusat informasi administratif dan kontak layanan resmi Pemerintah
                                    <strong>{{ $setting->village_name }}</strong>.
                                    Kami siap melayani seluruh kebutuhan warga dengan transparansi dan akuntabilitas.
                                </p>
                            </div>

                            <!-- Grid Informasi Kanan -->
                            <div class="w-full lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nama Desa -->
                                <div
                                    class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400">
                                        <span class="material-symbols-outlined">location_city</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">Nama Desa</h3>
                                        <p class="text-slate-600 dark:text-slate-400 mt-1">{{ $setting->village_name }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Kecamatan -->
                                <div
                                    class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400">
                                        <span class="material-symbols-outlined">map</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">Kecamatan</h3>
                                        <p class="text-slate-600 dark:text-slate-400 mt-1">
                                            {{ $setting->district ?? '—' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Tahun Anggaran -->
                                <div
                                    class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-xl bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400">
                                        <span class="material-symbols-outlined">event_available</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">Tahun Anggaran</h3>
                                        <p class="text-slate-600 dark:text-slate-400 mt-1">{{ $currentYear }}</p>
                                    </div>
                                </div>

                                <!-- Kontak Kantor (Telepon) -->
                                <div
                                    class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-xl bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400">
                                        <span class="material-symbols-outlined">phone</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">Kontak Kantor</h3>
                                        <p class="text-slate-600 dark:text-slate-400 mt-1">
                                            @if($setting->phone)
                                            +62 {{ $setting->phone }}
                                            @else
                                            —
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <!-- Alamat Desa (jika ada) - Span 2 kolom di mobile -->
                                @if($setting->address)
                                <div
                                    class="flex items-start gap-4 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow md:col-span-2">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400">
                                        <span class="material-symbols-outlined">place</span>
                                    </div>
                                    <div>
                                        <h3 class="font-bold">Alamat Kantor Desa</h3>
                                        <p class="text-slate-600 dark:text-slate-400 mt-1">{{ $setting->address }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
        </main>

        <footer class="bg-white dark:bg-background-dark border-t border-slate-200 dark:border-slate-800 pt-16 pb-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <!-- Kolom 1: Logo & Deskripsi Aplikasi -->
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <!-- Logo Dinamis (sama seperti di header) -->
                            @if($setting->logo)
                            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo {{ $setting->village_name }}"
                                class="w-9 h-9 object-contain rounded-lg">
                            @else
                            <div class="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                <span class="material-symbols-outlined text-xl">account_balance</span>
                            </div>
                            @endif
                            <span
                                class="text-xl font-bold text-slate-900 dark:text-white">{{ $setting->app_name }}</span>
                        </div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Sistem Informasi Keuangan {{ $setting->village_name }} yang transparan, akuntabel, dan
                            partisipatif untuk kemajuan bersama.
                        </p>
                    </div>

                    <!-- Kolom 2: Tautan Cepat (tetap sama, karena menu umum) -->
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white mb-4">Tautan Cepat</h3>
                        <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                            <li><a class="hover:text-primary transition-colors" href="#">Beranda</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">APBDes</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Realisasi</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Pengumuman</a></li>
                        </ul>
                    </div>

                    <!-- Kolom 3: Layanan -->
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white mb-4">Layanan</h3>
                        <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                            <li><a class="hover:text-primary transition-colors" href="{{ route('login') }}">Login
                                    Warga</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Pengaduan</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#">Permohonan Informasi</a></li>
                        </ul>
                    </div>

                    <!-- Kolom 4: Sosial Media (tetap sama, karena link belum ada di setting) -->
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white mb-4">Sosial Media</h3>
                        <div class="flex gap-4">
                            <a class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 hover:bg-primary hover:text-white transition-all"
                                href="#" target="_blank" aria-label="Facebook">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path clip-rule="evenodd"
                                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                        fill-rule="evenodd"></path>
                                </svg>
                            </a>
                            <a class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 hover:bg-primary hover:text-white transition-all"
                                href="#" target="_blank" aria-label="Twitter">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Copyright -->
                <div
                    class="border-t border-slate-100 dark:border-slate-800 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-slate-400 text-center sm:text-left">
                        © {{ $currentYear }} Pemerintah {{ $setting->village_name }}. All rights reserved.
                    </p>
                    <div class="flex gap-6 text-sm text-slate-400">
                        <a class="hover:text-slate-600 dark:hover:text-slate-200" href="#">Kebijakan Privasi</a>
                        <a class="hover:text-slate-600 dark:hover:text-slate-200" href="#">Syarat &amp; Ketentuan</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
