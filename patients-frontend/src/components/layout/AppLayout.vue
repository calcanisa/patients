<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex">
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col">
      <div class="px-6 py-5 border-b border-slate-200">
        <h1 class="text-lg font-bold text-slate-800">Patients</h1>
        <p class="text-xs text-slate-500 mt-0.5">Medical Records System</p>
      </div>

      <nav class="flex-1 px-3 py-4 space-y-1">
        <router-link
          to="/patients"
          class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900"
          active-class="bg-teal-50 text-teal-700 hover:bg-teal-50 hover:text-teal-700"
        >
          Patients
        </router-link>
        <router-link
          to="/doctors"
          class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900"
          active-class="bg-teal-50 text-teal-700 hover:bg-teal-50 hover:text-teal-700"
        >
          Doctors
        </router-link>
        <router-link
          to="/body-systems"
          class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900"
          active-class="bg-teal-50 text-teal-700 hover:bg-teal-50 hover:text-teal-700"
        >
          Body Systems
        </router-link>
      </nav>

      <div class="px-3 py-4 border-t border-slate-200">
        <div class="px-3 py-2 mb-2">
          <p class="text-sm font-medium text-slate-800">{{ auth.user?.name }}</p>
          <p class="text-xs text-slate-500">{{ auth.user?.email }}</p>
        </div>
        <button
          @click="handleLogout"
          class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900"
        >
          Logout
        </button>
      </div>
    </aside>

    <main class="flex-1 overflow-auto">
      <router-view />
    </main>
  </div>
</template>
