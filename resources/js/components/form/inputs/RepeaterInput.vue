<script lang="ts">
export default {
    name: "RepeaterInput",
    inheritAttrs: false,
    components: { DateInput, ImageInput, RangeInput, SelectInput, ToggleInput, GalleryInput, FileInput }
};
</script>
<script setup lang="ts">
import { Attrs } from '@/forms/attrs';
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
import { computed, onMounted, ref } from 'vue';

type Props = {
    model: Attrs;
    fieldName: any;
    fields: any;
}

const { model, fieldName, fields } = defineProps<Props>()

const count = ref<number>(1)

const addRow = () => {
    count.value += 1
}
const removeRow = () => {
    count.value -= 1
}

const getCount = computed(() => {
    return count.value
})

const data = (field) => ({ ...(field.attributes ?? {}), ...(field.props ?? {}) })


onMounted(() => {
    console.log('model', model[fieldName]);
    console.log('fields', fields);
    console.log('fieldName', fieldName);
});
</script>
<style scoped lang="scss"></style>
<template>
    <template v-for="field in fields.fields" :key="field.name">
        <div class="mb-3">
            <template v-if="field.type === 'string'">

                <StringInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'text'">
                <TextInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'radio'">
                <RadioInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'checkbox'">
                <CheckInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'date'">
                <DateInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'image'">
                <ImageInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'file'">
                <FileInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'range'">
                <RangeInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'select'">
                <SelectInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'toggle'">
                <ToggleInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'gallery'">
                <GalleryInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
            <template v-else-if="field.type === 'tags'">
                <TagsInput :field="model?.[fieldName][field.name]" v-bind="data(field)" />
            </template>
        </div>
    </template>
</template>