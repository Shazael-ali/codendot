<script lang="ts">
export default {
    name: "EditorInput",
    inheritAttrs: false,
    components: { FieldWrapper, Modal, EditorView }
};
</script>
<script setup lang="ts">
import { Field } from '@/lib/form/field';
import FieldWrapper from './base/FieldWrapper.vue';
import { ref, onMounted, computed, nextTick, onUnmounted } from 'vue';
import EditorJS from '@editorjs/editorjs';
import Modal from '@/components/Modal.vue';
import EditorView from '@/components/EditorView.vue';
import tools from "@/editor/blocks";

interface Props {
    field: Field;
    noLabel: boolean;
    rtl?: boolean;
    altitude?: number;
}

const { field, noLabel, rtl, altitude } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    rtl: false,
    altitude: 400,
});

const container = ref<any>(null)
const element = ref<any>(null)
const previewModal = ref<any>(null)
const editor = ref<EditorJS | null>(null)
const fullscreen = ref<boolean>(false)
const content = ref<any>(null)

const height = computed(() => `${altitude}px`)

const preview = () => {
    content.value = field.value
    nextTick(() => {
        previewModal.value?.open()
    })
}

const previewClose = () => {
    content.value = null
}

const toggleFullscreen = () => {
    fullscreen.value = !fullscreen.value
}

onMounted(() => {
    editor.value = new EditorJS({
        holder: element.value,
        tools,
        data: field.value,
        i18n: {
            direction: rtl ? 'rtl' : 'ltr',
        },
        tunes: ['textVariant'],
        onChange: (api, event) => {
            editor.value?.save()?.then((outputData) => {
                field.update(outputData)
            })?.catch((error) => {
                console.log('Saving failed: ', error)
            });
        },
    })
})

onUnmounted(() => {
    editor.value?.destroy()
})
</script>
<style scoped lang="scss">
@import "@scss/config/colors";
@import "@scss/mixins/font-size";

.editor-wrapper {
    position: relative;
    border: 1px solid $gray-2;
    border-radius: 5px;
    height: v-bind(height);
    overflow-y: auto;
    overflow-x: hidden;
    background: $white;
    display: flex;
    flex-direction: row;
    padding: 10px;

    .editor-js {
        position: relative;
        z-index: 0;
        flex: auto;
    }

    .actions {
        position: sticky;
        top: 0;
        width: 40px;
        min-width: 40px;
        display: flex;
        flex-direction: column;
        gap: 5px;

        >a {
            text-decoration: none;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 40px;
            @include font-size(1.7);
            color: $white;
            background: $black;
            transition: all 0.25s ease;
            border-radius: 50%;

            &:hover {
                color: $green;
            }
        }
    }

    &.fullscreen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
    }
}
</style>
<template>
    <FieldWrapper :field="field" :no-label="noLabel">
        <div class="editor-wrapper" :class="{ fullscreen }" v-bind="$attrs" ref="container">
            <div class="editor-js" ref="element"></div>
            <div class="actions">
                <a href="#" @click.prevent="preview">
                    <span class="mdi mdi-eye"></span>
                </a>
                <a href="#" @click.prevent="toggleFullscreen">
                    <span class="mdi mdi-fullscreen"
                        :class="{ 'mdi-fullscreen': !fullscreen, 'mdi-fullscreen-exit': fullscreen }"></span>
                </a>
            </div>
        </div>
    </FieldWrapper>
    <Modal v-if="content && content.blocks?.length > 0" ref="previewModal" title="Preview" @close="previewClose">
        <EditorView :content="content" :rtl="rtl" />
    </Modal>
</template>
