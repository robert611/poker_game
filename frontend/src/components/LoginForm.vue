<script setup lang="ts">
import { ref } from 'vue'
import type { User } from '../User'

const emit = defineEmits<{ loggedIn: [user: User] }>()

const username = ref('')
const password = ref('')
const errorMessage = ref('')
const isSending = ref(false)

async function login() {
    errorMessage.value = ''
    isSending.value = true

    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept-Language': document.documentElement.lang },
            body: JSON.stringify({ username: username.value, password: password.value }),
        })

        if (response.ok) {
            emit('loggedIn', await response.json())
        } else if (response.status === 401) {
            errorMessage.value = (await response.json()).error
        } else {
            errorMessage.value = 'Coś poszło nie tak. Spróbuj ponownie później.'
        }
    } catch {
        errorMessage.value = 'Brak połączenia z serwerem.'
    } finally {
        isSending.value = false
    }
}
</script>

<template>
    <form @submit.prevent="login">
        <h2>Logowanie</h2>

        <p>
            <label for="username">Nazwa użytkownika</label><br>
            <input id="username" v-model="username" autocomplete="username" required>
        </p>

        <p>
            <label for="password">Hasło</label><br>
            <input id="password" v-model="password" type="password" autocomplete="current-password" required>
        </p>

        <p v-if="errorMessage" role="alert">{{ errorMessage }}</p>

        <button type="submit" :disabled="isSending">Zaloguj</button>
    </form>
</template>
