<script setup lang="ts">
import { translate } from "@/lib/init";
import { Modal } from "bootstrap";
import { ref, onMounted } from 'vue';

const { title, size, defaultSize, middle, popup, noFooter } = defineProps({
    title: {
        type: String,
        default: () => null,
    },
    size: {
        type: String,
        default: () => "modal-xl",
    },
    defaultSize: {
        type: Boolean,
        default: () => false,
    },
    fullscreen: {
        type: Boolean,
        default: () => false,
    },
    middle: {
        type: Boolean,
        default: () => false,
    },
    popup: {
        type: Boolean,
        default: () => false,
    },
    noFooter: {
        type: Boolean,
        default: () => false,
    },
})

const emit = defineEmits(['close'])

const element: any = ref(null);
const modal: any = ref(null);
onMounted(() => {
    modal.value = new Modal(element.value, {
        backdrop: "static",
        keyboard: false,
    });
    element.value.addEventListener("hidden.bs.modal", (e) => {
        emit("close");
    });
});
const open = () => {
    modal.value.show();
};
const close = () => {
    modal.value.hide();
};

defineExpose({ open, close })

</script>
<style scoped lang="scss">
@import "@scss/config/config";

.modal {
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
    <teleport to="body">
        <div class="modal fade" tabindex="-1" ref="element" v-bind="$attrs">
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </slot>
                    </div>
                    <button v-else type="button" class="btn-close btn-popup-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <div class="modal-body">
                        <slot></slot>
                    </div>
                    <div v-if="!popup && !noFooter" class="modal-footer">
                        <slot name="footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{
                                translate('Close')
                            }}</button>
                        </slot>
                    </div>
                </div>
            </div>
        </div>
    </teleport>
</template>
