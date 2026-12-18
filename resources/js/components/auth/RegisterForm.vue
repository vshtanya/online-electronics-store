<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import AppInput from '@/components/ui/AppInput.vue'
import AppButton from '@/components/ui/AppButton.vue'
import { api, ApiError, saveSession } from '@/utils/api'
import { isValidEmail, EMAIL_HINT } from '@/utils/validators'

const router = useRouter()
const name = ref('')
const lastName = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const error = ref('')
const loading = ref(false)

const register = async () => {
    error.value = ''

    if (!name.value || !email.value || !password.value) {
        error.value = 'Заполните все поля'
        return
    }
    if (!isValidEmail(email.value)) {
        error.value = EMAIL_HINT
        return
    }
    if (password.value.length < 6) {
        error.value = 'Пароль должен быть не короче 6 символов'
        return
    }
    if (password.value !== passwordConfirmation.value) {
        error.value = 'Пароли не совпадают'
        return
    }
    if (loading.value) return

    loading.value = true
    try {
        const data = await api('/register', {
            method: 'POST',
            body: { name: name.value, last_name: lastName.value || null, email: email.value.trim(), password: password.value },
        })
        saveSession(data.token, data.user)
        router.push('/')
    } catch (e) {
        error.value = e instanceof ApiError ? e.message : 'Не удалось подключиться к серверу'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <form @submit.prevent="register" class="space-y-4">
        <AppInput v-model="name" label="Имя" type="text" name="name" id="name" autocomplete="given-name" />
        <AppInput v-model="lastName" label="Фамилия" type="text" name="lastName" id="lastName" autocomplete="family-name" />
        <AppInput v-model="email" label="Почта" type="email" name="email" id="email" autocomplete="email" />
        <AppInput v-model="password" label="Пароль" type="password" name="password" id="password" autocomplete="new-password" />
        <AppInput v-model="passwordConfirmation" label="Подтверждение пароля" type="password" name="passwordConfirmation" id="passwordConfirmation" autocomplete="new-password" />
        <p v-if="error" class="text-center text-sm text-red-600">{{ error }}</p>
        <AppButton type="submit">Создать аккаунт</AppButton>
    </form>
</template>
