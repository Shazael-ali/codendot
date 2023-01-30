<script lang="ts">
export default {
    name: "Error",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";

interface Props {
    field: Field;
}

const { field }: { field: Field } = defineProps<Props>();
</script>
<style scoped lang="scss">
.giant+.invalid-feedback {
    padding: 0 26px;
}
</style>
<template>
    <div
        v-if="field.hasErrors"
        class="invalid-feedback d-block"
        v-bind="$attrs"
    >
        <ul v-if="field.errors.length > 1">
            <li
                v-for="(error, i) in field.errors"
                :key="i"
            >{{ error }}</li>
        </ul>
        <template v-else>{{ field.errors.join("") }}</template>
    </div>
</template>
