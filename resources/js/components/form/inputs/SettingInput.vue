<script lang="ts">
export default {
    name: "SettingInput",
    inheritAttrs: false,
    components: { DateInput, ImageInput, RangeInput, SelectInput, ToggleInput, GalleryInput, FileInput }
};
</script>
<script setup lang="ts">
import { Value } from '@/forms/value';
import StringInput from '@/components/form/inputs/StringInput.vue';
import RadioInput from '@/components/form/inputs/RadioInput.vue';
import TextInput from '@/components/form/inputs/TextInput.vue';
import CheckInput from '@/components/form/inputs/CheckInput.vue';
import DateInput from '@/components/form/inputs/DateInput.vue';
import ImageInput from '@/components/form/inputs/ImageInput.vue';
import RangeInput from '@/components/form/inputs/RangeInput.vue';
import SelectInput from '@/components/form/inputs/SelectInput.vue';
import ToggleInput from '@/components/form/inputs/ToggleInput.vue';
import GalleryInput from '@/components/form/inputs/GalleryInput.vue';
import TagsInput from '@/components/form/inputs/TagsInput.vue';
import FileInput from './FileInput.vue';
import { onMounted } from 'vue';

type Props = {
    model: Value
}

const { model } = defineProps<Props>()

const data = (field) => ({ ...(field.attributes ?? {}), ...(field.props ?? {}) })
onMounted(() => {
    console.log('batata', model);

});
</script>
<style scoped lang="scss">

</style>
<template>
    <template v-for="field in model.value" :key="field.name">
        <div class="mb-3">
            <template v-if="field.type === 'string'">
                <StringInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'text'">
                <TextInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'radio'">
                <RadioInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'checkbox'">
                <CheckInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'date'">
                <DateInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'image'">
                <ImageInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'file'">
                <FileInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'range'">
                <RangeInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'select'">
                <SelectInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'toggle'">
                <ToggleInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'gallery'">
                <GalleryInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'tags'">
                <TagsInput :field="model?.[field.name]" v-bind="data(field)" />
            </template>
        </div>
    </template>
</template>
