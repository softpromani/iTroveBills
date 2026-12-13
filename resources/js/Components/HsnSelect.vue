<template>
    <Dropdown
        :id="inputId"
        :modelValue="modelValue"
        @update:modelValue="onSelect"
        :options="mergedOptions"
        optionLabel="label"
        optionValue="code"
        filter
        :filterFields="['code', 'description', 'label']"
        @filter="onFilter"
        :loading="loading"
        showClear
        placeholder="Select HSN / SAC code"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 h-11 d-flex align-items-center"
    />
</template>

<script setup>
import { computed, ref } from "vue";
import Dropdown from "primevue/dropdown";
import axios from "axios";

const props = defineProps({
    modelValue: { type: String, default: "" },
    initialOptions: { type: Array, default: () => [] },
    inputId: { type: String, default: "hsn_code" },
});

const emit = defineEmits(["update:modelValue"]);

const remoteOptions = ref([]);
const loading = ref(false);
let searchTimer = null;

const formatOption = (item) => ({
    code: item.code,
    description: item.description || "",
    label: item.description ? `${item.code} - ${item.description}` : item.code,
});

const mergedOptions = computed(() => {
    const map = new Map();
    const source = remoteOptions.value.length > 0 ? remoteOptions.value : props.initialOptions;

    for (const item of source) {
        if (item?.code && !map.has(item.code)) {
            map.set(item.code, formatOption(item));
        }
    }

    if (props.modelValue && !map.has(props.modelValue)) {
        const fromInitial = props.initialOptions.find((i) => i.code === props.modelValue);
        map.set(
            props.modelValue,
            fromInitial ? formatOption(fromInitial) : { code: props.modelValue, description: "", label: props.modelValue }
        );
    }

    return Array.from(map.values());
});

const onSelect = (value) => {
    emit("update:modelValue", value || "");
};

const onFilter = (event) => {
    const query = (event.value || "").trim();

    if (searchTimer) {
        clearTimeout(searchTimer);
    }

    if (!query) {
        remoteOptions.value = [];
        return;
    }

    searchTimer = setTimeout(async () => {
        loading.value = true;
        try {
            const response = await axios.get("/hsn/search", { params: { q: query } });
            remoteOptions.value = response.data || [];
        } catch (error) {
            console.error("Error searching HSN codes:", error);
        } finally {
            loading.value = false;
        }
    }, 250);
};
</script>
