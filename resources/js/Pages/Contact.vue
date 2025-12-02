<script setup>
import MyLayout from '@/Layouts/MyLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    department: 'Sales',
    message: ''
});

const submit = () => {
    alert("Support ticket created! We will email you shortly.");
    form.reset();
};
</script>

<template>
    <Head title="Contact Support" />
    <MyLayout>
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm border border-slate-200">
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Contact Support</h1>
            <p class="text-slate-500 mb-8">Have a question about a build or need a quote?</p>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-slate-700 font-medium mb-1">Your Name</label>
                        <input v-model="form.name" type="text" class="w-full border-slate-300 border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-slate-700 font-medium mb-1">Email Address</label>
                        <input v-model="form.email" type="email" class="w-full border-slate-300 border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="block text-slate-700 font-medium mb-1">Department</label>
                    <select v-model="form.department" class="w-full border-slate-300 border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
                        <option>Sales & Quotes</option>
                        <option>Technical Support</option>
                        <option>Warranty Claim</option>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-700 font-medium mb-1">Message</label>
                    <textarea v-model="form.message" class="w-full border-slate-300 border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" rows="4"></textarea>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded hover:bg-blue-700 transition">
                    Submit Ticket
                </button>
            </form>
        </div>
    </MyLayout>
</template>