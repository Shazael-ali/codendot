<script setup lang="ts">
import { Model } from "@/lib/form/model";
import { translate } from "@/lib/init";
import { Modal } from "bootstrap";
import { ref, computed, onUnmounted, getCurrentInstance } from 'vue';

const { title, model, size, fullscreen }: any = defineProps({
    title: String,
    model: Model as Object,
    size: {
        type: String,
        default: () => null,
    },
    fullscreen: {
        type: Boolean,
        default: () => false,
    },
})

const instance = getCurrentInstance()

model.events.afterValidate.listen(({ sender }) => {
    instance?.proxy?.$forceUpdate()
})
model.events.afterUpdate.listen(({ sender }) => {
    instance?.proxy?.$forceUpdate()
})

const saving: any = ref(false)
const modal: any = ref(null)
const dialogForm: any = ref(null)

const element = computed(() => dialogForm.value)
const dialogSize = computed(() => {
    if (size && ["xl", "lg", "sm"].includes(size)) {
        return `modal-${size}`;
    }
    return "modal-default";
})

const emit = defineEmits(['close', 'save']);

const open = () => {
    saving.value = false;
    modal.value = new Modal(element.value, {
        backdrop: "static",
        keyboard: false,
    });
    modal.value.show();
    element.value.addEventListener("hidden.bs.modal", (e) => {
        emit("close");
    });
}

const close = () => {
    modal.value.hide()
}

const save = () => {
    model.validate().then((isValid: boolean) => {
        if (isValid) {
            saving.value = true;
            emit(
                "save",
                (callback: any = null) => {
                    saving.value = false;
                    close();
                    if (typeof callback === "function") {
                        callback();
                    }
                },
                (callback: any = null) => {
                    saving.value = false;
                    if (typeof callback === "function") {
                        callback();
                    }
                }
            );
        }
    })
}

defineExpose({ open, close })

onUnmounted(() => {
    modal.value.dispose()
})

</script>
<style scoped lang="scss">

</style>
<template>
    <teleport to="body">
        <div
            class="modal fade"
            tabindex="-1"
            ref="dialogForm"
            v-if="model"
        >
            <div
                class="modal-dialog modal-dialog-scrollable dialog-form"
                :class="{ [dialogSize]: !fullscreen, ['modal-fullscreen']: fullscreen }"
            >
                <form
                    class="modal-content form form-sm"
                    @submit.prevent="save"
                    autocomplete="off"
                >
                    <div class="modal-header">
                        <h5 class="modal-title">{{ title }}</h5>
                        <slot name="header"></slot>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body overflow-auto">
                        <slot></slot>
                    </div>
                    <div class="modal-footer">
                        <slot name="footer-actions-before"></slot>
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >{{ translate("Close") }}</button>
                        <button
                            type="submit"
                            name="saveAndClose"
                            class="btn btn-primary"
                            :disabled="!model.isValid && saving"
                        >
                            <template v-if="saving">
                                <span
                                    class="spinner-grow spinner-grow-sm"
                                    role="status"
                                    aria-hidden="true"
                                ></span>
                                {{ translate("Saving") }}...
                            </template>
                            <template v-else>{{ translate("Save") }}</template>
                        </button>
                        <slot name="footer-actions-after"></slot>
                    </div>
                </form>
            </div>
        </div>
    </teleport>
</template>
