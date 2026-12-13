<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DompetKu — Pencatatan Keuangan Mandiri</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        };
    </script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- Inisialisasi Tema Sebelum Render untuk Menghindari Kedipan (FOUC) -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('dompetku_theme_v1');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {
                // Abaikan jika localStorage tidak tersedia
            }
        })();
    </script>
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased transition-colors duration-200 min-h-screen flex flex-col">

    <!-- Navbar / Header -->
    <header class="sticky top-0 z-30 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <!-- Brand -->
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3" />
                    </svg>
                </div>
                <div class="truncate">
                    <h1 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white leading-tight">DompetKu</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 hidden sm:block">Pencatatan Keuangan Mandiri</p>
                </div>
            </div>

            <!-- Tombol Aksi Header -->
            <div class="flex items-center gap-2">
                <!-- Tombol Sedekah -->
                <button id="btnSedekah" type="button" title="Lihat Nominal Sedekah (5% Pemasukan)"
                    class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-amber-50 hover:bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:hover:bg-amber-900/60 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/60 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <span>Sedekah</span>
                    <span id="sedekahBadge" class="hidden w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                </button>

                <!-- Lihat Tabungan -->
                <button id="btnViewSavings" type="button" title="Lihat Nominal Tabungan"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-blue-50 hover:bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:hover:bg-blue-900/60 dark:text-blue-300 border border-blue-200/70 dark:border-blue-800/60 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                    </svg>
                    <span>Lihat Tabungan</span>
                </button>

                <!-- Export CSV -->
                <button id="btnExportCsv" type="button" title="Export ke CSV (Excel)"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span class="hidden sm:inline">Export CSV</span>
                </button>

                <!-- Reset Data -->
                <button id="btnResetData" type="button" title="Reset Semua Data"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-medium bg-rose-50 hover:bg-rose-100 text-rose-600 dark:bg-rose-950/50 dark:hover:bg-rose-900/60 dark:text-rose-400 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    <span class="hidden md:inline">Reset</span>
                </button>

                <!-- Toggle Dark / Light Mode -->
                <button id="btnThemeToggle" type="button" aria-label="Ubah Tema Gelap/Terang" title="Ubah Tema Gelap/Terang"
                    class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-amber-400 transition-colors cursor-pointer">
                    <!-- Ikon Matahari (Tampil saat Dark Mode) -->
                    <svg id="iconSun" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                    <!-- Ikon Bulan (Tampil saat Light Mode) -->
                    <svg id="iconMoon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <!-- 1. Dashboard Ringkasan -->
        <section aria-label="Ringkasan Keuangan" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Kartu Total Saldo -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 dark:from-emerald-950 dark:to-slate-900 text-white p-5 shadow-lg border border-slate-800 dark:border-emerald-800/40">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-300">Total Saldo Saat Ini</span>
                    <div class="p-2 rounded-xl bg-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p id="summaryBalance" class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight truncate">Rp 0</p>
                <p class="mt-1.5 text-xs text-slate-400">Akumulasi seluruh pemasukan &amp; pengeluaran</p>
            </div>

            <!-- Kartu Pemasukan Bulan Ini -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Pemasukan (<span class="current-month-label">Bulan Ini</span>)</span>
                    <div class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </div>
                </div>
                <p id="summaryIncome" class="mt-3 text-2xl sm:text-3xl font-bold text-emerald-600 dark:text-emerald-400 truncate">Rp 0</p>
                <p id="summaryIncomeCount" class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">0 transaksi bulan ini</p>
            </div>

            <!-- Kartu Pengeluaran Bulan Ini -->
            <div class="rounded-2xl bg-white dark:bg-slate-900 p-5 shadow-sm border border-slate-200 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Pengeluaran (<span class="current-month-label">Bulan Ini</span>)</span>
                    <div class="p-2 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.286-4.286a11.948 11.948 0 014.306 6.43l.776 2.898m0 0l3.182-5.511m-3.182 5.51l-5.511-3.181" />
                        </svg>
                    </div>
                </div>
                <p id="summaryExpense" class="mt-3 text-2xl sm:text-3xl font-bold text-rose-600 dark:text-rose-400 truncate">Rp 0</p>
                <p id="summaryExpenseCount" class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">0 transaksi bulan ini</p>
            </div>
        </section>

        <!-- Grid Utama: Form di Kiri, Grafik & Riwayat di Kanan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- 2. Form Tambah Transaksi -->
            <section aria-label="Tambah Transaksi" class="lg:col-span-4 rounded-2xl bg-white dark:bg-slate-900 p-5 sm:p-6 shadow-sm border border-slate-200 dark:border-slate-800 lg:sticky lg:top-20">
                <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-4">
                    <span class="w-2 h-6 rounded-full bg-emerald-500"></span>
                    Tambah Transaksi
                </h2>

                <form id="transactionForm" novalidate class="space-y-4">
                    <!-- Pilihan Jenis (Pengeluaran / Pemasukan) -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Jenis Transaksi</label>
                        <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-slate-100 dark:bg-slate-800">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="expense" class="peer sr-only" checked>
                                <div class="text-center py-2.5 px-3 rounded-lg text-sm font-semibold text-slate-600 dark:text-slate-300 peer-checked:bg-white dark:peer-checked:bg-slate-700 peer-checked:text-rose-600 dark:peer-checked:text-rose-400 peer-checked:shadow-sm transition-all">
                                    Pengeluaran
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="income" class="peer sr-only">
                                <div class="text-center py-2.5 px-3 rounded-lg text-sm font-semibold text-slate-600 dark:text-slate-300 peer-checked:bg-white dark:peer-checked:bg-slate-700 peer-checked:text-emerald-600 dark:peer-checked:text-emerald-400 peer-checked:shadow-sm transition-all">
                                    Pemasukan
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label for="inputDate" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Tanggal</label>
                        <input type="date" id="inputDate" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-shadow">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="inputCategory" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Kategori</label>
                        <select id="inputCategory" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-shadow">
                            <!-- Opsi diisi dinamis melalui JS sesuai Jenis -->
                        </select>
                    </div>

                    <!-- Nominal -->
                    <div>
                        <label for="inputAmount" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Nominal (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                            <input type="number" id="inputAmount" min="1" step="any" placeholder="0" required
                                class="w-full pl-11 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm font-semibold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-shadow">
                        </div>
                        <p id="amountError" class="hidden mt-1.5 text-xs font-medium text-rose-500">Nominal wajib diisi dan harus lebih dari 0.</p>
                    </div>

                    <!-- Catatan Singkat -->
                    <div>
                        <label for="inputNote" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Catatan Singkat</label>
                        <input type="text" id="inputNote" maxlength="100" placeholder="Contoh: Makan siang, Gaji bulanan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-shadow">
                    </div>

                    <!-- Tombol Simpan -->
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-semibold text-sm shadow-md shadow-emerald-600/20 transition-all cursor-pointer flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Simpan Transaksi
                    </button>
                </form>
            </section>

            <!-- Kolom Kanan: Grafik & Riwayat -->
            <div class="lg:col-span-8 space-y-6">

                <!-- 3. Grafik Visualisasi -->
                <section aria-label="Visualisasi Grafik" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Donut Chart: Pengeluaran per Kategori -->
                    <div class="rounded-2xl bg-white dark:bg-slate-900 p-5 shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pengeluaran per Kategori</h3>
                                <p id="donutSubtitle" class="text-xs text-slate-500 dark:text-slate-400">Persentase sesuai filter bulan</p>
                            </div>
                        </div>
                        <div class="relative flex-1 min-h-[240px] flex items-center justify-center">
                            <canvas id="expenseDonutChart"></canvas>
                            <div id="donutEmptyState" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center p-4">
                                <span class="text-3xl mb-2">📊</span>
                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Belum ada data pengeluaran pada periode ini.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bar Chart: Pemasukan vs Pengeluaran -->
                    <div class="rounded-2xl bg-white dark:bg-slate-900 p-5 shadow-sm border border-slate-200 dark:border-slate-800 flex flex-col">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pemasukan vs Pengeluaran</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Perbandingan 6 bulan terakhir</p>
                            </div>
                        </div>
                        <div class="relative flex-1 min-h-[240px] flex items-center justify-center">
                            <canvas id="comparisonBarChart"></canvas>
                        </div>
                    </div>
                </section>

                <!-- 4. Riwayat Transaksi -->
                <section aria-label="Riwayat Transaksi" class="rounded-2xl bg-white dark:bg-slate-900 p-5 sm:p-6 shadow-sm border border-slate-200 dark:border-slate-800">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="w-2 h-6 rounded-full bg-indigo-500"></span>
                            Riwayat Transaksi
                            <span id="filteredCountBadge" class="ml-1 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">0</span>
                        </h2>
                    </div>

                    <!-- Bar Pencarian & Filter -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 mb-5">
                        <!-- Search -->
                        <div class="sm:col-span-5 relative">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input type="text" id="filterSearch" placeholder="Cari catatan atau kategori..."
                                class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Filter Bulan -->
                        <div class="sm:col-span-4 flex gap-1.5">
                            <input type="month" id="filterMonth" title="Filter berdasarkan bulan"
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <button id="btnClearMonth" type="button" title="Tampilkan Semua Bulan"
                                class="px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 hover:bg-slate-100 dark:bg-slate-800/80 dark:hover:bg-slate-700 text-xs font-medium text-slate-600 dark:text-slate-300 shrink-0 transition-colors cursor-pointer">
                                Semua
                            </button>
                        </div>

                        <!-- Filter Jenis -->
                        <div class="sm:col-span-3">
                            <select id="filterType" aria-label="Filter jenis transaksi"
                                class="w-full px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="all">Semua Jenis</option>
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
                            </select>
                        </div>
                    </div>

                    <!-- Daftar Transaksi -->
                    <div id="transactionList" class="space-y-2.5">
                        <!-- Diisi dinamis oleh JS -->
                    </div>

                    <!-- State Kosong -->
                    <div id="emptyListState" class="hidden py-10 px-4 text-center rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800">
                        <div class="text-4xl mb-2">🧾</div>
                        <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Belum ada transaksi ditemukan</h3>
                        <p id="emptyListSubtitle" class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">
                            Mulai catat pemasukan atau pengeluaran Anda melalui form di samping, atau muat data contoh untuk mencoba.
                        </p>
                        <button id="btnLoadSample" type="button"
                            class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-50 hover:bg-indigo-100 text-indigo-600 dark:bg-indigo-950/60 dark:hover:bg-indigo-900/60 dark:text-indigo-400 transition-colors cursor-pointer">
                            ✨ Muat Data Contoh
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto py-5 text-center text-xs text-slate-400 dark:text-slate-500 border-t border-slate-200/70 dark:border-slate-800/70">
        DompetKu &bull; Data tersimpan secara lokal di browser Anda (LocalStorage)
    </footer>

    <!-- Modal Lihat Tabungan -->
    <div id="savingsModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="savingsModalTitle">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-2xl transform transition-all flex flex-col max-h-[85vh]">
            <!-- Header Modal -->
            <div class="flex items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 dark:bg-blue-950/70 text-blue-600 dark:text-blue-400 flex items-center justify-center text-lg shrink-0">
                        🏦
                    </div>
                    <div>
                        <h3 id="savingsModalTitle" class="text-base font-bold text-slate-900 dark:text-white">Ringkasan Tabungan</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Akumulasi transaksi kategori Tabungan</p>
                    </div>
                </div>
                <button id="btnCloseSavingsX" type="button" aria-label="Tutup modal tabungan"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Kartu Total Nominal Tabungan -->
            <div class="rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white p-4 sm:p-5 shadow-md mb-4">
                <span class="text-xs font-medium text-blue-100 uppercase tracking-wider">Total Nominal Tabungan</span>
                <p id="savingsTotal" class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight truncate">Rp 0</p>
                <div class="mt-3 pt-3 border-t border-white/15 flex items-center justify-between text-xs text-blue-100">
                    <span>Bulan ini: <strong id="savingsThisMonth" class="text-white">Rp 0</strong></span>
                    <span id="savingsCount">0 transaksi</span>
                </div>
            </div>

            <!-- Riwayat Tabungan -->
            <div class="flex-1 overflow-y-auto min-h-0 pr-1 space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Riwayat Tabungan</p>
                <div id="savingsList" class="space-y-2">
                    <!-- Diisi dinamis oleh JS -->
                </div>
                <div id="savingsEmptyState" class="hidden py-6 px-4 text-center rounded-xl border border-dashed border-slate-200 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada transaksi dengan kategori <strong>Tabungan</strong>.</p>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                <button id="btnQuickAddSavings" type="button"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors cursor-pointer">
                    + Catat Tabungan
                </button>
                <button id="btnCloseSavings" type="button"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Sedekah (5% dari Pemasukan) -->
    <div id="sedekahModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="sedekahModalTitle">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-2xl transform transition-all flex flex-col max-h-[85vh]">
            <!-- Header Modal -->
            <div class="flex items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-950/70 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg shrink-0">
                        🤲
                    </div>
                    <div>
                        <h3 id="sedekahModalTitle" class="text-base font-bold text-slate-900 dark:text-white">Sedekah (5% Pemasukan)</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Akumulasi 5% dari setiap pemasukan</p>
                    </div>
                </div>
                <button id="btnCloseSedekahX" type="button" aria-label="Tutup modal sedekah"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Kartu Nominal Sedekah yang Harus Dikeluarkan -->
            <div class="rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white p-4 sm:p-5 shadow-md mb-4">
                <span class="text-xs font-medium text-amber-100 uppercase tracking-wider">Sedekah yang Harus Dikeluarkan</span>
                <p id="sedekahPendingTotal" class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight truncate">Rp 0</p>
                <div class="mt-3 pt-3 border-t border-white/20 flex flex-col gap-1 text-xs text-amber-50">
                    <div class="flex items-center justify-between">
                        <span>Dari <strong id="sedekahUnpaidCount" class="text-white">0</strong> pemasukan</span>
                        <span>Basis: <strong id="sedekahIncomeTotal" class="text-white">Rp 0</strong></span>
                    </div>
                    <div class="flex items-center justify-between text-amber-100/90">
                        <span>Total sedekah sudah dibayar:</span>
                        <strong id="sedekahTotalPaid" class="text-white">Rp 0</strong>
                    </div>
                </div>
            </div>

            <!-- Rincian Pemasukan yang Belum Disedekahkan -->
            <div class="flex-1 overflow-y-auto min-h-0 pr-1 space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Rincian 5% Pemasukan</p>
                <div id="sedekahList" class="space-y-2">
                    <!-- Diisi dinamis oleh JS -->
                </div>
                <div id="sedekahEmptyState" class="hidden py-6 px-4 text-center rounded-xl border border-dashed border-slate-200 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Alhamdulillah, belum ada nominal sedekah yang perlu dikeluarkan saat ini.</p>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                <button id="btnPaySedekah" type="button"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-white shadow-sm transition-colors cursor-pointer">
                    ✓ Sudah Bayar
                </button>
                <button id="btnCloseSedekah" type="button"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Kustom (Pengganti confirm() bawaan browser) -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-sm w-full p-6 shadow-2xl transform transition-all">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/70 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <h3 id="modalTitle" class="text-base font-bold text-slate-900 dark:text-white">Konfirmasi</h3>
                    <p id="modalMessage" class="mt-1 text-sm text-slate-600 dark:text-slate-400">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button id="modalCancel" type="button"
                    class="px-4 py-2 rounded-xl text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 transition-colors cursor-pointer">
                    Batal
                </button>
                <button id="modalConfirm" type="button"
                    class="px-4 py-2 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition-colors cursor-pointer">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <!-- Container Notifikasi Toast -->
    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-xs w-full pointer-events-none"></div>

    <!-- Logika Aplikasi JavaScript -->
    <script>
        (function() {
            'use strict';

            // ==========================================
            // 1. KONFIGURASI & STATE APLIKASI
            // ==========================================
            const STORAGE_KEY = 'dompetku_transactions_v1';
            const THEME_KEY = 'dompetku_theme_v1';
            const SEDEKAH_KEY = 'dompetku_sedekah_v1';
            const SEDEKAH_RATE = 0.05;

            const CATEGORIES = {
                expense: [
                    { name: 'Makanan', icon: '🍽️', color: '#f43f5e' },
                    { name: 'Transportasi', icon: '🚗', color: '#f97316' },
                    { name: 'Tagihan', icon: '⚡', color: '#eab308' },
                    { name: 'Hiburan', icon: '🎬', color: '#a855f7' },
                    { name: 'Belanja', icon: '🛍️', color: '#ec4899' },
                    { name: 'Kesehatan', icon: '🏥', color: '#06b6d4' },
                    { name: 'Tabungan', icon: '🏦', color: '#3b82f6' },
                    { name: 'Lainnya', icon: '📦', color: '#64748b' }
                ],
                income: [
                    { name: 'Gaji', icon: '💼', color: '#10b981' },
                    { name: 'Bonus', icon: '🎁', color: '#14b8a6' },
                    { name: 'Freelance', icon: '💻', color: '#0ea5e9' },
                    { name: 'Investasi', icon: '📈', color: '#6366f1' },
                    { name: 'Tabungan', icon: '🏦', color: '#3b82f6' },
                    { name: 'Lainnya', icon: '💰', color: '#84cc16' }
                ]
            };

            const ALL_CATEGORY_META = [...CATEGORIES.expense, ...CATEGORIES.income].reduce((acc, item) => {
                acc[item.name] = item;
                return acc;
            }, {});

            let transactions = [];
            let sedekahState = { paidIds: [], totalPaid: 0 };
            let donutChartInstance = null;
            let barChartInstance = null;
            let pendingConfirmAction = null;

            // ==========================================
            // 2. REFERENSI ELEMEN DOM
            // ==========================================
            const el = {
                summaryBalance: document.getElementById('summaryBalance'),
                summaryIncome: document.getElementById('summaryIncome'),
                summaryExpense: document.getElementById('summaryExpense'),
                summaryIncomeCount: document.getElementById('summaryIncomeCount'),
                summaryExpenseCount: document.getElementById('summaryExpenseCount'),
                monthLabels: document.querySelectorAll('.current-month-label'),

                form: document.getElementById('transactionForm'),
                typeRadios: document.querySelectorAll('input[name="type"]'),
                inputDate: document.getElementById('inputDate'),
                inputCategory: document.getElementById('inputCategory'),
                inputAmount: document.getElementById('inputAmount'),
                inputNote: document.getElementById('inputNote'),
                amountError: document.getElementById('amountError'),

                filterSearch: document.getElementById('filterSearch'),
                filterMonth: document.getElementById('filterMonth'),
                btnClearMonth: document.getElementById('btnClearMonth'),
                filterType: document.getElementById('filterType'),
                filteredCountBadge: document.getElementById('filteredCountBadge'),
                transactionList: document.getElementById('transactionList'),
                emptyListState: document.getElementById('emptyListState'),
                emptyListSubtitle: document.getElementById('emptyListSubtitle'),
                btnLoadSample: document.getElementById('btnLoadSample'),

                donutCanvas: document.getElementById('expenseDonutChart'),
                donutEmptyState: document.getElementById('donutEmptyState'),
                donutSubtitle: document.getElementById('donutSubtitle'),
                barCanvas: document.getElementById('comparisonBarChart'),

                btnExportCsv: document.getElementById('btnExportCsv'),
                btnResetData: document.getElementById('btnResetData'),
                btnThemeToggle: document.getElementById('btnThemeToggle'),
                btnViewSavings: document.getElementById('btnViewSavings'),
                btnSedekah: document.getElementById('btnSedekah'),
                sedekahBadge: document.getElementById('sedekahBadge'),

                savingsModal: document.getElementById('savingsModal'),
                savingsTotal: document.getElementById('savingsTotal'),
                savingsThisMonth: document.getElementById('savingsThisMonth'),
                savingsCount: document.getElementById('savingsCount'),
                savingsList: document.getElementById('savingsList'),
                savingsEmptyState: document.getElementById('savingsEmptyState'),
                btnCloseSavings: document.getElementById('btnCloseSavings'),
                btnCloseSavingsX: document.getElementById('btnCloseSavingsX'),
                btnQuickAddSavings: document.getElementById('btnQuickAddSavings'),

                sedekahModal: document.getElementById('sedekahModal'),
                sedekahPendingTotal: document.getElementById('sedekahPendingTotal'),
                sedekahIncomeTotal: document.getElementById('sedekahIncomeTotal'),
                sedekahUnpaidCount: document.getElementById('sedekahUnpaidCount'),
                sedekahTotalPaid: document.getElementById('sedekahTotalPaid'),
                sedekahList: document.getElementById('sedekahList'),
                sedekahEmptyState: document.getElementById('sedekahEmptyState'),
                btnPaySedekah: document.getElementById('btnPaySedekah'),
                btnCloseSedekah: document.getElementById('btnCloseSedekah'),
                btnCloseSedekahX: document.getElementById('btnCloseSedekahX'),

                confirmModal: document.getElementById('confirmModal'),
                modalTitle: document.getElementById('modalTitle'),
                modalMessage: document.getElementById('modalMessage'),
                modalCancel: document.getElementById('modalCancel'),
                modalConfirm: document.getElementById('modalConfirm'),

                toastContainer: document.getElementById('toastContainer')
            };

            // ==========================================
            // 3. FUNGSI UTILITAS & FORMATTER
            // ==========================================
            function formatRupiah(amount) {
                const isNegative = amount < 0;
                const formatted = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(Math.abs(amount));
                return isNegative ? `-${formatted}` : formatted;
            }

            function getTodayISO() {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            function getCurrentMonthISO() {
                return getTodayISO().slice(0, 7);
            }

            function formatMonthLabel(ym) {
                if (!ym) return 'Semua Bulan';
                const [year, month] = ym.split('-').map(Number);
                const date = new Date(year, month - 1, 1);
                return date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
            }

            function formatDateID(isoDate) {
                if (!isoDate) return '-';
                const [year, month, day] = isoDate.split('-').map(Number);
                const date = new Date(year, month - 1, day);
                return date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });
            }

            function escapeHTML(str) {
                const div = document.createElement('div');
                div.textContent = str || '';
                return div.innerHTML;
            }

            function generateId() {
                return `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
            }

            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                const colors = type === 'error'
                    ? 'bg-rose-600 text-white'
                    : type === 'info'
                        ? 'bg-slate-800 dark:bg-slate-700 text-white'
                        : 'bg-emerald-600 text-white';

                toast.className = `${colors} px-4 py-3 rounded-xl shadow-lg text-xs sm:text-sm font-medium pointer-events-auto transition-all duration-300 opacity-0 translate-y-2`;
                toast.textContent = message;
                el.toastContainer.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.remove('opacity-0', 'translate-y-2');
                });

                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                }, 2800);
            }

            // ==========================================
            // 4. PENYIMPANAN LOCALSTORAGE
            // ==========================================
            function loadTransactions() {
                try {
                    const raw = localStorage.getItem(STORAGE_KEY);
                    if (!raw) return [];
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (err) {
                    console.error('Gagal memuat data dari LocalStorage:', err);
                    return [];
                }
            }

            function saveTransactions() {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(transactions));
                } catch (err) {
                    console.error('Gagal menyimpan data ke LocalStorage:', err);
                    showToast('Gagal menyimpan data di browser.', 'error');
                }
            }

            function loadSedekahState() {
                try {
                    const raw = localStorage.getItem(SEDEKAH_KEY);
                    if (!raw) return { paidIds: [], totalPaid: 0 };
                    const parsed = JSON.parse(raw);
                    return {
                        paidIds: Array.isArray(parsed.paidIds) ? parsed.paidIds : [],
                        totalPaid: Number(parsed.totalPaid) || 0
                    };
                } catch (err) {
                    console.error('Gagal memuat data sedekah dari LocalStorage:', err);
                    return { paidIds: [], totalPaid: 0 };
                }
            }

            function saveSedekahState() {
                try {
                    localStorage.setItem(SEDEKAH_KEY, JSON.stringify(sedekahState));
                } catch (err) {
                    console.error('Gagal menyimpan data sedekah ke LocalStorage:', err);
                }
            }

            // ==========================================
            // 5. MODAL KONFIRMASI KUSTOM
            // ==========================================
            function openConfirmModal(title, message, onConfirm) {
                el.modalTitle.textContent = title;
                el.modalMessage.textContent = message;
                pendingConfirmAction = onConfirm;
                el.confirmModal.classList.remove('hidden');
                el.confirmModal.classList.add('flex');
            }

            function closeConfirmModal() {
                el.confirmModal.classList.add('hidden');
                el.confirmModal.classList.remove('flex');
                pendingConfirmAction = null;
            }

            el.modalCancel.addEventListener('click', closeConfirmModal);
            el.confirmModal.addEventListener('click', (e) => {
                if (e.target === el.confirmModal) closeConfirmModal();
            });
            el.modalConfirm.addEventListener('click', () => {
                if (typeof pendingConfirmAction === 'function') {
                    pendingConfirmAction();
                }
                closeConfirmModal();
            });

            // ==========================================
            // 5B. MODAL LIHAT TABUNGAN
            // ==========================================
            function renderSavingsModal() {
                const currentMonth = getCurrentMonthISO();
                const savingsTx = transactions
                    .filter(tx => tx.category === 'Tabungan')
                    .sort((a, b) => b.date.localeCompare(a.date) || b.id.localeCompare(a.id));

                let totalSavings = 0;
                let monthSavings = 0;

                savingsTx.forEach(tx => {
                    totalSavings += tx.amount;
                    if (tx.date.startsWith(currentMonth)) {
                        monthSavings += tx.amount;
                    }
                });

                el.savingsTotal.textContent = formatRupiah(totalSavings);
                el.savingsThisMonth.textContent = formatRupiah(monthSavings);
                el.savingsCount.textContent = `${savingsTx.length} transaksi`;

                if (savingsTx.length === 0) {
                    el.savingsList.innerHTML = '';
                    el.savingsEmptyState.classList.remove('hidden');
                    return;
                }

                el.savingsEmptyState.classList.add('hidden');
                el.savingsList.innerHTML = savingsTx.map(tx => `
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">${escapeHTML(tx.note)}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">${formatDateID(tx.date)}</p>
                        </div>
                        <span class="text-sm font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">${formatRupiah(tx.amount)}</span>
                    </div>
                `).join('');
            }

            function openSavingsModal() {
                renderSavingsModal();
                el.savingsModal.classList.remove('hidden');
                el.savingsModal.classList.add('flex');
            }

            function closeSavingsModal() {
                el.savingsModal.classList.add('hidden');
                el.savingsModal.classList.remove('flex');
            }

            el.btnViewSavings.addEventListener('click', openSavingsModal);
            el.btnCloseSavings.addEventListener('click', closeSavingsModal);
            el.btnCloseSavingsX.addEventListener('click', closeSavingsModal);
            el.savingsModal.addEventListener('click', (e) => {
                if (e.target === el.savingsModal) closeSavingsModal();
            });
            el.btnQuickAddSavings.addEventListener('click', () => {
                closeSavingsModal();
                const expenseRadio = document.querySelector('input[name="type"][value="expense"]');
                if (expenseRadio) expenseRadio.checked = true;
                populateCategories('expense');
                el.inputCategory.value = 'Tabungan';
                el.inputAmount.focus();
                el.form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            // ==========================================
            // 5C. MODAL SEDEKAH (5% DARI PEMASUKAN)
            // ==========================================
            function getPendingSedekahSummary() {
                const paidSet = new Set(sedekahState.paidIds);
                const unpaidTx = transactions
                    .filter(tx => tx.type === 'income' && !paidSet.has(tx.id))
                    .sort((a, b) => b.date.localeCompare(a.date) || b.id.localeCompare(a.id));

                let totalIncome = 0;
                let pendingSedekah = 0;

                unpaidTx.forEach(tx => {
                    totalIncome += tx.amount;
                    pendingSedekah += Math.round(tx.amount * SEDEKAH_RATE);
                });

                return { unpaidTx, totalIncome, pendingSedekah };
            }

            function updateSedekahBadge() {
                const { pendingSedekah } = getPendingSedekahSummary();
                if (pendingSedekah > 0) {
                    el.sedekahBadge.classList.remove('hidden');
                } else {
                    el.sedekahBadge.classList.add('hidden');
                }
            }

            function renderSedekahModal() {
                const { unpaidTx, totalIncome, pendingSedekah } = getPendingSedekahSummary();

                el.sedekahPendingTotal.textContent = formatRupiah(pendingSedekah);
                el.sedekahIncomeTotal.textContent = formatRupiah(totalIncome);
                el.sedekahUnpaidCount.textContent = unpaidTx.length;
                el.sedekahTotalPaid.textContent = formatRupiah(sedekahState.totalPaid);
                el.btnPaySedekah.disabled = pendingSedekah <= 0;

                if (unpaidTx.length === 0) {
                    el.sedekahList.innerHTML = '';
                    el.sedekahEmptyState.classList.remove('hidden');
                    return;
                }

                el.sedekahEmptyState.classList.add('hidden');
                el.sedekahList.innerHTML = unpaidTx.map(tx => {
                    const sedekahAmount = Math.round(tx.amount * SEDEKAH_RATE);
                    return `
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">${escapeHTML(tx.note)}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">${formatDateID(tx.date)} &bull; Pemasukan ${formatRupiah(tx.amount)}</p>
                            </div>
                            <span class="text-sm font-bold text-amber-600 dark:text-amber-400 whitespace-nowrap">${formatRupiah(sedekahAmount)}</span>
                        </div>
                    `;
                }).join('');
            }

            function openSedekahModal() {
                renderSedekahModal();
                el.sedekahModal.classList.remove('hidden');
                el.sedekahModal.classList.add('flex');
            }

            function closeSedekahModal() {
                el.sedekahModal.classList.add('hidden');
                el.sedekahModal.classList.remove('flex');
            }

            el.btnSedekah.addEventListener('click', openSedekahModal);
            el.btnCloseSedekah.addEventListener('click', closeSedekahModal);
            el.btnCloseSedekahX.addEventListener('click', closeSedekahModal);
            el.sedekahModal.addEventListener('click', (e) => {
                if (e.target === el.sedekahModal) closeSedekahModal();
            });
            el.btnPaySedekah.addEventListener('click', () => {
                const { unpaidTx, pendingSedekah } = getPendingSedekahSummary();
                if (pendingSedekah <= 0 || unpaidTx.length === 0) return;

                openConfirmModal(
                    'Konfirmasi Sedekah Sudah Dibayar?',
                    `Tandai sedekah sebesar ${formatRupiah(pendingSedekah)} sebagai sudah dibayar dan reset nominal sedekah menjadi Rp 0?`,
                    () => {
                        const existingPaid = new Set(sedekahState.paidIds);
                        unpaidTx.forEach(tx => existingPaid.add(tx.id));
                        sedekahState.paidIds = Array.from(existingPaid);
                        sedekahState.totalPaid += pendingSedekah;
                        saveSedekahState();
                        renderSedekahModal();
                        updateSedekahBadge();
                        showToast(`Sedekah sebesar ${formatRupiah(pendingSedekah)} berhasil direset!`);
                    }
                );
            });

            // Tutup modal saat menekan tombol Escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeSavingsModal();
                    closeSedekahModal();
                    closeConfirmModal();
                }
            });

            // ==========================================
            // 6. PENGELOLAAN FORM & KATEGORI
            // ==========================================
            function getSelectedType() {
                const checked = document.querySelector('input[name="type"]:checked');
                return checked ? checked.value : 'expense';
            }

            function populateCategories(type) {
                const list = CATEGORIES[type] || CATEGORIES.expense;
                el.inputCategory.innerHTML = list
                    .map(cat => `<option value="${cat.name}">${cat.icon} ${cat.name}</option>`)
                    .join('');
            }

            el.typeRadios.forEach(radio => {
                radio.addEventListener('change', (e) => {
                    populateCategories(e.target.value);
                });
            });

            el.inputAmount.addEventListener('input', () => {
                const val = Number(el.inputAmount.value);
                if (val > 0) {
                    el.amountError.classList.add('hidden');
                    el.inputAmount.classList.remove('border-rose-500');
                }
            });

            el.form.addEventListener('submit', (e) => {
                e.preventDefault();

                const type = getSelectedType();
                const date = el.inputDate.value || getTodayISO();
                const category = el.inputCategory.value;
                const amount = Number(el.inputAmount.value);
                const note = el.inputNote.value.trim() || category;

                if (!amount || Number.isNaN(amount) || amount <= 0) {
                    el.amountError.classList.remove('hidden');
                    el.inputAmount.classList.add('border-rose-500');
                    el.inputAmount.focus();
                    return;
                }

                el.amountError.classList.add('hidden');
                el.inputAmount.classList.remove('border-rose-500');

                const newTx = {
                    id: generateId(),
                    date,
                    type,
                    category,
                    amount,
                    note
                };

                transactions.unshift(newTx);
                saveTransactions();
                renderAll();

                el.inputAmount.value = '';
                el.inputNote.value = '';
                el.inputDate.value = getTodayISO();

                showToast(`Transaksi ${type === 'income' ? 'pemasukan' : 'pengeluaran'} berhasil disimpan.`);
            });

            // ==========================================
            // 7. RENDER DASHBOARD & RIWAYAT TRANSAKSI
            // ==========================================
            function renderDashboard() {
                const currentMonth = getCurrentMonthISO();
                const currentMonthText = formatMonthLabel(currentMonth);
                el.monthLabels.forEach(node => {
                    node.textContent = currentMonthText;
                });

                let totalBalance = 0;
                let monthIncome = 0;
                let monthExpense = 0;
                let monthIncomeCount = 0;
                let monthExpenseCount = 0;

                transactions.forEach(tx => {
                    if (tx.type === 'income') {
                        totalBalance += tx.amount;
                        if (tx.date.startsWith(currentMonth)) {
                            monthIncome += tx.amount;
                            monthIncomeCount += 1;
                        }
                    } else {
                        totalBalance -= tx.amount;
                        if (tx.date.startsWith(currentMonth)) {
                            monthExpense += tx.amount;
                            monthExpenseCount += 1;
                        }
                    }
                });

                el.summaryBalance.textContent = formatRupiah(totalBalance);
                el.summaryIncome.textContent = formatRupiah(monthIncome);
                el.summaryExpense.textContent = formatRupiah(monthExpense);
                el.summaryIncomeCount.textContent = `${monthIncomeCount} transaksi bulan ini`;
                el.summaryExpenseCount.textContent = `${monthExpenseCount} transaksi bulan ini`;
            }

            function getFilteredTransactions() {
                const keyword = el.filterSearch.value.trim().toLowerCase();
                const monthFilter = el.filterMonth.value;
                const typeFilter = el.filterType.value;

                return transactions
                    .filter(tx => {
                        if (monthFilter && !tx.date.startsWith(monthFilter)) return false;
                        if (typeFilter !== 'all' && tx.type !== typeFilter) return false;
                        if (keyword) {
                            const matchNote = (tx.note || '').toLowerCase().includes(keyword);
                            const matchCat = (tx.category || '').toLowerCase().includes(keyword);
                            if (!matchNote && !matchCat) return false;
                        }
                        return true;
                    })
                    .sort((a, b) => b.date.localeCompare(a.date) || b.id.localeCompare(a.id));
            }

            function renderTransactionList() {
                const filtered = getFilteredTransactions();
                el.filteredCountBadge.textContent = filtered.length;

                if (filtered.length === 0) {
                    el.transactionList.innerHTML = '';
                    el.emptyListState.classList.remove('hidden');

                    if (transactions.length === 0) {
                        el.emptyListSubtitle.textContent = 'Mulai catat pemasukan atau pengeluaran Anda melalui form di samping, atau muat data contoh untuk mencoba.';
                        el.btnLoadSample.classList.remove('hidden');
                    } else {
                        el.emptyListSubtitle.textContent = 'Tidak ada transaksi yang cocok dengan pencarian atau filter Anda.';
                        el.btnLoadSample.classList.add('hidden');
                    }
                    return;
                }

                el.emptyListState.classList.add('hidden');
                el.transactionList.innerHTML = filtered.map(tx => {
                    const meta = ALL_CATEGORY_META[tx.category] || { icon: '💳', color: '#64748b' };
                    const isIncome = tx.type === 'income';
                    const amountColor = isIncome
                        ? 'text-emerald-600 dark:text-emerald-400'
                        : 'text-rose-600 dark:text-rose-400';
                    const sign = isIncome ? '+' : '-';

                    return `
                        <div class="group flex items-center justify-between gap-3 p-3.5 rounded-xl bg-slate-50/80 hover:bg-slate-100/90 dark:bg-slate-800/50 dark:hover:bg-slate-800 border border-slate-200/70 dark:border-slate-800 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-700 flex items-center justify-center text-lg shrink-0 shadow-xs">
                                    ${meta.icon}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">${escapeHTML(tx.note)}</p>
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                        <span class="font-medium">${escapeHTML(tx.category)}</span>
                                        <span>&bull;</span>
                                        <span>${formatDateID(tx.date)}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 shrink-0">
                                <span class="text-sm sm:text-base font-bold ${amountColor} whitespace-nowrap">
                                    ${sign} ${formatRupiah(tx.amount)}
                                </span>
                                <button type="button" data-delete-id="${escapeHTML(tx.id)}" title="Hapus transaksi" aria-label="Hapus transaksi"
                                    class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/60 dark:hover:text-rose-400 transition-colors cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            // Delegasi klik tombol hapus transaksi
            el.transactionList.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-delete-id]');
                if (!btn) return;
                const txId = btn.getAttribute('data-delete-id');
                const target = transactions.find(t => t.id === txId);
                if (!target) return;

                openConfirmModal(
                    'Hapus Transaksi?',
                    `Yakin ingin menghapus "${target.note}" sebesar ${formatRupiah(target.amount)}?`,
                    () => {
                        transactions = transactions.filter(t => t.id !== txId);
                        saveTransactions();
                        renderAll();
                        showToast('Transaksi berhasil dihapus.', 'info');
                    }
                );
            });

            // Event Listener Filter
            el.filterSearch.addEventListener('input', renderTransactionList);
            el.filterType.addEventListener('change', renderTransactionList);
            el.filterMonth.addEventListener('change', () => {
                renderTransactionList();
                renderDonutChart();
            });
            el.btnClearMonth.addEventListener('click', () => {
                el.filterMonth.value = '';
                renderTransactionList();
                renderDonutChart();
            });

            // ==========================================
            // 8. VISUALISASI GRAFIK (CHART.JS)
            // ==========================================
            function getChartThemeColors() {
                const isDark = document.documentElement.classList.contains('dark');
                return {
                    textColor: isDark ? '#cbd5e1' : '#475569',
                    gridColor: isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.2)',
                    borderColor: isDark ? '#0f172a' : '#ffffff'
                };
            }

            function renderDonutChart() {
                if (typeof Chart === 'undefined') return;

                const monthFilter = el.filterMonth.value;
                el.donutSubtitle.textContent = monthFilter
                    ? `Persentase pengeluaran (${formatMonthLabel(monthFilter)})`
                    : 'Persentase pengeluaran (Semua Bulan)';

                const expenseByCat = {};
                transactions.forEach(tx => {
                    if (tx.type !== 'expense') return;
                    if (monthFilter && !tx.date.startsWith(monthFilter)) return;
                    expenseByCat[tx.category] = (expenseByCat[tx.category] || 0) + tx.amount;
                });

                const labels = Object.keys(expenseByCat);
                const values = Object.values(expenseByCat);

                if (donutChartInstance) {
                    donutChartInstance.destroy();
                    donutChartInstance = null;
                }

                if (labels.length === 0) {
                    el.donutEmptyState.classList.remove('hidden');
                    return;
                }

                el.donutEmptyState.classList.add('hidden');
                const colors = labels.map(name => (ALL_CATEGORY_META[name] ? ALL_CATEGORY_META[name].color : '#64748b'));
                const theme = getChartThemeColors();
                const total = values.reduce((sum, v) => sum + v, 0);

                donutChartInstance = new Chart(el.donutCanvas, {
                    type: 'doughnut',
                    data: {
                        labels,
                        datasets: [{
                            data: values,
                            backgroundColor: colors,
                            borderColor: theme.borderColor,
                            borderWidth: 2,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: theme.textColor,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    padding: 12,
                                    font: { family: 'Inter', size: 11 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const val = ctx.parsed || 0;
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${ctx.label}: ${formatRupiah(val)} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function renderBarChart() {
                if (typeof Chart === 'undefined') return;

                const months = [];
                const now = new Date();
                for (let i = 5; i >= 0; i--) {
                    const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                    const ym = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
                    months.push({
                        ym,
                        label: d.toLocaleDateString('id-ID', { month: 'short', year: '2-digit' })
                    });
                }

                const incomeData = months.map(m => {
                    return transactions
                        .filter(tx => tx.type === 'income' && tx.date.startsWith(m.ym))
                        .reduce((sum, tx) => sum + tx.amount, 0);
                });

                const expenseData = months.map(m => {
                    return transactions
                        .filter(tx => tx.type === 'expense' && tx.date.startsWith(m.ym))
                        .reduce((sum, tx) => sum + tx.amount, 0);
                });

                if (barChartInstance) {
                    barChartInstance.destroy();
                    barChartInstance = null;
                }

                const theme = getChartThemeColors();

                barChartInstance = new Chart(el.barCanvas, {
                    type: 'bar',
                    data: {
                        labels: months.map(m => m.label),
                        datasets: [
                            {
                                label: 'Pemasukan',
                                data: incomeData,
                                backgroundColor: '#10b981',
                                borderRadius: 6,
                                maxBarThickness: 24
                            },
                            {
                                label: 'Pengeluaran',
                                data: expenseData,
                                backgroundColor: '#f43f5e',
                                borderRadius: 6,
                                maxBarThickness: 24
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: theme.textColor,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    padding: 12,
                                    font: { family: 'Inter', size: 11 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ` ${ctx.dataset.label}: ${formatRupiah(ctx.parsed.y || 0)}`
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: theme.textColor, font: { family: 'Inter', size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: theme.gridColor },
                                ticks: {
                                    color: theme.textColor,
                                    font: { family: 'Inter', size: 10 },
                                    callback: (value) => {
                                        if (value >= 1000000) return `${(value / 1000000).toFixed(1)}jt`;
                                        if (value >= 1000) return `${(value / 1000).toFixed(0)}rb`;
                                        return value;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // ==========================================
            // 9. FITUR TAMBAHAN: CSV, RESET, CONTOH, TEMA
            // ==========================================
            el.btnExportCsv.addEventListener('click', () => {
                if (transactions.length === 0) {
                    showToast('Belum ada data transaksi untuk diekspor.', 'info');
                    return;
                }

                const headers = ['Tanggal', 'Jenis', 'Kategori', 'Nominal (Rp)', 'Catatan'];
                const rows = transactions
                    .slice()
                    .sort((a, b) => b.date.localeCompare(a.date))
                    .map(tx => [
                        tx.date,
                        tx.type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                        tx.category,
                        tx.amount,
                        `"${String(tx.note || '').replace(/"/g, '""')}"`
                    ]);

                const csvContent = '\uFEFF' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);

                const link = document.createElement('a');
                link.href = url;
                link.download = `DompetKu_${getTodayISO()}.csv`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);

                showToast('Data berhasil diekspor ke file CSV.');
            });

            el.btnResetData.addEventListener('click', () => {
                if (transactions.length === 0) {
                    showToast('Data transaksi sudah kosong.', 'info');
                    return;
                }

                openConfirmModal(
                    'Reset Semua Data?',
                    'Semua riwayat pemasukan, pengeluaran, tabungan, dan catatan sedekah akan dihapus permanen dari browser ini.',
                    () => {
                        transactions = [];
                        sedekahState = { paidIds: [], totalPaid: 0 };
                        saveTransactions();
                        saveSedekahState();
                        renderAll();
                        showToast('Semua data transaksi berhasil direset.', 'info');
                    }
                );
            });

            el.btnLoadSample.addEventListener('click', () => {
                const now = new Date();
                const curYM = getCurrentMonthISO();
                const prevDate = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                const prevYM = `${prevDate.getFullYear()}-${String(prevDate.getMonth() + 1).padStart(2, '0')}`;

                transactions = [
                    { id: generateId(), date: `${curYM}-01`, type: 'income', category: 'Gaji', amount: 7500000, note: 'Gaji Bulanan' },
                    { id: generateId(), date: `${curYM}-02`, type: 'expense', category: 'Tabungan', amount: 1500000, note: 'Tabungan Dana Darurat' },
                    { id: generateId(), date: `${curYM}-03`, type: 'expense', category: 'Tagihan', amount: 650000, note: 'Listrik & Internet' },
                    { id: generateId(), date: `${curYM}-05`, type: 'expense', category: 'Makanan', amount: 420000, note: 'Belanja Mingguan & Makan' },
                    { id: generateId(), date: `${curYM}-07`, type: 'expense', category: 'Transportasi', amount: 250000, note: 'BBM & Parkir' },
                    { id: generateId(), date: `${curYM}-09`, type: 'income', category: 'Freelance', amount: 1200000, note: 'Proyek Desain Web' },
                    { id: generateId(), date: `${curYM}-10`, type: 'expense', category: 'Hiburan', amount: 185000, note: 'Nonton Bioskop & Kopi' },
                    { id: generateId(), date: `${prevYM}-01`, type: 'income', category: 'Gaji', amount: 7500000, note: 'Gaji Bulan Lalu' },
                    { id: generateId(), date: `${prevYM}-05`, type: 'expense', category: 'Tabungan', amount: 1200000, note: 'Setoran Tabungan Rutin' },
                    { id: generateId(), date: `${prevYM}-12`, type: 'expense', category: 'Makanan', amount: 1350000, note: 'Konsumsi Bulanan' },
                    { id: generateId(), date: `${prevYM}-18`, type: 'expense', category: 'Tagihan', amount: 700000, note: 'Tagihan Rutin' }
                ];

                saveTransactions();
                renderAll();
                showToast('Data contoh berhasil dimuat!');
            });

            el.btnThemeToggle.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                try {
                    localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
                } catch (e) {
                    // Abaikan jika localStorage tidak tersedia
                }
                renderDonutChart();
                renderBarChart();
            });

            // ==========================================
            // 10. INISIALISASI APLIKASI
            // ==========================================
            function renderAll() {
                renderDashboard();
                renderTransactionList();
                renderDonutChart();
                renderBarChart();
                updateSedekahBadge();
            }

            function init() {
                el.inputDate.value = getTodayISO();
                el.filterMonth.value = getCurrentMonthISO();
                populateCategories(getSelectedType());
                transactions = loadTransactions();
                sedekahState = loadSedekahState();
                renderAll();
            }

            window.addEventListener('DOMContentLoaded', init);
        })();
    </script>
</body>
</html>
