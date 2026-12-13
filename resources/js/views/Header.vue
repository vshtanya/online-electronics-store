<script setup lang="ts">
import { computed } from 'vue'
import PageLayout from '@/components/layout/PageLayout.vue'
import ProductCard from '@/components/ui/ProductCard.vue'
import { useProductsStore } from '@/stores/productsStore'
import { categories } from '@/data/categories'

const store = useProductsStore()
const newest = computed(() => [...store.products].sort((a, b) => b.id - a.id).slice(0, 4))
const phones = computed(() => store.getProductsByCategory('Смартфоны').slice(0, 4))
const headphones = computed(() => store.getProductsByCategory('Наушники').slice(0, 4))
const sections = computed(() => [
    { title: 'Новинки', link: '/catalog', all: 'Все новинки', items: newest.value, isNew: true },
    { title: 'Популярные телефоны', link: '/catalog?category=Смартфоны', all: 'Все телефоны', items: phones.value, isNew: false },
    { title: 'Популярные наушники', link: '/catalog?category=Наушники', all: 'Все наушники', items: headphones.value, isNew: false },
])
const benefits = ['Бесплатная доставка', 'Гарантия на товар', 'Рассрочка без переплат', 'Поддержка 24/7']
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6">
            <section class="mt-6 flex items-center justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-cyan-900 to-cyan-600 px-14 py-14 text-white">
                <div>
                    <p class="text-sm text-cyan-100">Новинки сезона</p>
                    <h1 class="mt-3 max-w-lg text-4xl font-bold leading-tight">Умные часы и смартфоны по честной цене</h1>
                    <p class="mt-4 text-cyan-50">Гарантия, рассрочка и бесплатная доставка</p>
                    <router-link to="/catalog" class="mt-8 inline-block rounded-full bg-white px-8 py-3 font-semibold text-cyan-700 hover:bg-cyan-50">Смотреть каталог</router-link>
                </div>
                <img src="/phones/ip17pro.png" alt="iPhone 17 Pro" class="h-72 object-contain" />
            </section>

            <section class="py-12">
                <h2 class="text-2xl font-bold text-gray-900">Категории</h2>
                <div class="mt-6 grid grid-cols-8 gap-4">
                    <router-link v-for="c in categories" :key="c.slug" :to="{ path: '/catalog', query: { category: c.name } }" class="group flex flex-col items-center gap-2 text-center text-sm text-gray-700">
                        <img :src="c.image" :alt="c.name" class="size-20 rounded-full border-2 border-cyan-600 bg-cyan-50 object-cover transition-transform group-hover:scale-105" />
                        {{ c.name }}
                    </router-link>
                </div>
            </section>

            <section v-for="s in sections" :key="s.title" class="pb-12">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">{{ s.title }}</h2>
                    <router-link :to="s.link" class="text-sm font-medium text-cyan-600 hover:text-cyan-800">{{ s.all }}</router-link>
                </div>
                <div class="grid grid-cols-4 gap-6">
                    <ProductCard v-for="p in s.items" :key="p.id" :product="p" :is-new="s.isNew" />
                </div>
            </section>

            <section class="mb-12 grid grid-cols-4 rounded-2xl bg-cyan-50 py-8 text-center text-sm font-semibold text-gray-900">
                <div v-for="b in benefits" :key="b" class="flex flex-col items-center gap-3">
                    <span class="size-7 rounded-full bg-cyan-600"></span>{{ b }}
                </div>
            </section>
        </div>
    </PageLayout>
</template>
