<script lang="ts">
export default {
    name: "StringInput",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";

interface Props {
    field: Field;
    noLabel?: boolean;
}

const { field, noLabel } = withDefaults(defineProps<Props>(), {
    noLabel: false,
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
</script>
<style scoped lang="scss">
@import "@scss/config/config";

.form-control {
    background: $white;
    height: 38px;
    padding: 0 15px;
    border-radius: 5px;
    border: 1px solid $gray-2;

    &.giant {
        background: $gray;
        height: 56px;
        padding: 0 25px;
        border-radius: 33px;
        border: none;
    }
}
</style>
<template>
    <FieldWrapper
        :field="field"
        :no-label="noLabel"
    >
        <input
            class="form-control"
            :class="{ 'is-invalid': field.hasErrors }"
            :value="field.value"
            v-bind="$attrs"
            @input="update"
            @focus="touch"
            @blur="blur"
            autocomplete="off"
            spellcheck="false"
        />
    </FieldWrapper>
</template>
