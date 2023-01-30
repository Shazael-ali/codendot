<script setup lang="ts">
import { onMounted, ref } from "vue";
import ModalX from "@/components/ModalX.vue";
import Modal from "@/components/Modal.vue";


const Items = [
  {
    label: "Item 1",
    content: "Content1",
    toggle: true,
  },
  {
    label: "Item 2",
    content: "Content 2",
  },
  {
    label: "Item 3",
    content: "Content 3",
    parent: true,
  },
  {
    label: "Item 4",
    content: "Content 4",
    toggle: true,
  },
];


const target = ref<any>(null);

onMounted(() => { });
</script>
<style scoped lang="scss">

</style>
<template>

</template>
