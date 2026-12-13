<script setup lang="ts">
import AuthCard from '@/components/auth/AuthCard.vue'
import AuthTitle from '@/components/auth/AuthTitle.vue'
import AuthFooter from '@/components/auth/AuthFooter.vue'
import LoginForm from '@/components/auth/LoginForm.vue'
</script>

<template>
    <AuthCard heading="С возвращением!" sub="Войдите, чтобы оформлять заказы быстрее">
        <AuthTitle>Вход</AuthTitle>

        <div class="mt-6">
            <LoginForm />
            <AuthFooter text="Нет аккаунта?" linkText="Зарегистрироваться" linkTo="/register" />
        </div>
    </AuthCard>
</template>
