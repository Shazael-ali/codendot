<script setup lang="ts">
import Crud from '@/components/Crud.vue';
import Modal from '@/components/Modal.vue';
import Ref from '@/components/Ref.vue';
import Wait from '@/components/Wait.vue';
import { Content } from '@/forms/content';
import { CrudField, CrudFieldType, Sort } from '@/lib/crud';
import { cms, languages, translate } from '@/lib/init';
import Categories from '@apps/admin/components/Categories.vue';
import { ref, computed, nextTick, onMounted } from 'vue';
import { createModel } from '@/hooks/model';
import DialogForm from '@/components/DialogForm.vue';
import { api } from '@/lib/api';
import { dangerToast, successToast } from '@/lib/toast';
import TabContent from '@/components/bootstrap/TabContent.vue';
import Navs from '@/components/bootstrap/Navs.vue';
import StringInput from '@/components/form/inputs/StringInput.vue';
import TextInput from '@/components/form/inputs/TextInput.vue';
import RadioInput from '@/components/form/inputs/RadioInput.vue';
import { displayTree } from '@/lib/helper/array';
import CheckInput from '@/components/form/inputs/CheckInput.vue';
import EditorInput from '@/components/form/inputs/EditorInput.vue';
import AttrsInput from '@/components/form/inputs/AttrsInput.vue';
import { maxContents } from '@/lib/cms';
import { Seo } from '@/forms/seo';

type Props = {
    type: string
    id?: number
}

const { type, id } = withDefaults(defineProps<Props>(), {
    id: 0,
})

const crud = ref<any>(null)
const categoriesModal = ref<any>(null)
const dialogModal = ref<any>(null)
const tabContent = ref<any>(null)
const categories = ref<any>(null)
const textCols = ref<any>([])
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
        name: 'title',
        label: 'Title',
        value: (model: any) => `${model.local.title}`,
        searchable: true,
        sortable: true,
    },
    {
        type: CrudFieldType.String,
        name: 'status',
        label: 'Status',
        value: (model: any) => `${model.status}`,
        fitContent: true,
        searchable: true,
        sortable: true,
        align: "center",
    },
    {
        type: CrudFieldType.Number,
        name: 'position',
        label: 'Position',
        value: (model: any) => `${model.position}`,
        fitContent: true,
        searchable: true,
        sortable: true,
        align: "center",
    },
]

const title = computed(() => cms()?.type?.find((item: any) => item.name === type)?.label ?? type)

const [model, newModel, destroyModel] = createModel(Content)
const [seo, newSeo, destroySeo] = createModel(Seo)

const add = () => {
    newModel({ type: `${id > 0 ? `[${id}]` : ``}${type}` })
    nextTick(() => {
        dialogModal.value?.open()
    })
}

const edit = (data: any) => {
    data.categories = data.categories.map((item: any) => item.id)
    newModel(data)
    nextTick(() => {
        dialogModal.value?.open()
    })
}

const remove = (data: any) => {

    api().delete(`/contents/${data.id}`).then(({ data }: any) => {
        dangerToast({
            title: `Content deleted successfully`,
            closable: false,
        });
        crud.value?.refresh()
    });
}



const openCategories = () => {
    categoriesModal.value?.open()
}

