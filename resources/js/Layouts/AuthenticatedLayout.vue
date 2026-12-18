<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    ShoppingCart,
    Package,
    Tags,
    Boxes,
    Truck,
    ShoppingBasket,
    History,
    BarChart3,
    Users,
    UserCheck,
    Activity,
    Clock,
    Wallet,
    LogOut,
    Menu,
    X,
    Store,
    CheckCircle2,
    AlertCircle,
    AlertTriangle,
    Bell,
} from 'lucide-vue-next';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => user.value?.role === 'admin');
const stockAlerts = computed(() => page.props.stockAlerts);
const totalAlertCount = computed(() =>
    (stockAlerts.value?.low_stock_count || 0) + (stockAlerts.value?.out_of_stock_count || 0)
);
const mobileOpen = ref(false);
const showAlertPopover = ref(false);

const toast = ref({ visible: false, type: 'success', message: '' });
let toastTimer = null;

const showToast = (type, message) => {
    toast.value = { visible: true, type, message };
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.value.visible = false;
    }, 6000);
};

watch(
    () => [page.props.flash?.success, page.props.flash?.error, page.props.flash?.warning],
    ([success, error, warning]) => {
        if (error) showToast('error', error);
        else if (warning) showToast('warning', warning);
        else if (success) showToast('success', success);
    },
    { immediate: true }
);

const navGroups = computed(() => {
    if (isAdmin.value) {
        return [
            {
                title: 'Utama',
                items: [
                    { label: 'Dashboard', href: route('dashboard'), active: route().current('dashboard'), icon: LayoutDashboard },
                    { label: 'Kasir (POS)', href: route('pos.index'), active: route().current('pos.*'), icon: ShoppingCart },
                ],
            },
            {
                title: 'Operasional Toko',
                items: [
                    { label: 'Riwayat Transaksi', href: route('transactions.index'), active: route().current('transactions.*'), icon: History },
                    { label: 'Pelanggan', href: route('customers.index'), active: route().current('customers.*'), icon: UserCheck },
                    { label: 'Shift Kasir', href: route('shifts.index'), active: route().current('shifts.*'), icon: Clock },
                    { label: 'Pengeluaran Kas', href: route('expenses.index'), active: route().current('expenses.*'), icon: Wallet },
                ],
            },
            {
                title: 'Inventaris & Suplai',
                items: [
                    { label: 'Produk', href: route('products.index'), active: route().current('products.*'), icon: Package },
                    { label: 'Kategori', href: route('categories.index'), active: route().current('categories.*'), icon: Tags },
                    { label: 'Stok', href: route('stocks.index'), active: route().current('stocks.*'), icon: Boxes, badge: totalAlertCount.value },
                    { label: 'Supplier', href: route('suppliers.index'), active: route().current('suppliers.*'), icon: Truck },
                    { label: 'Pembelian', href: route('purchases.index'), active: route().current('purchases.*'), icon: ShoppingBasket },
                ],
            },
            {
                title: 'Laporan & Sistem',
                items: [
                    { label: 'Laporan', href: route('reports.index'), active: route().current('reports.*'), icon: BarChart3 },
                    { label: 'Pengguna', href: route('users.index'), active: route().current('users.*'), icon: Users },
                    { label: 'Activity Log', href: route('activity-logs.index'), active: route().current('activity-logs.*'), icon: Activity },
                ],
            },
        ];
    }

    return [
        {
            title: 'Kasir',
            items: [
                { label: 'Dashboard Kasir', href: route('kasir.dashboard'), active: route().current('kasir.dashboard'), icon: LayoutDashboard },
                { label: 'Kasir (POS)', href: route('pos.index'), active: route().current('pos.*'), icon: ShoppingCart },
            ],
        },
        {
            title: 'Operasional',
            items: [
                { label: 'Riwayat Transaksi', href: route('transactions.index'), active: route().current('transactions.*'), icon: History },
                { label: 'Pelanggan', href: route('customers.index'), active: route().current('customers.*'), icon: UserCheck },
                { label: 'Informasi Stok', href: route('stock-info.index'), active: route().current('stock-info.*'), icon: Boxes, badge: totalAlertCount.value },
                { label: 'Shift Kasir', href: route('shifts.index'), active: route().current('shifts.*'), icon: Clock },
                { label: 'Pengeluaran Kas', href: route('expenses.index'), active: route().current('expenses.*'), icon: Wallet },
            ],
        },
    ];
});

const logout = () => {
    router.post(route('logout'));
};

