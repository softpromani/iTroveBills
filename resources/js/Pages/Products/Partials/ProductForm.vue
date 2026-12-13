<template>
    <form @submit.prevent="$emit('submit')">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <InputLabel for="name" value="Product Name" />
                <TextInput
                    id="name"
                    type="text"
                    v-model="form.name"
                    class="mt-1 block w-full"
                    placeholder="Enter product name"
                    required
                    autofocus
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="hsn_code" value="HSN / SAC Code" />
                <HsnSelect
                    v-model="form.hsn_code"
                    :initial-options="hsnOptions"
                    input-id="hsn_code"
                />
                <InputError class="mt-2" :message="form.errors.hsn_code" />
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <Link :href="route('products.index')" class="mr-4 text-sm text-gray-600 hover:text-gray-900">
                Cancel
            </Link>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ submitLabel }}
            </PrimaryButton>
        </div>
    </form>
</template>

<script setup>
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import HsnSelect from "@/Components/HsnSelect.vue";
import { Link } from "@inertiajs/vue3";

defineProps({
    form: { type: Object, required: true },
    hsnOptions: { type: Array, default: () => [] },
    submitLabel: { type: String, default: "Save Product" },
});

defineEmits(["submit"]);
</script>
