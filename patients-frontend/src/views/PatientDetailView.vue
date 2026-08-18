<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/services/api'

interface BodySystem {
  id: number
  name: string
}

interface Condition {
  id: number
  name: string
  description: string | null
  onset_date: string | null
  status: string
  body_system: BodySystem
}

interface Doctor {
  id: number
  first_name: string
  last_name: string
  specialty: string | null
}

interface Medication {
  id: number
  name: string
  dosage: string | null
  frequency: string | null
  status: string
  start_date: string | null
  end_date: string | null
  doctor: Doctor | null
}

interface Procedure {
  id: number
  name: string
  description: string | null
  procedure_date: string
  body_system: BodySystem
  doctor: Doctor | null
}

interface Address {
  id: number
  type: string
  line_1: string
  line_2: string | null
  city: string
  province: string | null
  postal_code: string | null
  country: string
}

interface FamilyMember {
  id: number
  relationship: string
  first_name: string
  last_name: string
  is_deceased: boolean
  medical_notes: string | null
}

interface Encounter {
  id: number
  visit_date: string
  reason: string | null
  doctor: Doctor
}

interface PhysicalMeasurement {
  id: number
  height_cm: number | null
  weight_kg: number | null
  blood_pressure_systolic: number | null
  blood_pressure_diastolic: number | null
  heart_rate: number | null
  recorded_at: string
}

interface Patient {
  id: number
  national_id: string
  first_name: string
  last_name: string
  date_of_birth: string
  gender: string
  email: string | null
  phone: string | null
  blood_type: string | null
  conditions: Condition[]
}

const route = useRoute()
const patient = ref<Patient | null>(null)
const medications = ref<Medication[]>([])
const procedures = ref<Procedure[]>([])
const addresses = ref<Address[]>([])
const familyMembers = ref<FamilyMember[]>([])
const encounters = ref<Encounter[]>([])
const measurements = ref<PhysicalMeasurement[]>([])
const loading = ref(true)
const activeTab = ref('overview')

const tabs = [
  { key: 'overview', label: 'Overview' },
  { key: 'conditions', label: 'Conditions' },
  { key: 'medications', label: 'Medications' },
  { key: 'procedures', label: 'Procedures' },
  { key: 'encounters', label: 'Encounters' },
  { key: 'family', label: 'Family History' },
  { key: 'addresses', label: 'Addresses' },
]

const patientId = route.params.id

onMounted(async () => {
  try {
    const [patientRes, medsRes, procsRes, addrRes, familyRes, encRes, measRes] = await Promise.all([
      api.get(`/patients/${patientId}`),
      api.get(`/medications?patient_id=${patientId}`),
      api.get(`/procedures?patient_id=${patientId}`),
      api.get(`/addresses?patient_id=${patientId}`),
      api.get(`/family-members?patient_id=${patientId}`),
      api.get(`/encounters?patient_id=${patientId}`),
      api.get(`/physical-measurements?patient_id=${patientId}`),
    ])

    patient.value = patientRes.data
    medications.value = medsRes.data.data
    procedures.value = procsRes.data.data
    addresses.value = addrRes.data.data
    familyMembers.value = familyRes.data.data
    encounters.value = encRes.data.data
    measurements.value = measRes.data.data
  } finally {
    loading.value = false
  }
})

const age = computed(() => {
  if (!patient.value) return null
  const birthDate = new Date(patient.value.date_of_birth)
  const today = new Date()
  let age = today.getFullYear() - birthDate.getFullYear()
  const monthDiff = today.getMonth() - birthDate.getMonth()
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--
  }
  return age
})

const latestMeasurement = computed(() => measurements.value[0] ?? null)

function statusColor(status: string): string {
  switch (status) {
    case 'chronic':
      return 'bg-amber-50 text-amber-700 border-amber-200'
    case 'active':
      return 'bg-red-50 text-red-700 border-red-200'
    case 'resolved':
      return 'bg-green-50 text-green-700 border-green-200'
    case 'current':
      return 'bg-teal-50 text-teal-700 border-teal-200'
    case 'past':
      return 'bg-slate-100 text-slate-600 border-slate-200'
    default:
      return 'bg-slate-100 text-slate-600 border-slate-200'
  }
}
</script>

