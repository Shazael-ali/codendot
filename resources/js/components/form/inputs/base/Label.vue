<script lang="ts">
export default {
    name: "Label",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";

interface Props {
    field: Field;
}

const props = defineProps<Props>();
</script>
<style scoped lang="scss">
@import "@scss/config/config";

.form-label {
    color: $gray-7;
}
</style>
<template>
    <label
        class="form-label"
        v-bind="$attrs"
        v-html="field.htmlLabel"
    ></label>
</template>
