<script setup>
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    ShoppingCart,
    History,
    Wallet,
    Banknote,
    CreditCard,
    Receipt,
    AlertTriangle,
    AlertCircle,
    Clock,
    CheckCircle2,
    ArrowUpRight,
    Bell,
    PlayCircle,
    StopCircle,
} from 'lucide-vue-next';

const props = defineProps({
    summary: Object,
    operational: Object,
    lowStockProducts: Array,
    outOfStockProducts: Array,
    recentTransactions: Array,
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
const showShiftNotice = ref(false);

const formatRupiah = (val) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val || 0);

const formatDateTime = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const paymentLabel = (method) => {
    if (method === 'qris') return 'QRIS';
    if (method === 'transfer') return 'Transfer';
    return 'Tunai';
};

const handleShiftAction = () => {
    if (!props.operational?.shift_module_ready) {
        showShiftNotice.value = true;
    }
};
</script>

<template>
    <Head title="Dashboard Kasir" />

    <AuthenticatedLayout>
        <div class="space-y-7">
            <!-- Header & Quick Actions -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#111827] via-slate-800 to-emerald-900 p-6 sm:p-8 text-white shadow-lg flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-emerald-300 mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Panel Operasional Kasir</span>
                    </div>
                    <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight leading-tight">
                        Halo, {{ user?.name }}
                    </h1>
                    <p class="text-sm sm:text-[15px] text-slate-300 mt-1.5 leading-relaxed">
                        Ringkasan penjualan pribadi, status kas, dan stok toko hari ini.
                    </p>
                </div>

                <div class="relative z-10 flex flex-wrap items-center gap-3 shrink-0">
                    <Link
                        :href="route('pos.index')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-sm font-bold shadow-lg shadow-emerald-500/25 transition hover:-translate-y-0.5 active:scale-95"
                    >
                        <ShoppingCart class="w-4 h-4" />
                        <span>Mulai Transaksi</span>
                    </Link>

                    <Link
                        :href="route('transactions.index')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-semibold backdrop-blur-sm transition"
                    >
                        <History class="w-4 h-4" />
                        <span>Lihat Riwayat</span>
                    </Link>

                    <Link
                        v-if="!operational.shift_is_open"
                        :href="route('shifts.index')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#111827] hover:bg-slate-100 text-sm font-bold transition"
                    >
                        <PlayCircle class="w-4 h-4 text-[#059669]" />
                        <span>Buka Shift</span>
                    </Link>
                    <Link
                        v-else
                        :href="route('shifts.index')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-sm font-bold transition"
                    >
                        <StopCircle class="w-4 h-4" />
                        <span>Tutup Shift</span>
                    </Link>
                </div>
            </div>

            <!-- Shift Tahap 3 Notice -->
            <div
                v-if="showShiftNotice"
                class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-start justify-between gap-3 text-sm text-amber-800"
            >
                <div class="flex items-start gap-3">
                    <Clock class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                    <div>
                        <p class="font-bold">Modul Shift Kasir disiapkan pada Tahap 3</p>
                        <p class="text-[13px] text-amber-700 mt-1">
                            Saat ini Anda tetap bisa melakukan transaksi POS dan memantau kas harian. Fitur Buka/Tutup Shift &amp; Pengeluaran Kas akan aktif penuh setelah Tahap 3 selesai.
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="showShiftNotice = false"
                    class="text-[13px] font-semibold text-amber-700 hover:text-amber-900"
                >
                    Tutup
                </button>
            </div>

            <!-- A. Ringkasan Penjualan Hari Ini -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[13px] font-semibold uppercase tracking-wider text-[#64748B]">Penjualan Hari Ini</span>
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center shrink-0">
                            <Wallet class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-4 text-[26px] sm:text-[28px] font-extrabold text-[#111827] leading-tight tabular-nums">
                        {{ formatRupiah(summary.today_sales) }}
                    </div>
                    <p class="text-[13px] text-[#64748B] mt-2">Total omzet transaksi Anda hari ini</p>
                </div>

                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[13px] font-semibold uppercase tracking-wider text-[#64748B]">Jumlah Transaksi</span>
                        <div class="w-11 h-11 rounded-xl bg-slate-100 text-[#111827] flex items-center justify-center shrink-0">
                            <Receipt class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-4 text-[26px] sm:text-[28px] font-extrabold text-[#111827] leading-tight tabular-nums">
                        {{ summary.today_transactions }} <span class="text-sm font-semibold text-[#64748B]">nota</span>
                    </div>
                    <p class="text-[13px] text-[#64748B] mt-2">Struk tercatat hari ini</p>
                </div>

                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[13px] font-semibold uppercase tracking-wider text-[#64748B]">Pembayaran Tunai</span>
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center shrink-0">
                            <Banknote class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-4 text-[26px] sm:text-[28px] font-extrabold text-[#059669] leading-tight tabular-nums">
                        {{ formatRupiah(summary.today_cash) }}
                    </div>
                    <p class="text-[13px] text-[#64748B] mt-2">Uang tunai masuk dari penjualan</p>
                </div>

                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[13px] font-semibold uppercase tracking-wider text-[#64748B]">Non-Tunai (QRIS/Transfer)</span>
                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <CreditCard class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="mt-4 text-[26px] sm:text-[28px] font-extrabold text-[#111827] leading-tight tabular-nums">
                        {{ formatRupiah(summary.today_non_cash) }}
                    </div>
                    <p class="text-[13px] text-[#64748B] mt-2">Pembayaran digital tercatat hari ini</p>
                </div>
            </div>

            <!-- B. Informasi Operasional -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5">
                <Link
                    :href="route('shifts.index')"
                    class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between h-full"
                >
                    <div class="text-[13px] font-semibold text-[#64748B]">Status Shift Kasir</div>
                    <div class="mt-3 flex items-center gap-2">
                        <span
                            :class="operational.shift_is_open ? 'bg-emerald-100 text-[#059669]' : 'bg-amber-100 text-amber-700'"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-bold"
                        >
                            <CheckCircle2 v-if="operational.shift_is_open" class="w-4 h-4" />
                            <Clock v-else class="w-4 h-4" />
                            <span>{{ operational.shift_is_open ? 'Shift Aktif' : 'Belum Dibuka' }}</span>
                        </span>
                    </div>
                </Link>

                <Link
                    :href="route('shifts.index')"
                    class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between h-full"
                >
                    <div class="text-[13px] font-semibold text-[#64748B]">Modal Awal Kasir</div>
                    <div class="mt-3 text-xl font-extrabold text-[#111827] tabular-nums">
                        {{ formatRupiah(operational.opening_balance) }}
                    </div>
                </Link>

                <Link
                    :href="route('shifts.index')"
                    class="bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-sm hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between h-full"
                >
                    <div class="text-[13px] font-semibold text-[#64748B]">Total Uang Kas Saat Ini</div>
                    <div class="mt-3 text-xl font-extrabold text-[#059669] tabular-nums">
                        {{ formatRupiah(operational.current_cash) }}
                    </div>
                </Link>

                <Link
                    :href="route('stock-info.index', { status: 'low' })"
                    class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-sm hover:border-amber-400 hover:bg-amber-50 hover:shadow-md transition flex flex-col justify-between h-full cursor-pointer"
                >
                    <div class="flex items-center justify-between text-[13px] font-semibold text-amber-800">
                        <span>Produk Stok Menipis</span>
                        <ArrowUpRight class="w-4 h-4" />
                    </div>
                    <div class="mt-2.5 flex items-center justify-between">
                        <span class="text-xl font-extrabold text-amber-900">{{ operational.low_stock_count }} produk</span>
                        <AlertTriangle class="w-5 h-5 text-amber-500" />
                    </div>
                    <div class="mt-1.5 text-xs font-medium text-amber-700">Klik untuk lihat daftar</div>
                </Link>

                <Link
                    :href="route('stock-info.index', { status: 'out' })"
                    class="rounded-2xl border border-red-200 bg-red-50/50 p-5 shadow-sm hover:border-red-400 hover:bg-red-50 hover:shadow-md transition flex flex-col justify-between h-full cursor-pointer"
                >
                    <div class="flex items-center justify-between text-[13px] font-semibold text-red-800">
                        <span>Produk Stok Habis</span>
                        <ArrowUpRight class="w-4 h-4" />
                    </div>
                    <div class="mt-2.5 flex items-center justify-between">
                        <span class="text-xl font-extrabold text-red-900">{{ operational.out_of_stock_count }} produk</span>
                        <AlertCircle class="w-5 h-5 text-red-500" />
                    </div>
                    <div class="mt-1.5 text-xs font-medium text-red-700">Klik untuk lihat daftar</div>
                </Link>
            </div>

            <!-- C & D. Transaksi Terbaru + Notifikasi -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Transaksi Terbaru -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="font-bold text-base text-[#111827]">Transaksi Terbaru</h2>
                            <p class="text-[13px] text-[#64748B] mt-0.5">5 transaksi terakhir yang Anda proses</p>
                        </div>
                        <Link
                            :href="route('transactions.index')"
                            class="text-[13px] font-semibold text-[#059669] hover:text-emerald-700 inline-flex items-center gap-1"
                        >
                            <span>Lihat Semua</span>
                            <ArrowUpRight class="w-4 h-4" />
                        </Link>
                    </div>

                    <div v-if="recentTransactions.length > 0" class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-xs text-[#64748B] uppercase">
                                <tr>
                                    <th class="text-left px-6 py-3.5 font-semibold">Invoice</th>
                                    <th class="text-left px-4 py-3.5 font-semibold">Pelanggan</th>
                                    <th class="text-left px-4 py-3.5 font-semibold">Metode</th>
                                    <th class="text-right px-6 py-3.5 font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="trx in recentTransactions" :key="trx.id" class="hover:bg-slate-50/70">
                                    <td class="px-6 py-3.5">
                                        <Link
                                            :href="route('transactions.show', trx.id)"
                                            class="font-semibold text-[#059669] hover:underline"
                                        >
                                            {{ trx.invoice_number }}
                                        </Link>
                                        <div class="text-xs text-[#64748B] mt-0.5">{{ formatDateTime(trx.created_at) }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-[#111827]">
                                        {{ trx.customer_name || 'Pelanggan Umum' }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ paymentLabel(trx.payment_method) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-bold text-[#111827]">
                                        {{ formatRupiah(trx.total_amount) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="p-10 text-center text-sm text-[#64748B]">
                        Belum ada transaksi yang Anda catat. Klik <strong>Mulai Transaksi</strong> untuk melayani pelanggan.
                    </div>
                </div>

                <!-- Notifikasi Operasional -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#059669] flex items-center justify-center shrink-0">
                            <Bell class="w-5 h-5" />
                        </div>
                        <div>
                            <h2 class="font-bold text-base text-[#111827]">Notifikasi Operasional</h2>
                            <p class="text-[13px] text-[#64748B]">Hal penting yang perlu diperhatikan kasir</p>
                        </div>
                    </div>

                    <div class="p-6 space-y-3.5">
                        <div
                            v-if="!operational.shift_is_open"
                            class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-[13px] text-amber-800"
                        >
                            <Clock class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" />
                            <div>
                                <div class="font-bold">Shift Kasir Belum Dibuka</div>
                                <div class="text-amber-700 mt-0.5">Pastikan modal awal laci kasir dicatat sebelum mulai shift.</div>
                            </div>
                        </div>

                        <Link
                            v-if="outOfStockProducts.length > 0"
                            :href="route('stock-info.index', { status: 'out' })"
                            class="block p-3.5 rounded-xl bg-red-50 border border-red-200 hover:border-red-400 text-[13px] text-red-800 space-y-1.5 transition"
                        >
                            <div class="flex items-center justify-between font-bold">
                                <span class="flex items-center gap-2">
                                    <AlertCircle class="w-4 h-4 text-red-600 shrink-0" />
                                    <span>Produk Stok Habis ({{ operational.out_of_stock_count }})</span>
                                </span>
                                <ArrowUpRight class="w-4 h-4" />
                            </div>
                            <ul class="space-y-1 pl-6 list-disc text-red-700">
                                <li v-for="item in outOfStockProducts" :key="item.id">
                                    {{ item.name }} ({{ item.sku }}) — <strong>0 {{ item.unit }}</strong>
                                </li>
                            </ul>
                        </Link>

                        <Link
                            v-if="lowStockProducts.length > 0"
                            :href="route('stock-info.index', { status: 'low' })"
                            class="block p-3.5 rounded-xl bg-amber-50 border border-amber-200 hover:border-amber-400 text-[13px] text-amber-800 space-y-1.5 transition"
                        >
                            <div class="flex items-center justify-between font-bold">
                                <span class="flex items-center gap-2">
                                    <AlertTriangle class="w-4 h-4 text-amber-600 shrink-0" />
                                    <span>Produk Stok Hampir Habis ({{ operational.low_stock_count }})</span>
                                </span>
                                <ArrowUpRight class="w-4 h-4" />
                            </div>
                            <ul class="space-y-1 pl-6 list-disc text-amber-700">
                                <li v-for="item in lowStockProducts" :key="item.id">
                                    {{ item.name }} — sisa <strong>{{ item.stock }} {{ item.unit }}</strong> (min: {{ item.min_stock }})
                                </li>
                            </ul>
                        </Link>

                        <div
                            v-if="recentTransactions.length > 0"
                            class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 text-[13px] text-emerald-800"
                        >
                            <CheckCircle2 class="w-4 h-4 text-[#059669] shrink-0 mt-0.5" />
                            <div>
                                <div class="font-bold">Transaksi Terakhir: {{ recentTransactions[0].invoice_number }}</div>
                                <div class="text-emerald-700 mt-0.5">
                                    {{ formatRupiah(recentTransactions[0].total_amount) }} ({{ paymentLabel(recentTransactions[0].payment_method) }})
                                </div>
                            </div>
                        </div>

                        <div
                            v-if="operational.shift_is_open && outOfStockProducts.length === 0 && lowStockProducts.length === 0 && recentTransactions.length === 0"
                            class="py-6 text-center text-sm text-[#64748B]"
                        >
                            Semua kondisi operasional toko aman.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
