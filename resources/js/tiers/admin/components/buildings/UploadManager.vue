<script setup lang="ts">
import ExcelUploader from '@/components/ExcelUploader.vue';
import TabContent from '@/components/bootstrap/TabContent.vue';
import { SSF } from "xlsx"

const tabs: any = [
    {
        name: 'Buildings',
        label: 'Buildings',
    },
    {
        name: 'Centers',
        label: 'Centers',
    },
    {
        name: 'Currencies',
        label: 'Currencies',
    },
    {
        name: 'Clients',
        label: 'Clients',
    },
    {
        name: 'Balances',
        label: 'Balances',
    },
    {
        name: 'SOA',
        label: 'SOA',
    },
    {
        name: 'Invoices',
        label: 'Invoices',
    },
    {
        name: 'Receipts',
        label: 'Receipts',
    },
]

const resolveInvoicesData = (list: any) => {
    const out: any = [];
    list[0].forEach((item: any) => {
        const details = list[1]?.filter?.((line: any) => +line.num === +item.number) ?? null
        out.push({ ...item, details })
    })
    return out
}

</script>
<style scoped lang="scss">

</style>
<template>
    <TabContent
        :tabs="tabs"
        type="pills"
        fill
    >
        <template #Buildings="{ tab }">
            <div class="py-5">
                <ExcelUploader :name="tab.name" />
            </div>
        </template>
        <template #Centers="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                />
            </div>
        </template>
        <template #Currencies="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                />
            </div>
        </template>
        <template #Clients="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                />
            </div>
        </template>
        <template #Balances="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                />
            </div>
        </template>
        <template #SOA="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                />
            </div>
        </template>
        <template #Invoices="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                    :resolve-data="resolveInvoicesData"
                />
            </div>
        </template>
        <template #Receipts="{ tab }">
            <div class="py-5">
                <ExcelUploader
                    :name="tab.name"
                    code-required
                />
            </div>
        </template>
    </TabContent>
</template>
