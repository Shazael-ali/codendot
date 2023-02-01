<script setup lang="ts">
import { Field } from '@/lib/form/field';
import FieldWrapper from './base/FieldWrapper.vue';
import SelectFile from '@/components/SelectFile.vue';

interface Props {
    field: Field
    noLabel?: boolean
    section?: string
    accept?: Array<string> | string
}

const props = withDefaults(defineProps<Props>(), {
    noLabel: false,
    section: 'files',
    accept: "*",
});

const update = (image: any) => {
    props.field.update(image);
};

const touch = (type, data) => {
    props.field.touch({ target: { value: data } });
};

const blur = (base64) => {
    props.field.blur({ target: { value: base64 } });
};
</script>
<style scoped lang="scss">

</style>
<template>
    <FieldWrapper
        :field="field"
        :no-label="noLabel"
    >
        <SelectFile
            :accept="accept"
            :section="section"
            :url="field.value ?? null"
            @add="touch"
            @file="update"
            @done="blur"
        >
            <template #add>
                <slot name="add"></slot>
            </template>
        </SelectFile>
    </FieldWrapper>
</template>
