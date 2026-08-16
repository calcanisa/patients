<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const email = ref('cal@test.com')
const password = ref('password123')
const error = ref('')

async function handleLogin() {
  error.value = ''
  try {
    await auth.login(email.value, password.value)
  } catch (e) {
    error.value = 'Login failed'
  }
}
</script>

<template>
  <div style="padding: 2rem">
    <h1>Patients App</h1>

    <div v-if="!auth.user">
      <input v-model="email" placeholder="Email" />
      <input v-model="password" type="password" placeholder="Password" />
      <button @click="handleLogin">Login</button>
      <p v-if="error" style="color: red">{{ error }}</p>
    </div>

    <div v-else>
      <p>Logged in as {{ auth.user.name }} ({{ auth.user.email }})</p>
      <button @click="auth.logout()">Logout</button>
    </div>
  </div>
</template>
