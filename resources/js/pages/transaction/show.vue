<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Riwayat Transaksi',
                href: '/transactions',
            },
            {
                title: 'Detail Nota',
                href: '#',
            },
        ],
    },
});

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    }
});

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
};

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};
</script>

<template>
    <Head :title="`Nota: ${transaction.invoice_number}`" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="max-w-4xl mx-auto w-full">
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <Link href="/transactions" class="text-sm font-medium text-muted-foreground hover:text-foreground mb-4 inline-flex items-center transition-colors">
                        <svg class="mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Kembali ke Riwayat
                    </Link>
                    <h1 class="text-3xl font-bold tracking-tight">Detail Transaksi</h1>
                </div>
            </div>
            <div class="rounded-xl border bg-card shadow-sm p-8">
                <div class="flex flex-col md:flex-row justify-between mb-8 border-b pb-6">
                    <div>
                        <h2 class="text-lg font-semibold text-muted-foreground mb-1">INVOICE</h2>
                        <p class="text-2xl font-bold text-primary">{{ transaction.invoice_number }}</p>
                    </div>
                    <div class="mt-4 md:mt-0 text-left md:text-right">
                        <p class="text-sm text-muted-foreground mb-1">Tanggal Transaksi</p>
                        <p class="font-medium">{{ formatDate(transaction.created_at) }}</p>
                    </div>
                </div>
                <div class="overflow-x-auto mb-8">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold">Kode Barang</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Nama Barang</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-center">Qty</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-right">Harga Satuan</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <tr v-for="detail in transaction.details" :key="detail.id">
                                <td class="px-4 py-3 font-medium">{{ detail.master ? detail.master.product_code : '-' }}</td>
                                <td class="px-4 py-3">{{ detail.master ? detail.master.product_name : 'Produk Terhapus' }}</td>
                                <td class="px-4 py-3 text-center">{{ detail.quantity }}</td>
                                <td class="px-4 py-3 text-right">{{ formatRupiah(detail.price) }}</td>
                                <td class="px-4 py-3 text-right font-medium">{{ formatRupiah(detail.subtotal) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end">
                    <div class="w-full md:w-1/2 lg:w-1/3">
                        <div class="flex justify-between py-3 border-t-2 border-primary font-bold text-lg">
                            <span>TOTAL KESELURUHAN:</span>
                            <span class="text-green-600">{{ formatRupiah(transaction.total_amount) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

