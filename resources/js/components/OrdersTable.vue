<script setup>
import {ref, onMounted} from 'vue'

const orders = ref([])

onMounted(async () => {
    const res = await fetch('/api/orders', {headers: {Accept: 'application/json'}})
    const json = await res.json()
    orders.value = json.data
})
</script>

<template>
    <table class="w-full bg-white rounded shadow-sm">
        <tbody>
        <tr v-for="order in orders" :key="order.id">
            <td class="px-4 py-2 border-t border-gray-200">{{ order.number }}</td>
            <td class="px-4 py-2 border-t border-gray-200">{{ order.shop }}</td>
            <td class="px-4 py-2 border-t border-gray-200">{{ order.customer_name }}</td>
            <td class="px-4 py-2 border-t border-gray-200">{{ order.status }}</td>
        </tr>
        </tbody>
    </table>
</template>
