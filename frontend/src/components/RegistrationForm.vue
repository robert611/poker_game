<script setup lang="ts">
import { ref } from 'vue'
import type { User } from '../User'

interface Violation {
    propertyPath: string
    title: string
}

const emit = defineEmits<{ loggedIn: [user: User] }>()

const username = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const violations = ref<Violation[]>([])
const errorMessage = ref('')
const isSending = ref(false)

function fieldErrors(field: string): string {
    return violations.value
        .filter((violation) => violation.propertyPath === field)
        .map((violation) => violation.title)
        .join(' ')
}

async function register() {
    violations.value = []
    errorMessage.value = ''

    if (password.value !== passwordConfirmation.value) {
        violations.value = [{ propertyPath: 'passwordConfirmation', title: 'Hasła nie są takie same.' }]
        return
    }

    isSending.value = true

    try {
        const response = await fetch('/api/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept-Language': document.documentElement.lang },
            body: JSON.stringify({ username: username.value, email: email.value, password: password.value }),
        })

        if (response.ok) {
            await login()
        } else if (response.status === 422) {
            violations.value = (await response.json()).violations
        } else {
            errorMessage.value = 'Coś poszło nie tak. Spróbuj ponownie później.'
        }
    } catch {
        errorMessage.value = 'Brak połączenia z serwerem.'
    } finally {
        isSending.value = false
    }
}

async function login() {
    const response = await fetch('/api/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept-Language': document.documentElement.lang },
        body: JSON.stringify({ username: username.value, password: password.value }),
    })

    if (response.ok) {
        emit('loggedIn', await response.json())
    } else {
        errorMessage.value = 'Konto zostało założone, ale nie udało się zalogować. Przejdź do logowania.'
    }
}
</script>

<template>
    <form @submit.prevent="register">
        <h2>Rejestracja</h2>

        <p>
            <label for="username">Nazwa użytkownika</label>
            <input id="username" v-model="username" autocomplete="username" aria-describedby="username-error" required>
            <span id="username-error" role="alert">{{ fieldErrors('username') }}</span>
        </p>

        <p>
            <label for="email">E-mail</label>
            <input id="email" v-model="email" type="email" autocomplete="email" aria-describedby="email-error" required>
            <span id="email-error" role="alert">{{ fieldErrors('email') }}</span>
        </p>

        <p>
            <label for="password">Hasło</label>
            <input
                id="password"
                v-model="password"
                type="password"
                autocomplete="new-password"
                aria-describedby="password-error"
                required
            >
            <span id="password-error" role="alert">{{ fieldErrors('password') }}</span>
        </p>

        <p>
            <label for="password-confirmation">Powtórz hasło</label>
            <input
                id="password-confirmation"
                v-model="passwordConfirmation"
                type="password"
                autocomplete="new-password"
                aria-describedby="password-confirmation-error"
                required
            >
            <span id="password-confirmation-error" role="alert">{{ fieldErrors('passwordConfirmation') }}</span>
        </p>

        <p v-if="errorMessage" role="alert">{{ errorMessage }}</p>

        <button type="submit" :disabled="isSending">Załóż konto</button>
    </form>
</template>
