<script setup lang="ts">
import { onMounted, ref } from 'vue'
import LoginForm from './components/LoginForm.vue'
import type { User } from './User'

const user = ref<User | null>(null)
const isLoading = ref(true)
const errorMessage = ref('')

onMounted(async () => {
    try {
        const response = await fetch('/api/me')

        if (response.ok) {
            user.value = await response.json()
        } else if (response.status !== 401) { // 401 only means that nobody is logged in
            throw new Error(`Unexpected response status: ${response.status}`)
        }
    } catch {
        errorMessage.value = 'Brak połączenia z serwerem. Odśwież stronę.'
    } finally {
        isLoading.value = false
    }
})

async function logout() {
    errorMessage.value = ''

    try {
        const response = await fetch('/api/logout', { method: 'POST' })

        if (!response.ok) {
            throw new Error(`Unexpected response status: ${response.status}`)
        }

        user.value = null
    } catch {
        errorMessage.value = 'Nie udało się wylogować. Spróbuj ponownie.'
    }
}
</script>

<template>
    <h1>Poker Game</h1>

    <p v-if="errorMessage" role="alert">{{ errorMessage }}</p>

    <p v-if="isLoading">Ładowanie...</p>

    <template v-else-if="user">
        <p>Zalogowano jako {{ user.username }}</p>
        <button type="button" @click="logout">Wyloguj</button>
    </template>

    <LoginForm v-else @logged-in="user = $event" />
</template>
