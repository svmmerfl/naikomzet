<script setup>
import { computed, ref, watch } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Search,
    Plus,
    Minus,
    Trash2,
    ShoppingBag,
    Printer,
    CheckCircle2,
    X,
    Banknote,
    QrCode,
    Landmark,
    User,
    Tag,
    FileText,
} from 'lucide-vue-next';

const props = defineProps({
    products: Array,
    categories: Array,
    customers: Array,
});

const page = usePage();
const search = ref('');
const selectedCategory = ref('');
const stockFilter = ref('');
const cart = ref([]);
const selectedCustomerId = ref('');
const customerName = ref('');
const paymentMethod = ref('tunai');
const discountAmount = ref(0);
const paidAmount = ref(0);
const notes = ref('');
const showReceiptModal = ref(false);
const activeReceipt = ref(null);
const mobileCartOpen = ref(false);

watch(
    () => page.props.flash?.receipt,
    (receipt) => {
        if (receipt) {
            activeReceipt.value = receipt;
            showReceiptModal.value = true;
            cart.value = [];
            selectedCustomerId.value = '';
            customerName.value = '';
            paymentMethod.value = 'tunai';
            discountAmount.value = 0;
            paidAmount.value = 0;
            notes.value = '';
        }
    },
    { immediate: true }
);

const lowStockCount = computed(() =>
    props.products.filter((p) => p.stock > 0 && p.stock <= p.min_stock).length
);

const outOfStockCount = computed(() =>
    props.products.filter((p) => p.stock === 0).length
);

const filteredProducts = computed(() => {
    const keyword = search.value.trim().toLowerCase();
    return props.products.filter((p) => {
        const matchSearch =
            keyword === '' ||
            p.name.toLowerCase().includes(keyword) ||
            (p.sku && p.sku.toLowerCase().includes(keyword));
        const matchCategory =
            selectedCategory.value === '' || Number(p.category_id) === Number(selectedCategory.value);
        const matchStock =
            stockFilter.value === '' ||
            (stockFilter.value === 'low' && p.stock > 0 && p.stock <= p.min_stock) ||
            (stockFilter.value === 'out' && p.stock === 0);
        return matchSearch && matchCategory && matchStock;
    });
});

const totalItemsCount = computed(() =>
    cart.value.reduce((sum, item) => sum + item.quantity, 0)
);

const subtotalAmount = computed(() =>
    cart.value.reduce((sum, item) => sum + item.selling_price * item.quantity, 0)
);

const sanitizedDiscount = computed(() => {
    const raw = Math.max(0, Number(discountAmount.value || 0));
    return Math.min(raw, subtotalAmount.value);
});

const totalAmount = computed(() =>
    Math.max(0, subtotalAmount.value - sanitizedDiscount.value)
);

const changeAmount = computed(() => {
    if (paymentMethod.value !== 'tunai') return 0;
    return Math.max(0, Number(paidAmount.value || 0) - totalAmount.value);
});

const canSubmit = computed(() => {
    if (cart.value.length === 0 || form.processing) return false;
    if (paymentMethod.value === 'tunai') {
        return Number(paidAmount.value || 0) >= totalAmount.value;
    }
    return true;
});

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

const fallbackImg = (e) => {
    e.target.src = '/images/products/default.svg';
};

const getCartQty = (productId) => {
    const found = cart.value.find((i) => i.id === productId);
    return found ? found.quantity : 0;
};

const addToCart = (product) => {
    if (product.stock <= 0) return;
    const existing = cart.value.find((item) => item.id === product.id);
    if (existing) {
        if (existing.quantity < product.stock) {
            existing.quantity += 1;
        }
    } else {
        cart.value.push({
            id: product.id,
            sku: product.sku,
            name: product.name,
            image: product.image,
            unit: product.unit,
            selling_price: product.selling_price,
            stock: product.stock,
            quantity: 1,
        });
    }
};

