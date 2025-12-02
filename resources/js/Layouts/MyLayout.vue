<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-slate-50 font-sans">
        <!-- Navigation -->
        <nav class="bg-slate-900 text-white shadow-lg p-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <!-- Simple CSS Icon -->
                    <div class="w-8 h-8 bg-blue-500 rounded flex items-center justify-center font-bold">PT</div>
                    <div class="text-xl font-bold tracking-wide">PuterTechs</div>
                </div>
                <div class="space-x-6">
                    <Link href="/" class="text-slate-300 hover:text-blue-400 transition">Home</Link>
                    <Link href="/products" class="text-slate-300 hover:text-blue-400 transition">Hardware</Link>
                    <Link href="/about" class="text-slate-300 hover:text-blue-400 transition">About</Link>
                    <Link href="/contact" class="text-slate-300 hover:text-blue-400 transition">Support</Link>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="max-w-7xl mx-auto p-6">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-slate-900 text-slate-400 text-center p-6 mt-12 border-t border-slate-800">
            <p>&copy; 2025 PuterTechs</p>
        </footer>
    </div>
</template>