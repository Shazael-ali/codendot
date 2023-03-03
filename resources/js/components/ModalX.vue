<script lang="ts">
export default {
    name: "ModalX",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
import { Teleport, onMounted, onUnmounted } from 'vue';
import { Modal } from 'bootstrap';
import { translate } from "@/lib/init";
import { createSlotRef } from "@/hooks/slot-ref"

interface Props {
    label?: string;
    title?: string;
    popup?: boolean;
    fullscreen?: boolean;
    size?: '' | 'modal-sm' | 'modal-lg' | 'modal-xl';
    defaultSize?: boolean;
    middle?: boolean;
    noFooter?: boolean;
    backdrop?: boolean | 'static';
    keyboard?: boolean;
    focus?: boolean;
    teleport?: string;
}
const { label, title, popup, fullscreen, size, defaultSize,
    middle, noFooter, backdrop, keyboard, focus } = withDefaults(defineProps<Props>(), {
        popup: false,
        fullscreen: false,
        size: '',
        defaultSize: false,
        middle: false,
        noFooter: false,
        backdrop: true,
        keyboard: true,
        focus: true,
        teleport: 'body',
    });

const [target, setTarget] = createSlotRef()
const [modal, setModal] = createSlotRef()

const createModal = () => {
    modal.value = new Modal(target.value, {
        backdrop: backdrop,
        keyboard: keyboard,
        focus: focus,
    })
}

const open = () => {
    modal.value.show();
};

const close = () => {
    modal.value.hide();
};

const emit = defineEmits(['close'])
defineExpose({ open, close })

onMounted(() => {
    createModal()
    target.value.addEventListener("hidden.bs.modal", (e) => {
        emit("close");
    });
})
onUnmounted(() => {
    modal.value?.dispose()
})
</script>
<style scoped lang="scss">
@import "@scss/config/config";

.modal {
    .btn-close {
        margin: .4rem .4rem 0 auto;
    }

    .popup-dialog {
        max-width: fit-content;

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16);
            overflow: visible;
        }

        .btn-popup-close {
            position: absolute;
            bottom: -30px;
            z-index: 999;
            left: 50%;
            transform: translateX(-50%);
            background: transparent;
            opacity: 1;

            &:before {
                content: "";
                position: absolute;
                z-index: -1;
                background: $white;
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
                border-radius: 50%;
            }

            &:after {
                content: "";
                position: absolute;
                z-index: 1;
                background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/.9em auto no-repeat;
                width: 100%;
                height: 100%;
                top: 1px;
                left: 0;
                border-radius: 50%;
            }
        }

        .modal-body {
            padding: 0;
        }
    }
}
</style>
<template>
    <Teleport :to="teleport">
        <div :ref="setTarget" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable"
                :class="{ 'modal-fullscreen': fullscreen, [size]: !defaultSize && !fullscreen, 'modal-dialog-centered': middle, 'popup-dialog': popup }">
                <div class="modal-content">
                    <div v-if="!popup && (title || $slots.header || $slots.title)" class="modal-header">
                        <slot name="header">
                            <h5 class="modal-title d-flex align-items-center w-100">
                                <slot name="title">
                                    <span v-html="title"></span>
                                </slot>
                            </h5>
                            <button @click="close" type="button" class="btn-close"></button>
                        </slot>
                    </div>
                    <button v-else @click="close" type="button" class="btn-close btn-popup-close"></button>
                    <div class="modal-body">
                        <slot></slot>
                    </div>
                    <div v-if="!popup && !noFooter" class="modal-footer">
                        <slot name="footer">
                            <button @click="close" type="button" class="btn btn-secondary">{{
                                translate('Close')
                            }}</button>
                        </slot>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>