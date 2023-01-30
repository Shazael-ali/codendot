<script lang="ts">
export default {
    name: "SelectInput",
    inheritAttrs: false,
};
</script>
<script setup lang="ts">
import { Field } from "@/lib/form/field";
import { computed, withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";

interface Props {
    field: Field;
    noLabel?: boolean;
    options: { value: string, label: string }[]
    prompt?: string
}

const { field, noLabel, options, prompt } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    prompt: ' -- Select -- '
});

const update = (e) => {
    field.update(e.target.value);
};

const touch = (e) => {
    field.touch(e);
};

const blur = (e) => {
    field.blur(e);
};

const optionsList = computed(() => {
    return prompt ? [{ value: '', label: prompt }, ...options] : options
})
</script>
<style scoped lang="scss">
@import "@scss/config/config";

.form-control {
    background: $white;
    height: 38px;
    padding: 0 15px;
    border-radius: 5px;
    border: 1px solid $gray-2;
}
</style>
<template>
    <FieldWrapper :field="field" :no-label="noLabel">
        <select class="form-control" :class="{ 'is-invalid': field.hasErrors }" v-bind="$attrs" @input="update"
            @click="touch" @blur="blur">
            <option v-for="item in optionsList" :key="item.value" :value="item.value"
                :selected="item.value === field.value">{{ item.label }}</option>
        </select>
    </FieldWrapper>
</template>
