<template>
    <div class="position-relative">
        <input
            type="text"
            :value="modelValue"
            @input="onInput"
            @focus="onFocus"
            @blur="onBlur"
            @keydown.down.prevent="moveDown"
            @keydown.up.prevent="moveUp"
            @keydown.enter="onEnter"
            @keydown.escape="closeDropdown"
            @keydown.tab="$emit('keydown-tab', $event)"
            class="form-control border-0 p-1"
            :placeholder="placeholder"
            autocomplete="off"
        />

        <div
            v-if="open && filteredProducts.length > 0"
            class="dropdown-menu show position-absolute w-100"
            style="top: 100%; left: 0; min-width: 240px; z-index: 1050; max-height: 220px; overflow-y: auto;"
        >
            <div
                v-for="(item, index) in filteredProducts"
                :key="item.id"
                @mousedown.prevent="selectItem(item)"
                class="dropdown-item cursor-pointer hover-item d-flex justify-content-between align-items-center"
                :class="{ active: index === highlightedIndex }"
                style="font-size: 12px; padding: 8px 12px;"
            >
                <span class="text-truncate me-2 fw-semibold">{{ item.name }}</span>
                <span v-if="item.hsn_code" class="badge bg-secondary text-white">{{ item.hsn_code }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";

const props = defineProps({
    modelValue: { type: String, default: "" },
    products: { type: Array, default: () => [] },
    placeholder: { type: String, default: "Enter or select product" },
});

const emit = defineEmits(["update:modelValue", "select-product", "keydown-tab"]);

const open = ref(false);
const highlightedIndex = ref(-1);

const filteredProducts = computed(() => {
    const q = (props.modelValue || "").trim().toLowerCase();
    const list = props.products || [];
    if (!q) {
        return list.slice(0, 20);
    }
    return list
        .filter((p) =>
            (p.name || "").toLowerCase().includes(q) ||
            (p.hsn_code || "").toLowerCase().includes(q)
        )
        .slice(0, 20);
});

const onFocus = () => {
    open.value = true;
    highlightedIndex.value = -1;
};

const onInput = (event) => {
    emit("update:modelValue", event.target.value);
    open.value = true;
    highlightedIndex.value = -1;
};

const onBlur = () => {
    setTimeout(() => {
        open.value = false;
        highlightedIndex.value = -1;
    }, 150);
};

const closeDropdown = () => {
    open.value = false;
    highlightedIndex.value = -1;
};

const moveDown = () => {
    if (!open.value) {
        open.value = true;
    }
    if (filteredProducts.value.length === 0) return;
    highlightedIndex.value = (highlightedIndex.value + 1) % filteredProducts.value.length;
};

const moveUp = () => {
    if (!open.value || filteredProducts.value.length === 0) return;
    highlightedIndex.value =
        highlightedIndex.value <= 0
            ? filteredProducts.value.length - 1
            : highlightedIndex.value - 1;
};

const onEnter = (event) => {
    if (open.value && highlightedIndex.value >= 0 && filteredProducts.value[highlightedIndex.value]) {
        event.preventDefault();
        selectItem(filteredProducts.value[highlightedIndex.value]);
    }
};

const selectItem = (item) => {
    emit("update:modelValue", item.name);
    emit("select-product", item);
    closeDropdown();
};
</script>
