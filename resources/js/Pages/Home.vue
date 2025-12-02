<script setup>
import MyLayout from '@/Layouts/MyLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Home" />
    <MyLayout>
        <!-- Hero Section -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
            <div class="text-center py-24 px-6 bg-slate-900 text-white">
                <h1 class="text-5xl font-extrabold mb-4 text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">
                    Build Your Dream Machine
                </h1>
                <p class="text-xl text-slate-300 mb-8 max-w-2xl mx-auto">
                    The latest GPUs, CPUs, and peripherals for professionals and gamers. 
                    High performance starts here.
                </p>
                <div class="flex justify-center gap-4">
                    <Link href="/products" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-500 transition shadow-lg shadow-blue-500/30">
                        Shop Parts
                    </Link>
                    <Link href="/about" class="bg-slate-700 text-white px-8 py-3 rounded-lg font-bold hover:bg-slate-600 transition">
                        Learn More
                    </Link>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
            <div class="p-6 bg-white rounded-lg shadow-sm border border-slate-100 text-center">
                <h3 class="text-lg font-bold text-slate-800">Custom Builds</h3>
                <p class="text-slate-600 mt-2">We assemble PCs tailored to your specific gaming needs.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow-sm border border-slate-100 text-center">
                <h3 class="text-lg font-bold text-slate-800">Fast Shipping</h3>
                <p class="text-slate-600 mt-2">Overnight delivery available for all graphics cards.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow-sm border border-slate-100 text-center">
                <h3 class="text-lg font-bold text-slate-800">24/7 Support</h3>
                <p class="text-slate-600 mt-2">Technical assistance for your hardware installation.</p>
            </div>
        </div>
    </MyLayout>
</template>