<script lang="ts">
export default {
    name: "SettingItem",
    inheritAttrs: false,
    components: { DateInput, ImageInput, RangeInput, SelectInput, ToggleInput, GalleryInput, FileInput }
};
</script>
<script setup lang="ts">
import { Setting } from '@/forms/setting';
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
import FileInput from '@/components/form/inputs/FileInput.vue';
import { createModel } from '@/hooks/model';
import { ref } from 'vue';
import { systemSettings } from '@/lib/init';
import { api } from '@/lib/api';
import { successToast } from '@/lib/toast';
import Button from '@/components/Button.vue';

type Props = {
    field: any;
    groupName: string;
}

const { field, groupName } = defineProps<Props>()
const [model, newModel, destroyModel] = createModel(Setting)
const settingsData = systemSettings() ?? [];
const buttonElt = ref<any>(null);

const data = () => ({ ...(field?.attributes ?? {}), ...(field?.props ?? {}) })

const save = () => {
    let request: any = null;
    const data: any = model.value?.data
    console.log('model', model);
    console.log('modelVal', model.value);
    console.log('modelValdata', model.value?.data);
    buttonElt.value.start()
    api()
        .track()
        .post("/settings", { 'data': data }).then((response: any) => {
            successToast({
                title: `Setting "${field.label}" saved successfully`,
                closable: false,
            });
            buttonElt.value.stop()
        });
}

field.name = groupName + '.' + field.name
field.value = settingsData[field.name]
newModel(field)

</script>
<style scoped lang="scss"></style>
<template>
    <div class="col-4 mt-3">
        <form @submit.prevent="save">
            <template v-if="field.type === 'string'">
                <StringInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'text'">
                <TextInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'radio'">
                <RadioInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'checkbox'">
                <CheckInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'date'">
                <DateInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'image'">
                <ImageInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'file'">
                <FileInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'range'">
                <RangeInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'select'">
                <SelectInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'toggle'">
                <ToggleInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'gallery'">
                <GalleryInput :field="model?.value" v-bind="data()" />
            </template>
            <template v-else-if="field.type === 'tags'">
                <TagsInput :field="model?.value" v-bind="data()" />
            </template>
            <Button ref="buttonElt" :text="'Save'" :loading-text="'saving'" class="btn btn-save btn-success mt-2"></Button>
        </form>

    </div>
</template>
