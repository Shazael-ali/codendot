<script lang="ts">
export default {
    name: "RangeInput",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { random } from "@/lib/helper/number";
import { withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";

interface Props {
    field: Field;
    noLabel?: boolean;
    options?: { value: string, label: string }[]
}

const { field, noLabel, options } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    options: () => [],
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

const listId = `list-${random(99, 999)}-${random(99, 999)}-${random(99, 999)}-${random(99, 999)}-${random(99, 999)}`

</script>
<style scoped lang="scss">
@import "@scss/config/config";

datalist {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    writing-mode: horizontal-tb;
    width: 100%;
}

option {
    padding: 0;
}

input[type="range"] {
    width: 100%;
    margin: 0;
}
</style>
<template>
    <FieldWrapper
        :field="field"
        :no-label="noLabel"
    >
        <input
            :class="{ 'is-invalid': field.hasErrors }"
            :value="field.value"
            type="range"
            v-bind="$attrs"
            @input="update"
            @focus="touch"
            @blur="blur"
            autocomplete="off"
            spellcheck="false"
            :list="listId"
        />
        <datalist
            v-if="options.length > 0"
            :id="listId"
        >
            <option
                v-for="item in options"
                :key="item.value"
                :value="item.value"
                :label="`${item.value}`"
            ></option>
        </datalist>
    </FieldWrapper>
</template>
