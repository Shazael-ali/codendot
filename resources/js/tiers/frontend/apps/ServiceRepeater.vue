
<script setup lang="ts">
import EditorView from '@/components/EditorView.vue';
interface Props {
    blocks: any;
}
const props = defineProps<Props>();

</script>
<template>
    {{ blocks.blocks.data }}
    <!-- <EditorView :content='service.local.blocks'></EditorView> -->
</template>