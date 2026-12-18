<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import {
    Store,
    ShoppingCart,
    Package,
    BarChart3,
    ShieldCheck,
    ArrowRight,
    Clock,
    UserCheck,
    Bell,
    Sparkles,
    CheckCircle2,
    RotateCcw,
    Users,
    Menu,
    X,
    ChevronDown,
    Wallet,
    Receipt,
    TrendingUp,
    AlertTriangle,
    CreditCard,
    Layers,
    LogIn,
    FileSpreadsheet,
} from 'lucide-vue-next';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const targetRoute = computed(() => {
    if (!user.value) return route('login');
    return user.value.role === 'admin' ? route('dashboard') : route('kasir.dashboard');
});

const isScrolled = ref(false);
const mobileMenuOpen = ref(false);
const openFaqIndex = ref(0);
const statsSectionRef = ref(null);
const animatedCatalog = ref(0);
const animatedMethods = ref(0);
let counterStarted = false;
let observer = null;

const features = [
    {
        title: 'Kasir (POS) Cepat Tanpa Barcode',
        description:
            'Cari produk berdasarkan nama atau kode SKU manual, edit jumlah langsung di keranjang, dukung diskon, catatan, Tunai, QRIS, dan Transfer Bank.',
        icon: ShoppingCart,
        iconBox: 'bg-[#ECFDF5] text-[#059669]',
        borderHover: 'hover:border-emerald-300',
    },
    {
        title: 'Notifikasi & Kontrol Stok Otomatis',
        description:
            'Stok berkurang otomatis saat transaksi berhasil dan langsung memunculkan peringatan jika barang menipis atau habis.',
        icon: Bell,
        iconBox: 'bg-amber-50 text-[#F59E0B]',
        borderHover: 'hover:border-amber-300',
    },
    {
        title: 'Shift Kasir & Pengeluaran Kas',
        description:
            'Catat modal awal buka shift, pengeluaran operasional toko, dan hitung selisih uang fisik saat tutup shift secara akurat.',
        icon: Clock,
        iconBox: 'bg-indigo-50 text-[#6366F1]',
        borderHover: 'hover:border-indigo-300',
    },
    {
        title: 'Pelanggan & Riwayat Belanja',
        description:
            'Simpan data pelanggan tetap untuk melihat riwayat transaksi dan total belanja, sambil tetap melayani Pelanggan Umum dengan cepat.',
        icon: UserCheck,
        iconBox: 'bg-teal-50 text-teal-600',
        borderHover: 'hover:border-teal-300',
    },
    {
        title: 'Pengajuan Refund Terkontrol',
        description:
            'Kasir dapat mengajukan pembatalan transaksi, namun stok dan status refund hanya diproses setelah disetujui Pemilik Toko.',
        icon: RotateCcw,
        iconBox: 'bg-rose-50 text-rose-600',
        borderHover: 'hover:border-rose-300',
    },
    {
        title: 'Laporan Omzet & Ekspor PDF/Excel',
        description:
            'Pantau tren omzet harian hingga tahunan, estimasi laba kotor berbasis HPP, dan ekspor laporan langsung ke PDF maupun Excel.',
        icon: BarChart3,
        iconBox: 'bg-sky-50 text-sky-600',
        borderHover: 'hover:border-sky-300',
    },
];

const steps = [
    {
        step: '01',
        title: 'Login ke sistem',
        description: 'Masuk sebagai Pemilik Toko (Admin) atau Petugas Kasir dengan hak akses yang aman dan terpisah.',
        icon: LogIn,
        accent: 'bg-[#ECFDF5] text-[#059669]',
    },
    {
        step: '02',
        title: 'Kelola produk dan stok',
        description: 'Atur katalog sembako, harga modal/jual, batas stok minimum, serta pencatatan pembelian dari supplier.',
        icon: Layers,
        accent: 'bg-indigo-50 text-[#6366F1]',
    },
    {
        step: '03',
        title: 'Lakukan transaksi penjualan',
        description: 'Proses belanja pelanggan dengan cepat menggunakan pencarian produk, pembayaran Tunai/QRIS/Transfer, dan cetak struk.',
        icon: ShoppingCart,
        accent: 'bg-amber-50 text-[#F59E0B]',
    },
    {
        step: '04',
        title: 'Pantau laporan dan omzet',
        description: 'Evaluasi omzet, laba kotor berbasis HPP, status shift kasir, dan ekspor laporan PDF/Excel kapan saja.',
        icon: FileSpreadsheet,
        accent: 'bg-teal-50 text-teal-600',
    },
];

