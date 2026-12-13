<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PageLayout from '@/components/layout/PageLayout.vue'
import ProductCard from '@/components/ui/ProductCard.vue'
import { useProductsStore, type Product } from '@/stores/productsStore'
import { categories } from '@/data/categories'
import { parsePrice } from '@/utils/format'

const route = useRoute()
const router = useRouter()
const store = useProductsStore()

const category = computed(() => (route.query.category as string) || '')
const q = computed(() => ((route.query.q as string) || '').toLowerCase())
const sort = ref('popular')
const priceFrom = ref('')
const priceTo = ref('')
const brands = ref<string[]>([])
const page = ref(1)
const perPage = 9

const brandOf = (p: Product) => p.name.split(' ')[0]
const countIn = (name: string) => store.products.filter((p) => p.category === name).length

const inCategory = computed(() =>
    store.products.filter((p) => (!category.value || p.category === category.value) && (!q.value || p.name.toLowerCase().includes(q.value))),
)
const allBrands = computed(() => [...new Set(inCategory.value.map(brandOf))].sort())

const list = computed(() => {
    const from = parseInt(priceFrom.value) || 0
    const to = parseInt(priceTo.value) || Infinity
    const r = inCategory.value.filter((p) => {
        const price = parsePrice(p.price)
        return (!brands.value.length || brands.value.includes(brandOf(p))) && price >= from && price <= to
    })
    if (sort.value === 'cheap') r.sort((a, b) => parsePrice(a.price) - parsePrice(b.price))
    else if (sort.value === 'expensive') r.sort((a, b) => parsePrice(b.price) - parsePrice(a.price))
    else if (sort.value === 'new') r.sort((a, b) => b.id - a.id)
    else r.sort((a, b) => b.sold - a.sold)
    return r
})
const pages = computed(() => Math.max(1, Math.ceil(list.value.length / perPage)))
const shown = computed(() => list.value.slice((page.value - 1) * perPage, page.value * perPage))

const setCategory = (name: string) => router.push({ path: '/catalog', query: name ? { category: name } : {} })
const reset = () => { brands.value = []; priceFrom.value = ''; priceTo.value = ''; sort.value = 'popular' }

watch([category, q, sort, priceFrom, priceTo, brands], () => { page.value = 1 }, { deep: true })
watch(category, () => { brands.value = [] })
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6 py-8">
            <p class="text-sm text-gray-500">Главная / <span class="text-gray-900">Каталог</span><span v-if="category"> / {{ category }}</span></p>
            <div class="mt-3 flex items-end justify-between">
                <h1 class="text-3xl font-bold text-gray-900">{{ category || 'Каталог' }} <span class="ml-2 text-sm font-normal text-gray-500">Найдено {{ list.length }} товаров</span></h1>
                <select v-model="sort" class="rounded-full border border-gray-300 px-4 py-2 text-sm">
                    <option value="popular">Сначала популярные</option>
                    <option value="cheap">Сначала дешёвые</option>
                    <option value="expensive">Сначала дорогие</option>
                    <option value="new">Новинки</option>
                </select>
            </div>

            <div class="mt-6 grid grid-cols-[250px_1fr] gap-8">
                <aside class="h-fit rounded-2xl border border-gray-200 p-5 text-sm">
                    <div class="flex justify-between"><h2 class="text-lg font-bold">Фильтры</h2><button type="button" class="cursor-pointer text-cyan-600" @click="reset">Сбросить</button></div>
                    <h3 class="mb-2 mt-5 font-semibold">Категория</h3>
                    <button type="button" class="flex w-full cursor-pointer justify-between py-1" :class="!category ? 'font-semibold text-cyan-700' : 'text-gray-700'" @click="setCategory('')">Все <span class="text-gray-400">{{ store.products.length }}</span></button>
                    <button v-for="c in categories" :key="c.slug" type="button" class="flex w-full cursor-pointer justify-between py-1" :class="category === c.name ? 'font-semibold text-cyan-700' : 'text-gray-700'" @click="setCategory(c.name)">{{ c.name }} <span class="text-gray-400">{{ countIn(c.name) }}</span></button>
                    <h3 class="mb-2 mt-5 font-semibold">Бренд</h3>
                    <label v-for="b in allBrands" :key="b" class="flex cursor-pointer items-center gap-2 py-1"><input v-model="brands" type="checkbox" :value="b" class="accent-cyan-600" /> {{ b }}</label>
                    <h3 class="mb-2 mt-5 font-semibold">Цена, BYN</h3>
                    <div class="flex gap-2">
                        <input v-model="priceFrom" type="number" min="0" placeholder="от" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
                        <input v-model="priceTo" type="number" min="0" placeholder="до" class="w-full rounded-lg border border-gray-300 px-3 py-2" />
                    </div>
                </aside>

                <section>
                    <div v-if="shown.length" class="grid grid-cols-3 gap-6">
                        <ProductCard v-for="p in shown" :key="p.id" :product="p" />
                    </div>
                    <div v-else class="rounded-2xl bg-gray-50 py-20 text-center text-gray-500">Ничего не найдено. Попробуйте сбросить фильтры.</div>
                    <div v-if="pages > 1" class="mt-8 flex items-center justify-center gap-2">
                        <button v-for="n in pages" :key="n" type="button" class="size-10 cursor-pointer rounded-full text-sm" :class="n === page ? 'bg-cyan-600 font-semibold text-white' : 'bg-gray-100 text-gray-900 hover:bg-gray-200'" @click="page = n">{{ n }}</button>
                    </div>
                </section>
            </div>
        </div>
    </PageLayout>
</template>
