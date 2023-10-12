<script setup lang="ts">
import Crud from '@/components/Crud.vue';
import DialogForm from '@/components/DialogForm.vue';
import TextInput from '@/components/form/inputs/TextInput.vue';
import StringInput from '@/components/form/inputs/StringInput.vue';
import { Seo } from '@/forms/seo';
import { createModel } from '@/hooks/model';
import { api } from '@/lib/api';
import { CrudFieldType, CrudField, Sort } from '@/lib/crud';
import { translate } from '@/lib/init';
import { successToast } from '@/lib/toast';
import { nextTick, ref } from 'vue';

const crud = ref<any>(null)
const dialogForm = ref<any>(null)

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
        name: 'target',
        label: 'Target',
        value: (model: any) => `${model.target}`,
        searchable: true,
        sortable: true,
        fitContent: true,
    },
    {
        type: CrudFieldType.String,
        name: 'title',
        label: 'Title',
        value: (model: any) => `${model.title}`,
        searchable: true,
        sortable: true,
        fitContent: true,
    },
    {
        type: CrudFieldType.String,
        name: 'description',
        label: 'Description',
        value: (model: any) => `${model.description}`,
        searchable: true,
        sortable: true,
        fitContent: true,
    },
    {
        type: CrudFieldType.String,
        name: 'keywords',
        label: 'Keywords',
        value: (model: any) => `${model.keywords}`,
        searchable: true,
        sortable: true,
        fitContent: true,
    }
]

const [model, newModel, destroyModel] = createModel(Seo)

const edit = (data) => {
    newModel(data)
    nextTick(() => {
        dialogForm.value?.open()
    })
}

const save = (onSuccess, onError) => {
    let request: any = null;
    const data: any = model.value?.data
    console.log('data', data);
    delete data.slug;

    request = api()
        .track()
        .put("/seo/" + data.id, data);
    request
        .then((response: any) => {
            onSuccess(() => {
                successToast({
                    title: `Seo "${data.target}" saved successfully`,
                    closable: false,
                });
                crud.value.refresh();
            });
        })
        .catch(() => {
            onError();
        });
}

const closeForm = () => {
    destroyModel()
}

</script>
<style scoped lang="scss"></style>
<template>
    <Crud ref="crud" path="/seo" :columns="columns" loader-light :params="{ filter: { type: 'page' } }"
        :sort="[{ field: 'id', sort: Sort.ASC }, { field: 'target', sort: Sort.ASC }]">
        <template #actions="{ model }">
            <button type="button" class="btn btn-success btn-sm" @click="edit(model)">
                <i class="mdi mdi-web"></i>
                {{ translate('Update SEO') }}
            </button>
        </template>
    </Crud>
    <DialogForm v-if="model" title="Manage Page SEO" :model="model" size="lg" ref="dialogForm" @save="save"
        @close="closeForm">
        <div class="h6 mb-3">SEO details</div>
        <div class="mb-4">
            <StringInput :field="model.title" />
        </div>
        <div class="mb-4">
            <StringInput :field="model.description" />
        </div>
        <div class="mb-4">
            <TextInput :field="model.keywords" />
        </div>
    </DialogForm>
</template>
