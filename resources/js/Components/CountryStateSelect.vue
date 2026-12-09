<template>
    <div :class="wrapperClass">
        <InputLabel :for="countryInputId" value="Country" />
        <select
            :id="countryInputId"
            :value="countryId ?? ''"
            @change="onCountryChange"
            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            :required="required"
        >
            <option value="" disabled>Select Country</option>
            <option v-for="country in countries" :key="country.id" :value="country.id">
                {{ country.name }}
            </option>
        </select>
        <InputError class="mt-2" :message="countryError" />
    </div>

    <div :class="wrapperClass">
        <InputLabel :for="stateInputId" value="State" />
        <select
            :id="stateInputId"
            :value="stateId ?? ''"
            @change="onStateChange"
            class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            :disabled="!countryId"
            :required="required"
        >
            <option value="" disabled>
                {{ countryId ? "Select State" : "Select Country first" }}
            </option>
            <option v-for="state in availableStates" :key="state.id" :value="state.id">
                {{ state.name }}
            </option>
        </select>
        <InputError class="mt-2" :message="stateError" />
    </div>
</template>

<script setup>
import { computed } from "vue";
import InputLabel from "@/Components/InputLabel.vue";
import InputError from "@/Components/InputError.vue";

const props = defineProps({
    countries: { type: Array, default: () => [] },
    countryId: { type: [Number, String], default: "" },
    stateId: { type: [Number, String], default: "" },
    countryError: { type: String, default: "" },
    stateError: { type: String, default: "" },
    required: { type: Boolean, default: true },
    wrapperClass: { type: String, default: "mt-2 col-md-6" },
    idPrefix: { type: String, default: "" },
});

const emit = defineEmits(["update:countryId", "update:stateId"]);

const countryInputId = computed(() => `${props.idPrefix}country_id`);
const stateInputId = computed(() => `${props.idPrefix}state_id`);

const availableStates = computed(() => {
    if (!props.countryId) return [];
    const selected = props.countries.find((c) => Number(c.id) === Number(props.countryId));
    return selected?.states || [];
});

const onCountryChange = (event) => {
    const val = event.target.value ? Number(event.target.value) : "";
    emit("update:countryId", val);

    const selected = props.countries.find((c) => Number(c.id) === Number(val));
    const stillValid = selected?.states?.some((s) => Number(s.id) === Number(props.stateId));
    if (!stillValid) {
        emit("update:stateId", "");
    }
};

const onStateChange = (event) => {
    const val = event.target.value ? Number(event.target.value) : "";
    emit("update:stateId", val);
};
</script>
