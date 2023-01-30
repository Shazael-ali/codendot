<script setup lang="ts">
import { Field } from '@/lib/form/field';
import FieldWrapper from './base/FieldWrapper.vue';
import ImageUploader from '@/components/ImageUploader.vue';

type Accept = "image/jpeg" | "image/png" | "image/webp"

interface Props {
    field: Field
    noLabel?: boolean
    section?: string
    crop?: boolean
    aspectRatio?: number | false | undefined
    accept?: Array<Accept> | Accept
    width?: number | null
    height?: number | null
}

const { field, noLabel, section, crop, aspectRatio, accept, width, height } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    section: 'images',
    crop: false,
    aspectRatio: false,
    accept: "image/jpeg",
    width: null,
    height: null,
});


const update = (image: any) => {
    field.update(image);
};

const touch = (type, data) => {
    field.touch({ target: { value: data } });
};

const blur = (base64) => {
    field.blur({ target: { value: base64 } });
};
</script>
<style scoped lang="scss">

</style>
<template>
    <FieldWrapper
        :field="field"
        :no-label="noLabel"
    >
        <ImageUploader
            :accept="accept"
            :aspect-ratio="aspectRatio"
            :crop="crop"
            :height="height"
            :section="section"
            :width="width"
            :url="field.value ?? null"
            @add="touch"
            @image="update"
            @done="blur"
        >
            <template #add>
                <slot name="add"></slot>
            </template>
        </ImageUploader>
    </FieldWrapper>
</template>
