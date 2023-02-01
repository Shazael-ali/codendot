<script lang="ts">
export default {
    name: "TextInput",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";

interface Props {
    field: Field;
    noLabel: boolean;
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
    padding: 15px;
    border-radius: 5px;
    border: 1px solid $gray-2;
}
</style>
<template>
    <FieldWrapper :field="field" :no-label="noLabel">
        <textarea class="form-control" :class="{ 'is-invalid': field.hasErrors }" v-bind="$attrs" @input="update"
            @focus="touch" @blur="blur" autocomplete="off" spellcheck="false"
            style="resize: none;">{{ field.value }}</textarea>
    </FieldWrapper>
</template>
