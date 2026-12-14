<template>
    <Head title="Add New Product" />

    <AuthenticatedLayout>
        <template #header> Add New Product </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-visible shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                        <ProductForm
                            :form="form"
                            :hsn-options="hsnOptions"
                            submit-label="Save Product"
                            @submit="submit"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import ProductForm from "./Partials/ProductForm.vue";
import { Head, useForm } from "@inertiajs/vue3";

defineProps({
    hsnOptions: { type: Array, default: () => [] },
});

const form = useForm({
    name: "",
    hsn_code: "",
});

const submit = () => {
    form.post(route("products.store"));
};
</script>
