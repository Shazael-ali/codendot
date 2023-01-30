<script setup lang="ts">
import { translate } from '@/lib/init';

const { modelValue } = defineProps({
    modelValue: {
        type: String,
        required: true,
    },
})

const emit = defineEmits(['update:modelValue', 'clear', 'search'])

const changeValue = (event) => {
    emit("update:modelValue", event.target.value.trim());
}
const clear = () => {
    emit("clear");
}
const search = () => {
    emit("search");
}

</script>
<style scoped lang="scss">
@import "@scss/config/config";
@import "@scss/mixins/font-size";

.search-input-group {
    position: relative;

    &.input-group {

        .btn {
            cursor: pointer;

            .mdi {
                @include font-size(1.4);
            }
        }

        .form-control {

            &:focus,
            &:active {
                border-color: lighten($blue, 50%);
                box-shadow: none;
                background: lighten($blue, 95%);
            }
        }
    }
}
</style>
<template>
    <div class="input-group search-input-group">
        <template v-if="$slots['start-search']">
            <slot name="start-search"> </slot>
        </template>
        <button
            v-if="modelValue !== ''"
            type="button"
            class="btn btn-secondary"
            @click="clear"
        >
            <span class="mdi mdi-close"> </span>
        </button>
        <template v-if="$slots['before-search']">
            <slot name="before-search"> </slot>
        </template>
        <input
            type="text"
            class="form-control"
            :placeholder="translate('Search...')"
            :value="modelValue"
            @input="changeValue($event)"
            @keydown.stop.enter="search"
            @keydown.stop.esc="clear"
        />
        <template v-if="$slots['after-search']">
            <slot name="after-search"> </slot>
        </template>
        <button
            type="button"
            class="btn btn-secondary"
            @click.prevent="search"
        >
            <span class="mdi mdi-search-web"> </span>
        </button>
        <template v-if="$slots['end-search']">
            <slot name="end-search"> </slot>
        </template>
    </div>
</template>
