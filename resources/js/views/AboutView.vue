<script setup lang="ts">
import PageLayout from '@/components/layout/PageLayout.vue'
import apple from '@/assets/apple.png'
import samsung from '@/assets/samsung.png'
import amd from '@/assets/amd.png'
import sony from '@/assets/sony.png'
import tefal from '@/assets/tefal.png'
import LG from '@/assets/LG.png'
import JBL from '@/assets/JBL.png'
import intel from '@/assets/intel.png'

const reasons = [
    { t: 'Более 10 лет на рынке', d: 'Работаем с 2015 года, знаем всё об электронике!' },
    { t: 'Более 50 тысяч довольных клиентов', d: 'Довольные покупатели рекомендуют нас!' },
    { t: 'Официальная гарантия', d: 'Гарантия от 1 года на любые товары!' },
    { t: 'Удобная оплата', d: 'Карты, наличные, рассрочка без переплат!' },
    { t: 'Поддержка 24/7', d: 'Всегда на связи, поможем с выбором!' },
]
const partners = [
    { n: 'Apple', i: apple }, { n: 'Samsung', i: samsung }, { n: 'Sony', i: sony }, { n: 'LG', i: LG },
    { n: 'AMD', i: amd }, { n: 'Intel', i: intel }, { n: 'JBL', i: JBL }, { n: 'Tefal', i: tefal },
]
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6 py-8">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-cyan-900 to-cyan-600 px-14 py-14 text-white">
                <p class="text-sm text-cyan-100">О нас</p>
                <h1 class="mt-3 max-w-3xl text-4xl font-bold leading-tight">ENavar — №1 в Беларуси по продаже электроники</h1>
                <p class="mt-5 max-w-2xl text-lg text-cyan-50">Мы уверены, что качественная электроника должна быть доступна каждому. Поэтому мы тщательно отбираем товары, напрямую работаем с производителями и предлагаем лучшие цены на рынке.</p>
            </section>

            <h2 class="mt-16 text-2xl font-bold text-gray-900">Почему стоит выбрать нас?</h2>
            <div class="mt-6 grid grid-cols-5 gap-4">
                <div v-for="(r, i) in reasons" :key="r.t" class="rounded-2xl bg-gray-50 p-5">
                    <span class="flex size-10 items-center justify-center rounded-full bg-cyan-50 font-bold text-cyan-600">0{{ i + 1 }}</span>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ r.t }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ r.d }}</p>
                </div>
            </div>

            <h2 class="mt-16 text-2xl font-bold text-gray-900">Наши партнёры</h2>
            <div class="mt-6 grid grid-cols-4 items-center gap-8">
                <div v-for="p in partners" :key="p.n" class="flex h-24 items-center justify-center rounded-2xl border border-gray-200 p-4">
                    <img :src="p.i" :alt="p.n" class="max-h-full w-auto object-contain" />
                </div>
            </div>

            <section class="mt-16 flex items-center justify-between rounded-3xl bg-cyan-50 px-14 py-10">
                <div><h2 class="text-2xl font-bold text-gray-900">Готовы выбрать технику?</h2><p class="mt-2 text-gray-600">Загляните в каталог: смартфоны, часы, наушники и не только.</p></div>
                <router-link to="/catalog" class="rounded-full bg-cyan-600 px-8 py-3 font-semibold text-white hover:bg-cyan-700">В каталог</router-link>
            </section>
        </div>
    </PageLayout>
</template>