const userInitials = computed(() => {
    const name = (user.value?.name || 'U').replace(/[^a-zA-Z\s]/g, ' ');
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase() || '')
        .join('') || 'U';
});
</script>

<template>
    <div class="min-h-screen bg-[#F8FAFC] text-[#111827] flex">
        <!-- Toast Notification -->
        <div
            v-if="toast.visible"
            class="no-print fixed top-5 right-5 z-50 max-w-sm w-full rounded-2xl shadow-lg border px-4 py-3.5 flex items-start gap-3 transition"
            :class="toast.type === 'error' ? 'bg-red-50 border-red-200 text-red-800' : toast.type === 'warning' ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
        >
            <AlertCircle v-if="toast.type === 'error'" class="w-5 h-5 text-red-600 shrink-0 mt-0.5" />
            <AlertTriangle v-else-if="toast.type === 'warning'" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
            <CheckCircle2 v-else class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
            <div class="flex-1 text-sm font-medium leading-snug">{{ toast.message }}</div>
            <button @click="toast.visible = false" class="text-slate-400 hover:text-slate-600">
                <X class="w-4 h-4" />
            </button>
        </div>

        <!-- Desktop Left Sidebar (280px - 290px) -->
        <aside class="no-print hidden lg:flex lg:flex-col lg:w-[280px] xl:w-[290px] lg:fixed lg:inset-y-0 bg-white border-r border-[#E2E8F0] z-30">
            <!-- Brand & Navigation Notification Bell -->
            <div class="h-[76px] px-5 border-b border-slate-100 flex items-center justify-between gap-2 shrink-0">
                <Link :href="isAdmin ? route('dashboard') : route('kasir.dashboard')" class="flex items-center gap-3.5 min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#059669] to-teal-600 flex items-center justify-center text-white shadow-sm shrink-0">
                        <Store class="w-6 h-6" />
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-[#111827] text-xl leading-tight tracking-tight truncate">NaikOmzet</div>
                        <div class="text-[13px] font-semibold text-[#059669] mt-0.5 truncate">Toko Firman</div>
                    </div>
                </Link>

                <button
                    type="button"
                    @click="showAlertPopover = true"
                    :title="totalAlertCount > 0 ? `Notifikasi Stok Otomatis (${totalAlertCount})` : 'Notifikasi Stok Otomatis'"
                    :class="[
                        'relative p-2.5 rounded-xl border transition shrink-0',
                        totalAlertCount > 0
                            ? 'bg-amber-50 border-amber-200 text-amber-700 hover:bg-amber-100'
                            : 'bg-slate-50 border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-700',
                    ]"
                >
                    <Bell class="w-5 h-5" />
                    <span
                        v-if="totalAlertCount > 0"
                        class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-red-600 text-white text-[11px] font-extrabold flex items-center justify-center shadow-sm"
                    >
                        {{ totalAlertCount }}
                    </span>
                </button>
            </div>

            <!-- Nav Groups -->
            <nav class="sidebar-scroll flex-1 overflow-y-auto px-4 py-5 space-y-6">
                <div v-for="group in navGroups" :key="group.title" class="space-y-1.5">
                    <div class="px-4 pb-1 text-xs font-bold uppercase tracking-wider text-slate-400">
                        {{ group.title }}
                    </div>
                    <Link
                        v-for="item in group.items"
                        :key="item.label"
                        :href="item.href"
                        :class="[
                            'flex items-center gap-3.5 px-4 py-3 rounded-xl text-base font-semibold transition-all duration-150',
                            item.active
                                ? 'bg-[#059669] text-white shadow-sm shadow-emerald-600/25'
                                : 'text-slate-700 hover:bg-slate-100 hover:text-[#111827]',
                        ]"
                    >
                        <component
                            :is="item.icon"
                            :class="['w-[22px] h-[22px] shrink-0', item.active ? 'text-white' : 'text-slate-500']"
                        />
                        <span class="whitespace-nowrap flex-1">{{ item.label }}</span>
                        <span
                            v-if="item.badge > 0"
                            :class="item.active ? 'bg-white text-[#059669]' : 'bg-amber-100 text-amber-800'"
                            class="px-2.5 py-0.5 rounded-full text-xs font-bold shrink-0"
                        >
                            {{ item.badge }}
                        </span>
                    </Link>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-[#E2E8F0] bg-slate-50/80 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-[#059669] font-extrabold text-[15px] flex items-center justify-center shrink-0">
                        {{ userInitials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-[15px] font-bold text-[#111827] truncate">{{ user?.name }}</div>
                        <div class="text-xs font-medium text-[#64748B]">
                            {{ isAdmin ? 'Pemilik Toko' : 'Petugas Kasir' }}
                        </div>
                    </div>
                </div>
                <button
                    type="button"
                    @click="logout"
                    class="mt-3.5 w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#E2E8F0] bg-white text-slate-700 hover:text-red-600 hover:border-red-200 hover:bg-red-50 text-[15px] font-semibold transition-colors"
                >
                    <LogOut class="w-[18px] h-[18px]" />
                    <span>Keluar</span>
                </button>
            </div>
        </aside>

        <!-- Mobile / Tablet Drawer Overlay -->
        <div
            v-if="mobileOpen"
            class="no-print lg:hidden fixed inset-0 z-50 flex"
        >
            <div
                class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]"
                @click="mobileOpen = false"
            ></div>
            <aside class="relative w-[272px] max-w-[85vw] bg-white h-full flex flex-col shadow-2xl z-10">
                <div class="h-16 px-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                    <Link
                        :href="isAdmin ? route('dashboard') : route('kasir.dashboard')"
                        @click="mobileOpen = false"
                        class="flex items-center gap-2.5"
                    >
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#059669] to-teal-600 flex items-center justify-center text-white shadow-sm">
                            <Store class="w-5 h-5" />
                        </div>
                        <div>
                            <div class="font-extrabold text-[#111827] text-base leading-tight">NaikOmzet</div>
                            <div class="text-xs font-semibold text-[#059669]">Toko Firman</div>
                        </div>
                    </Link>
                    <button
                        type="button"
                        @click="mobileOpen = false"
                        class="p-2 rounded-xl text-slate-500 hover:bg-slate-100"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-5">
                    <div v-for="group in navGroups" :key="group.title" class="space-y-1.5">
                        <div class="px-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ group.title }}
                        </div>
                        <Link
                            v-for="item in group.items"
                            :key="item.label"
                            :href="item.href"
                            @click="mobileOpen = false"
                            :class="[
                                'flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-[15px] font-semibold transition-colors',
                                item.active
                                    ? 'bg-[#059669] text-white shadow-sm'
                                    : 'text-slate-700 hover:bg-slate-100 hover:text-[#111827]',
                            ]"
                        >
                            <component
                                :is="item.icon"
                                :class="['w-5 h-5 shrink-0', item.active ? 'text-white' : 'text-slate-500']"
                            />
                            <span class="flex-1">{{ item.label }}</span>
                            <span
                                v-if="item.badge > 0"
                                :class="item.active ? 'bg-white text-[#059669]' : 'bg-amber-100 text-amber-800'"
                                class="px-2.5 py-0.5 rounded-full text-xs font-bold shrink-0"
                            >
                                {{ item.badge }}
                            </span>
                        </Link>
                    </div>
                </nav>

                <div class="p-4 border-t border-[#E2E8F0] bg-slate-50/80 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-[#059669] font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ userInitials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-bold text-[#111827] truncate">{{ user?.name }}</div>
                            <div class="text-xs font-medium text-[#64748B]">
                                {{ isAdmin ? 'Pemilik Toko' : 'Petugas Kasir' }}
                            </div>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="logout"
                        class="mt-3 w-full flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold transition-colors"
                    >
                        <LogOut class="w-4 h-4" />
                        <span>Keluar</span>
                    </button>
                </div>
            </aside>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col lg:pl-[280px] xl:pl-[290px] min-w-0">
            <!-- Mobile / Tablet Top Header -->
            <header class="no-print lg:hidden bg-white border-b border-[#E2E8F0] sticky top-0 z-30">
                <div class="px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                    <Link :href="isAdmin ? route('dashboard') : route('kasir.dashboard')" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#059669] to-teal-600 flex items-center justify-center text-white shadow-sm">
                            <Store class="w-5 h-5" />
                        </div>
                        <div>
                            <span class="font-extrabold text-[#111827] text-base tracking-tight">NaikOmzet</span>
                            <span class="ml-2 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#059669] border border-emerald-200">
                                Toko Firman
                            </span>
                        </div>
                    </Link>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="showAlertPopover = true"
                            :title="totalAlertCount > 0 ? `Notifikasi Stok Otomatis (${totalAlertCount})` : 'Notifikasi Stok Otomatis'"
                            :class="[
                                'relative p-2.5 rounded-xl border transition',
                                totalAlertCount > 0
                                    ? 'bg-amber-50 border-amber-200 text-amber-700 hover:bg-amber-100'
                                    : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-100',
                            ]"
                            aria-label="Notifikasi Stok Otomatis"
                        >
                            <Bell class="w-5 h-5" />
                            <span
                                v-if="totalAlertCount > 0"
                                class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-red-600 text-white text-[11px] font-extrabold flex items-center justify-center shadow-sm"
                            >
                                {{ totalAlertCount }}
                            </span>
                        </button>

                        <button
                            type="button"
                            @click="mobileOpen = !mobileOpen"
                            class="p-2.5 rounded-xl text-slate-600 hover:bg-slate-100 border border-slate-200"
                            aria-label="Buka Menu"
                        >
                            <Menu class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </header>

            <main class="flex-1 w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 pb-24">
                <slot />
            </main>
        </div>

        <!-- Automatic Stock Alert Navigation Pop-up Modal -->
        <div
            v-if="showAlertPopover"
            @click.self="showAlertPopover = false"
            class="no-print fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] flex items-start sm:items-center justify-center p-4 pt-16 sm:pt-4"
        >
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xl max-w-xl w-full overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div
                            :class="totalAlertCount > 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'"
                            class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                        >
                            <Bell class="w-5 h-5" />
                        </div>
                        <div>
                            <h3 class="font-bold text-base text-[#111827]">Notifikasi Stok Otomatis</h3>
                            <p v-if="totalAlertCount > 0" class="text-xs sm:text-[13px] text-[#64748B] mt-0.5">
                                Ada
                                <strong v-if="stockAlerts?.low_stock_count > 0" class="text-amber-700">
                                    {{ stockAlerts.low_stock_count }} produk stok menipis
                                </strong>
                                <span v-if="stockAlerts?.low_stock_count > 0 && stockAlerts?.out_of_stock_count > 0"> dan </span>
                                <strong v-if="stockAlerts?.out_of_stock_count > 0" class="text-red-700">
                                    {{ stockAlerts.out_of_stock_count }} produk habis
                                </strong>.
                            </p>
                            <p v-else class="text-xs sm:text-[13px] text-[#059669] font-medium mt-0.5">
                                Semua stok produk dalam kondisi aman.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showAlertPopover = false"
                        class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
                        aria-label="Tutup Notifikasi"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-[13px] max-h-[60vh] overflow-y-auto">
                    <div>
                        <div class="font-bold text-amber-800 mb-2.5 flex items-center gap-2 text-sm">
                            <AlertTriangle class="w-4 h-4 text-amber-500" />
                            <span>Stok Hampir Habis ({{ stockAlerts?.low_stock_count || 0 }})</span>
                        </div>
                        <ul v-if="stockAlerts?.low_stock_items?.length" class="space-y-2">
                            <li v-for="p in stockAlerts.low_stock_items" :key="p.id" class="flex justify-between gap-2 text-slate-700 bg-amber-50/60 px-3 py-2 rounded-xl">
                                <span class="truncate font-medium">{{ p.name }}</span>
                                <span class="font-bold text-amber-700 shrink-0">{{ p.stock }} {{ p.unit }}</span>
                            </li>
                        </ul>
                        <p v-else class="text-slate-400 bg-slate-50 px-3 py-2.5 rounded-xl">Tidak ada produk menipis.</p>
                    </div>

                    <div>
                        <div class="font-bold text-red-700 mb-2.5 flex items-center gap-2 text-sm">
                            <AlertCircle class="w-4 h-4 text-red-500" />
                            <span>Stok Habis ({{ stockAlerts?.out_of_stock_count || 0 }})</span>
                        </div>
                        <ul v-if="stockAlerts?.out_of_stock_items?.length" class="space-y-2">
                            <li v-for="p in stockAlerts.out_of_stock_items" :key="p.id" class="flex justify-between gap-2 text-slate-700 bg-red-50/60 px-3 py-2 rounded-xl">
                                <span class="truncate font-medium">{{ p.name }}</span>
                                <span class="font-bold text-red-700 shrink-0">0 {{ p.unit }}</span>
                            </li>
                        </ul>
                        <p v-else class="text-slate-400 bg-slate-50 px-3 py-2.5 rounded-xl">Tidak ada produk habis.</p>
                    </div>
                </div>

                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        @click="showAlertPopover = false"
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 text-[13px] font-semibold transition"
                    >
                        Tutup
                    </button>
                    <Link
                        :href="isAdmin ? route('stocks.index', stockAlerts?.low_stock_count > 0 ? { status: 'low' } : {}) : route('stock-info.index', stockAlerts?.low_stock_count > 0 ? { status: 'low' } : {})"
                        @click="showAlertPopover = false"
                        class="px-4 py-2 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white text-[13px] font-semibold transition"
                    >
                        Cek Daftar Stok
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
