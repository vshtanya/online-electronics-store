<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { logout } from '@/utils/api'
import { MagnifyingGlassIcon, ShoppingBagIcon, UserIcon, Bars3Icon, SunIcon, MoonIcon } from '@heroicons/vue/24/outline'
import { useCartStore } from '@/stores/cartStore'
import { categories } from '@/data/categories'
import { useTheme } from '@/composables/useTheme'

const cartStore = useCartStore()
const route = useRoute()
const router = useRouter()
const { isDark, toggle } = useTheme()

const userRole = ref<'user' | 'admin'>((localStorage.getItem('userRole') as 'user' | 'admin') || 'user')
const userName = ref(localStorage.getItem('userName') || 'Глеб Пашкевич')
const isProfileOpen = ref(false)
const isCatalogOpen = ref(false)
const search = ref('')

const userInitials = computed(() =>
    userName.value.split(' ').map((w) => w[0]).join('').toUpperCase().slice(0, 2),
)

const userNavigation: { name: string; href: string; external?: boolean }[] = [
    { name: 'Главная', href: '/' },
    { name: 'Каталог', href: '/catalog' },
    { name: 'О нас', href: '/about' },
    { name: 'Галерея', href: '/pages/gallery', external: true },
]

const adminNavigation = [
    { name: 'Информационный раздел', href: '/admin/dashboard' },
    { name: 'Товары', href: '/admin/products' },
    { name: 'Заказы', href: '/admin/orders' },
    { name: 'Клиенты', href: '/admin/customers' },
]
const currentNavigation = computed(() => (userRole.value === 'admin' ? adminNavigation : userNavigation))

const isActive = (href: string) => (href === '/' ? route.path === '/' : route.path === href || route.path.startsWith(href + '/'))

const goCategory = (name: string) => {
    isCatalogOpen.value = false
    router.push({ path: '/catalog', query: { category: name } })
}
const submitSearch = () => router.push({ path: '/catalog', query: search.value.trim() ? { q: search.value.trim() } : {} })

const handleLogout = async () => {
    await logout()
    isProfileOpen.value = false
    router.push('/login')
}
</script>

<template>
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex h-16 items-center gap-4">
                <router-link :to="userRole === 'admin' ? '/admin/dashboard' : '/'" class="flex shrink-0 items-center gap-x-2">
                    <div class="flex size-9 items-center justify-center rounded-lg bg-cyan-600 text-sm font-bold text-white">EN</div>
                    <span class="text-lg font-semibold text-gray-900">ENavar</span>
                </router-link>

                <div v-if="userRole === 'user'" class="relative">
                    <button type="button" class="flex cursor-pointer items-center gap-2 rounded-full bg-cyan-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-cyan-700" @click="isCatalogOpen = !isCatalogOpen">
                        <Bars3Icon class="size-5" /> Каталог
                    </button>
                    <div v-if="isCatalogOpen" class="absolute left-0 z-20 mt-2 w-56 rounded-xl border border-gray-200 bg-white py-2 shadow-lg">
                        <button v-for="c in categories" :key="c.slug" type="button" class="block w-full cursor-pointer px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100" @click="goCategory(c.name)">{{ c.name }}</button>
                    </div>
                </div>

                <form v-if="userRole === 'user'" class="relative flex-1" @submit.prevent="submitSearch">
                    <input v-model="search" type="text" placeholder="Искать товары" class="w-full rounded-full border border-gray-200 bg-gray-100 py-2.5 pl-5 pr-12 text-sm outline-none focus:border-cyan-600" />
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-cyan-600"><MagnifyingGlassIcon class="size-6" /></button>
                </form>
                <div v-else class="flex-1"></div>

                <div class="flex items-center gap-5">
                    <button type="button" class="flex cursor-pointer flex-col items-center text-xs text-gray-600 hover:text-gray-900" @click="toggle">
    <component :is="isDark ? SunIcon : MoonIcon" class="size-6 text-gray-900" />
    {{ isDark ? 'Светлая' : 'Тёмная' }}
</button>
                    <router-link v-if="userRole === 'user'" to="/cart" class="relative flex flex-col items-center text-xs text-gray-600 hover:text-gray-900">
                        <ShoppingBagIcon class="size-6 text-gray-900" />
                        Корзина
                        <span v-if="cartStore.totalItems > 0" class="absolute -right-2 -top-1 flex size-4 items-center justify-center rounded-full bg-red-600 text-[10px] font-medium text-white">{{ cartStore.totalItems }}</span>
                    </router-link>

                    <div class="relative">
                        <button type="button" class="flex cursor-pointer flex-col items-center text-xs text-gray-600 hover:text-gray-900" @click="isProfileOpen = !isProfileOpen">
                            <UserIcon class="size-6 text-gray-900" />
                            {{ userInitials }}
                        </button>
                        <div v-if="isProfileOpen" class="absolute right-0 z-20 mt-2 w-48 rounded-xl border border-gray-200 bg-white py-1 shadow-lg">
                            <router-link v-if="userRole === 'user'" to="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" @click="isProfileOpen = false">Личный кабинет</router-link>
                            <router-link v-if="userRole === 'user'" to="/profile/orders" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" @click="isProfileOpen = false">Мои заказы</router-link>
                            <button type="button" class="block w-full cursor-pointer px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100" @click="handleLogout">Выйти</button>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="flex gap-2 pb-3">
    <template v-for="item in currentNavigation" :key="item.name">
        <a v-if="item.external" :href="item.href" class="rounded-lg px-3 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">{{ item.name }}</a>
        <router-link v-else :to="item.href" class="rounded-lg px-3 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100" :class="{ 'bg-cyan-50 text-cyan-700': isActive(item.href) }">{{ item.name }}</router-link>
    </template>
</nav>
        </div>
    </header>
</template>
