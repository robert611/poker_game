<script setup lang="ts">
import { onMounted, ref } from 'vue'

const apiStatus = ref('sprawdzanie...')

onMounted(async () => {
    try {
        const response = await fetch('/api/health')

        if (!response.ok) {
            throw new Error(`Unexpected response status: ${response.status}`)
        }

        const health: { status: string } = await response.json()
        apiStatus.value = health.status
    } catch {
        apiStatus.value = 'brak połączenia'
    }
})
</script>

<template>
    <h1>Poker Game</h1>
    <p>Status API: {{ apiStatus }}</p>
</template>