<template>
  <div v-if="loading" class="p-8 text-sm text-slate-500">Loading patient...</div>

  <div v-else-if="patient" class="p-8">
    <div class="mb-6">
      <h2 class="text-xl font-bold text-slate-800">
        {{ patient.first_name }} {{ patient.last_name }}
      </h2>
      <p class="text-sm text-slate-500 mt-1">
        {{ age }} years old &middot; {{ patient.gender }} &middot; National ID
        {{ patient.national_id }}
      </p>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-6">
      <div class="bg-white border border-slate-200 rounded-xl p-4">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Blood Type</p>
        <p class="text-lg font-semibold text-slate-800 mt-1">{{ patient.blood_type || '—' }}</p>
      </div>
      <div class="bg-white border border-slate-200 rounded-xl p-4">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Height</p>
        <p class="text-lg font-semibold text-slate-800 mt-1">
          {{ latestMeasurement?.height_cm ? `${latestMeasurement.height_cm} cm` : '—' }}
        </p>
      </div>
      <div class="bg-white border border-slate-200 rounded-xl p-4">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Weight</p>
        <p class="text-lg font-semibold text-slate-800 mt-1">
          {{ latestMeasurement?.weight_kg ? `${latestMeasurement.weight_kg} kg` : '—' }}
        </p>
      </div>
      <div class="bg-white border border-slate-200 rounded-xl p-4">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Blood Pressure</p>
        <p class="text-lg font-semibold text-slate-800 mt-1">
          {{
            latestMeasurement?.blood_pressure_systolic
              ? `${latestMeasurement.blood_pressure_systolic}/${latestMeasurement.blood_pressure_diastolic}`
              : '—'
          }}
        </p>
      </div>
    </div>

    <div class="border-b border-slate-200 mb-6">
      <nav class="flex gap-6">
        <button
          v-for="tab in tabs"
          :key="tab.key"
          @click="activeTab = tab.key"
          class="pb-3 text-sm font-medium border-b-2 -mb-px"
          :class="
            activeTab === tab.key
              ? 'border-teal-600 text-teal-700'
              : 'border-transparent text-slate-500 hover:text-slate-700'
          "
        >
          {{ tab.label }}
        </button>
      </nav>
    </div>

    <div v-if="activeTab === 'overview'" class="bg-white border border-slate-200 rounded-xl p-6">
      <h3 class="text-sm font-semibold text-slate-700 mb-4">Contact Information</h3>
      <dl class="grid grid-cols-2 gap-4 text-sm">
        <div>
          <dt class="text-slate-500">Email</dt>
          <dd class="text-slate-800 mt-0.5">{{ patient.email || '—' }}</dd>
        </div>
        <div>
          <dt class="text-slate-500">Phone</dt>
          <dd class="text-slate-800 mt-0.5">{{ patient.phone || '—' }}</dd>
        </div>
        <div>
          <dt class="text-slate-500">Date of Birth</dt>
          <dd class="text-slate-800 mt-0.5">{{ patient.date_of_birth }}</dd>
        </div>
      </dl>
    </div>

    <div v-if="activeTab === 'conditions'" class="space-y-3">
      <div
        v-for="condition in patient.conditions"
        :key="condition.id"
        class="bg-white border border-slate-200 rounded-xl p-4"
      >
        <div class="flex items-start justify-between">
          <div>
            <p class="font-medium text-slate-800">{{ condition.name }}</p>
            <p class="text-xs text-slate-500 mt-0.5">{{ condition.body_system.name }}</p>
            <p v-if="condition.description" class="text-sm text-slate-600 mt-2">
              {{ condition.description }}
            </p>
          </div>
          <span
            class="text-xs font-medium px-2 py-1 rounded-full border capitalize"
            :class="statusColor(condition.status)"
          >
            {{ condition.status }}
          </span>
        </div>
      </div>
      <p v-if="patient.conditions.length === 0" class="text-sm text-slate-500">
        No conditions recorded.
      </p>
    </div>

    <div v-if="activeTab === 'medications'" class="space-y-3">
      <div
        v-for="med in medications"
        :key="med.id"
        class="bg-white border border-slate-200 rounded-xl p-4"
      >
        <div class="flex items-start justify-between">
          <div>
            <p class="font-medium text-slate-800">{{ med.name }}</p>
            <p class="text-xs text-slate-500 mt-0.5">
              {{ med.dosage || '—' }} &middot; {{ med.frequency || '—' }}
              <span v-if="med.doctor">
                &middot; Prescribed by Dr. {{ med.doctor.first_name }}
                {{ med.doctor.last_name }}</span
              >
            </p>
          </div>
          <span
            class="text-xs font-medium px-2 py-1 rounded-full border capitalize"
            :class="statusColor(med.status)"
          >
            {{ med.status }}
          </span>
        </div>
      </div>
      <p v-if="medications.length === 0" class="text-sm text-slate-500">No medications recorded.</p>
    </div>

    <div v-if="activeTab === 'procedures'" class="space-y-3">
      <div
        v-for="proc in procedures"
        :key="proc.id"
        class="bg-white border border-slate-200 rounded-xl p-4"
      >
        <p class="font-medium text-slate-800">{{ proc.name }}</p>
        <p class="text-xs text-slate-500 mt-0.5">
          {{ proc.body_system.name }} &middot; {{ proc.procedure_date }}
          <span v-if="proc.doctor">
            &middot; Dr. {{ proc.doctor.first_name }} {{ proc.doctor.last_name }}</span
          >
        </p>
        <p v-if="proc.description" class="text-sm text-slate-600 mt-2">{{ proc.description }}</p>
      </div>
      <p v-if="procedures.length === 0" class="text-sm text-slate-500">No procedures recorded.</p>
    </div>

    <div v-if="activeTab === 'encounters'" class="space-y-3">
      <div
        v-for="enc in encounters"
        :key="enc.id"
        class="bg-white border border-slate-200 rounded-xl p-4"
      >
        <p class="font-medium text-slate-800">
          Dr. {{ enc.doctor.first_name }} {{ enc.doctor.last_name }}
          <span v-if="enc.doctor.specialty" class="text-slate-500 font-normal"
            >({{ enc.doctor.specialty }})</span
          >
        </p>
        <p class="text-xs text-slate-500 mt-0.5">{{ enc.visit_date }}</p>
        <p v-if="enc.reason" class="text-sm text-slate-600 mt-2">{{ enc.reason }}</p>
      </div>
      <p v-if="encounters.length === 0" class="text-sm text-slate-500">No encounters recorded.</p>
    </div>

    <div v-if="activeTab === 'family'" class="space-y-3">
      <div
        v-for="member in familyMembers"
        :key="member.id"
        class="bg-white border border-slate-200 rounded-xl p-4"
      >
        <p class="font-medium text-slate-800">
          {{ member.first_name }} {{ member.last_name }}
          <span class="text-slate-500 font-normal capitalize">({{ member.relationship }})</span>
          <span v-if="member.is_deceased" class="text-xs text-slate-400 ml-2">Deceased</span>
        </p>
        <p v-if="member.medical_notes" class="text-sm text-slate-600 mt-2">
          {{ member.medical_notes }}
        </p>
      </div>
      <p v-if="familyMembers.length === 0" class="text-sm text-slate-500">
        No family history recorded.
      </p>
    </div>

    <div v-if="activeTab === 'addresses'" class="space-y-3">
      <div
        v-for="addr in addresses"
        :key="addr.id"
        class="bg-white border border-slate-200 rounded-xl p-4"
      >
        <div class="flex items-start justify-between">
          <div>
            <p class="font-medium text-slate-800">{{ addr.line_1 }}</p>
            <p v-if="addr.line_2" class="text-sm text-slate-600">{{ addr.line_2 }}</p>
            <p class="text-sm text-slate-600">
              {{ addr.city }}, {{ addr.province }} {{ addr.postal_code }}
            </p>
            <p class="text-sm text-slate-600">{{ addr.country }}</p>
          </div>
          <span
            class="text-xs font-medium px-2 py-1 rounded-full border capitalize bg-slate-100 text-slate-600 border-slate-200"
          >
            {{ addr.type }}
          </span>
        </div>
      </div>
      <p v-if="addresses.length === 0" class="text-sm text-slate-500">No addresses recorded.</p>
    </div>
  </div>
</template>
