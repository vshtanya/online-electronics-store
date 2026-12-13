<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import PageLayout from '@/components/layout/PageLayout.vue'
import { useOrdersStore } from '@/stores/ordersStore'
import { fmt } from '@/utils/format'

const route = useRoute()
const orders = useOrdersStore()
const order = computed(() => orders.orders.find((o) => o.id === route.query.id))
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-2xl px-6 py-16 text-center">
            <div class="mx-auto flex size-24 items-center justify-center rounded-full bg-green-100 text-5xl text-green-600">✓</div>
            <h1 class="mt-6 text-3xl font-bold text-gray-900">Заказ оформлен!</h1>
            <p v-if="order" class="mt-3 text-gray-700">Номер заказа: <b>{{ order.id }}</b></p>
            <p v-if="order" class="mt-1 text-sm text-gray-500">Подтверждение отправлено на {{ order.customer.email }}</p>

            <div v-if="order" class="mt-8 rounded-2xl border border-gray-200 p-6 text-left">
                <h2 class="font-bold">Состав заказа</h2>
                <div v-for="i in order.items" :key="i.id" class="mt-3 flex justify-between text-sm"><span>{{ i.name }} × {{ i.quantity }}</span><span class="font-semibold">{{ fmt(i.price * i.quantity) }}</span></div>
                <div class="mt-4 flex justify-between border-t border-gray-200 pt-4"><span>Итого</span><span class="text-xl font-bold">{{ fmt(order.total) }}</span></div>
                <p class="mt-3 text-xs text-gray-500">Адрес: {{ order.customer.address }}</p>
            </div>

            <div class="mt-8 flex justify-center gap-4">
                <router-link to="/profile/orders" class="rounded-full bg-cyan-600 px-8 py-3 font-semibold text-white hover:bg-cyan-700">К заказам</router-link>
                <router-link to="/catalog" class="rounded-full border-2 border-cyan-600 px-8 py-3 font-semibold text-cyan-700 hover:bg-cyan-50">В каталог</router-link>
            </div>
        </div>
    </PageLayout>
</template>
