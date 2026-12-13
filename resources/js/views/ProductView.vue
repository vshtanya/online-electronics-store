<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRoute } from 'vue-router'
import PageLayout from '@/components/layout/PageLayout.vue'
import { useProductsStore } from '@/stores/productsStore'
import { useCartStore } from '@/stores/cartStore'
import { useNotificationStore } from '@/stores/notificationStore'
import { parsePrice } from '@/utils/format'

const route = useRoute()
const store = useProductsStore()
const cart = useCartStore()
const notify = useNotificationStore()

const product = computed(() => store.products.find((p) => p.id === Number(route.params.id)))
const specs = computed(() => (product.value?.specs || '').split(',').map((s) => s.trim()).filter(Boolean))
const qty = ref(1)

const reviews = ref([
    { name: 'Алексей М.', date: '12 октября 2026', rating: 5, text: 'Пользуюсь неделю, всё работает быстро и без сбоев.' },
    { name: 'Мария К.', date: '3 октября 2026', rating: 4, text: 'Хороший товар. Доставили за один день, упаковка целая.' },
])
const form = ref({ name: '', rating: 5, text: '' })
const avg = computed(() => (reviews.value.reduce((s, r) => s + r.rating, 0) / reviews.value.length).toFixed(1))

const add = () => {
    if (!product.value) return
    for (let i = 0; i < qty.value; i++) {
        cart.addToCart({ id: product.value.id, name: product.value.name, category: product.value.category, price: parsePrice(product.value.price), image: product.value.image })
    }
    notify.success('Товар добавлен!', `${product.value.name} добавлен в корзину.`)
}
const addReview = () => {
    if (!form.value.name.trim() || !form.value.text.trim()) return
    reviews.value.unshift({ ...form.value, date: new Date().toLocaleDateString('ru-RU') })
    form.value = { name: '', rating: 5, text: '' }
}
</script>

<template>
    <PageLayout>
        <div v-if="product" class="mx-auto max-w-7xl px-6 py-8">
            <p class="text-sm text-gray-500">Главная / <router-link :to="{ path: '/catalog', query: { category: product.category } }" class="hover:text-cyan-600">{{ product.category }}</router-link> / <span class="text-gray-900">{{ product.name }}</span></p>
            <div class="mt-6 grid grid-cols-2 gap-12">
                <img :src="product.image" :alt="product.name" class="aspect-square w-full rounded-3xl bg-gray-50 object-contain p-8" />
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ product.name }}</h1>
                    <p class="mt-2 text-sm text-amber-500">★★★★★ <span class="text-gray-500">{{ avg }} · {{ reviews.length }} отзыва</span></p>
                    <p class="mt-5 text-4xl font-bold text-gray-900">{{ product.price }}</p>
                    <p class="mt-3 flex items-center gap-2 text-sm" :class="product.stock > 0 ? 'text-green-700' : 'text-red-600'"><span class="size-2 rounded-full" :class="product.stock > 0 ? 'bg-green-500' : 'bg-red-500'"></span>{{ product.stock > 0 ? `В наличии, ${product.stock} шт.` : 'Нет в наличии' }}</p>
                    <div class="mt-6 flex items-center gap-4">
                        <div class="flex items-center rounded-full border border-gray-300">
                            <button type="button" class="size-10 cursor-pointer text-lg" @click="qty = Math.max(1, qty - 1)">−</button>
                            <span class="w-8 text-center">{{ qty }}</span>
                            <button type="button" class="size-10 cursor-pointer text-lg" @click="qty++">+</button>
                        </div>
                        <button type="button" :disabled="product.stock <= 0" class="flex-1 cursor-pointer rounded-full bg-cyan-600 py-3 font-semibold text-white hover:bg-cyan-700 disabled:cursor-not-allowed disabled:opacity-50" @click="add">В корзину</button>
                    </div>
                    <ul class="mt-6 space-y-2 rounded-2xl bg-cyan-50 p-5 text-sm text-gray-800">
                        <li>Бесплатная доставка по Минску</li><li>Гарантия 12 месяцев</li><li>Рассрочка без переплат на 6 месяцев</li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-12">
                <section>
                    <h2 class="text-xl font-bold">Описание</h2>
                    <p class="mt-3 text-gray-700">{{ product.name }} из категории «{{ product.category }}». {{ specs.join(', ') }}. Товар проходит проверку перед отправкой и поставляется с гарантией магазина.</p>
                </section>
                <section>
                    <h2 class="text-xl font-bold">Характеристики</h2>
                    <div class="mt-3 text-sm">
                        <div v-for="(s, i) in specs" :key="i" class="flex justify-between rounded-lg px-3 py-2" :class="i % 2 === 0 ? 'bg-gray-50' : ''"><span class="text-gray-500">Параметр {{ i + 1 }}</span><span>{{ s }}</span></div>
                    </div>
                </section>
            </div>

            <section class="mt-12 border-t border-gray-200 pt-8">
                <h2 class="text-2xl font-bold">Отзывы</h2>
                <div class="mt-5 grid grid-cols-[1fr_400px] gap-8">
                    <div class="space-y-4">
                        <div v-for="(r, i) in reviews" :key="i" class="rounded-2xl bg-gray-50 p-5">
                            <div class="flex justify-between"><p class="font-semibold">{{ r.name }} <span class="ml-2 text-xs font-normal text-gray-500">{{ r.date }}</span></p><p class="text-amber-500">{{ '★'.repeat(r.rating) }}</p></div>
                            <p class="mt-2 text-sm text-gray-700">{{ r.text }}</p>
                        </div>
                    </div>
                    <div class="h-fit rounded-2xl border border-gray-200 p-5">
                        <h3 class="text-lg font-bold">Оставить отзыв</h3>
                        <select v-model.number="form.rating" class="mt-3 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"><option v-for="n in [5, 4, 3, 2, 1]" :key="n" :value="n">Оценка: {{ n }}</option></select>
                        <input v-model="form.name" type="text" placeholder="Ваше имя" class="mt-3 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" />
                        <textarea v-model="form.text" rows="3" placeholder="Расскажите о товаре" class="mt-3 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                        <button type="button" class="mt-3 w-full cursor-pointer rounded-full bg-cyan-600 py-2.5 font-semibold text-white hover:bg-cyan-700" @click="addReview">Отправить отзыв</button>
                    </div>
                </div>
            </section>
        </div>
        <div v-else class="py-32 text-center"><p class="text-xl text-gray-600">Товар не найден</p><router-link to="/catalog" class="mt-4 inline-block text-cyan-600">В каталог</router-link></div>
    </PageLayout>
</template>
