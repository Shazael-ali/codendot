<script lang="ts">
export default {
    name: "AttributesInput",
    inheritAttrs: false,
};
</script>
<script setup lang="ts">
import { watch, withDefaults } from 'vue';
import Attributes from '@/components/Attributes.vue';
import FieldWrapper from './base/FieldWrapper.vue';

interface Props {
    field: any
    fixed?: boolean
    readOnlyName?: boolean
    nameAsValue?: boolean
}

const { field, fixed, readOnlyName, nameAsValue } = withDefaults(defineProps<Props>(), {
    fixed: false,
    readOnlyName: false,
    nameAsValue: false,
});

watch(() => field.value, (value) => {
    field.update(value);
})
</script>
<style scoped lang="scss">

</style>
<template>
    <div
        v-if="!fixed || (fixed && field.value.length > 0)"
        class="attributes-input-component"
    >
        <FieldWrapper :field="field">
            <Attributes
                v-model="field.value"
                :fixed="fixed"
                :read-only-name="readOnlyName"
                :name-as-value="nameAsValue"
            />
        </FieldWrapper>
    </div>
</template>
