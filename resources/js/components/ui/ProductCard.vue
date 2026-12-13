<script setup lang="ts">
import { useCartStore } from '@/stores/cartStore'
import { useNotificationStore } from '@/stores/notificationStore'
import type { Product } from '@/stores/productsStore'
import { parsePrice } from '@/utils/format'

const props = defineProps<{ product: Product; isNew?: boolean }>()
const cart = useCartStore()
const notify = useNotificationStore()

const add = () => {
    cart.addToCart({
        id: props.product.id,
        name: props.product.name,
        category: props.product.category,
        price: parsePrice(props.product.price),
        image: props.product.image,
    })
    notify.success('Товар добавлен!', `${props.product.name} добавлен в корзину.`)
}
</script>

<template>
    <div class="flex flex-col rounded-2xl bg-gray-50 p-4 transition-shadow hover:shadow-md">
        <router-link :to="'/product/' + product.id" class="relative block">
            <img :src="product.image" :alt="product.name" class="aspect-square w-full rounded-xl bg-white object-contain" />
            <span v-if="isNew" class="absolute left-2 top-2 rounded-full bg-green-500 px-2.5 py-1 text-xs font-medium text-white">Новинка</span>
        </router-link>
        <router-link :to="'/product/' + product.id" class="mt-4 text-sm font-semibold text-gray-900 hover:text-cyan-600">{{ product.name }}</router-link>
        <p class="text-xs text-gray-500">{{ product.category }}</p>
        <p class="mt-2 text-lg font-bold text-gray-900">{{ product.price }}</p>
        <button type="button" class="mt-3 w-full cursor-pointer rounded-full bg-cyan-600 py-2 text-sm font-semibold text-white transition-colors hover:bg-cyan-700" @click="add">
            В корзину
        </button>
    </div>
</template>
