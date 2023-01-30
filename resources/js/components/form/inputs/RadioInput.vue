<script lang="ts">
export default {
    name: "RadioInput",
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
    noLabel: boolean;
    list: Items[];
    inline: boolean;
}

const { field, noLabel, list } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    inline: false,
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
                        type="radio"
                        :name="field.name"
                        :id="`${field.name}-${i}`"
                        :value="item.value"
                        v-bind="$attrs"
                        @input="update"
                        @focus="touch"
                        @blur="blur"
                        :checked="field.value === item.value"
                    />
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
