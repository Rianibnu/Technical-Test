<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import InputError from '@/components/InputError.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Master Data Produk',
                href: '/masters',
            },
            {
                title: 'Edit Produk',
                href: '#',
            },
        ],
    },
});

const props = defineProps({
    master: {
        type: Object,
        required: true
    }
});

const form = useForm({
    product_code: props.master.product_code,
    product_name: props.master.product_name,
    product_description: props.master.product_description || '',
    price: props.master.price,
    stock: props.master.stock,
});

const submit = () => {
    form.put(`/masters/${props.master.id}`);
};
</script>

<template>
    <Head title="Edit Produk" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="max-w-2xl mx-auto w-full">
            <div class="mb-6">
                <Link href="/masters" class="text-sm font-medium text-muted-foreground hover:text-foreground mb-2 inline-flex items-center transition-colors">
                    <svg class="mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali
                </Link>
                <h1 class="text-2xl font-bold tracking-tight">Edit Produk: {{ master.product_code }}</h1>
                <p class="text-sm text-muted-foreground">Silakan perbarui formulir di bawah ini.</p>
            </div>

            <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kode Produk -->
                        <div class="space-y-2">
                            <Label for="product_code">Kode Produk <span class="text-destructive">*</span></Label>
                            <Input 
                                id="product_code" 
                                v-model="form.product_code" 
                                required
                            />
                            <InputError :message="form.errors.product_code" />
                        </div>

                        <!-- Nama Produk -->
                        <div class="space-y-2">
                            <Label for="product_name">Nama Produk <span class="text-destructive">*</span></Label>
                            <Input 
                                id="product_name" 
                                v-model="form.product_name" 
                                required
                            />
                            <InputError :message="form.errors.product_name" />
                        </div>
                    </div>

                    <!-- Deskripsi Produk -->
                    <div class="space-y-2">
                        <Label for="product_description">Deskripsi</Label>
                        <textarea 
                            id="product_description" 
                            v-model="form.product_description" 
                            rows="3" 
                            class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        ></textarea>
                        <InputError :message="form.errors.product_description" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Harga -->
                        <div class="space-y-2">
                            <Label for="price">Harga (Rp) <span class="text-destructive">*</span></Label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-sm text-muted-foreground">Rp</span>
                                <Input 
                                    id="price" 
                                    type="number"
                                    v-model="form.price" 
                                    required
                                    min="0"
                                    step="0.01"
                                    class="pl-9"
                                />
                            </div>
                            <InputError :message="form.errors.price" />
                        </div>

                        <!-- Stok -->
                        <div class="space-y-2">
                            <Label for="stock">Stok Akhir <span class="text-destructive">*</span></Label>
                            <Input 
                                id="stock" 
                                type="number"
                                v-model="form.stock" 
                                required
                                min="0"
                            />
                            <InputError :message="form.errors.stock" />
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-4 border-t pt-6 mt-6">
                        <Link href="/masters">
                            <Button variant="outline" type="button">Batal</Button>
                        </Link>
                        <Button type="submit" :disabled="form.processing">
                            <span v-if="form.processing">Menyimpan...</span>
                            <span v-else>Simpan Perubahan</span>
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
