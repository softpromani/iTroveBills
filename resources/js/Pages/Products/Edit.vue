<template>
    <Head title="Edit Product" />

    <AuthenticatedLayout>
        <template #header> Edit Product </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-visible shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200 rounded-lg">
                        <ProductForm
                            :form="form"
                            :hsn-options="hsnOptions"
                            submit-label="Update Product"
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

const props = defineProps({
    product: Object,
    hsnOptions: { type: Array, default: () => [] },
});

const form = useForm({
    name: props.product.name || "",
    hsn_code: props.product.hsn_code || "",
});

const submit = () => {
    form.put(route("products.update", props.product.id));
};
</script>
