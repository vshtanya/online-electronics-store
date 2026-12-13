<script setup lang="ts">
import PageLayout from '@/components/layout/PageLayout.vue'

defineProps<{ heading: string; sub: string }>()
const perks = ['Бесплатная доставка', 'Гарантия на весь товар', 'Рассрочка без переплат', 'История заказов в личном кабинете']
</script>

<template>
    <PageLayout>
        <div class="mx-auto my-10 grid max-w-6xl grid-cols-[480px_1fr] overflow-hidden rounded-3xl border border-gray-200">
            <div class="bg-gradient-to-br from-cyan-900 to-cyan-600 p-12 text-white">
                <div class="flex size-12 items-center justify-center rounded-xl bg-white text-lg font-bold text-cyan-600">EN</div>
                <h2 class="mt-14 text-3xl font-bold">{{ heading }}</h2>
                <p class="mt-3 text-cyan-100">{{ sub }}</p>
                <ul class="mt-10 space-y-4">
                    <li v-for="p in perks" :key="p" class="flex items-center gap-3"><span class="size-3 rounded-full bg-white"></span>{{ p }}</li>
                </ul>
            </div>
            <div class="flex items-center justify-center bg-white p-12">
                <div class="w-full max-w-md"><slot /></div>
            </div>
        </div>
    </PageLayout>
</template>
