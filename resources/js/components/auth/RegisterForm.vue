<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import AppInput from '@/components/ui/AppInput.vue'
import AppButton from '@/components/ui/AppButton.vue'

const router = useRouter()
const name = ref('')
const email = ref('')
const phone = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const error = ref('')

const register = () => {
    error.value = ''
    if (!name.value || !email.value || !phone.value || !password.value) {
        error.value = 'Заполните все поля'
    } else if (password.value.length < 8) {
        error.value = 'Пароль должен быть не короче 8 символов'
    } else if (password.value !== passwordConfirmation.value) {
        error.value = 'Пароли не совпадают'
    } else {
        localStorage.setItem('userRole', 'user')
        localStorage.setItem('userName', name.value)
        router.push('/')
    }
}
</script>

<template>
    <form @submit.prevent="register" class="space-y-4">
        <AppInput v-model="name" label="Имя" type="text" name="name" id="name" autocomplete="name" />
        <AppInput v-model="email" label="Почта" type="email" name="email" id="email" autocomplete="email" />
        <AppInput v-model="phone" label="Телефон" type="tel" name="phone" id="phone" autocomplete="tel" />
        <AppInput v-model="password" label="Пароль" type="password" name="password" id="password" autocomplete="new-password" />
        <AppInput v-model="passwordConfirmation" label="Подтверждение пароля" type="password" name="passwordConfirmation" id="passwordConfirmation" autocomplete="new-password" />
        <p v-if="error" class="text-center text-sm text-red-600">{{ error }}</p>
        <AppButton type="submit">Создать аккаунт</AppButton>
    </form>
</template>
