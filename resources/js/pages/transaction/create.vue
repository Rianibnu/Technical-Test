<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Riwayat Transaksi',
                href: '/transactions',
            },
            {
                title: 'Transaksi Baru',
                href: '/transactions/create',
            },
        ],
    },
});

const props = defineProps({
    masters: {
        type: Array,
        required: true
    }
});

const form = useForm({
    items: []
});

const selectedProductId = ref('');

// Format currency
const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
};

// Add product to cart
const addToCart = () => {
    if (!selectedProductId.value) return;

    const product = props.masters.find(p => p.id == selectedProductId.value);
    if (!product) return;

    // Check if already in cart
    const existingItem = form.items.find(item => item.master_id == product.id);
    
    if (existingItem) {
        if (existingItem.quantity < product.stock) {
            existingItem.quantity++;
        } else {
            alert(`Stok ${product.product_name} tidak mencukupi (Maksimal: ${product.stock})`);
        }
    } else {
        form.items.push({
            master_id: product.id,
            product_code: product.product_code,
            product_name: product.product_name,
            price: product.price,
            quantity: 1,
            max_stock: product.stock
        });
    }

    selectedProductId.value = ''; // Reset selection
};

// Remove product from cart
const removeItem = (index) => {
    form.items.splice(index, 1);
};

// Update quantity
const updateQuantity = (index, value) => {
    const item = form.items[index];
    let newQty = parseInt(value);
    
    if (isNaN(newQty) || newQty < 1) newQty = 1;
    if (newQty > item.max_stock) {
        alert(`Stok tidak mencukupi (Maksimal: ${item.max_stock})`);
        newQty = item.max_stock;
    }
    
    item.quantity = newQty;
};

// Calculate total
const cartTotal = computed(() => {
    return form.items.reduce((total, item) => total + (item.price * item.quantity), 0);
});

// Submit transaction
const submit = () => {
    if (form.items.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }
    form.post('/transactions');
};
</script>

<template>
    <Head title="Kasir - Transaksi Baru" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="max-w-6xl mx-auto w-full">
            <div class="mb-6">
                <Link href="/transactions" class="text-sm font-medium text-muted-foreground hover:text-foreground mb-2 inline-flex items-center transition-colors">
                    <svg class="mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali ke Riwayat
                </Link>
                <h1 class="text-2xl font-bold tracking-tight">Kasir (Transaksi Baru)</h1>
                <p class="text-sm text-muted-foreground">Pilih produk dan masukkan ke dalam keranjang untuk melakukan transaksi.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Panel: Product Selection & Cart List -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Product Selector Card -->
                    <div class="rounded-xl border bg-card p-6 shadow-sm">
                        <h2 class="text-lg font-semibold mb-4">Pilih Produk</h2>
                        <div class="flex gap-4 items-end">
                            <div class="flex-1 space-y-2">
                                <Label for="product_select">Cari / Pilih Produk</Label>
                                <select 
                                    id="product_select" 
                                    v-model="selectedProductId" 
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    <option value="" disabled>-- Pilih Produk --</option>
                                    <option v-for="product in masters" :key="product.id" :value="product.id">
                                        [{{ product.product_code }}] {{ product.product_name }} - {{ formatRupiah(product.price) }} (Stok: {{ product.stock }})
                                    </option>
                                </select>
                            </div>
                            <Button type="button" @click="addToCart" :disabled="!selectedProductId">Tambah ke Keranjang</Button>
                        </div>
                    </div>

                    <!-- Cart Details Card -->
                    <div class="rounded-xl border bg-card p-0 shadow-sm overflow-hidden">
                        <div class="p-6 border-b bg-muted/20">
                            <h2 class="text-lg font-semibold">Keranjang Belanja</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead class="bg-muted/50 text-muted-foreground border-b">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 font-semibold">Produk</th>
                                        <th scope="col" class="px-6 py-3 font-semibold text-right">Harga</th>
                                        <th scope="col" class="px-6 py-3 font-semibold text-center w-32">Qty</th>
                                        <th scope="col" class="px-6 py-3 font-semibold text-right">Subtotal</th>
                                        <th scope="col" class="px-6 py-3 font-semibold text-center w-16">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <tr v-if="form.items.length === 0">
                                        <td colspan="5" class="px-6 py-8 text-center text-muted-foreground">Keranjang masih kosong. Silakan pilih produk di atas.</td>
                                    </tr>
                                    <tr v-for="(item, index) in form.items" :key="index" class="hover:bg-muted/30">
                                        <td class="px-6 py-3">
                                            <div class="font-medium">{{ item.product_name }}</div>
                                            <div class="text-xs text-muted-foreground">{{ item.product_code }}</div>
                                        </td>
                                        <td class="px-6 py-3 text-right">{{ formatRupiah(item.price) }}</td>
                                        <td class="px-6 py-3 text-center">
                                            <Input 
                                                type="number" 
                                                v-model.number="item.quantity" 
                                                min="1" 
                                                :max="item.max_stock"
                                                @change="updateQuantity(index, $event.target.value)"
                                                class="w-20 text-center mx-auto"
                                            />
                                        </td>
                                        <td class="px-6 py-3 text-right font-medium text-green-600">
                                            {{ formatRupiah(item.price * item.quantity) }}
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <button type="button" @click="removeItem(index)" class="text-destructive hover:text-destructive/80 p-2 rounded-md hover:bg-destructive/10 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Panel: Summary & Checkout -->
                <div class="lg:col-span-1">
                    <div class="rounded-xl border bg-card p-6 shadow-sm sticky top-6">
                        <h2 class="text-lg font-semibold mb-6 pb-4 border-b">Ringkasan Transaksi</h2>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-muted-foreground">Total Item</span>
                                <span class="font-medium">{{ form.items.length }} jenis barang</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-muted-foreground">Total Qty</span>
                                <span class="font-medium">{{ form.items.reduce((sum, i) => sum + i.quantity, 0) }} pcs</span>
                            </div>
                            <div class="pt-4 border-t flex justify-between items-center">
                                <span class="font-semibold">Total Bayar</span>
                                <span class="text-2xl font-bold text-green-600">{{ formatRupiah(cartTotal) }}</span>
                            </div>
                        </div>

                        <div v-if="form.errors.error" class="mb-4 p-3 rounded-md bg-destructive/10 text-destructive text-sm">
                            {{ form.errors.error }}
                        </div>

                        <Button 
                            class="w-full text-lg h-12" 
                            size="lg" 
                            @click="submit"
                            :disabled="form.items.length === 0 || form.processing"
                        >
                            <span v-if="form.processing">Memproses...</span>
                            <span v-else>Simpan Transaksi</span>
                        </Button>
                        <p class="text-xs text-center text-muted-foreground mt-4">
                            Mengeklik tombol di atas akan mengurangi stok produk di gudang secara otomatis.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
