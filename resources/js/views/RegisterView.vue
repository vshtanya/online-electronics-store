<script setup lang="ts">
import AuthCard from '@/components/auth/AuthCard.vue'
import AuthTitle from '@/components/auth/AuthTitle.vue'
import AuthFooter from '@/components/auth/AuthFooter.vue'
import RegisterForm from '@/components/auth/RegisterForm.vue'
</script>

<template>
    <AuthCard heading="Создайте аккаунт" sub="Регистрация займёт меньше минуты">
        <AuthTitle>Регистрация</AuthTitle>

        <div class="mt-6">
            <RegisterForm />
            <AuthFooter text="Есть аккаунт?" linkText="Вход" linkTo="/login" />
        </div>
    </AuthCard>
</template>
