<script lang="ts">
export default {
    name: "TextInput",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { computed, withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";
import suneditor from "suneditor";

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
<template>
    <FieldWrapper
        :field="field"
        :no-label="noLabel"
    >
        <textarea
            class="form-control"
            :class="{ 'is-invalid': field.hasErrors }"
            v-bind="$attrs"
            @input="update"
            @focus="touch"
            @blur="blur"
            autocomplete="off"
            spellcheck="false"
            style="resize: none;"
        >{{ field.value }}</textarea>
    </FieldWrapper>
</template>
