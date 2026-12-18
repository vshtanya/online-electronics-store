<script setup lang="ts">
import { computed, onMounted } from 'vue'
import PageLayout from '@/components/layout/PageLayout.vue'
import { useProductsStore } from '@/stores/productsStore'
import { useOrdersStore } from '@/stores/ordersStore'
import { fmt, parsePrice } from '@/utils/format'

const productsStore = useProductsStore()
const ordersStore = useOrdersStore()

onMounted(() => ordersStore.fetchOrders())

const stats = computed(() => [
    { name: 'Выручка за месяц', value: fmt(ordersStore.monthlyRevenue) },
    { name: 'Заказов', value: String(ordersStore.totalOrders) },
    { name: 'Товаров в наличии', value: String(productsStore.totalStock) },
    { name: 'Клиентов', value: String(ordersStore.getUniqueCustomers) },
])
const statusText: Record<string, string> = { processing: 'В обработке', shipped: 'В пути', delivered: 'Доставлен', cancelled: 'Отменён' }
const statusRows = computed(() => {
    const total = Math.max(1, ordersStore.totalOrders)
    return Object.keys(statusText).map((k) => {
        const n = ordersStore.orders.filter((o) => o.status === k).length
        return { key: k, label: statusText[k], n, pct: Math.round((n / total) * 100) }
    })
})
const popular = computed(() =>
    [...productsStore.products].sort((a, b) => b.sold - a.sold).slice(0, 4).map((p) => ({ id: p.id, name: p.name, sold: p.sold, revenue: fmt(parsePrice(p.price) * p.sold) })),
)
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl bg-white px-6 py-8">
            <h1 class="text-3xl font-bold text-gray-900">Сводка</h1>

            <div class="mt-6 grid grid-cols-4 gap-6">
                <div v-for="s in stats" :key="s.name" class="rounded-2xl border border-gray-200 bg-gray-50 p-6">
                    <p class="text-sm text-gray-500">{{ s.name }}</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ s.value }}</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-[1fr_380px] gap-6">
                <section class="rounded-2xl border border-gray-200 p-6">
                    <div class="flex items-center justify-between"><h2 class="text-lg font-bold">Последние заказы</h2><router-link to="/admin/orders" class="text-sm text-cyan-600">Все заказы →</router-link></div>
                    <table class="mt-4 w-full text-sm">
                        <thead><tr class="border-b border-gray-200 text-left text-gray-500"><th class="pb-3">№</th><th class="pb-3">Клиент</th><th class="pb-3">Статус</th><th class="pb-3 text-right">Сумма</th></tr></thead>
                        <tbody>
                            <tr v-for="o in ordersStore.recentOrders" :key="o.id" class="border-b border-gray-100 last:border-0">
                                <td class="py-3 font-semibold">{{ o.id }}</td>
                                <td class="py-3 text-gray-700">{{ o.customer.firstName }} {{ o.customer.lastName }}</td>
                                <td class="py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold" :class="o.statusClass">{{ statusText[o.status] }}</span></td>
                                <td class="py-3 text-right font-semibold">{{ fmt(o.total) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-if="!ordersStore.recentOrders.length" class="py-8 text-center text-gray-500">Заказов пока нет</p>
                </section>

                <div class="space-y-6">
                    <section class="rounded-2xl border border-gray-200 p-6">
                        <h2 class="text-lg font-bold">Статусы заказов</h2>
                        <div v-for="r in statusRows" :key="r.key" class="mt-4">
                            <div class="flex justify-between text-sm"><span>{{ r.label }}</span><span class="font-semibold">{{ r.n }}</span></div>
                            <div class="mt-1 h-1.5 rounded-full bg-gray-200"><div class="h-1.5 rounded-full bg-cyan-600" :style="{ width: r.pct + '%' }"></div></div>
                        </div>
                    </section>
                    <section class="rounded-2xl border border-gray-200 p-6">
                        <div class="flex items-center justify-between"><h2 class="text-lg font-bold">Популярные товары</h2><router-link to="/admin/products" class="text-sm text-cyan-600">Все →</router-link></div>
                        <div v-for="p in popular" :key="p.id" class="mt-3 flex justify-between text-sm"><span>{{ p.name }}<span class="block text-xs text-gray-500">продано {{ p.sold }}</span></span><span class="font-semibold">{{ p.revenue }}</span></div>
                    </section>
                </div>
            </div>
        </div>
    </PageLayout>
</template>