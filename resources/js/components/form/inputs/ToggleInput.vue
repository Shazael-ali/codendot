<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { createIds } from "@/lib/helper/string";
import { withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";

interface Props {
    field: Field;
    trueValue: string | number;
    falseValue: string | number;
}

const { field, trueValue, falseValue } = withDefaults(defineProps<Props>(), {
    trueValue: 1,
    falseValue: 0,
});

const id = createIds("toggle-input");

const update = (e) => {
    if (e.target.checked) {
        field.update(trueValue);
    } else {
        field.update(falseValue);
    }
};

const touch = (e) => {
    field.touch(e);
};

const blur = (e) => {
    field.blur(e);
};
</script>
<template>
    <FieldWrapper
        :field="field"
        no-label
    >
        <slot name="before"></slot>
        <div class="form-check form-switch">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                :id="id"
                :class="{ 'is-invalid': field.hasErrors }"
                :value="field.value"
                v-bind="$attrs"
                @input="update"
                @focus="touch"
                @blur="blur"
                :checked="field.value === trueValue"
            />
            <label
                class="form-check-label"
                :for="id"
            >
                <slot>{{ field.label }}</slot>
            </label>
        </div>
        <slot name="after"></slot>
    </FieldWrapper>
</template>
