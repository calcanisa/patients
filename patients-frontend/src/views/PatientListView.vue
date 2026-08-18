<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'

interface Patient {
  id: number
  national_id: string
  first_name: string
  last_name: string
  date_of_birth: string
  gender: string
  blood_type: string | null
}

const patients = ref<Patient[]>([])
const loading = ref(true)
const router = useRouter()

onMounted(async () => {
  try {
    const response = await api.get('/patients')
    patients.value = response.data.data
  } finally {
    loading.value = false
  }
})

function goToPatient(id: number) {
  router.push(`/patients/${id}`)
}

function calculateAge(dob: string): number {
  const birthDate = new Date(dob)
  const today = new Date()
  let age = today.getFullYear() - birthDate.getFullYear()
  const monthDiff = today.getMonth() - birthDate.getMonth()
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--
  }
  return age
}
</script>

<template>
  <div class="p-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-xl font-bold text-slate-800">Patients</h2>
        <p class="text-sm text-slate-500 mt-1">{{ patients.length }} patients</p>
      </div>
      <button class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">
        Add Patient
      </button>
    </div>

    <div v-if="loading" class="text-sm text-slate-500">Loading patients...</div>

    <div v-else class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="text-left px-6 py-3 font-medium text-slate-600">Name</th>
            <th class="text-left px-6 py-3 font-medium text-slate-600">National ID</th>
            <th class="text-left px-6 py-3 font-medium text-slate-600">Age</th>
            <th class="text-left px-6 py-3 font-medium text-slate-600">Gender</th>
            <th class="text-left px-6 py-3 font-medium text-slate-600">Blood Type</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr
            v-for="patient in patients"
            :key="patient.id"
            @click="goToPatient(patient.id)"
            class="cursor-pointer hover:bg-slate-50"
          >
            <td class="px-6 py-3 font-medium text-slate-800">
              {{ patient.first_name }} {{ patient.last_name }}
            </td>
            <td class="px-6 py-3 text-slate-600">{{ patient.national_id }}</td>
            <td class="px-6 py-3 text-slate-600">{{ calculateAge(patient.date_of_birth) }}</td>
            <td class="px-6 py-3 text-slate-600 capitalize">{{ patient.gender }}</td>
            <td class="px-6 py-3 text-slate-600">{{ patient.blood_type || '—' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
