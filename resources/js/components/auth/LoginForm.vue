<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import AppInput from '@/components/ui/AppInput.vue'
import AppButton from '@/components/ui/AppButton.vue'
import { api, ApiError, saveSession } from '@/utils/api'

const router = useRouter()

const email = ref('')
const password = ref('')
const remember = ref(false)
const error = ref('')
const loading = ref(false)

const login = async () => {
    error.value = ''

    if (!email.value || !password.value) {
        error.value = 'Введите почту и пароль'
        return
    }
    if (loading.value) return

    loading.value = true
    try {
        const data = await api('/login', {
            method: 'POST',
            body: { email: email.value, password: password.value },
        })
        saveSession(data.token, data.user)
        router.push(data.user.role === 'admin' ? '/admin/dashboard' : '/')
    } catch (e) {
        error.value = e instanceof ApiError ? e.message : 'Не удалось подключиться к серверу'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <form @submit.prevent="login" class="space-y-5">

        <AppInput v-model="email" label="Почта" type="email" name="email" id="email" autocomplete="email" />

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm/6 font-medium text-gray-900">
                    Пароль
                </label>
            </div>
            <div class="mt-1">
                <input v-model="password" type="password" id="password" name="password" autocomplete="current-password"
                    class="block w-full rounded-xl bg-gray-50 px-4 py-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-cyan-600" />
            </div>
        </div>

        <div v-if="error" class="text-sm text-red-600 text-center">
            {{ error }}
        </div>

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-x-2">
                <input v-model="remember" type="checkbox" id="remember" name="remember"
                    class="size-4 rounded border-gray-300 text-cyan-600 focus:ring-cyan-600" />
                <label for="remember" class="text-sm/6 text-gray-700">
                    Запомнить меня
                </label>
            </div>

            <AppButton type="submit" class="w-auto! px-10!">
                Войти
            </AppButton>
        </div>

    </form>
</template>