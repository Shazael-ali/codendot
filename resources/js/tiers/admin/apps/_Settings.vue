<script setup lang="ts">
import Crud from '@/components/Crud.vue';
import Modal from '@/components/Modal.vue';
import Ref from '@/components/Ref.vue';
import Wait from '@/components/Wait.vue';
import { Setting } from '@/forms/setting';
import { CrudField, CrudFieldType, Sort } from '@/lib/crud';
import { system, languages, translate } from '@/lib/init';
import { ref, computed, nextTick } from 'vue';
import { createModel } from '@/hooks/model';
import DialogForm from '@/components/DialogForm.vue';
import { api } from '@/lib/api';
import { successToast } from '@/lib/toast';
import TabContent from '@/components/bootstrap/TabContent.vue';
import Navs from '@/components/bootstrap/Navs.vue';
import StringInput from '@/components/form/inputs/StringInput.vue';
import TextInput from '@/components/form/inputs/TextInput.vue';
import RadioInput from '@/components/form/inputs/RadioInput.vue';
import CheckInput from '@/components/form/inputs/CheckInput.vue';
import EditorInput from '@/components/form/inputs/EditorInput.vue';
import ValueInput from '@/components/form/inputs/SettingInput.vue';


const crud = ref<any>(null)
const categoriesModal = ref<any>(null)
const dialogModal = ref<any>(null)
const tabContent = ref<any>(null)
const categories = ref<any>(null)
const textCols = ref<any>([])

const columns: CrudField[] = [
    {
        type: CrudFieldType.Number,
        name: 'id',
        label: 'ID',
        value: (model: any) => `${model.id}`,
        fitContent: true,
        searchable: true,
        sortable: true,
        align: "center",
    },
    {
        type: CrudFieldType.String,
        name: 'name',
        label: 'Name',
        value: (model: any) => `${model.name}`,
        searchable: true,
        sortable: true,
    },
]

const [model, newModel, destroyModel] = createModel(Setting)

const edit = (data: any) => {
    newModel(data)
    nextTick(() => {
        dialogModal.value?.open()
    })
}

const remove = (data: any) => { }

const save = (onSuccess, onError) => {
    let request: any = null;
    const data: any = model.value?.data
    // data.value = JSON.stringify(data.value)
    if (model.value?.isNewRecord) {
        request = api().track().post("/settings", data);
    } else {
        request = api()
            .track()
            .put("/settings/" + data.id, data);
    }
    request
        .then((response: any) => {
            onSuccess(() => {
                successToast({
                    title: `Setting "${data.name}" saved successfully`,
                    closable: false,
                });
                crud.value?.refresh()
            });
        })
        .catch(() => {
            onError();
        });
}

const closeDialogForm = () => {
    destroyModel()
    nextTick(() => {
        textCols.value = []
    })
}

// const tabs = computed(() => {
//     return [...languages().map((language: any) => {
//         return {
//             name: language.value,
//             label: language.label,
//             icon: 'mdi-translate'
//         }
//     }), { name: 'settings', label: 'Settings', icon: 'mdi-cog-outline' }]
// })

const settingsCols = computed(() => {
    // if (categories.value.length > 0) {
    //     return 'col-md-3';
    // }
    return 'col-md-4';
})

</script>
<style scoped lang="scss">

</style>
<template>
    <Crud ref="crud" path="/settings" :params="{
        filter: {
            type: 'system'
        }
    }" :columns="columns" loader-light :sort="[{ field: 'id', sort: Sort.ASC }, { field: 'name', sort: Sort.ASC }]"
        permission="settings">
        <template #actions="{ model }">
            <button type="button" class="btn btn-primary btn-sm" @click="edit(model)">
                <i class="mdi mdi-pencil"></i>
                {{ translate('Edit') }}
            </button>
        </template>
    </Crud>
    <DialogForm v-if="model" ref="dialogModal" @save="save" @close="closeDialogForm" :model="model"
        :title="model.isNewRecord ? `Add New ${model.name} ` : `Edit ${model.name.value} fields group`" fullscreen>
        <div class="row h-100">
            <div v-if="model.value1.length > 0" :class="{ [settingsCols]: true }">
                <ValueInput :model="model.value1" />
            </div>
            <div v-if="model.value2.length > 0" :class="{ [settingsCols]: true }">
                <ValueInput :model="model.value2" />
            </div>
            <div v-if="model.value3.length > 0" :class="{ [settingsCols]: true }">
                <ValueInput :model="model.value3" />
            </div>
        </div>
    </DialogForm>
</template>
