<script setup lang="ts">
import GalleryUploader from '@/components/GalleryUploader.vue';
import { Field } from '@/lib/form/field';
import FieldWrapper from './base/FieldWrapper.vue';

type Accept = "image/jpeg" | "image/png" | "image/webp"

interface Props {
    field: Field,
    noLabel?: boolean
    section?: string,
    crop?: boolean
    aspectRatio?: number | false | undefined
    accept?: Array<Accept> | Accept
    width?: number | null
    height?: number | null
    max?: number | false
    direction?: 'row' | 'column'
}

const { field, noLabel, section, crop, aspectRatio, accept, width, height, max, direction } = withDefaults(defineProps<Props>(), {
    section: 'gallery',
    noLabel: false,
    crop: false,
    aspectRatio: false,
    accept: "image/jpeg",
    width: null,
    height: null,
    max: false,
    direction: 'row',
});

const update = (images: any, image: any) => {
    field.update(images);
};

const touch = (images: any, type: any, data: any) => {
    field.touch({ target: { value: images } });
};

const blur = (images: any, base64: any) => {
    field.blur({ target: { value: images } });
};
</script>
<style scoped lang="scss">

</style>
<template>
    <FieldWrapper
        :field="field"
        :no-label="noLabel"
    >
    <GalleryUploader
        :list="field.value"
        :accept="accept"
        :aspect-ratio="aspectRatio"
        :crop="crop"
        :height="height"
        :section="section"
        :width="width"
        :max="max"
        :direction="direction"
        @add="touch"
        @update="update"
        @done="blur"
    ></GalleryUploader>
    </FieldWrapper>
</template>
