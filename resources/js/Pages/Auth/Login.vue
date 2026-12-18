<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Store,
    LogIn,
    Mail,
    Lock,
    Eye,
    EyeOff,
    ArrowLeft,
    Package,
    CreditCard,
    Bell,
    TrendingUp,
    ShieldCheck,
} from 'lucide-vue-next';

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Masuk" />

    <div class="min-h-screen bg-[#F1F8F6] text-[#172033] flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden">
        <!-- Subtle Page Background Ornaments -->
        <div class="pointer-events-none absolute -top-28 -left-24 w-96 h-96 rounded-full bg-[#10B981]/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-24 w-96 h-96 rounded-full bg-[#047857]/15 blur-3xl"></div>

        <div class="animate-fade-up relative w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden grid lg:grid-cols-12">
            <!-- Left Branding Sidebar (Dark Navy -> Emerald Green) -->
            <div class="lg:col-span-5 bg-gradient-to-br from-[#17243A] via-[#12383D] to-[#047857] text-white p-6 sm:p-8 lg:p-9 flex flex-col justify-between relative overflow-hidden">
                <!-- Abstract Circular Decorations -->
                <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-[#10B981]/20 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-14 w-56 h-56 rounded-full bg-[#10B981]/15 blur-2xl"></div>
                <div class="pointer-events-none absolute right-6 bottom-20 w-24 h-24 rounded-full border border-white/10"></div>

                <div class="space-y-6 relative z-10">
                    <Link
                        href="/"
                        class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-300 hover:text-white transition-colors group"
                    >
                        <ArrowLeft class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" />
                        <span>Kembali ke Beranda</span>
                    </Link>

                    <!-- Enlarged Brand Logo -->
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#10B981] to-[#047857] flex items-center justify-center text-white shadow-lg shadow-emerald-950/40 ring-1 ring-white/20 shrink-0">
                            <Store class="w-6 h-6" />
                        </div>
                        <div>
                            <div class="text-2xl font-extrabold tracking-tight leading-none">NaikOmzet</div>
                            <div class="text-xs font-medium text-emerald-300 mt-1">Toko Firman • Bandar Lampung</div>
                        </div>
                    </div>

                    <!-- Headline & Description -->
                    <div class="space-y-2.5">
                        <h2 class="text-xl sm:text-2xl font-extrabold leading-snug tracking-tight">
                            Kelola Penjualan &amp; Shift Harian Tanpa Ribet
                        </h2>
                        <p class="text-[13px] text-slate-300 leading-relaxed">
                            Satu platform kasir digital terintegrasi antara Pemilik Toko dan Petugas Kasir untuk transaksi cepat, stok akurat, dan rekap kas otomatis.
                        </p>
                    </div>

                    <!-- Mini POS Dashboard Illustration (hidden on very small mobile to save space) -->
                    <div class="hidden sm:block rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <TrendingUp class="w-4 h-4 text-[#10B981]" />
                                <span class="text-xs font-semibold text-white">Ringkasan Kasir Real-Time</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#10B981]/20 text-emerald-200">
                                POS Aktif
                            </span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 items-end h-10 pt-1">
                            <div class="bg-white/15 rounded-md h-5"></div>
                            <div class="bg-[#10B981]/70 rounded-md h-8"></div>
                            <div class="bg-[#10B981] rounded-md h-10"></div>
                        </div>
                    </div>

                    <!-- Key Highlights with Modern Icons -->
                    <ul class="space-y-3 text-[13px] text-slate-100">
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-[#10B981] flex items-center justify-center shrink-0">
                                <Package class="w-4 h-4" />
                            </div>
                            <span>150+ katalog sembako siap transaksi</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-[#10B981] flex items-center justify-center shrink-0">
                                <CreditCard class="w-4 h-4" />
                            </div>
                            <span>Pembayaran Tunai, QRIS, &amp; Transfer Bank</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-[#10B981] flex items-center justify-center shrink-0">
                                <Bell class="w-4 h-4" />
                            </div>
                            <span>Notifikasi stok menipis &amp; pengawasan shift kasir</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-6 mt-6 border-t border-white/10 flex items-center justify-between text-xs text-slate-300/90 relative z-10">
                    <span class="inline-flex items-center gap-1.5">
                        <ShieldCheck class="w-4 h-4 text-[#10B981]" />
                        Akses Terproteksi Role
                    </span>
                    <span>IF 23 Dx</span>
                </div>
            </div>

            <!-- Right Login Form (Clean White) -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="max-w-md w-full mx-auto">
                    <div class="mb-8">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F1F8F6] text-[#047857] mb-3">
                            Portal Masuk Sistem
                        </span>
                        <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#172033] tracking-tight">
                            Masuk ke Akun Anda
                        </h1>
                        <p class="text-[15px] text-[#64748B] mt-1.5 leading-relaxed">
                            Silakan masukkan email dan kata sandi Anda untuk mulai mengelola kasir dan operasional toko.
                        </p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-5">
                        <!-- Email Input -->
                        <div>
                            <label for="email" class="block text-[13px] font-semibold text-[#172033] mb-2">
                                Email
                            </label>
                            <div class="relative group">
                                <Mail class="w-4 h-4 text-[#64748B] group-focus-within:text-[#047857] transition-colors absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autofocus
                                    placeholder="nama@naikomzet.com"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-[15px] text-[#172033] placeholder:text-slate-400 focus:bg-white focus:border-[#10B981] focus:ring-2 focus:ring-[#10B981]/20 transition-all"
                                />
                            </div>
                            <p v-if="form.errors.email" class="mt-1.5 text-xs text-red-600 font-medium">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <!-- Password Input -->
                        <div>
                            <label for="password" class="block text-[13px] font-semibold text-[#172033] mb-2">
                                Kata Sandi
                            </label>
                            <div class="relative group">
                                <Lock class="w-4 h-4 text-[#64748B] group-focus-within:text-[#047857] transition-colors absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                                <input
                                    id="password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    placeholder="••••••••"
                                    class="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-[15px] text-[#172033] placeholder:text-slate-400 focus:bg-white focus:border-[#10B981] focus:ring-2 focus:ring-[#10B981]/20 transition-all"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg text-[#64748B] hover:text-[#172033] hover:bg-slate-100 transition-colors"
                                    :title="showPassword ? 'Sembunyikan sandi' : 'Lihat sandi'"
                                >
                                    <EyeOff v-if="showPassword" class="w-4 h-4" />
                                    <Eye v-else class="w-4 h-4" />
                                </button>
                            </div>
                            <p v-if="form.errors.password" class="mt-1.5 text-xs text-red-600 font-medium">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[#64748B] hover:text-[#172033] cursor-pointer select-none transition-colors">
                                <input
                                    v-model="form.remember"
                                    type="checkbox"
                                    class="w-4 h-4 rounded border-slate-300 text-[#047857] focus:ring-[#10B981]/30 transition"
                                />
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full flex items-center justify-center gap-2.5 py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#047857] to-[#10B981] hover:from-[#065f46] hover:to-[#059669] text-white font-bold text-[15px] shadow-lg shadow-emerald-600/25 hover:-translate-y-0.5 active:scale-[0.99] transition-all duration-200 disabled:opacity-50 disabled:pointer-events-none"
                        >
                            <LogIn class="w-4 h-4" />
                            <span>{{ form.processing ? 'Memproses...' : 'Masuk ke Sistem' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
