<script setup lang="ts">
const columns = [
    { title: 'Компания', links: [{ t: 'О нас', to: '/about' }, { t: 'Каталог', to: '/catalog' }] },
    { title: 'Помощь', links: [{ t: 'Доставка', to: '/about' }, { t: 'Способы оплаты', to: '/about' }, { t: 'Обмен и возврат', to: '/about' }] },
]
</script>

<template>
    <footer class="bg-slate-900 text-gray-300">
        <div class="mx-auto grid max-w-7xl grid-cols-4 gap-8 px-6 py-12">
            <div>
                <div class="flex items-center gap-x-2">
                    <div class="flex size-9 items-center justify-center rounded-lg bg-cyan-600 text-sm font-bold text-white">EN</div>
                    <span class="text-lg font-semibold text-white">ENavar</span>
                </div>
                <p class="mt-4 text-sm">Магазин смартфонов, часов и наушников с гарантией.</p>
            </div>
            <div v-for="col in columns" :key="col.title">
                <h3 class="mb-4 font-semibold text-white">{{ col.title }}</h3>
                <router-link v-for="l in col.links" :key="l.t" :to="l.to" class="mb-2 block text-sm hover:text-white">{{ l.t }}</router-link>
            </div>
            <div>
                <h3 class="mb-4 font-semibold text-white">Контакты</h3>
                <p class="mb-2 text-sm">Минск, ул. Казинца 6А, корпус 3</p>
                <p class="mb-2 text-sm">+375-33-343-40-42</p>
                <p class="mb-4 text-sm">ENavarbiz@gmail.com</p>
                <a href="https://t.me/gleeba" target="_blank" class="inline-block rounded-full bg-cyan-600 px-5 py-2 text-sm font-semibold text-white hover:bg-cyan-700">Обратная связь</a>
            </div>
        </div>
        <div class="border-t border-slate-700 py-4 text-center text-xs text-slate-400">© 2026 ENavar. Учебный проект</div>
    </footer>
</template>
