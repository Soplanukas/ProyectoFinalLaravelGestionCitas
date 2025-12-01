<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Header -->
    <div class="bg-white shadow-sm">
      <div class="max-w-2xl mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold text-gray-900">Estado de tu Cita</h1>
      </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-12">
      <div class="bg-white rounded-lg shadow-md p-8">
        <!-- Status Badge -->
        <div class="mb-8">
          <div v-if="appointment.status === 'pending'" class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <h2 class="font-bold text-yellow-900 mb-2">⏳ Cita Pendiente de Confirmación</h2>
            <p class="text-yellow-800">Tu solicitud está siendo revisada por el equipo médico. Recibirás un correo cuando sea confirmada o rechazada.</p>
          </div>
          <div v-else-if="appointment.status === 'confirmed'" class="p-4 bg-green-50 border border-green-200 rounded-lg">
            <h2 class="font-bold text-green-900 mb-2">✓ Cita Confirmada</h2>
            <p class="text-green-800">Tu cita ha sido confirmada. Por favor, asegúrate de llegar 10 minutos antes.</p>
          </div>
          <div v-else-if="appointment.status === 'rejected'" class="p-4 bg-red-50 border border-red-200 rounded-lg">
            <h2 class="font-bold text-red-900 mb-2">✗ Cita Rechazada</h2>
            <p class="text-red-800">Lamentablemente, tu solicitud de cita ha sido rechazada. Por favor, intenta agendar otra fecha.</p>
          </div>
          <div v-else-if="appointment.status === 'completed'" class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h2 class="font-bold text-blue-900 mb-2">✓ Cita Completada</h2>
            <p class="text-blue-800">Tu cita ha sido completada exitosamente.</p>
          </div>
        </div>

        <!-- Details -->
        <div class="space-y-6">
          <div class="border-b pb-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Detalles de la Cita</h3>
            <div class="space-y-3 text-gray-700">
              <p><span class="font-semibold">Paciente:</span> {{ appointment.patient_name }}</p>
              <p><span class="font-semibold">Email:</span> {{ appointment.patient_email }}</p>
              <p><span class="font-semibold">Doctor:</span> {{ appointment.doctor.name }}</p>
              <p><span class="font-semibold">Especialidad:</span> {{ appointment.doctor.specialty }}</p>
              <p><span class="font-semibold">Fecha y Hora:</span> {{ formatDateTime(appointment.scheduled_at) }}</p>
              <p><span class="font-semibold">Referencia:</span> <code class="text-xs bg-gray-100 px-2 py-1 rounded">{{ appointment.slug }}</code></p>
            </div>
          </div>

          <!-- Important Info -->
          <div class="bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg">
            <h4 class="font-bold text-blue-900 mb-2">Información Importante</h4>
            <ul class="text-blue-800 space-y-1 list-disc list-inside">
              <li>Llega 10 minutos antes de tu cita</li>
              <li>Trae tu documento de identidad y carné de seguro</li>
              <li>Si necesitas cancelar, hazlo con al menos 24 horas de anticipación</li>
            </ul>
          </div>
        </div>

        <!-- Actions -->
        <div class="mt-8 flex gap-4">
          <Link :href="route('doctors.index')" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg text-center transition">
            Agendar Otra Cita
          </Link>
          <a href="/" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-3 px-4 rounded-lg text-center transition">
            Ir al Inicio
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  appointment: Object,
});

const formatDateTime = (datetime) => {
  const date = new Date(datetime);
  const options = { 
    weekday: 'long',
    year: 'numeric', 
    month: 'long', 
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  };
  return date.toLocaleDateString('es-ES', options);
};
</script>