const updateQty = (item, delta) => {
    const next = item.quantity + delta;
    if (next <= 0) {
        cart.value = cart.value.filter((i) => i.id !== item.id);
    } else if (next <= item.stock) {
        item.quantity = next;
    }
};

const setItemQty = (item, rawValue) => {
    const parsed = parseInt(rawValue, 10);
    if (Number.isNaN(parsed) || parsed <= 0) {
        item.quantity = 1;
        return;
    }
    item.quantity = Math.min(parsed, item.stock);
};

const removeFromCart = (id) => {
    cart.value = cart.value.filter((i) => i.id !== id);
};

const addCashPreset = (amount) => {
    paidAmount.value = Number(paidAmount.value || 0) + amount;
};

const setExactCash = () => {
    paidAmount.value = totalAmount.value;
};

const selectPaymentMethod = (method) => {
    paymentMethod.value = method;
    if (method !== 'tunai') {
        paidAmount.value = totalAmount.value;
    }
};

const form = useForm({
    customer_id: null,
    customer_name: '',
    payment_method: 'tunai',
    discount_amount: 0,
    paid_amount: 0,
    notes: '',
    items: [],
});

const submitTransaction = () => {
    if (!canSubmit.value) return;
    form.customer_id = selectedCustomerId.value ? Number(selectedCustomerId.value) : null;
    form.customer_name = customerName.value.trim() || 'Pelanggan Umum';
    form.payment_method = paymentMethod.value;
    form.discount_amount = sanitizedDiscount.value;
    form.paid_amount = paymentMethod.value === 'tunai' ? Number(paidAmount.value || 0) : totalAmount.value;
    form.notes = notes.value.trim();
    form.items = cart.value.map((i) => ({
        product_id: i.id,
        quantity: i.quantity,
    }));

    form.post(route('pos.store'), {
        preserveScroll: true,
    });
};

const printReceipt = () => {
    window.print();
};
</script>