const advantages = [
    {
        title: 'Pengelolaan toko lebih praktis',
        description: 'Semua operasional harian dari kasir hingga inventaris berada dalam satu dashboard yang mudah dipahami.',
        icon: Store,
        color: 'text-[#059669] bg-[#ECFDF5]',
    },
    {
        title: 'Pencatatan transaksi terpusat',
        description: 'Setiap nota tersimpan rapi dengan nomor invoice unik, riwayat pelanggan, dan detail item terjual.',
        icon: Receipt,
        color: 'text-[#6366F1] bg-indigo-50',
    },
    {
        title: 'Pemantauan stok otomatis',
        description: 'Stok otomatis terpotong saat penjualan dan memberi notifikasi real-time sebelum barang benar-benar habis.',
        icon: Bell,
        color: 'text-[#F59E0B] bg-amber-50',
    },
    {
        title: 'Pengelolaan shift kasir',
        description: 'Pantau modal awal, arus kas masuk/keluar, serta rekonsiliasi selisih kas di akhir shift petugas.',
        icon: Clock,
        color: 'text-teal-600 bg-teal-50',
    },
    {
        title: 'Laporan penjualan lebih mudah dipantau',
        description: 'Grafik tren omzet dan kalkulasi laba kotor otomatis membantu pengambilan keputusan bisnis lebih tepat.',
        icon: TrendingUp,
        color: 'text-sky-600 bg-sky-50',
    },
    {
        title: 'Mendukung berbagai metode pembayaran',
        description: 'Terima pembayaran Tunai, QRIS, maupun Transfer Bank dengan rekap terpisah yang jelas di dashboard.',
        icon: CreditCard,
        color: 'text-rose-600 bg-rose-50',
    },
];

const faqs = [
    {
        question: 'Apa itu NaikOmzet?',
        answer: 'NaikOmzet adalah aplikasi Smart Cashier (POS) dan manajemen operasional toko sembako digital yang membantu UMKM mengelola transaksi kasir, stok barang, shift kasir, pengeluaran kas, serta laporan omzet dan laba kotor dalam satu sistem.',
    },
    {
        question: 'Siapa yang dapat menggunakan NaikOmzet?',
        answer: 'NaikOmzet dirancang untuk Pemilik Toko (Admin) dan Petugas Kasir di toko sembako atau UMKM ritel. Setiap peran memiliki akses yang sesuai agar operasional cepat dan data inti tetap aman.',
    },
    {
        question: 'Apakah NaikOmzet mendukung pembayaran QRIS?',
        answer: 'Ya. Selain pembayaran Tunai dengan hitung kembalian otomatis, kasir NaikOmzet mendukung pencatatan pembayaran non-tunai melalui QRIS dan Transfer Bank.',
    },
    {
        question: 'Apakah stok berkurang otomatis setelah transaksi?',
        answer: 'Ya. Setiap kali transaksi POS berhasil disimpan, stok produk otomatis berkurang dan tercatat pada riwayat pergerakan stok. Jika stok mencapai batas minimum, sistem langsung menampilkan notifikasi stok menipis.',
    },
    {
        question: 'Apakah pemilik toko dapat memantau aktivitas kasir?',
        answer: 'Tentu. Pemilik Toko dapat memantau shift kasir yang sedang aktif, menyetujui atau menolak pengajuan refund dan pengeluaran kas, serta meninjau Activity Log.',
    },
    {
        question: 'Apakah tersedia laporan penjualan?',
        answer: 'Ya. NaikOmzet menyediakan grafik tren omzet (7 hari, 12 minggu, bulanan, tahunan), perhitungan estimasi laba kotor berbasis HPP, serta fitur ekspor laporan ke PDF dan Excel.',
    },
];

const teamMembers = [
    { name: 'Faurel Ridho Permana', npm: '24312107', initials: 'FR' },
    { name: 'Jefry Altaqqiyuddin', npm: '24312109', initials: 'JA' },
    { name: 'Alfin Triwahyudi', npm: '24312135', initials: 'AT' },
    { name: 'M. Rizky Arya Seto', npm: '24312187', initials: 'MR' },
    { name: 'Ferdi Kurniawan', npm: '24312108', initials: 'FK' },
];

const previewBars = [
    { day: 'Sen', height: '48%' },
    { day: 'Sel', height: '62%' },
    { day: 'Rab', height: '55%' },
    { day: 'Kam', height: '78%' },
    { day: 'Jum', height: '70%' },
    { day: 'Sab', height: '92%' },
    { day: 'Min', height: '84%' },
];

const toggleFaq = (idx) => {
    openFaqIndex.value = openFaqIndex.value === idx ? -1 : idx;
};

const runCounterAnimation = () => {
    if (counterStarted) return;
    counterStarted = true;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
        animatedCatalog.value = 150;
        animatedMethods.value = 3;
        return;
    }

    const animateValue = (setter, target, duration) => {
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            setter(Math.round(target * eased));
            if (progress < 1) requestAnimationFrame(step);
            else setter(target);
        };
        requestAnimationFrame(step);
    };

    animateValue((v) => (animatedCatalog.value = v), 150, 950);
    animateValue((v) => (animatedMethods.value = v), 3, 700);
};

const handleScroll = () => {
    isScrolled.value = window.scrollY > 16;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    if (entry.target === statsSectionRef.value) {
                        runCounterAnimation();
                    }
                }
            });
        },
        { threshold: 0.14 }
    );

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
    if (statsSectionRef.value) {
        observer.observe(statsSectionRef.value);
    }
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
    if (observer) observer.disconnect();
});
</script>

