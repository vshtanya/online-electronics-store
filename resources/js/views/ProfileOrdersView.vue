<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import PageLayout from '@/components/layout/PageLayout.vue'
import { useOrdersStore, type Order } from '@/stores/ordersStore'
import { fmt } from '@/utils/format'

const orders = useOrdersStore()
onMounted(() => orders.fetchOrders())
const statuses: { key: Order['status'] | 'all'; label: string }[] = [
    { key: 'all', label: 'Все' },
    { key: 'processing', label: 'В обработке' },
    { key: 'shipped', label: 'В пути' },
    { key: 'delivered', label: 'Доставлен' },
    { key: 'cancelled', label: 'Отменён' },
]
const label = (s: Order['status']) => statuses.find((x) => x.key === s)?.label ?? s
const filter = ref<Order['status'] | 'all'>('all')
const openId = ref<string | null>(null)
const list = computed(() => orders.orders.filter((o) => filter.value === 'all' || o.status === filter.value))
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6 py-8">
            <p class="text-sm text-gray-500">Главная / <router-link to="/profile" class="hover:text-cyan-600">Личный кабинет</router-link> / <span class="text-gray-900">Мои заказы</span></p>
            <h1 class="mt-3 text-3xl font-bold text-gray-900">Мои заказы</h1>
            <div class="mt-6 flex gap-3">
                <button v-for="s in statuses" :key="s.key" type="button" class="cursor-pointer rounded-full px-5 py-2 text-sm" :class="filter === s.key ? 'bg-cyan-600 font-semibold text-white' : 'bg-gray-100 text-gray-900 hover:bg-gray-200'" @click="filter = s.key">{{ s.label }}</button>
            </div>

            <div v-if="list.length" class="mt-6 space-y-3">
                <div v-for="o in list" :key="o.id" class="rounded-2xl bg-gray-50 p-4">
                    <button type="button" class="grid w-full cursor-pointer grid-cols-[120px_1fr_100px_140px_140px] items-center text-left text-sm" @click="openId = openId === o.id ? null : o.id">
                        <span class="font-semibold">{{ o.id }}</span><span>{{ o.date }}</span><span>{{ o.items.length }} тов.</span>
                        <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold" :class="o.statusClass">{{ label(o.status) }}</span>
                        <span class="text-right font-semibold">{{ fmt(o.total) }}</span>
                    </button>
                    <div v-if="openId === o.id" class="mt-3 rounded-xl bg-cyan-50 p-4 text-sm">
                        <div v-for="i in o.items" :key="i.id" class="flex justify-between py-1"><span>{{ i.name }} × {{ i.quantity }}</span><span>{{ fmt(i.price * i.quantity) }}</span></div>
                    </div>
                </div>
            </div>
            <div v-else class="mt-8 rounded-2xl bg-gray-50 py-16 text-center text-gray-500">Заказов пока нет. <router-link to="/catalog" class="text-cyan-600">Перейти в каталог</router-link></div>
        </div>
    </PageLayout>
</template>