<template>
    <Head title="Kasir (POS)" />

    <AuthenticatedLayout>
        <div class="no-print flex flex-col lg:flex-row gap-5 items-start">
            <!-- Left: Product Catalog (Flexible, Largest Area) -->
            <div class="flex-1 min-w-0 w-full space-y-5">
                <!-- Page Title -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-2xl sm:text-[26px] font-extrabold text-[#172033] tracking-tight">Kasir (POS)</h1>
                        <p class="text-sm text-[#64748B] mt-0.5">Pilih produk untuk ditambahkan ke keranjang transaksi</p>
                    </div>
                    <div class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-[#64748B]">
                        {{ filteredProducts.length }} produk ditampilkan
                    </div>
                </div>

                <!-- Search & Category Pills -->
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 shadow-sm space-y-4">
                    <div class="relative">
                        <Search class="w-5 h-5 text-[#64748B] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Ketik nama produk atau kode SKU secara manual..."
                            class="w-full h-[50px] pl-12 pr-10 rounded-xl border border-[#E2E8F0] focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 text-[15px] text-[#172033] placeholder:text-slate-400 bg-[#F5F8F7] focus:bg-white transition-all"
                        />
                        <button
                            v-if="search"
                            type="button"
                            @click="search = ''"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition"
                            title="Hapus pencarian"
                        >
                            <X class="w-4 h-4" />
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="selectedCategory = ''; stockFilter = ''"
                            :class="selectedCategory === '' && stockFilter === '' ? 'bg-[#059669] text-white shadow-sm' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200 hover:text-[#172033]'"
                            class="px-4 py-2 rounded-full text-[13px] font-semibold transition"
                        >
                            Semua ({{ products.length }})
                        </button>
                        <button
                            v-if="lowStockCount > 0"
                            type="button"
                            @click="stockFilter = stockFilter === 'low' ? '' : 'low'; selectedCategory = ''"
                            :class="stockFilter === 'low' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100'"
                            class="px-4 py-2 rounded-full text-[13px] font-semibold transition"
                        >
                            Stok Menipis ({{ lowStockCount }})
                        </button>
                        <button
                            v-if="outOfStockCount > 0"
                            type="button"
                            @click="stockFilter = stockFilter === 'out' ? '' : 'out'; selectedCategory = ''"
                            :class="stockFilter === 'out' ? 'bg-red-600 text-white shadow-sm' : 'bg-red-50 text-red-700 border border-red-200 hover:bg-red-100'"
                            class="px-4 py-2 rounded-full text-[13px] font-semibold transition"
                        >
                            Stok Habis ({{ outOfStockCount }})
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="selectedCategory = cat.id; stockFilter = ''"
                            :class="Number(selectedCategory) === Number(cat.id) ? 'bg-[#059669] text-white shadow-sm' : 'bg-slate-100 text-[#64748B] hover:bg-slate-200 hover:text-[#172033]'"
                            class="px-4 py-2 rounded-full text-[13px] font-semibold transition"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </div>

                <!-- Product Grid (3 cols on desktop/laptop, 4 cols on 2xl, 2 cols on tablet, 1-2 on mobile) -->
                <div class="pb-20 lg:pb-4">
                    <div v-if="filteredProducts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 2xl:grid-cols-4 gap-4">
                        <button
                            v-for="product in filteredProducts"
                            :key="product.id"
                            type="button"
                            @click="addToCart(product)"
                            :disabled="product.stock <= 0"
                            :class="[
                                'group text-left bg-white rounded-2xl border overflow-hidden transition-all duration-200 flex flex-col justify-between relative min-h-[268px]',
                                product.stock <= 0
                                    ? 'border-[#E2E8F0] opacity-55 cursor-not-allowed'
                                    : getCartQty(product.id) > 0
                                      ? 'border-[#059669] ring-2 ring-[#059669]/20 shadow-md cursor-pointer'
                                      : 'border-[#E2E8F0] hover:border-[#10B981] hover:shadow-lg hover:-translate-y-0.5 cursor-pointer',
                            ]"
                        >
                            <div class="relative h-36 sm:h-40 w-full bg-slate-100 overflow-hidden shrink-0">
                                <img
                                    :src="product.image || '/images/products/default.svg'"
                                    @error="fallbackImg"
                                    :alt="product.name"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                />
                                <span
                                    :class="[
                                        'absolute top-2.5 right-2.5 text-xs font-bold px-2.5 py-1 rounded-full shadow-sm backdrop-blur-sm',
                                        product.stock === 0
                                            ? 'bg-red-600 text-white'
                                            : product.stock <= product.min_stock
                                              ? 'bg-amber-500 text-white'
                                              : 'bg-white/95 text-[#172033]',
                                    ]"
                                >
                                    {{ product.stock === 0 ? 'Habis' : `${product.stock} ${product.unit}` }}
                                </span>
                                <span
                                    v-if="getCartQty(product.id) > 0"
                                    class="absolute top-2.5 left-2.5 w-7 h-7 rounded-full bg-[#059669] text-white text-xs font-extrabold flex items-center justify-center shadow-md"
                                >
                                    {{ getCartQty(product.id) }}
                                </span>
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between w-full gap-3">
                                <div>
                                    <div class="flex items-center justify-between gap-2 text-xs font-medium text-[#64748B]">
                                        <span class="truncate">{{ product.category?.name }}</span>
                                        <span class="font-mono text-[11px] shrink-0">{{ product.sku }}</span>
                                    </div>
                                    <h3 class="font-bold text-[15px] text-[#172033] line-clamp-2 mt-1 leading-snug">
                                        {{ product.name }}
                                    </h3>
                                </div>
                                <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="font-extrabold text-[#059669] text-base">
                                            {{ formatRupiah(product.selling_price) }}
                                        </span>
                                        <span class="text-xs text-[#64748B]">/{{ product.unit }}</span>
                                    </div>
                                    <span
                                        v-if="product.stock > 0"
                                        class="w-9 h-9 rounded-xl bg-emerald-50 text-[#059669] group-hover:bg-[#059669] group-hover:text-white flex items-center justify-center transition shrink-0"
                                    >
                                        <Plus class="w-5 h-5" />
                                    </span>
                                </div>
                            </div>
                        </button>
                    </div>

                    <div v-else class="bg-white rounded-2xl border border-[#E2E8F0] p-12 text-center space-y-2">
                        <Search class="w-9 h-9 text-slate-300 mx-auto" />
                        <p class="text-base font-semibold text-[#172033]">Produk tidak ditemukan</p>
                        <p class="text-sm text-[#64748B]">Coba ubah kata kunci nama produk, kode SKU, atau pilih kategori lain.</p>
                    </div>
                </div>
            </div>

            <!-- Mobile / Tablet Bottom Cart Bar -->
            <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-[#E2E8F0] px-4 py-3 shadow-2xl flex items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-semibold text-[#64748B]">{{ totalItemsCount }} barang di keranjang</div>
                    <div class="text-lg font-extrabold text-[#059669]">{{ formatRupiah(totalAmount) }}</div>
                </div>
                <button
                    type="button"
                    @click="mobileCartOpen = true"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#059669] hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition"
                >
                    <ShoppingBag class="w-4 h-4" />
                    <span>Buka Keranjang</span>
                </button>
            </div>

            <!-- Right: Cart & Payment (Desktop Sticky + Mobile Drawer) -->
            <div
                :class="[
                    'lg:w-[370px] xl:w-[390px] shrink-0',
                    mobileCartOpen
                        ? 'fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] flex justify-end lg:static lg:bg-transparent lg:backdrop-blur-none'
                        : 'hidden lg:block',
                ]"
            >
                <div class="w-full max-w-md lg:max-w-none bg-white lg:rounded-2xl border-l lg:border border-[#E2E8F0] shadow-xl lg:sticky lg:top-6 h-full lg:h-auto lg:max-h-[calc(100vh-3rem)] flex flex-col overflow-hidden">
                    <!-- Cart Header -->
                    <div class="bg-gradient-to-r from-[#17243A] to-[#059669] px-5 py-4 text-white flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-3">
                            <ShoppingBag class="w-5 h-5 text-emerald-300" />
                            <div>
                                <h2 class="font-bold text-base leading-tight">Keranjang Kasir</h2>
                                <p class="text-xs text-slate-200/80">Toko Firman Smart POS</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-white/15 text-emerald-200">
                                {{ totalItemsCount }} barang
                            </span>
                            <button
                                type="button"
                                @click="mobileCartOpen = false"
                                class="lg:hidden p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white"
                                aria-label="Tutup Keranjang"
                            >
                                <X class="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    <!-- Scrollable Cart Items + Options -->
                    <div class="flex-1 overflow-y-auto p-5 space-y-5">
                        <div
                            v-if="form.errors.items || form.errors.paid_amount || form.errors.payment_method || form.errors.discount_amount"
                            class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium"
                        >
                            {{ form.errors.items || form.errors.paid_amount || form.errors.payment_method || form.errors.discount_amount }}
                        </div>

                        <!-- Cart Items -->
                        <div v-if="cart.length > 0" class="divide-y divide-slate-100">
                            <div v-for="item in cart" :key="item.id" class="py-3.5 first:pt-0 space-y-2.5">
                                <div class="flex items-start gap-3">
                                    <img
                                        :src="item.image || '/images/products/default.svg'"
                                        @error="fallbackImg"
                                        :alt="item.name"
                                        class="w-12 h-12 rounded-xl object-cover bg-slate-100 border border-[#E2E8F0] shrink-0"
                                    />
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-sm text-[#172033] leading-snug">{{ item.name }}</div>
                                        <div class="text-xs text-[#64748B] mt-0.5">
                                            {{ formatRupiah(item.selling_price) }} / {{ item.unit }}
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="removeFromCart(item.id)"
                                        class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 transition shrink-0"
                                        title="Hapus barang"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>

                                <div class="flex items-center justify-between gap-2 pl-15">
                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="updateQty(item, -1)"
                                            class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-[#172033] transition"
                                        >
                                            <Minus class="w-3.5 h-3.5" />
                                        </button>
                                        <input
                                            :value="item.quantity"
                                            @change="setItemQty(item, $event.target.value)"
                                            type="number"
                                            min="1"
                                            :max="item.stock"
                                            class="w-12 h-8 text-center text-sm font-bold rounded-lg border border-[#E2E8F0] focus:border-[#059669] focus:ring-[#059669]"
                                        />
                                        <button
                                            type="button"
                                            @click="updateQty(item, 1)"
                                            :disabled="item.quantity >= item.stock"
                                            class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-[#172033] disabled:opacity-40 transition"
                                        >
                                            <Plus class="w-3.5 h-3.5" />
                                        </button>
                                    </div>
                                    <div class="text-sm font-extrabold text-[#059669]">
                                        {{ formatRupiah(item.selling_price * item.quantity) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="py-10 text-center space-y-2.5">
                            <ShoppingBag class="w-10 h-10 text-slate-300 mx-auto" />
                            <p class="text-sm text-[#64748B]">Klik produk di kiri untuk menambahkan ke keranjang.</p>
                        </div>

                        <div class="border-t border-[#E2E8F0] pt-4 space-y-4">
                            <!-- Customer -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="text-[13px] font-semibold text-[#172033]">Pelanggan</label>
                                    <button
                                        type="button"
                                        @click="selectedCustomerId = ''; customerName = ''"
                                        class="text-xs font-semibold text-[#059669] hover:text-emerald-700"
                                    >
                                        Pelanggan Umum
                                    </button>
                                </div>
                                <select
                                    v-model="selectedCustomerId"
                                    class="w-full mb-2 rounded-xl border border-[#E2E8F0] focus:border-[#059669] focus:ring-[#059669] text-sm py-2.5"
                                >
                                    <option value="">-- Pelanggan Umum / Input Manual --</option>
                                    <option v-for="cust in customers" :key="cust.id" :value="cust.id">
                                        {{ cust.name }}{{ cust.phone ? ` (${cust.phone})` : '' }}
                                    </option>
                                </select>
                                <div v-if="!selectedCustomerId" class="relative">
                                    <User class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2" />
                                    <input
                                        v-model="customerName"
                                        type="text"
                                        placeholder="Pelanggan Umum (atau ketik nama)"
                                        class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-[#E2E8F0] focus:border-[#059669] focus:ring-[#059669] text-sm"
                                    />
                                </div>
                            </div>

                            <!-- Discount & Notes -->
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[13px] font-semibold text-[#172033] mb-1.5">Diskon (Rp)</label>
                                    <div class="relative">
                                        <Tag class="w-4 h-4 text-[#64748B] absolute left-3 top-1/2 -translate-y-1/2" />
                                        <input
                                            v-model.number="discountAmount"
                                            type="number"
                                            min="0"
                                            :max="subtotalAmount"
                                            class="w-full pl-9 pr-2.5 py-2.5 rounded-xl border border-[#E2E8F0] focus:border-[#059669] focus:ring-[#059669] text-sm font-semibold"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-[#172033] mb-1.5">Catatan</label>
                                    <div class="relative">
                                        <FileText class="w-4 h-4 text-[#64748B] absolute left-3 top-1/2 -translate-y-1/2" />
                                        <input
                                            v-model="notes"
                                            type="text"
                                            placeholder="Opsional..."
                                            class="w-full pl-9 pr-2.5 py-2.5 rounded-xl border border-[#E2E8F0] focus:border-[#059669] focus:ring-[#059669] text-sm"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div>
                                <label class="block text-[13px] font-semibold text-[#172033] mb-1.5">Metode Pembayaran</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('tunai')"
                                        :class="paymentMethod === 'tunai' ? 'bg-[#059669] text-white border-[#059669] shadow-sm' : 'bg-slate-50 text-[#172033] border-[#E2E8F0] hover:bg-slate-100'"
                                        class="py-2.5 px-2 rounded-xl border text-[13px] font-semibold flex items-center justify-center gap-1.5 transition"
                                    >
                                        <Banknote class="w-4 h-4" />
                                        <span>Tunai</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('qris')"
                                        :class="paymentMethod === 'qris' ? 'bg-[#059669] text-white border-[#059669] shadow-sm' : 'bg-slate-50 text-[#172033] border-[#E2E8F0] hover:bg-slate-100'"
                                        class="py-2.5 px-2 rounded-xl border text-[13px] font-semibold flex items-center justify-center gap-1.5 transition"
                                    >
                                        <QrCode class="w-4 h-4" />
                                        <span>QRIS</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('transfer')"
                                        :class="paymentMethod === 'transfer' ? 'bg-[#059669] text-white border-[#059669] shadow-sm' : 'bg-slate-50 text-[#172033] border-[#E2E8F0] hover:bg-slate-100'"
                                        class="py-2.5 px-2 rounded-xl border text-[13px] font-semibold flex items-center justify-center gap-1.5 transition"
                                    >
                                        <Landmark class="w-4 h-4" />
                                        <span>Transfer</span>
                                    </button>
                                </div>
                                <p v-if="paymentMethod !== 'tunai'" class="text-xs text-[#64748B] mt-1.5">
                                    Pastikan bukti {{ paymentMethod.toUpperCase() }} sudah diterima sebelum menyimpan transaksi.
                                </p>
                            </div>

                            <!-- Cash Input -->
                            <div v-if="paymentMethod === 'tunai'" class="space-y-2">
                                <label class="block text-[13px] font-semibold text-[#172033]">Uang Diterima (Rp)</label>
                                <input
                                    v-model.number="paidAmount"
                                    type="number"
                                    min="0"
                                    class="w-full rounded-xl border border-[#E2E8F0] focus:border-[#059669] focus:ring-[#059669] text-base font-bold py-2.5 px-3.5"
                                />
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        @click="setExactCash"
                                        class="px-3 py-1.5 rounded-lg bg-[#ECFDF5] text-[#059669] text-[13px] font-bold hover:bg-emerald-100 transition"
                                    >
                                        Uang Pas
                                    </button>
                                    <button
                                        v-for="nominal in [10000, 20000, 50000, 100000]"
                                        :key="nominal"
                                        type="button"
                                        @click="addCashPreset(nominal)"
                                        class="px-3 py-1.5 rounded-lg bg-slate-100 text-[#172033] text-[13px] font-semibold hover:bg-slate-200 transition"
                                    >
                                        +{{ nominal / 1000 }}rb
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pinned Bottom Summary & Submit Button (Always visible!) -->
                    <div class="shrink-0 border-t border-[#E2E8F0] bg-white p-4 sm:p-5 space-y-3">
                        <div class="rounded-2xl bg-[#F5F8F7] border border-[#E2E8F0] p-4 space-y-2">
                            <div v-if="sanitizedDiscount > 0" class="flex justify-between items-center text-[13px] text-[#64748B]">
                                <span>Subtotal</span>
                                <span>{{ formatRupiah(subtotalAmount) }}</span>
                            </div>
                            <div v-if="sanitizedDiscount > 0" class="flex justify-between items-center text-[13px] text-amber-700 font-medium">
                                <span>Diskon</span>
                                <span>- {{ formatRupiah(sanitizedDiscount) }}</span>
                            </div>
                            <div class="flex justify-between items-center font-extrabold text-[#172033] text-base">
                                <span>Total Tagihan</span>
                                <span class="text-[#059669] text-xl">{{ formatRupiah(totalAmount) }}</span>
                            </div>
                            <div v-if="paymentMethod === 'tunai'" class="flex justify-between items-center text-sm text-[#64748B] pt-1 border-t border-slate-200/70">
                                <span>Kembalian</span>
                                <span class="font-bold text-[#172033]">{{ formatRupiah(changeAmount) }}</span>
                            </div>
                        </div>

                        <p
                            v-if="cart.length > 0 && paymentMethod === 'tunai' && Number(paidAmount || 0) < totalAmount"
                            class="text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3.5 py-2.5"
                        >
                            Masukkan <strong>Uang Diterima</strong> minimal {{ formatRupiah(totalAmount) }} atau klik <strong>Uang Pas</strong>.
                        </p>

                        <button
                            type="button"
                            @click="submitTransaction"
                            :disabled="!canSubmit"
                            class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-[#059669] to-[#10B981] hover:from-emerald-700 hover:to-emerald-600 text-white font-bold text-[15px] shadow-lg shadow-emerald-600/20 transition disabled:opacity-50 disabled:shadow-none"
                        >
                            {{ form.processing ? 'Menyimpan Transaksi...' : 'Bayar & Simpan Transaksi' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipt Modal -->
        <div
            v-if="showReceiptModal && activeReceipt"
            class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
        >
            <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl space-y-4">
                <div class="no-print flex items-center justify-between">
                    <div class="flex items-center gap-2 text-emerald-600 font-bold">
                        <CheckCircle2 class="w-5 h-5" />
                        <span>Transaksi Berhasil</span>
                    </div>
                    <button @click="showReceiptModal = false" class="text-slate-400 hover:text-slate-600">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="border border-dashed border-slate-300 rounded-xl p-4 text-xs font-mono space-y-2.5">
                    <div class="text-center border-b border-dashed border-slate-300 pb-2">
                        <div class="font-bold text-sm">TOKO FIRMAN - NAIKOMZET</div>
                        <div>Labuhan Ratu, Kedaton, Bandar Lampung</div>
                        <div class="mt-1 font-semibold">{{ activeReceipt.invoice_number }}</div>
                        <div class="text-[11px] text-slate-500">{{ formatDateTime(activeReceipt.created_at) }}</div>
                        <div class="text-[11px] text-slate-500">Kasir: {{ activeReceipt.user?.name }}</div>
                        <div class="text-[11px] text-slate-500">Pelanggan: {{ activeReceipt.customer_name || 'Pelanggan Umum' }}</div>
                    </div>
                    <div class="space-y-1.5 border-b border-dashed border-slate-300 pb-2">
                        <div v-for="item in activeReceipt.items" :key="item.id" class="flex justify-between gap-2">
                            <div>
                                <div class="font-semibold">{{ item.product?.name }}</div>
                                <div class="text-[11px] text-slate-500">
                                    {{ item.quantity }} {{ item.product?.unit }} × {{ formatRupiah(item.unit_price) }}
                                </div>
                            </div>
                            <span class="font-semibold">{{ formatRupiah(item.subtotal) }}</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div v-if="activeReceipt.discount_amount > 0" class="flex justify-between text-slate-600">
                            <span>DISKON</span>
                            <span>- {{ formatRupiah(activeReceipt.discount_amount) }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-sm">
                            <span>TOTAL</span>
                            <span>{{ formatRupiah(activeReceipt.total_amount) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>BAYAR ({{ activeReceipt.payment_method.toUpperCase() }})</span>
                            <span>{{ formatRupiah(activeReceipt.paid_amount) }}</span>
                        </div>
                        <div v-if="activeReceipt.payment_method === 'tunai'" class="flex justify-between">
                            <span>KEMBALI</span>
                            <span>{{ formatRupiah(activeReceipt.change_amount) }}</span>
                        </div>
                        <div v-if="activeReceipt.notes" class="pt-1 text-[11px] text-slate-500 border-t border-dashed border-slate-200">
                            Catatan: {{ activeReceipt.notes }}
                        </div>
                    </div>
                </div>

                <div class="no-print flex gap-2">
                    <button
                        type="button"
                        @click="printReceipt"
                        class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800"
                    >
                        <Printer class="w-4 h-4" />
                        <span>Cetak Struk</span>
                    </button>
                    <button
                        type="button"
                        @click="showReceiptModal = false"
                        class="flex-1 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700"
                    >
                        Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
