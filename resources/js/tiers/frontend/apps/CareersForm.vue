<script setup lang="ts">
import { createModel } from '@/hooks/model';
import StringInput from '@/components/form/inputs/StringInput.vue';
import TextInput from '@/components/form/inputs/TextInput.vue';
import Button from '@/components/Button.vue';
import { CareersForm } from '@/forms/careers-form';
import { api } from '@/lib/api';
import { ref } from 'vue';
import { successToast } from '@/lib/toast';
import FileInput from '@/components/form/inputs/FileInput.vue';

type Props = {
    title: string,
}
const props = defineProps<Props>();

const [model, newModel, destroyModel] = createModel(CareersForm)


const buttonElt = ref<any>(null)

const send = () => {
    const data: any = model.value?.data
    buttonElt.value.start()
    api().track().post("/send-career-form", { 'data': data, 'subject': 'Job Application | ' + props.title }).then((response: any) => {
        successToast({
            title: `Your application has submitted successfuly`,
            closable: false,
        });
        buttonElt.value.stop()
    });
}


newModel()
</script>
<template>
    <div class="form-body">
        <div class="row">
            <div class="col col-12 col-md-3">
                <div class="content">
                       <p>Join Our Team</p>
                <h3>APPLY FOR THE POSITION NOW</h3>
                </div>
            </div>
            <div class="col col-12 col-md-9">
                <form @submit.prevent="send" v-if="model">
                    <div class="row">
                        <div class="field col-12 col-md-6">
                            <StringInput noLabel :field="model?.firstName" :placeholder="model.firstName.label">
                            </StringInput>
                        </div>
                        <div class="field col-12 col-md-6">
                            <StringInput noLabel :field="model?.lastName" :placeholder="model.lastName.label"></StringInput>
                        </div>
                        <div class="field col-12">
                            <StringInput noLabel :field="model?.phoneNumber" :placeholder="model.phoneNumber.label">
                            </StringInput>
                        </div>
                        <div class="field col-12">
                            <StringInput noLabel :field="model?.email" :placeholder="model.email.label"></StringInput>
                        </div>
                        <div class="field col-12">
                            <TextInput noLabel :field="model?.coverMessage" :placeholder="model.coverMessage.label">
                            </TextInput>
                        </div>
                        <div class="field col-12">
                            <StringInput noLabel :field="model?.linkedin" :placeholder="model.linkedin.label">
                            </StringInput>
                        </div>
                        <div class="field col-12">
                            <FileInput noLabel :field="model?.cv"></FileInput>
                        </div>
                    </div>
                    <Button ref="buttonElt" :text="'SUBMIT'" :loading-text="'Sending'"></Button>
                </form>
            </div>
        </div>

    </div>
</template>