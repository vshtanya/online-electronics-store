<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import PageLayout from '@/components/layout/PageLayout.vue'
import { useCartStore } from '@/stores/cartStore'
import { useOrdersStore } from '@/stores/ordersStore'
import { useNotificationStore } from '@/stores/notificationStore'
import { fmt } from '@/utils/format'
import { api, getToken } from '@/utils/api'
import { isValidEmail, isValidPhone, normalizePhone, PHONE_HINT, EMAIL_HINT } from '@/utils/validators'

const router = useRouter()
const cart = useCartStore()
const orders = useOrdersStore()
const notify = useNotificationStore()

const form = ref({ firstName: '', lastName: '', phone: '', email: '', address: '' })
const delivery = ref<'courier' | 'pickup'>('courier')
const payment = ref<'online' | 'cash'>('online')

const fields = [
    { key: 'firstName', label: 'Имя', placeholder: '' },
    { key: 'lastName', label: 'Фамилия', placeholder: '' },
    { key: 'phone', label: 'Телефон', placeholder: '+375291234567' },
    { key: 'email', label: 'E-mail', placeholder: 'name@example.com' },
] as const

onMounted(async () => {
    if (!cart.items.length) {
        router.replace('/cart')
        return
    }
    if (!getToken()) return

    try {
        const user = await api('/user')
        let firstName: string = user.name ?? ''
        let lastName: string = user.last_name ?? ''
        if (!lastName && firstName.includes(' ')) {
            const [first, ...rest] = firstName.split(' ')
            firstName = first
            lastName = rest.join(' ')
        }
        form.value.firstName = form.value.firstName || firstName
        form.value.lastName = form.value.lastName || lastName
        form.value.email = form.value.email || user.email || ''
        form.value.phone = form.value.phone || user.phone || ''
        form.value.address = form.value.address || user.address || ''
    } catch {
    }
})

const validate = (): string | null => {
    if (!form.value.firstName.trim()) return 'Укажите имя.'
    if (!form.value.lastName.trim()) return 'Укажите фамилию.'
    if (!isValidPhone(form.value.phone)) return PHONE_HINT
    if (!isValidEmail(form.value.email)) return EMAIL_HINT
    if (delivery.value === 'courier' && !form.value.address.trim()) return 'Укажите адрес доставки.'
    return null
}

const submit = async () => {
    const problem = validate()
    if (problem) {
        notify.error('Проверьте данные', problem)
        return
    }
    const address = delivery.value === 'pickup' ? 'Самовывоз: ул. Казинца 6А' : form.value.address
    try {
        const order = await orders.addOrder({
            customer: { ...form.value, phone: normalizePhone(form.value.phone), email: form.value.email.trim(), address },
            items: cart.items.map((i) => ({ ...i })),
            total: cart.subtotal,
        })
        cart.clearCart()
        router.push({ path: '/order/success', query: { id: order.id } })
    } catch (e) {
        notify.error('Не удалось оформить заказ', e instanceof Error ? e.message : 'Попробуйте ещё раз позже.')
    }
}
</script>

<template>
    <PageLayout>
        <div class="mx-auto max-w-7xl px-6 py-8">
            <p class="text-sm text-gray-500">Главная / Корзина / <span class="text-gray-900">Оформление заказа</span></p>
            <h1 class="mt-3 text-3xl font-bold text-gray-900">Оформление заказа</h1>

            <div class="mt-8 grid grid-cols-[1fr_380px] gap-8">
                <div class="space-y-6">
                    <section class="rounded-2xl border border-gray-200 p-6">
                        <h2 class="text-lg font-bold">Контактные данные</h2>
                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <label v-for="f in fields" :key="f.key" class="text-sm text-gray-600">{{ f.label }}
                                <input v-model="form[f.key]" type="text" :placeholder="f.placeholder" class="mt-1 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-gray-900" />
                            </label>
                        </div>
                    </section>
                    <section class="rounded-2xl border border-gray-200 p-6">
                        <h2 class="text-lg font-bold">Доставка</h2>
                        <label class="mt-4 flex cursor-pointer justify-between rounded-xl border p-4" :class="delivery === 'courier' ? 'border-cyan-600 bg-cyan-50' : 'border-gray-300'"><span><input v-model="delivery" type="radio" value="courier" class="mr-3 accent-cyan-600" />Курьером</span><span class="text-sm text-green-700">Бесплатно</span></label>
                        <label class="mt-3 flex cursor-pointer justify-between rounded-xl border p-4" :class="delivery === 'pickup' ? 'border-cyan-600 bg-cyan-50' : 'border-gray-300'"><span><input v-model="delivery" type="radio" value="pickup" class="mr-3 accent-cyan-600" />Самовывоз</span><span class="text-sm text-green-700">Бесплатно</span></label>
                        <label v-if="delivery === 'courier'" class="mt-4 block text-sm text-gray-600">Адрес доставки
                            <input v-model="form.address" type="text" class="mt-1 w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-gray-900" />
                        </label>
                    </section>
                    <section class="rounded-2xl border border-gray-200 p-6">
                        <h2 class="text-lg font-bold">Оплата</h2>
                        <label class="mt-4 flex cursor-pointer rounded-xl border p-4" :class="payment === 'online' ? 'border-cyan-600 bg-cyan-50' : 'border-gray-300'"><input v-model="payment" type="radio" value="online" class="mr-3 accent-cyan-600" />Банковской картой онлайн (условная оплата)</label>
                        <label class="mt-3 flex cursor-pointer rounded-xl border p-4" :class="payment === 'cash' ? 'border-cyan-600 bg-cyan-50' : 'border-gray-300'"><input v-model="payment" type="radio" value="cash" class="mr-3 accent-cyan-600" />При получении</label>
                    </section>
                </div>

                <aside class="h-fit rounded-2xl border border-gray-200 p-6">
                    <h2 class="text-xl font-bold">Ваш заказ</h2>
                    <div v-for="i in cart.items" :key="i.id" class="mt-4 flex items-center gap-3 text-sm">
                        <img :src="i.image" :alt="i.name" class="size-12 rounded-lg bg-gray-50 object-contain" />
                        <div class="flex-1"><p>{{ i.name }}</p><p class="text-xs text-gray-500">{{ i.quantity }} шт.</p></div>
                        <p class="font-semibold">{{ fmt(i.price * i.quantity) }}</p>
                    </div>
                    <div class="mt-5 flex items-end justify-between border-t border-gray-200 pt-4"><span class="text-lg">Итого</span><span class="text-2xl font-bold">{{ fmt(cart.subtotal) }}</span></div>
                    <button type="button" class="mt-5 w-full cursor-pointer rounded-full bg-cyan-600 py-3 font-semibold text-white hover:bg-cyan-700" @click="submit">Подтвердить заказ</button>
                </aside>
            </div>
        </div>
    </PageLayout>
</template>
