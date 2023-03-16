<script setup lang="ts">
import ImageUploader from '@/components/ImageUploader.vue';
import { ref } from 'vue';
import { createModel } from '../../../hooks/model';
import { ItemsRowTwo } from '@/editor/plugins/items-row-2/model';
import TextInput from '@/components/form/inputs/TextInput.vue';
import StringInput from '@/components/form/inputs/StringInput.vue';
import ImageInput from '@/components/form/inputs/ImageInput.vue';
import RadioInput from '@/components/form/inputs/RadioInput.vue';
import RangeInput from '@/components/form/inputs/RangeInput.vue';
import { Items } from '@/components/form/inputs/RadioInput.vue';

type Props = {
    data: any
}

const props = defineProps<Props>()

const [model, newModel, destroyModel] = createModel(ItemsRowTwo)

const image = ref<any>(props.data?.image ?? null)
const name = ref<any>(props.data?.name ?? "")
const directions: Items[] = [
    { label: 'Right', value: 'right' },
    { label: 'Left', value: 'left' },
]

const widthOptions: Items[] = [
    { label: '2', value: '2' },
    { label: '3', value: '3' },
    { label: '4', value: '4' },
    { label: '5', value: '5' },
    { label: '6', value: '6' },
    { label: '7', value: '7' },
    { label: '8', value: '8' },
    { label: '9', value: '9' },
    { label: '10', value: '10' },

]

newModel(props.data)

defineExpose({ validate: () => model.value?.validate(), form: () => model.value?.data })

</script>
<style scoped lang="scss" >
@import "@scss/config/config";

.row {
    padding: 1rem 0;
    margin-bottom: 1.2rem;
    border: 1px dashed $gray-font-3;
    border-radius: 10px;
    margin-left: 1rem;

    .field-wrapper {
        &:not(:last-child) {
            margin-bottom: .6rem;
        }


    }
}
</style>
<template>
    <template v-if="model">
        <form @submit.prevent>
            <template v-if="model.data.direction === 'right'">
                <div class="row">
                    <div class="col-7">
                        <StringInput :field="model.title" />
                        <TextInput :field="model.text" style="height:102px" />
                    </div>
                    <div class="col-5">
                        <ImageInput :field="model.image"></ImageInput>
                        <RadioInput :field="model.direction" :list="directions" inline></RadioInput>
                        <RangeInput :field="model.widthOptions" :options="widthOptions" inline :min="2" :max="10">
                        </RangeInput>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="row">
                    <div class="col-5">
                        <ImageInput :accept="['image/png', 'image/jpeg']" :field="model.image"></ImageInput>
                        <RadioInput :field="model.direction" :list="directions" inline></RadioInput>
                        <RangeInput :field="model.widthOptions" :options="widthOptions" inline :min="2" :max="10">
                        </RangeInput>
                    </div>
                    <div class="col-7">
                        <StringInput :field="model.title" />
                        <TextInput :field="model.text" style="height:102px" />
                    </div>
                </div>
            </template>
        </form>
    </template>
</template>