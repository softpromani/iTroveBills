<template>
    <div ref="containerRef" class="relative mt-1 w-full">
        <!-- Trigger button styled to match TextInput -->
        <button
            type="button"
            :id="inputId"
            @click="toggleOpen"
            class="form-input w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-left text-sm shadow-sm focus:border-indigo-600 focus:outline-none flex items-center justify-between gap-2 min-h-[42px]"
        >
            <span
                class="block truncate flex-1 min-w-0"
                :class="selectedLabel ? 'text-gray-900' : 'text-gray-400'"
            >
                {{ selectedLabel || "Select HSN / SAC code" }}
            </span>

            <span class="flex items-center gap-1.5 shrink-0">
                <span
                    v-if="modelValue"
                    role="button"
                    aria-label="Clear HSN code"
                    @click.stop="clearSelection"
                    class="text-gray-400 hover:text-gray-700 px-1 leading-none cursor-pointer"
                    title="Clear"
                >
                    &times;
                </span>
                <svg
                    class="w-4 h-4 text-gray-500 transition-transform duration-150"
                    :class="{ 'rotate-180': isOpen }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </span>
        </button>

        <!-- Dropdown panel strictly constrained to trigger width -->
        <div
            v-if="isOpen"
            class="absolute left-0 right-0 z-50 mt-1 w-full rounded-md border border-gray-300 bg-white shadow-lg overflow-hidden"
        >
            <div class="p-2 border-b border-gray-200 bg-gray-50">
                <div class="relative">
                    <input
                        ref="searchInputRef"
                        type="text"
                        v-model="searchQuery"
                        @input="onSearchInput"
                        @keydown.escape="closeDropdown"
                        placeholder="Search HSN code or description..."
                        class="w-full rounded-md border border-gray-300 bg-white pl-3 pr-8 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <span v-if="loading" class="absolute right-2.5 top-2 text-xs text-gray-400">
                        ...
                    </span>
                </div>
            </div>

            <ul class="max-h-60 overflow-y-auto overflow-x-hidden divide-y divide-gray-100 m-0 p-0 list-none">
                <li
                    v-for="item in displayOptions"
                    :key="item.code"
                    @mousedown.prevent="selectItem(item)"
                    class="px-3 py-2 text-sm cursor-pointer hover:bg-indigo-50 transition-colors"
                    :class="{ 'bg-indigo-100 font-medium': item.code === modelValue }"
                >
                    <div class="font-semibold text-gray-900">{{ item.code }}</div>
                    <div v-if="item.description" class="text-xs text-gray-600 break-words line-clamp-2">
                        {{ item.description }}
                    </div>
                </li>
                <li v-if="!loading && displayOptions.length === 0" class="px-3 py-4 text-center text-sm text-gray-500">
                    No matching HSN / SAC codes found.
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from "vue";
import axios from "axios";

const props = defineProps({
    modelValue: { type: String, default: "" },
    initialOptions: { type: Array, default: () => [] },
    inputId: { type: String, default: "hsn_code" },
});

const emit = defineEmits(["update:modelValue"]);

const containerRef = ref(null);
const searchInputRef = ref(null);
const isOpen = ref(false);
const searchQuery = ref("");
const remoteOptions = ref([]);
const loading = ref(false);
let searchTimer = null;

const allKnownOptions = computed(() => {
    const map = new Map();
    for (const item of props.initialOptions || []) {
        if (item?.code) map.set(item.code, item);
    }
    for (const item of remoteOptions.value || []) {
        if (item?.code) map.set(item.code, item);
    }
    return map;
});

const selectedLabel = computed(() => {
    if (!props.modelValue) return "";
    const match = allKnownOptions.value.get(props.modelValue);
    if (match?.description) {
        return `${match.code} - ${match.description}`;
    }
    return props.modelValue;
});

const displayOptions = computed(() => {
    const q = searchQuery.value.trim();
    const list = q ? remoteOptions.value : props.initialOptions;
    return (list || []).filter((item) => item && item.code);
});

const toggleOpen = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        nextTick(() => {
            searchInputRef.value?.focus();
        });
    }
};

const closeDropdown = () => {
    isOpen.value = false;
};

const selectItem = (item) => {
    emit("update:modelValue", item.code);
    closeDropdown();
};

const clearSelection = () => {
    emit("update:modelValue", "");
    searchQuery.value = "";
    remoteOptions.value = [];
};

const onSearchInput = () => {
    const q = searchQuery.value.trim();
    if (searchTimer) clearTimeout(searchTimer);

    if (!q) {
        remoteOptions.value = [];
        loading.value = false;
        return;
    }

    loading.value = true;
    searchTimer = setTimeout(async () => {
        try {
            const response = await axios.get("/hsn/search", { params: { q } });
            remoteOptions.value = response.data || [];
        } catch (error) {
            console.error("Error searching HSN codes:", error);
            remoteOptions.value = [];
        } finally {
            loading.value = false;
        }
    }, 250);
};

const handleClickOutside = (event) => {
    if (containerRef.value && !containerRef.value.contains(event.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener("mousedown", handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener("mousedown", handleClickOutside);
    if (searchTimer) clearTimeout(searchTimer);
});
</script>
