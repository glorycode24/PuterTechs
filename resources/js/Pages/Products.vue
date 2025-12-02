<script setup>
import MyLayout from '@/Layouts/MyLayout.vue';
import { Head } from '@inertiajs/vue3';

const products = [
    { 
        id: 1, 
        name: 'RTX 4090 Gaming OC', 
        category: 'Graphics Card', 
        price: '$1,599.00', 
        stock: 'In Stock',
        specs: '24GB GDDR6X, 384-bit' 
    },
    { 
        id: 2, 
        name: 'Intel Core i9-14900K', 
        category: 'Processor', 
        price: '$589.00', 
        stock: 'Low Stock',
        specs: '24 Cores, up to 6.0 GHz' 
    },
    { 
        id: 3, 
        name: 'Corsair Vengeance 32GB', 
        category: 'Memory', 
        price: '$129.99', 
        stock: 'In Stock',
        specs: 'DDR5 6000MHz RGB' 
    },
    { 
        id: 4, 
        name: 'Samsung 990 PRO 2TB', 
        category: 'Storage', 
        price: '$169.99', 
        stock: 'In Stock',
        specs: 'NVMe M.2 SSD, 7450 MB/s' 
    },
    { 
        id: 5, 
        name: 'ASUS ROG Swift OLED', 
        category: 'Monitor', 
        price: '$999.00', 
        stock: 'Out of Stock',
        specs: '27" 1440p 240Hz' 
    },
    { 
        id: 6, 
        name: 'Logitech G Pro X', 
        category: 'Peripherals', 
        price: '$119.00', 
        stock: 'In Stock',
        specs: 'Wireless Gaming Mouse' 
    },
];
</script>

<template>
    <Head title="Hardware Store" />
    <MyLayout>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800">Latest Hardware</h1>
            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">Season Sale Active</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="product in products" :key="product.id" class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:shadow-xl transition duration-300">
                <!-- Product Body -->
                <div class="p-6">
                    <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">{{ product.category }}</div>
                    <h2 class="text-xl font-bold text-slate-900 mb-2">{{ product.name }}</h2>
                    <p class="text-sm text-slate-500 mb-4">{{ product.specs }}</p>
                    
                    <div class="flex justify-between items-center mt-4 border-t border-slate-100 pt-4">
                        <span class="text-2xl font-bold text-slate-800">{{ product.price }}</span>
                        <span :class="product.stock === 'Out of Stock' ? 'text-red-500' : 'text-emerald-600'" class="text-sm font-medium">
                            {{ product.stock }}
                        </span>
                    </div>
                    
                    <button class="w-full mt-4 bg-slate-900 text-white py-2 rounded hover:bg-blue-600 transition">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </MyLayout>
</template>