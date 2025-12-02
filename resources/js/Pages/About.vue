<script setup>
import MyLayout from '@/Layouts/MyLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="About PuterTechs" />
    <MyLayout>
        <div class="max-w-4xl mx-auto">
            <div class="bg-white p-8 rounded-lg shadow-sm border border-slate-200 mb-8">
                <h1 class="text-3xl font-bold text-slate-900 mb-6">About PuterTechs</h1>
                
                <div class="space-y-4 text-slate-600 leading-relaxed">
                    <p>
                        Established in 2025, PuterTechs started as a project by Information Technology (IT) students. 
                        We realized that finding high-end, reliable PC parts locally was harder than it should be.
                    </p>
                    <p>
                        Today, we are the premier destination for enthusiasts, offering everything from custom water-cooling loops 
                        to enterprise-grade workstations.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="bg-slate-50 p-4 rounded border border-slate-100">
                        <h4 class="font-bold text-slate-900">Our Mission</h4>
                        <p class="text-sm text-slate-500 mt-1">To democratize high-performance computing for everyone.</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded border border-slate-100">
                        <h4 class="font-bold text-slate-900">Our Guarantee</h4>
                        <p class="text-sm text-slate-500 mt-1">All parts come with a full 2-year manufacturer warranty.</p>
                    </div>
                </div>
            </div>
        </div>
    </MyLayout>
</template>