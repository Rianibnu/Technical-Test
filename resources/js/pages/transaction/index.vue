<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Riwayat Transaksi',
                href: '/transactions',
            },
        ],
    },
});

const props = defineProps({
    transactions: {
        type: Array,
        default: () => [],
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
    <Head title="Riwayat Transaksi" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight">Riwayat Transaksi</h1>
                <p class="mt-2 text-sm text-muted-foreground">Daftar semua transaksi yang pernah dilakukan beserta detail belanja.</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <Link href="/transactions/create">
                    <button type="button" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow transition-colors hover:bg-primary/90">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Transaksi Baru
                    </button>
                </Link>
            </div>
        </div>

        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-muted/50 text-muted-foreground border-b">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold">Tgl Transaksi</th>
                            <th scope="col" class="px-6 py-4 font-semibold">No Nota</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-right">Total Transaksi</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-if="transactions.length === 0">
                            <td colspan="4" class="px-6 py-8 text-center text-muted-foreground">Belum ada data transaksi.</td>
                        </tr>
                        <tr v-for="trx in transactions" :key="trx.id" class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ formatDate(trx.created_at) }}</td>
                            <td class="px-6 py-4">{{ trx.invoice_number }}</td>
                            <td class="px-6 py-4 text-right font-medium text-green-600">{{ formatRupiah(trx.total_amount) }}</td>
                            <td class="px-6 py-4 text-center">
                                <Link :href="`/transactions/${trx.id}`" class="text-primary hover:underline font-medium">Detail</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
