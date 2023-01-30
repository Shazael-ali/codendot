<script lang="ts">
export default {
    name: "CheckboxInput",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";

interface Items {
    value: any;
    label: string;
}

interface Props {
    field: Field;
    noLabel?: boolean;
    list: Items[];
    inline?: boolean;
}

const { field, noLabel, list } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    inline: false,
});

const emit = defineEmits(['change'])

const update = (e) => {
    let value = field.value
    if (!Array.isArray(value)) {
        value = []
    }
    if (!e.target.checked) {
        // const index = value.findIndex((str: string) => str === e.target.value)
        const index = value.findIndex((str: string) => `${str}` === `${e.target.value}`)
        if (index >= 0) {
            value.splice(index, 1)
        }
    } else {
        value = [...new Set([...value, e.target.value])]
    }
    field.update(value);
    emit("change", value)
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
        <div class="options">
            <template
                v-for="(item, i) in list"
                :key="i"
            >
                <div
                    class="form-check"
                    :class="{ 'form-check-inline': inline }"
                >
                    <input
                        class="form-check-input"
                        type="checkbox"
                        :name="`${field.name}[${i}]`"
                        :id="`${field.name}-${i}`"
                        :value="item.value"
                        v-bind="$attrs"
                        @input="update"
                        @focus="touch"
                        @blur="blur"
                        :checked="field?.value?.includes(item.value) ?? false"                    />
                    <label
                        class="form-check-label"
                        :for="`${field.name}-${i}`"
                    >
                        {{ item.label }}
                    </label>
                </div>
            </template>
        </div>
    </FieldWrapper>
</template>
