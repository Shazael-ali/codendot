<script lang="ts">
export default {
    name: "FieldWrapper",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { getCurrentInstance, onMounted, ref, withDefaults } from "vue";
import { Field } from "@/lib/form/field";
import Label from "./Label.vue";
import Error from "./Error.vue";

interface Props {
    field: Field | null;
    noLabel?: boolean;
}

const instance: any = getCurrentInstance();

const { field, noLabel } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    field: null,
});

field?.events.afterValidate.listen(() => {
    instance?.proxy?.$forceUpdate()
})

onMounted(() => {
    if (field) {
        field.component = instance.proxy;
    }
});
</script>
<style scoped lang="scss">
@import "@scss/config/config";

.field-wrapper {
    position: relative;
    border: 1px solid $gray-2;
    background: $gray-1;
    border-radius: 5px;
    padding: 10px;
}
</style>
<template>
    <div v-if="field" class="field-wrapper" :class="{ [`field-wrapper-${field.name}`]: true }">
        <slot v-if="field && !noLabel" name="label">
            <Label :field="field" />
        </slot>
        <div class="input">
            <slot></slot>
        </div>
        <Error v-if="field && field.hasErrors" :field="field" />

        <!-- <slot name="error">
                    <Error v-if="field && field.hasErrors" :field="field" />
                </slot> -->
    </div>
</template>
