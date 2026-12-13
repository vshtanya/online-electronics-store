<script setup lang="ts">
import PageLayout from '@/components/layout/PageLayout.vue'
import { useCartStore } from '@/stores/cartStore'
import { fmt } from '@/utils/format'

const cart = useCartStore()
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6 py-8">
            <h1 class="text-3xl font-bold text-gray-900">Корзина <span class="ml-2 text-sm font-normal text-gray-500">{{ cart.totalItems }} товаров</span></h1>

            <div v-if="cart.items.length" class="mt-8 grid grid-cols-[1fr_380px] gap-8">
                <div class="space-y-4">
                    <div v-for="item in cart.items" :key="item.id" class="flex items-center gap-5 rounded-2xl bg-gray-50 p-4">
                        <img :src="item.image" :alt="item.name" class="size-28 rounded-xl bg-white object-contain" />
                        <div class="flex-1">
                            <router-link :to="'/product/' + item.id" class="font-semibold text-gray-900 hover:text-cyan-600">{{ item.name }}</router-link>
                            <p class="text-sm text-gray-500">{{ item.category }}</p>
                            <div class="mt-3 flex w-fit items-center rounded-full border border-gray-300 bg-white">
                                <button type="button" class="size-9 cursor-pointer" @click="cart.updateQuantity(item.id, item.quantity - 1)">−</button>
                                <span class="w-8 text-center text-sm">{{ item.quantity }}</span>
                                <button type="button" class="size-9 cursor-pointer" @click="cart.updateQuantity(item.id, item.quantity + 1)">+</button>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold">{{ fmt(item.price * item.quantity) }}</p>
                            <button type="button" class="mt-3 cursor-pointer text-sm text-gray-500 hover:text-red-600" @click="cart.removeFromCart(item.id)">Удалить</button>
                        </div>
                    </div>
                    <router-link to="/catalog" class="inline-block text-cyan-600">← Продолжить покупки</router-link>
                </div>
                <aside class="h-fit rounded-2xl border border-gray-200 p-6">
                    <h2 class="text-xl font-bold">Ваш заказ</h2>
                    <div class="mt-4 flex justify-between text-sm"><span>Товары ({{ cart.totalItems }})</span><span>{{ fmt(cart.subtotal) }}</span></div>
                    <div class="mt-2 flex justify-between text-sm"><span>Доставка</span><span class="text-green-700">Бесплатно</span></div>
                    <div class="mt-4 flex items-end justify-between border-t border-gray-200 pt-4"><span class="text-lg">Итого</span><span class="text-2xl font-bold">{{ fmt(cart.subtotal) }}</span></div>
                    <router-link to="/checkout" class="mt-5 block rounded-full bg-cyan-600 py-3 text-center font-semibold text-white hover:bg-cyan-700">Оформить заказ</router-link>
                </aside>
            </div>

            <div v-else class="mt-12 rounded-2xl bg-gray-50 py-20 text-center">
                <p class="text-xl font-semibold text-gray-900">Корзина пуста</p>
                <p class="mt-2 text-gray-500">Добавьте товары из каталога</p>
                <router-link to="/catalog" class="mt-6 inline-block rounded-full bg-cyan-600 px-8 py-3 font-semibold text-white hover:bg-cyan-700">Перейти в каталог</router-link>
            </div>
        </div>
    </PageLayout>
</template>
