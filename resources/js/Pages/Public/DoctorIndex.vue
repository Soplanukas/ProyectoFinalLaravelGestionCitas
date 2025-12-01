<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Header -->
    <div class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">Plataforma de Citas Médicas</h1>
          <p class="text-gray-600 mt-2">Especialidad: Medicina Interna</p>
        </div>
        <Link :href="route('login')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition shadow-md">
          👤 Panel Admin
        </Link>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
      <!-- Doctor List -->
      <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Nuestros Médicos</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="doctor in doctors" :key="doctor.id" class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-900">{{ doctor.name }}</h3>
              <p class="text-indigo-600 font-semibold mt-1">{{ doctor.specialty }}</p>
              <p class="text-gray-600 text-sm mt-3">{{ doctor.bio }}</p>
              
              <div class="mt-4 space-y-2 text-sm text-gray-600">
                <p v-if="doctor.email"><span class="font-semibold">Email:</span> {{ doctor.email }}</p>
                <p v-if="doctor.phone"><span class="font-semibold">Teléfono:</span> {{ doctor.phone }}</p>
              </div>

              <Link :href="route('doctors.show', doctor.slug)" class="mt-6 w-full inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-center transition">
                Ver disponibilidad
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- Info Box -->
      <div class="bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg">
        <h3 class="font-bold text-blue-900 mb-2">¿Cómo agendar?</h3>
        <ol class="text-blue-800 space-y-1 list-decimal list-inside">
          <li>Selecciona el médico deseado</li>
          <li>Elige una fecha y hora disponible</li>
          <li>Completa tus datos personales</li>
          <li>Recibe confirmación por correo electrónico</li>
        </ol>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  doctors: Array,
});
</script>
