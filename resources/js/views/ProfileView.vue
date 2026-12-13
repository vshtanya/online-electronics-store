<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import PageLayout from '@/components/layout/PageLayout.vue'
import { useOrdersStore } from '@/stores/ordersStore'
import { fmt } from '@/utils/format'

const router = useRouter()
const ordersStore = useOrdersStore()

const form = ref({
    firstName: 'Глеб',
    lastName: 'Пашкевич',
    email: 'ggg@gmail.com',
    phone: '+375-33-343-40-43',
    address: 'Город Минск, улица Казинца 21/2',
})
const isEditing = ref(false)
const fields = [
    { key: 'firstName', label: 'Имя', wide: false },
    { key: 'lastName', label: 'Фамилия', wide: false },
    { key: 'email', label: 'E-mail', wide: false },
    { key: 'phone', label: 'Телефон', wide: false },
    { key: 'address', label: 'Адрес доставки', wide: true },
] as const

const initials = computed(() => `${form.value.firstName[0] ?? ''}${form.value.lastName[0] ?? ''}`)
const recent = computed(() => ordersStore.orders.slice(0, 3))
const statusText: Record<string, string> = { processing: 'В обработке', shipped: 'В пути', delivered: 'Доставлен', cancelled: 'Отменён' }

const logout = () => {
    localStorage.removeItem('userRole')
    localStorage.removeItem('userName')
    router.push('/login')
}
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6 py-8">
            <p class="text-sm text-gray-500">Главная / <span class="text-gray-900">Личный кабинет</span></p>
            <h1 class="mt-3 text-3xl font-bold text-gray-900">Личный кабинет</h1>

            <div class="mt-8 grid grid-cols-[280px_1fr] gap-8">
                <aside class="h-fit rounded-2xl bg-gray-50 p-5 text-center">
                    <div class="mx-auto flex size-20 items-center justify-center rounded-full bg-cyan-600 text-2xl font-bold text-white">{{ initials }}</div>
                    <p class="mt-4 font-bold text-gray-900">{{ form.firstName }} {{ form.lastName }}</p>
                    <p class="text-sm text-gray-500">{{ form.email }}</p>
                    <nav class="mt-5 space-y-1 text-left text-sm">
                        <router-link to="/profile" class="block rounded-xl bg-cyan-50 px-4 py-2.5 font-semibold text-cyan-700">Профиль</router-link>
                        <router-link to="/profile/orders" class="block rounded-xl px-4 py-2.5 hover:bg-gray-100">Мои заказы</router-link>
                        <button type="button" class="block w-full cursor-pointer rounded-xl px-4 py-2.5 text-left text-red-600 hover:bg-gray-100" @click="logout">Выйти</button>
                    </nav>
                </aside>

                <div class="space-y-6">
                    <section class="rounded-2xl border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-bold">Личные данные</h2>
                            <button v-if="!isEditing" type="button" class="cursor-pointer rounded-full bg-cyan-600 px-5 py-2 text-sm font-semibold text-white hover:bg-cyan-700" @click="isEditing = true">Редактировать</button>
                        </div>
                        <form class="mt-5 grid grid-cols-2 gap-5" @submit.prevent="isEditing = false">
                            <label v-for="f in fields" :key="f.key" class="text-sm text-gray-600" :class="f.wide ? 'col-span-2' : ''">{{ f.label }}
                                <input v-model="form[f.key]" type="text" :disabled="!isEditing" class="mt-1 w-full rounded-xl border px-4 py-3 text-gray-900" :class="isEditing ? 'border-gray-300 bg-white focus:border-cyan-600 focus:outline-none' : 'border-gray-200 bg-gray-50'" />
                            </label>
                            <div v-if="isEditing" class="col-span-2 flex gap-3">
                                <button type="submit" class="cursor-pointer rounded-full bg-cyan-600 px-8 py-2.5 font-semibold text-white hover:bg-cyan-700">Сохранить</button>
                                <button type="button" class="cursor-pointer rounded-full border border-gray-300 px-8 py-2.5 text-gray-700 hover:bg-gray-50" @click="isEditing = false">Отмена</button>
                            </div>
                        </form>
                    </section>

                    <section class="rounded-2xl border border-gray-200 p-6">
                        <div class="flex items-center justify-between"><h2 class="text-xl font-bold">Последние заказы</h2><router-link to="/profile/orders" class="text-sm text-cyan-600">Все заказы →</router-link></div>
                        <div v-for="o in recent" :key="o.id" class="mt-3 grid grid-cols-[100px_1fr_140px_120px] items-center rounded-xl bg-gray-50 px-4 py-3 text-sm">
                            <span class="font-semibold">{{ o.id }}</span><span>{{ o.date }}</span>
                            <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold" :class="o.statusClass">{{ statusText[o.status] }}</span>
                            <span class="text-right font-semibold">{{ fmt(o.total) }}</span>
                        </div>
                        <p v-if="!recent.length" class="mt-4 text-sm text-gray-500">Заказов пока нет.</p>
                    </section>
                </div>
            </div>
        </div>
    </PageLayout>
</template>
