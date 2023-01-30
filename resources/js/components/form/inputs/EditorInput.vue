<script lang="ts">
export default {
    name: "EditoInputs",
    inheritAttrs: false,
};
</script>
<script lang="ts" setup>
import { Field } from "@/lib/form/field";
import { onMounted, withDefaults } from "vue";
import FieldWrapper from "./base/FieldWrapper.vue";
import suneditor from "suneditor";
import katex from 'katex';
import plugins from 'suneditor/src/plugins'
import { ref } from 'vue';
interface Props {
    field: Field;
    noLabel?: boolean;
}
const { field, noLabel } = withDefaults(defineProps<Props>(), {
    noLabel: false,
});

const update = (e) => {
    field.update(e.target.value);
};

const touch = (e) => {
    field.touch(e);
};

const blur = (e) => {
    field.blur(e);
};

const editor = ref<any>();

onMounted(() => {
    editor.value = suneditor.create(editor.value, {
        plugins: { ...plugins/*, ...customPlugins*/ },
        templates: [],
        // rtl: this.rtl,
        tabDisable: false,
        mode: "classic",
        katex: "window.katex",
        addTagsWhitelist: "section|div|p",
        buttonList: [
            ["undo", "redo"],
            ["font", "fontSize", "formatBlock"],
            ["paragraphStyle", "blockquote"],
            ["bold", "underline", "italic", "strike", "subscript", "superscript"],
            ["fontColor", "hiliteColor", "textStyle"],
            ["removeFormat"],
            ["outdent", "indent"],
            ["align", "horizontalRule", "list", "lineHeight"],
            ["table", "link", "image", "video", "audio" /** ,'math' */],
            ["fullScreen", "showBlocks", "codeView"],
            ["preview", "print"/*, "template"*/],

            /*[
              "content_items",
            ],*/
        ],
    });

    editor.value.onChange = (contents, core) => {
        field.update(contents);
    };
})

</script>

<template>
    <FieldWrapper :field="field" :no-label="noLabel">
        <textarea class="form-control" ref="editor" :class="{ 'is-invalid': field.hasErrors }" v-bind="$attrs"
            @input="update" @focus="touch" @blur="blur" autocomplete="off" spellcheck="false"
            style="resize: none;">{{ field.value }}</textarea>
    </FieldWrapper>
</template>