<template>
    <Head title="Smart Cashier &amp; Manajemen Sembako Digital" />

    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A] overflow-x-hidden selection:bg-emerald-200 selection:text-emerald-900">
        <!-- Sticky Glass Navbar (80px) -->
        <header
            :class="[
                'sticky top-0 z-40 transition-all duration-300 backdrop-blur-md',
                isScrolled
                    ? 'bg-white/90 border-b border-slate-200/90 shadow-sm'
                    : 'bg-white/75 border-b border-slate-200/50',
            ]"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
                <!-- Brand -->
                <Link :href="route('home')" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#059669] to-[#10B981] flex items-center justify-center text-white shadow-md shadow-emerald-600/20 group-hover:scale-105 transition-transform">
                        <Store class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-semibold tracking-tight text-[#0F172A]">NaikOmzet</span>
                            <span class="hidden sm:inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#ECFDF5] text-[#059669] border border-emerald-200/80">
                                Toko Firman
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 hidden sm:block">Smart Cashier &amp; Manajemen Sembako Digital</p>
                    </div>
                </Link>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-8 text-[15px] font-medium text-slate-600">
                    <a href="#fitur" class="nav-link-underline hover:text-[#059669] transition-colors">Fitur Utama</a>
                    <a href="#keunggulan" class="nav-link-underline hover:text-[#059669] transition-colors">Keunggulan</a>
                    <a href="#tentang" class="nav-link-underline hover:text-[#059669] transition-colors">Tentang</a>
                    <a href="#faq" class="nav-link-underline hover:text-[#059669] transition-colors">FAQ</a>
                </nav>

                <!-- CTA & Mobile Toggle -->
                <div class="flex items-center gap-3">
                    <Link
                        :href="targetRoute"
                        class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white font-semibold text-[15px] shadow-md shadow-emerald-600/20 transition-all hover:-translate-y-0.5 group"
                    >
                        <span>{{ user ? 'Buka Aplikasi' : 'Masuk ke Sistem' }}</span>
                        <ArrowRight class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                    </Link>

                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="lg:hidden p-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition"
                        aria-label="Toggle Menu"
                    >
                        <Menu v-if="!mobileMenuOpen" class="w-5 h-5" />
                        <X v-else class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Menu -->
            <div
                v-if="mobileMenuOpen"
                class="lg:hidden border-t border-slate-200/80 bg-white/95 backdrop-blur-md px-4 py-4 space-y-2 shadow-lg"
            >
                <a
                    href="#fitur"
                    @click="mobileMenuOpen = false"
                    class="block px-4 py-2.5 rounded-xl text-[15px] font-medium text-slate-700 hover:bg-[#ECFDF5] hover:text-[#059669] transition"
                >
                    Fitur Utama
                </a>
                <a
                    href="#keunggulan"
                    @click="mobileMenuOpen = false"
                    class="block px-4 py-2.5 rounded-xl text-[15px] font-medium text-slate-700 hover:bg-[#ECFDF5] hover:text-[#059669] transition"
                >
                    Keunggulan
                </a>
                <a
                    href="#tentang"
                    @click="mobileMenuOpen = false"
                    class="block px-4 py-2.5 rounded-xl text-[15px] font-medium text-slate-700 hover:bg-[#ECFDF5] hover:text-[#059669] transition"
                >
                    Tentang
                </a>
                <a
                    href="#faq"
                    @click="mobileMenuOpen = false"
                    class="block px-4 py-2.5 rounded-xl text-[15px] font-medium text-slate-700 hover:bg-[#ECFDF5] hover:text-[#059669] transition"
                >
                    FAQ
                </a>
                <div class="pt-2">
                    <Link
                        :href="targetRoute"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white font-semibold text-[15px] shadow-md transition"
                    >
                        <span>{{ user ? 'Buka Aplikasi' : 'Masuk ke Sistem' }}</span>
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </header>

        <!-- Hero Section (2 Columns) -->
        <section class="relative overflow-hidden bg-gradient-to-br from-white via-[#F8FAFC] to-[#ECFDF5]">
            <!-- Soft Ornaments -->
            <div class="animate-float-slow pointer-events-none absolute -top-28 -right-24 w-96 h-96 rounded-full bg-emerald-300/25 blur-3xl"></div>
            <div class="animate-float-slow pointer-events-none absolute bottom-0 -left-28 w-80 h-80 rounded-full bg-indigo-200/20 blur-3xl" style="animation-delay: 1.5s;"></div>
            <div
                class="pointer-events-none absolute inset-0 opacity-[0.035]"
                style="background-image: radial-gradient(#059669 1px, transparent 1px); background-size: 28px 28px;"
            ></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-16 lg:pt-20 lg:pb-24">
                <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                    <!-- Left Column -->
                    <div class="lg:col-span-6 space-y-6 animate-fade-up">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-emerald-200 shadow-sm text-[#059669] text-xs sm:text-[13px] font-semibold">
                            <Sparkles class="w-4 h-4 text-[#10B981]" />
                            <span>Toko Firman • Labuhan Ratu, Kedaton, Bandar Lampung</span>
                        </div>

                        <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold tracking-tight leading-[1.12] text-[#0F172A]">
                            Kelola Toko Lebih
                            <span class="text-[#059669]">Mudah</span>,
                            Pantau Omzet Lebih
                            <span class="bg-gradient-to-r from-[#059669] to-[#10B981] bg-clip-text text-transparent">Cepat.</span>
                        </h1>

                        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                            Sistem Smart Cashier modern untuk UMKM sembako. Catat transaksi Tunai, QRIS, dan Transfer dengan cepat, pantau shift serta pengeluaran kas, dan terima notifikasi stok menipis secara otomatis.
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <Link
                                :href="targetRoute"
                                class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-xl bg-gradient-to-r from-[#059669] to-[#10B981] hover:from-emerald-700 hover:to-emerald-600 text-white font-bold text-[15px] shadow-lg shadow-emerald-600/25 transition-all hover:-translate-y-0.5 hover:scale-[1.01] group"
                            >
                                <span>{{ user ? 'Lanjut ke Dashboard' : 'Masuk & Mulai Kasir' }}</span>
                                <ArrowRight class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                            </Link>
                            <a
                                href="#fitur"
                                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-300 hover:bg-[#ECFDF5]/60 text-[#0F172A] font-semibold text-[15px] shadow-sm transition-all"
                            >
                                <span>Lihat Fitur</span>
                            </a>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-2 text-[13px] font-medium text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <CheckCircle2 class="w-4 h-4 text-[#059669]" />
                                Tunai, QRIS &amp; Transfer
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <CheckCircle2 class="w-4 h-4 text-[#059669]" />
                                Kontrol Shift &amp; Kas
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <CheckCircle2 class="w-4 h-4 text-[#059669]" />
                                Laporan PDF &amp; Excel
                            </span>
                        </div>
                    </div>

                    <!-- Right Column: Interactive-style Dashboard Visual + Floating Cards -->
                    <div class="lg:col-span-6 relative">
                        <div class="relative mx-auto max-w-xl lg:max-w-none">
                            <!-- Main Mockup Window -->
                            <div class="rounded-3xl bg-white border border-slate-200/90 shadow-2xl shadow-slate-900/10 overflow-hidden">
                                <!-- Window Top Bar -->
                                <div class="px-5 py-3.5 bg-[#0F172A] text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                        <span class="ml-2 text-xs font-semibold text-slate-300">NaikOmzet POS • Dashboard Toko</span>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300">
                                        Live Sync
                                    </span>
                                </div>

                                <!-- Mockup Body -->
                                <div class="p-5 sm:p-6 bg-[#F8FAFC] space-y-4">
                                    <!-- Top Mini KPIs -->
                                    <div class="grid grid-cols-2 gap-3.5">
                                        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Omzet Hari Ini</span>
                                                <span class="w-7 h-7 rounded-lg bg-[#ECFDF5] text-[#059669] flex items-center justify-center">
                                                    <Wallet class="w-4 h-4" />
                                                </span>
                                            </div>
                                            <div class="mt-2 text-lg sm:text-xl font-extrabold text-[#0F172A]">Ringkasan Harian</div>
                                            <div class="mt-1 text-xs font-medium text-[#059669]">Terpantau real-time</div>
                                        </div>

                                        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Transaksi Kasir</span>
                                                <span class="w-7 h-7 rounded-lg bg-indigo-50 text-[#6366F1] flex items-center justify-center">
                                                    <Receipt class="w-4 h-4" />
                                                </span>
                                            </div>
                                            <div class="mt-2 text-lg sm:text-xl font-extrabold text-[#0F172A]">Nota Otomatis</div>
                                            <div class="mt-1 text-xs font-medium text-[#6366F1]">Tunai • QRIS • Transfer</div>
                                        </div>
                                    </div>

                                    <!-- Mini Trend Chart Visual -->
                                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <div class="text-xs font-bold text-[#0F172A]">Grafik Tren Penjualan</div>
                                                <div class="text-[11px] text-slate-400">Ilustrasi pantauan omzet mingguan</div>
                                            </div>
                                            <span class="px-2.5 py-1 rounded-lg bg-[#ECFDF5] text-[#059669] text-[11px] font-bold">
                                                7 Hari
                                            </span>
                                        </div>
                                        <div class="h-28 flex items-end gap-2 pt-2">
                                            <div
                                                v-for="bar in previewBars"
                                                :key="bar.day"
                                                class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end"
                                            >
                                                <div
                                                    class="w-full rounded-t-lg bg-gradient-to-t from-[#059669] to-[#10B981] transition-all duration-500"
                                                    :style="{ height: bar.height }"
                                                ></div>
                                                <span class="text-[10px] font-semibold text-slate-400">{{ bar.day }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Floating Card 1: Total Omzet & Transaksi -->
                            <div class="animate-float-card hidden sm:flex items-center gap-3 bg-white rounded-2xl border border-slate-200/90 shadow-xl px-4 py-3 absolute -top-5 -left-6 z-10">
                                <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#059669] flex items-center justify-center shrink-0">
                                    <TrendingUp class="w-5 h-5" />
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-400 uppercase">Total Omzet Hari Ini</div>
                                    <div class="text-sm font-extrabold text-[#0F172A]">Rekap &amp; Laba HPP</div>
                                </div>
                            </div>

                            <!-- Floating Card 2: Notifikasi Stok Menipis -->
                            <div class="animate-float-card-delayed hidden sm:flex items-center gap-3 bg-white rounded-2xl border border-amber-200 shadow-xl px-4 py-3 absolute -bottom-5 -left-4 z-10">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-[#F59E0B] flex items-center justify-center shrink-0">
                                    <AlertTriangle class="w-5 h-5" />
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-amber-700 uppercase">Notifikasi Stok Menipis</div>
                                    <div class="text-sm font-bold text-[#0F172A]">Peringatan Otomatis Aktif</div>
                                </div>
                            </div>

                            <!-- Floating Card 3: Status Transaksi Berhasil -->
                            <div class="animate-float-card hidden sm:flex items-center gap-2.5 bg-[#0F172A] text-white rounded-2xl shadow-xl px-4 py-3 absolute -bottom-4 -right-4 z-10 border border-slate-700">
                                <CheckCircle2 class="w-5 h-5 text-[#10B981] shrink-0" />
                                <div>
                                    <div class="text-xs font-bold">Transaksi Berhasil</div>
                                    <div class="text-[11px] text-slate-300">Stok terpotong &amp; struk siap</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section (Existing Data Only, Counter Animation) -->
        <section ref="statsSectionRef" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-md hover:-translate-y-1.5 hover:shadow-xl transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Katalog Sembako</span>
                        <div class="w-11 h-11 rounded-xl bg-[#ECFDF5] text-[#059669] flex items-center justify-center">
                            <Package class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-3 text-3xl font-extrabold text-[#0F172A] tabular-nums">{{ animatedCatalog }}+</div>
                    <p class="mt-1 text-sm text-slate-500">Katalog Produk Sembako</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-md hover:-translate-y-1.5 hover:shadow-xl transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pembayaran</span>
                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#6366F1] flex items-center justify-center">
                            <CreditCard class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-3 text-3xl font-extrabold text-[#6366F1] tabular-nums">{{ animatedMethods }} Metode</div>
                    <p class="mt-1 text-sm text-slate-500">Tunai, QRIS, Transfer</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-md hover:-translate-y-1.5 hover:shadow-xl transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Kontrol Laci</span>
                        <div class="w-11 h-11 rounded-xl bg-amber-50 text-[#F59E0B] flex items-center justify-center">
                            <Clock class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-3 text-3xl font-extrabold text-[#0F172A]">Shift &amp; Kas</div>
                    <p class="mt-1 text-sm text-slate-500">Hitung Selisih Otomatis</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-md hover:-translate-y-1.5 hover:shadow-xl transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Monitoring</span>
                        <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                            <Bell class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-3 text-3xl font-extrabold text-[#059669]">Real-Time</div>
                    <p class="mt-1 text-sm text-slate-500">Notifikasi Stok Menipis</p>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <div class="reveal text-center max-w-2xl mx-auto mb-14">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#ECFDF5] text-[#059669] text-xs font-bold uppercase tracking-wider">
                    Fitur Utama NaikOmzet
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3 leading-tight">
                    Semua Kebutuhan Operasional Toko dalam Satu Sistem
                </h2>
                <p class="text-base text-slate-600 mt-3 leading-relaxed">
                    Dirancang untuk membantu pemilik toko dan kasir mengelola operasional harian dengan lebih cepat, praktis, dan terkontrol.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="(feature, idx) in features"
                    :key="feature.title"
                    :style="{ transitionDelay: `${idx * 70}ms` }"
                    :class="[
                        'reveal group bg-white p-7 rounded-[20px] border border-slate-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between',
                        feature.borderHover,
                    ]"
                >
                    <div>
                        <div
                            :class="[
                                'w-12 h-12 rounded-2xl flex items-center justify-center mb-5 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3',
                                feature.iconBox,
                            ]"
                        >
                            <component :is="feature.icon" class="w-6 h-6" />
                        </div>
                        <h3 class="font-semibold text-lg text-[#0F172A]">{{ feature.title }}</h3>
                        <p class="text-[15px] text-slate-600 mt-2.5 leading-relaxed">
                            {{ feature.description }}
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <a
                            href="#preview-dashboard"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#059669] group-hover:gap-2.5 transition-all"
                        >
                            <span>Pelajari fitur</span>
                            <ArrowRight class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dashboard Preview Section -->
        <section id="preview-dashboard" class="bg-white border-y border-slate-200/80 py-20 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal text-center max-w-2xl mx-auto mb-12">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-indigo-50 text-[#6366F1] text-xs font-bold uppercase tracking-wider">
                        Preview Dashboard
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3">
                        Tampilan Dashboard yang Rapi &amp; Informatif
                    </h2>
                    <p class="text-base text-slate-600 mt-3 leading-relaxed">
                        Gambaran antarmuka NaikOmzet untuk memantau ringkasan omzet, grafik penjualan, total transaksi, produk terlaris, dan informasi stok secara langsung.
                    </p>
                </div>

                <!-- Browser Frame Preview -->
                <div class="reveal rounded-3xl border border-slate-200 bg-[#F8FAFC] shadow-2xl shadow-slate-900/10 overflow-hidden">
                    <div class="bg-[#0F172A] px-5 py-3.5 flex items-center justify-between text-white">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                            <span class="ml-3 text-xs font-medium text-slate-300">Preview Tampilan Aplikasi NaikOmzet</span>
                        </div>
                        <Link :href="targetRoute" class="text-xs font-semibold text-emerald-300 hover:text-white transition">
                            Buka Aplikasi →
                        </Link>
                    </div>

                    <div class="p-5 sm:p-8 grid lg:grid-cols-12 gap-6">
                        <!-- Mini Sidebar Preview -->
                        <div class="hidden lg:flex lg:col-span-3 flex-col bg-white rounded-2xl border border-slate-200 p-4 space-y-2">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-[#059669] text-white flex items-center justify-center">
                                    <Store class="w-4 h-4" />
                                </div>
                                <span class="font-bold text-sm text-[#0F172A]">NaikOmzet</span>
                            </div>
                            <div class="px-3 py-2 rounded-xl bg-[#059669] text-white text-xs font-semibold flex items-center gap-2">
                                <BarChart3 class="w-4 h-4" /> Dashboard
                            </div>
                            <div class="px-3 py-2 rounded-xl text-slate-600 text-xs font-semibold flex items-center gap-2">
                                <ShoppingCart class="w-4 h-4" /> Kasir (POS)
                            </div>
                            <div class="px-3 py-2 rounded-xl text-slate-600 text-xs font-semibold flex items-center gap-2">
                                <Package class="w-4 h-4" /> Produk &amp; Stok
                            </div>
                            <div class="px-3 py-2 rounded-xl text-slate-600 text-xs font-semibold flex items-center gap-2">
                                <Clock class="w-4 h-4" /> Shift Kasir
                            </div>
                        </div>

                        <!-- Mini Main Dashboard Preview -->
                        <div class="lg:col-span-9 space-y-5">
                            <!-- 3 Summary Cards -->
                            <div class="grid sm:grid-cols-3 gap-4">
                                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                                    <div class="text-xs font-semibold text-slate-400 uppercase">Ringkasan Omzet</div>
                                    <div class="mt-2 text-lg font-extrabold text-[#0F172A]">Omzet &amp; Laba Kotor</div>
                                    <div class="text-xs text-[#059669] mt-1 font-medium">Terhitung otomatis dari HPP</div>
                                </div>
                                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                                    <div class="text-xs font-semibold text-slate-400 uppercase">Total Transaksi</div>
                                    <div class="mt-2 text-lg font-extrabold text-[#0F172A]">Riwayat Nota POS</div>
                                    <div class="text-xs text-[#6366F1] mt-1 font-medium">Filter kasir, tanggal &amp; metode</div>
                                </div>
                                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                                    <div class="text-xs font-semibold text-slate-400 uppercase">Informasi Stok</div>
                                    <div class="mt-2 text-lg font-extrabold text-[#0F172A]">Pantauan Real-Time</div>
                                    <div class="text-xs text-[#F59E0B] mt-1 font-medium">Status Aman, Menipis &amp; Habis</div>
                                </div>
                            </div>

                            <!-- Chart + Top Products -->
                            <div class="grid sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <div class="font-bold text-sm text-[#0F172A]">Grafik Penjualan</div>
                                            <div class="text-xs text-slate-400">7 Hari, 12 Minggu, Bulanan, Tahunan</div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg bg-[#ECFDF5] text-[#059669] text-xs font-bold">Tren Omzet</span>
                                    </div>
                                    <div class="h-32 flex items-end gap-2.5">
                                        <div
                                            v-for="bar in previewBars"
                                            :key="`prev-${bar.day}`"
                                            class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end"
                                        >
                                            <div
                                                class="w-full rounded-t-lg bg-gradient-to-t from-[#059669] to-[#10B981]"
                                                :style="{ height: bar.height }"
                                            ></div>
                                            <span class="text-[11px] text-slate-400 font-medium">{{ bar.day }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="font-bold text-sm text-[#0F172A]">Produk Terlaris</div>
                                        <div class="text-xs text-slate-400 mb-3">5 produk dengan unit terjual terbanyak</div>
                                    </div>
                                    <div class="space-y-2.5">
                                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50">
                                            <span class="font-semibold text-[#0F172A]">Sembako Utama</span>
                                            <span class="px-2 py-0.5 rounded-full bg-[#ECFDF5] text-[#059669] font-bold">Top</span>
                                        </div>
                                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50">
                                            <span class="font-semibold text-[#0F172A]">Makanan Instan</span>
                                            <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-[#6366F1] font-bold">Populer</span>
                                        </div>
                                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50">
                                            <span class="font-semibold text-[#0F172A]">Minuman &amp; Kopi</span>
                                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-[#F59E0B] font-bold">Stabil</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section (4 Steps) -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <div class="reveal text-center max-w-2xl mx-auto mb-14">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#ECFDF5] text-[#059669] text-xs font-bold uppercase tracking-wider">
                    Cara Kerja Sistem
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3">
                    Empat Langkah Mudah Memulai NaikOmzet
                </h2>
                <p class="text-base text-slate-600 mt-3 leading-relaxed">
                    Alur kerja sederhana agar pemilik toko dan petugas kasir dapat langsung beradaptasi tanpa kesulitan.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div
                    v-for="(item, idx) in steps"
                    :key="item.step"
                    :style="{ transitionDelay: `${idx * 80}ms` }"
                    class="reveal relative bg-white rounded-[20px] border border-slate-200/90 p-6 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300"
                >
                    <div class="flex items-center justify-between mb-5">
                        <div :class="['w-12 h-12 rounded-2xl flex items-center justify-center', item.accent]">
                            <component :is="item.icon" class="w-6 h-6" />
                        </div>
                        <span class="text-2xl font-extrabold text-slate-200">{{ item.step }}</span>
                    </div>
                    <h3 class="font-semibold text-lg text-[#0F172A]">{{ item.title }}</h3>
                    <p class="text-[15px] text-slate-600 mt-2 leading-relaxed">{{ item.description }}</p>
                </div>
            </div>
        </section>

        <!-- Advantages Section (#keunggulan) -->
        <section id="keunggulan" class="bg-white border-y border-slate-200/80 py-20 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-12 gap-12 items-start">
                    <div class="lg:col-span-5 reveal space-y-4">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-amber-50 text-[#F59E0B] text-xs font-bold uppercase tracking-wider">
                            Keunggulan NaikOmzet
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] leading-tight">
                            Mengapa Toko Sembako Memilih NaikOmzet?
                        </h2>
                        <p class="text-base text-slate-600 leading-relaxed">
                            Dibangun khusus untuk kebutuhan operasional UMKM ritel agar pencatatan transaksi, kontrol laci kasir, dan pemantauan stok berjalan selaras.
                        </p>
                        <div class="pt-2">
                            <Link
                                :href="targetRoute"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-[15px] transition group"
                            >
                                <span>Coba Sistem Sekarang</span>
                                <ArrowRight class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                            </Link>
                        </div>
                    </div>

                    <div class="lg:col-span-7 grid sm:grid-cols-2 gap-5">
                        <div
                            v-for="(adv, idx) in advantages"
                            :key="adv.title"
                            :style="{ transitionDelay: `${idx * 60}ms` }"
                            class="reveal bg-[#F8FAFC] rounded-2xl border border-slate-200/80 p-5 hover:bg-white hover:shadow-lg hover:-translate-y-1 transition-all duration-200"
                        >
                            <div :class="['w-10 h-10 rounded-xl flex items-center justify-center mb-3.5', adv.color]">
                                <component :is="adv.icon" class="w-5 h-5" />
                            </div>
                            <h3 class="font-semibold text-base text-[#0F172A]">{{ adv.title }}</h3>
                            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">{{ adv.description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About / Roles & Team Section (#tentang) -->
        <section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <div class="reveal text-center max-w-2xl mx-auto mb-12">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#ECFDF5] text-[#059669] text-xs font-bold uppercase tracking-wider">
                    Tentang Sistem &amp; Hak Akses
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3">
                    Pembagian Peran yang Jelas &amp; Aman
                </h2>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <div class="reveal bg-white rounded-3xl border border-slate-200/90 p-7 sm:p-8 shadow-sm space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-[#059669] text-white flex items-center justify-center shrink-0">
                            <ShieldCheck class="w-6 h-6" />
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-[#0F172A]">Pemilik Toko (Admin)</h3>
                            <p class="text-sm text-slate-500">Kontrol penuh produk, stok, supplier, laporan, &amp; persetujuan</p>
                        </div>
                    </div>
                    <ul class="space-y-2.5 text-[15px] text-slate-600 pt-1">
                        <li class="flex items-center gap-2.5"><CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0" /> Kelola 150+ produk, harga modal/jual, kategori, &amp; supplier</li>
                        <li class="flex items-center gap-2.5"><CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0" /> Pantau shift kasir aktif, pengeluaran kas, &amp; setujui refund</li>
                        <li class="flex items-center gap-2.5"><CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0" /> Analisis laba kotor &amp; ekspor laporan PDF/Excel</li>
                    </ul>
                </div>

                <div class="reveal bg-white rounded-3xl border border-slate-200/90 p-7 sm:p-8 shadow-sm space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-[#0F172A] text-white flex items-center justify-center shrink-0">
                            <Package class="w-6 h-6 text-[#10B981]" />
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-[#0F172A]">Petugas Kasir (Penjaga Toko)</h3>
                            <p class="text-sm text-slate-500">Fokus pelayanan cepat, shift harian, &amp; pantauan stok</p>
                        </div>
                    </div>
                    <ul class="space-y-2.5 text-[15px] text-slate-600 pt-1">
                        <li class="flex items-center gap-2.5"><CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0" /> Dashboard ringkas penjualan pribadi, kas laci, &amp; alert stok</li>
                        <li class="flex items-center gap-2.5"><CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0" /> Buka/tutup shift kasir, catat pengeluaran kas, &amp; cetak ulang struk</li>
                        <li class="flex items-center gap-2.5"><CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0" /> Terproteksi: tidak bisa mengubah harga atau menghapus data inti</li>
                    </ul>
                </div>
            </div>

            <!-- Tim Perancang & Pengembang -->
            <div class="mt-16 reveal">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#059669]">
                        <Users class="w-4 h-4" />
                        <span>Tim Perancang &amp; Pengembang</span>
                    </span>
                    <h3 class="text-2xl font-extrabold text-[#0F172A] mt-1">Kelas IF 23 Dx</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Dirancang dan dikembangkan untuk digitalisasi operasional UMKM Toko Firman.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div
                        v-for="member in teamMembers"
                        :key="member.npm"
                        class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md hover:border-emerald-300 transition flex items-center lg:flex-col lg:text-center gap-3.5"
                    >
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#059669] to-[#10B981] text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-sm">
                            {{ member.initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-[#0F172A] leading-snug">{{ member.name }}</div>
                            <div class="text-xs font-mono text-[#059669] mt-1">NPM {{ member.npm }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Accordion Section (#faq) -->
        <section id="faq" class="bg-white border-t border-slate-200/80 py-20 lg:py-24">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal text-center mb-12">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#ECFDF5] text-[#059669] text-xs font-bold uppercase tracking-wider">
                        FAQ
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] mt-3">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="text-base text-slate-600 mt-2">
                        Informasi singkat seputar penggunaan sistem NaikOmzet di toko Anda.
                    </p>
                </div>

                <div class="space-y-3.5 reveal">
                    <div
                        v-for="(faq, idx) in faqs"
                        :key="faq.question"
                        class="rounded-2xl border border-slate-200 bg-[#F8FAFC] overflow-hidden transition-colors"
                        :class="{ 'bg-white border-emerald-300 shadow-sm': openFaqIndex === idx }"
                    >
                        <button
                            type="button"
                            @click="toggleFaq(idx)"
                            class="w-full px-6 py-4.5 text-left flex items-center justify-between gap-4 font-semibold text-base text-[#0F172A] hover:text-[#059669] transition-colors"
                        >
                            <span>{{ faq.question }}</span>
                            <ChevronDown
                                class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-300"
                                :class="{ 'rotate-180 text-[#059669]': openFaqIndex === idx }"
                            />
                        </button>
                        <div
                            class="grid transition-all duration-300 ease-in-out"
                            :class="openFaqIndex === idx ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                        >
                            <div class="overflow-hidden">
                                <p class="px-6 pb-5 text-[15px] text-slate-600 leading-relaxed">
                                    {{ faq.answer }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call To Action Banner -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0F172A] via-emerald-900 to-[#059669] p-8 sm:p-12 lg:p-14 text-white shadow-2xl">
                <div class="animate-float-slow pointer-events-none absolute -right-16 -top-16 w-72 h-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
                    <div class="max-w-2xl space-y-3">
                        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                            Mulai Kelola Toko Lebih Praktis Bersama NaikOmzet.
                        </h2>
                        <p class="text-base text-emerald-100/90 leading-relaxed">
                            Optimalkan operasional toko sembako dengan sistem kasir dan manajemen yang lebih modern.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <Link
                            :href="targetRoute"
                            class="inline-flex items-center gap-2.5 px-7 py-4 rounded-xl bg-white hover:bg-[#ECFDF5] text-[#059669] font-extrabold text-[15px] shadow-lg transition-all hover:-translate-y-0.5 group"
                        >
                            <span>Masuk ke Sistem Sekarang</span>
                            <ArrowRight class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-slate-100">
                    <div class="md:col-span-5 space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#059669] to-[#10B981] flex items-center justify-center text-white shadow-sm">
                                <Store class="w-5 h-5" />
                            </div>
                            <div>
                                <div class="font-bold text-lg text-[#0F172A]">NaikOmzet</div>
                                <div class="text-xs font-medium text-[#059669]">Toko Firman • Bandar Lampung</div>
                            </div>
                        </div>
                        <p class="text-sm text-slate-500 leading-relaxed max-w-sm">
                            Aplikasi Smart Cashier dan manajemen operasional toko sembako digital untuk membantu UMKM mencatat transaksi, mengontrol stok, dan memantau omzet secara akurat.
                        </p>
                    </div>

                    <div class="md:col-span-3 space-y-3">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Navigasi Halaman</div>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li><a href="#fitur" class="hover:text-[#059669] transition">Fitur Utama</a></li>
                            <li><a href="#keunggulan" class="hover:text-[#059669] transition">Keunggulan</a></li>
                            <li><a href="#tentang" class="hover:text-[#059669] transition">Tentang</a></li>
                            <li><a href="#faq" class="hover:text-[#059669] transition">FAQ</a></li>
                        </ul>
                    </div>

                    <div class="md:col-span-4 space-y-3">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Fitur</div>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li>Kasir (POS) Tunai, QRIS &amp; Transfer</li>
                            <li>Notifikasi &amp; Kontrol Stok Otomatis</li>
                            <li>Shift Kasir, Pengeluaran Kas &amp; Refund</li>
                            <li>Laporan Omzet &amp; Ekspor PDF/Excel</li>
                        </ul>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                    <div>© {{ new Date().getFullYear() }} NaikOmzet — Smart Cashier &amp; Manajemen Sembako Digital.</div>
                    <div>Dikembangkan oleh Tim IF 23 Dx untuk Toko Firman.</div>
                </div>
            </div>
        </footer>
    </div>
</template>