const save = (onSuccess, onError) => {
    let request: any = null;
    const data: any = model.value?.data
    if (model.value?.isNewRecord) {
        request = api().track().post("/contents", data);
    } else {
        request = api()
            .track()
            .put("/contents/" + data.id, data);
    }
    request
        .then((response: any) => {
            onSuccess(() => {
                successToast({
                    title: `Content "${data.locals[0].title}" saved successfully`,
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

const saveSeo = (onSuccess, onError) => {
    let request: any = null;
    const data: any = seo.value?.data
    console.log('data', data);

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

const editSeo = (data) => {

    newSeo(data)
    nextTick(() => {
        dialogForm.value?.open()
    })
}

const closeSeoForm = () => {
    destroySeo()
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

const select = (tab: any) => {
    tabContent.value.select(tab)
}

const fetchCategories = () => {
    categories.value = []
    api().get(`/categories?expand=local&filter[type]=${type}&sort=position,local.name`).then(({ data }: any) => {
        categories.value = displayTree((item: any, prefix: string, level: number, hasChildren: boolean) => {
            return {
                value: item.id,
                label: `${prefix}&nbsp;${item.local.title}`,
                title: item.local.title,
            }
        }, data, {
            delimiter: `<span class="mdi mdi-ray-start"></span>`
        })
    })
}

const closeCategories = () => {
    fetchCategories()
}

const updateTextCol = (el: any) => {
    textCols.value.push(el)
}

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

const settingsCols = computed(() => {
    if (categories.value.length > 0) {
        return 'col-md-3';
    }
    return 'col-md-4';
})

fetchCategories()

</script>
<style scoped lang="scss">
@import "@scss/config/colors";

.categories-checks {
    padding: 15px;
    background: $gray-1;
    border-radius: 10px;
    height: 100%;
}
</style>
<template>
    <Crud ref="crud" path="/contents" :params="{ filter: { type: { like: `${id > 0 ? `[${id}]` : ``}${type}` } } }"
        :relation="['local', 'locals', 'categories', 'categories.local', 'seo']" :columns="columns" loader-light
        :sort="[{ field: 'position', sort: Sort.ASC }, { field: 'title', sort: Sort.ASC }]" permission="contents">
        <template #value-id="{ model }">
            <Ref :key="model.id" :value="model.id" :start-with="`cms.contents.${id > 0 ? `${id}.` : ``}${type}`">
                {{ model.id }}
            </Ref>
        </template>
        <template #header-actions>
            <div v-if="!maxContents(type)" class="d-flex gap-3">
                <a class="btn btn-primary d-flex justify-content-center align-items-center gap-2" href="#"
                    @click.prevent="openCategories()">
                    <i class="mdi mdi-file-tree"></i> {{ translate("Categories") }}
                </a>
                <a class="btn btn-primary d-flex justify-content-center align-items-center gap-2" href="#"
                    @click.prevent="add()">
                    <i class="mdi mdi-plus"></i> {{ translate(`Add New ${title}`) }}
                </a>
            </div>
        </template>
        <template #actions="{ model }">
            <button type="button" class="btn btn-primary btn-sm" @click="edit(model)">
                <i class="mdi mdi-pencil"></i>
                {{ translate('Edit') }}
            </button>
            &nbsp;
            <button type="button" class="btn btn-success btn-sm" @click="editSeo(model.seo)">
                <i class="mdi mdi-web"></i>
                {{ translate('SEO') }}
            </button>
            &nbsp;
            <button type="button" class="btn btn-danger btn-sm" @click="remove(model)">
                <i class="mdi mdi-delete"></i>
                {{ translate('Delete') }}
            </button>
        </template>
    </Crud>
    <Modal ref="categoriesModal" :title="`Categories of ${title} `" size="modal-lg" @close="closeCategories">
        <Categories :type="type" :id="id"></Categories>
    </Modal>
    <DialogForm v-if="model" ref="dialogModal" @save="save" @close="closeDialogForm" :model="model"
        :title="model.isNewRecord ? `Add New ${title} ` : `Edit ${model.data.locals[0].title} ${title}`" fullscreen>
        <template #header>
            <Navs type="pills" :tabs="tabs" alignment="center" @select="select" style="flex: auto;"></Navs>
        </template>
        <TabContent v-if="dialogModal" :tabs="tabs" type="tabs" disable-navs ref="tabContent">
            <template #navs></template>
            <template v-for="(language, i) in languages()" :key="language.value" #[language.value]="{ tab }">
                <div class="row h-100" :style="[language.value === 'ar' ? { direction: 'rtl' } : { direction: 'ltr' }]">
                    <div class="col-md-3">
                        <div class="position-sticky top-0">
                            <div class="mb-3">
                                <StringInput :field="model.locals[i].title"
                                    :style="[language.value === 'ar' ? { direction: 'rtl', 'text-align': 'right' } : { direction: 'ltr', 'text-align': 'left' }]">
                                </StringInput>
                            </div>
                            <div class="mb-3">
                                <TextInput :field="model.locals[i].excerpt"
                                    :style="[language.value === 'ar' ? { direction: 'rtl', 'text-align': 'right' } : { direction: 'ltr', 'text-align': 'left' }, { height: '300px' }]">
                                </TextInput>
                            </div>
                            <AttrsInput :model="model.locals[i].attrs" />
                        </div>
                    </div>
                    <div class="col-md-9" :ref="updateTextCol">
                        <Wait v-if="textCols[i]" :time="300">
                            <EditorInput :field="model.locals[i].blocks" :rtl="language.value === 'ar'"
                                :altitude="textCols[0].clientHeight - 18" no-label></EditorInput>
                        </Wait>
                    </div>
                </div>
            </template>
            <template #settings="{ tab }">
                <div class="row h-100">
                    <div v-if="categories.length > 0" :class="{ [settingsCols]: true }">
                        <div class="categories-checks">
                            <CheckInput v-if="categories.length > 0" :field="model.categories" :list="categories">
                            </CheckInput>
                        </div>
                    </div>
                    <div :class="{ [settingsCols]: true }">
                        <AttrsInput :model="model.attrs1" />
                        <div class="mb-3">
                            <StringInput :field="model.position"></StringInput>
                        </div>
                        <div class="mb-3">
                            <RadioInput :field="model.status" inline :list="statusList">
                            </RadioInput>
                        </div>
                    </div>
                    <div v-if="model.attrs2.length > 0" :class="{ [settingsCols]: true }">
                        <AttrsInput :model="model.attrs2" />
                    </div>
                    <div v-if="model.attrs3.length > 0" :class="{ [settingsCols]: true }">
                        <AttrsInput :model="model.attrs3" />
                    </div>
                </div>
            </template>
        </TabContent>
    </DialogForm>
    <DialogForm v-if="seo" title="Manage Content SEO" :model="seo" size="lg" ref="dialogForm" @save="saveSeo"
        @close="closeSeoForm">
        <div class="h6 mb-3">SEO details</div>
        <div class="mb-3">
            <StringInput :field="seo.title" />
        </div>
        <div class="mb-3">
            <StringInput :field="seo.slug" />
        </div>
        <div class="mb-3">
            <StringInput :field="seo.description" />
        </div>
        <div class="mb-3">
            <TextInput :field="seo.keywords" />
        </div>
    </DialogForm>
</template>
