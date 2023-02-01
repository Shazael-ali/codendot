<script setup lang="ts">
import { ref, nextTick, computed } from 'vue';
import { cms, languages, translate } from '@/lib/init';
import Tree from '@/components/tree/Tree.vue';
import { api } from '@/lib/api';
import DialogForm from '@/components/DialogForm.vue';
import { createModel } from '@/hooks/model';
import { Category } from '@/forms/category';
import StringInput from '@/components/form/inputs/StringInput.vue';
import TextInput from '@/components/form/inputs/TextInput.vue';
import RadioInput from '@/components/form/inputs/RadioInput.vue';
import { successToast } from '@/lib/toast';
import Navs from '@/components/bootstrap/Navs.vue';
import TabContent from '@/components/bootstrap/TabContent.vue';
import AttrsInput from '@/components/form/inputs/AttrsInput.vue';
import Ref from '@/components/Ref.vue';

type Props = {
    type: string
    id?: number
}

const { type, id } = withDefaults(defineProps<Props>(), {
    id: 0,
})

const dialogModal = ref<any>(null)
const tree = ref<any>(null)
const refresher = ref<any>(null)
const tabContent = ref<any>(null)

const [model, newModel, destroyModel] = createModel(Category)

const factory = (args: { parent: any, level: number, index: number }, callback: (data: any) => void) => {
    fetch(args.parent).then((data: any) => {
        callback(data)
    })
}

const fetch = (parent: any) => {
    return new Promise((resolve) => {
        api().get(`/categories?expand=local,locals&filter[type][like]=${id > 0 ? `[${id}]` : ``}${type}&filter[parent_id]=${parent?.id ?? null}&sort=position,local.name`).then(({ data }: any) => {
            resolve(data)
        })
    })
}

const add = (refresh, parent: any = null) => {
    refresher.value = refresh
    newModel({
        type: `${id > 0 ? `[${id}]` : ``}${type}`,
        parent_id: parent?.id ?? null,
        path: parent?.id ? `${[parent.id].reduce((list, item) => {
            list.push(item)
            return list
        }, parent.path ? parent.path.split(',') : []).join(',')}` : null,
    })
    nextTick(() => {
        dialogModal.value?.open()
    })
}

const edit = (refresh, data: any) => {
    refresher.value = refresh
    newModel(data)
    nextTick(() => {
        dialogModal.value?.open()
    })
}

const remove = (data: any) => { }

const save = (onSuccess, onError) => {
    let request: any = null;
    const data: any = model.value?.data
    if (model.value?.isNewRecord) {
        request = api().track().post("/categories", data);
    } else {
        request = api()
            .track()
            .put("/categories/" + data.id, data);
    }
    request
        .then((response: any) => {
            onSuccess(() => {
                successToast({
                    title: `Category "${data.locals[0].title}" saved successfully`,
                    closable: false,
                });
                if (refresher.value) {
                    refresher.value()
                    refresher.value = null
                }
            });
        })
        .catch(() => {
            onError();
        });
}

const closeDialogForm = () => {
    destroyModel()
}

const tabs = computed(() => {
    return [...languages().map((language: any) => {
        return {
            name: language.value,
            label: language.label,
            icon: 'mdi-translate'
        }
    }), { name: 'settings', label: 'Settings', icon: 'mdi-cog-outline' }]
})

const statusList = computed(() => {
    return [
        {
            value: 'active',
            label: 'Active',
        },
        {
            value: 'draft',
            label: 'Draft',
        },
        {
            value: 'pending',
            label: 'Pending',
        },
        {
            value: 'deleted',
            label: 'Deleted',
        },
    ]
})

const select = (tab: any) => {
    tabContent.value.select(tab)
}

</script>
<style scoped lang="scss">
@import "@scss/config/colors";
@import "@scss/mixins/font-size";

.actions {
    position: relative;
    margin-bottom: 20px;
    background: $gray-1;
    border-radius: 10px;
    padding: 10px;
    display: flex;
    flex-direction: row;
    align-items: center;
}

.categories {
    position: relative;
}

.category-node {
    position: relative;
    display: flex;
    flex-direction: row;
    width: 100%;
    height: 40px;
    align-items: center;
    padding: 0 10px;
    border-radius: 10px;
    transition: all 0.25s ease;

    .name {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex: auto;
    }

    .node-actions {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        width: fit-content;
        gap: 5px;
    }

    &:hover {
        background: $gray-1;
    }
}
</style>
<template>
    <div class="actions">
        <button v-if="tree" type="button" class="btn btn-primary" @click="add(tree.refresh)">
            <span class="mdi mdi-plus-thick"></span>&nbsp;Add New Category
        </button>
    </div>
    <div class="categories">
        <Tree ref="tree" :data-factory="factory" default-msg>
            <template #="{ model, level, index, refresh }">
                <div class="category-node">
                    <div class="name">
                        <Ref :key="model.id" :value="model.id"
                            :start-with="`cms.categories.${id > 0 ? `${id}.` : ``}${type}`">
                            {{ model.local.title }}
                        </Ref>
                    </div>
                    <div class="node-actions">
                        <button type="button" class="btn btn-primary btn-sm" @click="add(refresh, model)">
                            <span class="mdi mdi-plus-thick"></span>
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" @click="edit(refresh, model)">
                            <span class="mdi mdi-pencil"></span>
                        </button>
                    </div>
                </div>
            </template>
        </Tree>
    </div>
    <DialogForm v-if="model" ref="dialogModal" @save="save" @close="closeDialogForm" :model="model"
        :title="model.isNewRecord ? 'Add New Category' : `Edit ${model.data.locals[0].title} Category`" size="lg">
        <template #header>
            <Navs type="pills" :tabs="tabs" alignment="center" @select="select" style="flex: auto;"></Navs>
        </template>
        <TabContent v-if="dialogModal" :tabs="tabs" type="tabs" disable-navs ref="tabContent">
            <template #navs></template>
            <template v-for="(language, i) in languages()" :key="language.value" #[language.value]="{ tab }">
                <div class="box mb-3">
                    <div class="h6">{{ language.label }}</div>
                    <div :style="[language.value === 'ar' ? { direction: 'rtl' } : { direction: 'ltr' }]">
                        <div class="mb-3">
                            <StringInput :field="model.locals[i].title"
                                :style="[language.value === 'ar' ? { direction: 'rtl', 'text-align': 'right' } : { direction: 'ltr', 'text-align': 'left' }]">
                            </StringInput>
                        </div>
                        <div class="mb-3">
                            <TextInput :field="model.locals[i].excerpt"
                                :style="[language.value === 'ar' ? { direction: 'rtl', 'text-align': 'right' } : { direction: 'ltr', 'text-align': 'left' }]">
                            </TextInput>
                        </div>
                        <AttrsInput :model="model.locals[i].attrs" />
                    </div>
                </div>
            </template>
            <template #settings="{ tab }">
                <AttrsInput :model="model.attrs" />
                <div class="mb-3">
                    <StringInput :field="model.position" type="number"></StringInput>
                </div>
                <div class="mb-3">
                    <RadioInput :field="model.status" :list="statusList" inline></RadioInput>
                </div>
            </template>
        </TabContent>
    </DialogForm>
</template>
