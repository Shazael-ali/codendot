<script setup lang="ts">
import Crud from '@/components/Crud.vue';
import DialogForm from '@/components/DialogForm.vue';
import RadioInput from '@/components/form/inputs/RadioInput.vue';
import StringInput from '@/components/form/inputs/StringInput.vue';
import { Customer } from '@/forms/customer';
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
        name: 'name',
        label: 'Name',
        value: (model: any) => `${model.name}`,
        searchable: true,
        sortable: true,
    },
    {
        type: CrudFieldType.String,
        name: 'username',
        label: 'Username',
        value: (model: any) => `${model.user.username}`,
        searchable: true,
        sortable: true,
        fitContent: true,
    },
    {
        type: CrudFieldType.String,
        name: 'status',
        label: 'Status',
        value: (model: any) => `<span class="badge bg-${model.user.status === 'enabled' ? 'success' : model.user.status === 'disabled' ? 'secondary' : 'warning'}">${model.user.status}</span>`,
        searchable: true,
        sortable: true,
        fitContent: true,
    }
]

const [model, newModel, destroyModel] = createModel(Customer)

const add = () => {
    newModel()
    nextTick(() => {
        dialogForm.value?.open()
    })
}

const edit = (data) => {
    newModel(data)
    nextTick(() => {
        dialogForm.value?.open()
    })
}

const save = (onSuccess, onError) => {
    let request: any = null;
    const data: any = model.value?.data
    delete data.user.confirm_password
    if (model.value?.isNewRecord) {
        request = api().track().post("/customers", data);
    } else {
        request = api()
            .track()
            .put("/customers/" + data.id, data);
    }
    request
        .then((response: any) => {
            onSuccess(() => {
                successToast({
                    title: `Customer "${data.name}" saved successfully`,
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
<style scoped lang="scss">

</style>
<template>
    <Crud ref="crud" path="/customers" :columns="columns" loader-light relation="user"
        :sort="[{ field: 'name', sort: Sort.ASC }, { field: 'username', sort: Sort.ASC }]" permission="customers">
        <template #header-actions>
            <div class="d-flex">
                <a class="btn btn-primary d-flex justify-content-center align-items-center" href="#"
                    @click.prevent="add()">
                    <i class="mdi mdi-plus"></i> {{ translate('Add New Customer') }}
                </a>
            </div>
        </template>
        <template #actions="{ model }">
            <button type="button" class="btn btn-primary btn-sm" @click="edit(model)">
                <i class="mdi mdi-pencil"></i>
                {{ translate('Edit') }}
            </button>
        </template>
    </Crud>
    <DialogForm v-if="model" :title="translate(model.isNewRecord ? 'Add New Customer' : 'Edit Customer')" :model="model"
        size="lg" ref="dialogForm" @save="save" @close="closeForm">
        <div class="h6 mb-3">User Information</div>
        <div class="mb-4">
            <StringInput :field="model.name" />
        </div>
        <div class="h6 mb-3">Login Authentication</div>
        <div class="mb-4">
            <StringInput :field="model.user.username" />
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <StringInput :field="model.user.password" type="password" />
            </div>
            <div class="col-md-6">
                <StringInput :field="model.user.confirmPassword" type="password" />
            </div>
        </div>
        <div>
            <RadioInput :field="model.user.status" :list="[{
                value: 'enabled',
                label: 'Enabled'
            }, {
                value: 'disabled',
                label: 'Disabled'
            }, {
                value: 'pending',
                label: 'Pending'
            }]" inline />
        </div>
    </DialogForm>
</template>
