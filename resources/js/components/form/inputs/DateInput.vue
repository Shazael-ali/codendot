<script setup lang="ts">
import { ref } from "vue";
import Modal from "@/components/Modal.vue";
import Calendar from "@/components/Calendar.vue";
import { Field } from '@/lib/form/field';
import StringInput from "./StringInput.vue";

interface Props {
    field: Field
    noLabel: boolean
    noValue: boolean
}

const { field, noLabel, noValue } = withDefaults(defineProps<Props>(), {
    noLabel: false,
    noValue: false
});

const initValue = ref<boolean>(!noValue)

const calendarRef: any = ref(null)

const emit = defineEmits(['open', 'change', 'close'])

const openCalendar = () => {
    calendarRef.value.open();
    emit('open')
}

const setDate = (dateStr: string) => {
    if (initValue.value) {
        field.update(dateStr)
        emit('change', dateStr)
    }
    initValue.value = true
}

const closeCalendar = () => {
    calendarRef.value.close();
    emit('close', field.value)
}

defineExpose({ openCalendar, closeCalendar })

</script>
<style scoped lang="scss">

</style>
<template>
    <StringInput
        :field="field"
        :no-label="noLabel"
        @focus="openCalendar()"
    />
    <Modal
        :title="field.label"
        default-size
        ref="calendarRef"
        @close="closeCalendar"
    >
        <Calendar
            :date="field.value"
            @change="setDate"
            @done="closeCalendar"
        ></Calendar>
    </Modal>
</template>
