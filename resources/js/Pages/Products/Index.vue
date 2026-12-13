<template>
    <Head title="Products" />

    <AuthenticatedLayout>
        <template #header> Managed Products </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                            <h2 class="text-xl font-semibold text-gray-800">Products List</h2>
                            <div class="flex items-center gap-3 w-full sm:w-auto">
                                <form @submit.prevent="applySearch" class="flex items-center gap-2 flex-1 sm:flex-initial">
                                    <input
                                        type="text"
                                        v-model="searchQuery"
                                        placeholder="Search product or HSN..."
                                        class="border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                    />
                                    <button
                                        type="submit"
                                        class="px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm transition"
                                    >
                                        Search
                                    </button>
                                </form>
                                <Link
                                    :href="route('products.create')"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition whitespace-nowrap"
                                >
                                    Add New Product
                                </Link>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">HSN / SAC Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="product in products.data" :key="product.id">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ product.name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ product.hsn_code || '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <Link :href="route('products.edit', product.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</Link>
                                            <button @click="confirmDelete(product.id)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                    <tr v-if="products.data.length === 0">
                                        <td colspan="3" class="px-6 py-10 text-center text-gray-500 text-sm">
                                            No products found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            <Pagination :links="products.links" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="confirmingDeletion" @close="confirmingDeletion = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Are you sure you want to delete this product?</h2>
                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="confirmingDeletion = false">Cancel</SecondaryButton>
                    <DangerButton class="ml-3" @click="proceedWithDeletion" :class="{ 'opacity-25': processingDeletion }" :disabled="processingDeletion">
                        Delete Product
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import Pagination from "@/Components/Pagination.vue";
import Modal from "@/Components/Modal.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import DangerButton from "@/Components/DangerButton.vue";
import { ref } from "vue";

const props = defineProps({
    products: Object,
    filters: { type: Object, default: () => ({}) },
});

const searchQuery = ref(props.filters?.q || "");
const confirmingDeletion = ref(false);
const productToDelete = ref(null);
const processingDeletion = ref(false);
const deleteForm = useForm({});

const applySearch = () => {
    router.get(route("products.index"), { q: searchQuery.value || undefined }, {
        preserveState: true,
        replace: true,
    });
};

const confirmDelete = (id) => {
    productToDelete.value = id;
    confirmingDeletion.value = true;
};

const proceedWithDeletion = () => {
    processingDeletion.value = true;
    deleteForm.delete(route("products.destroy", productToDelete.value), {
        onSuccess: () => {
            confirmingDeletion.value = false;
            processingDeletion.value = false;
        },
        onError: () => {
            processingDeletion.value = false;
        },
    });
};
</script>
