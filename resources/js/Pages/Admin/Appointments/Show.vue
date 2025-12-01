<template>
  <AdminLayout :title="'Cita: ' + appointment.patient_name">
    <!-- Status Alert -->
    <div class="mb-6">
      <div v-if="appointment.status === 'pending'" class="p-6 bg-yellow-50 border border-yellow-200 rounded-lg">
        <div class="flex items-start justify-between">
          <div>
            <h2 class="text-2xl font-bold text-yellow-900 mb-2">⏳ Cita Pendiente</h2>
            <p class="text-yellow-800">Esta cita está esperando confirmación del médico.</p>
          </div>
          <div class="flex gap-3">
            <button @click="acceptAppointment" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
              ✓ Aceptar
            </button>
            <button @click="showRejectModal = true" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
              ✗ Rechazar
            </button>
          </div>
        </div>
      </div>

      <div v-else-if="appointment.status === 'confirmed'" class="p-6 bg-green-50 border border-green-200 rounded-lg">
        <div class="flex items-start justify-between">
          <div>
            <h2 class="text-2xl font-bold text-green-900 mb-2">✓ Cita Confirmada</h2>
            <p class="text-green-800">La cita ha sido aceptada y confirmada.</p>
          </div>
          <div class="flex gap-3">
            <button @click="completeAppointment" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
              ✓ Completada
            </button>
            <button @click="showRejectModal = true" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
              ✗ Cancelar
            </button>
          </div>
        </div>
      </div>

      <div v-else-if="appointment.status === 'completed'" class="p-6 bg-blue-50 border border-blue-200 rounded-lg">
        <h2 class="text-2xl font-bold text-blue-900">✓ Cita Completada</h2>
        <p class="text-blue-800 mt-1">La cita ha sido finalizada exitosamente.</p>
      </div>

      <div v-else-if="appointment.status === 'rejected'" class="p-6 bg-red-50 border border-red-200 rounded-lg">
        <h2 class="text-2xl font-bold text-red-900">✗ Cita Rechazada</h2>
        <p class="text-red-800 mt-1">La cita ha sido rechazada.</p>
      </div>

      <div v-else-if="appointment.status === 'cancelled'" class="p-6 bg-gray-50 border border-gray-200 rounded-lg">
        <h2 class="text-2xl font-bold text-gray-900">✗ Cita Cancelada</h2>
        <p class="text-gray-800 mt-1">La cita ha sido cancelada.</p>
      </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Main Info -->
      <div class="lg:col-span-2">
        <!-- Appointment Details -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">📅 Detalles de la Cita</h3>
          <div class="grid grid-cols-2 gap-6 text-gray-700">
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Referencia</p>
              <p class="text-lg font-mono bg-gray-50 px-3 py-2 rounded mt-1">{{ appointment.slug }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Estado</p>
              <p :class="getStatusClass(appointment.status)" class="inline-block mt-1">
                {{ getStatusLabel(appointment.status) }}
              </p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Fecha y Hora</p>
              <p class="text-lg font-semibold mt-1">{{ appointment.scheduled_at_display }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Duración</p>
              <p class="text-lg mt-1">20 minutos</p>
            </div>
          </div>
          <div v-if="appointment.notes" class="mt-4 pt-4 border-t border-gray-200">
            <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Notas del Paciente</p>
            <p class="text-gray-700 bg-gray-50 p-3 rounded">{{ appointment.notes }}</p>
          </div>
        </div>

        <!-- Patient Info -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">👤 Información del Paciente</h3>
          <div class="space-y-4 text-gray-700">
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Nombre</p>
              <p class="text-lg mt-1">{{ appointment.patient_name }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</p>
              <p class="mt-1"><a :href="'mailto:' + appointment.patient_email" class="text-blue-600 hover:underline">{{ appointment.patient_email }}</a></p>
            </div>
            <div v-if="appointment.patient_phone">
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Teléfono</p>
              <p class="mt-1"><a :href="'tel:' + appointment.patient_phone" class="text-blue-600 hover:underline">{{ appointment.patient_phone }}</a></p>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div>
        <!-- Doctor Info -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">👨‍⚕️ Médico</h3>
          <div class="space-y-4">
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Nombre</p>
              <p class="text-lg font-semibold text-gray-900 mt-1">{{ appointment.doctor.name }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Especialidad</p>
              <p class="text-gray-700 mt-1">{{ appointment.doctor.specialty }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</p>
              <p class="mt-1"><a :href="'mailto:' + appointment.doctor.email" class="text-blue-600 hover:underline text-sm">{{ appointment.doctor.email }}</a></p>
            </div>
          </div>
        </div>

        <!-- Timestamps -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">📝 Registro</h3>
          <div class="space-y-3 text-sm text-gray-700">
            <div>
              <p class="font-semibold text-gray-600">Creada</p>
              <p class="mt-1 text-xs text-gray-500">{{ formatDateTime(appointment.created_at) }}</p>
            </div>
            <div>
              <p class="font-semibold text-gray-600">Actualizada</p>
              <p class="mt-1 text-xs text-gray-500">{{ formatDateTime(appointment.updated_at) }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Reject/Cancel Modal -->
    <div v-if="showRejectModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg shadow-xl p-8 max-w-md w-full">
        <h3 class="text-2xl font-bold text-gray-900 mb-4">
          {{ appointment.status === 'pending' ? '✗ Rechazar Cita' : '✗ Cancelar Cita' }}
        </h3>
        <p class="text-gray-600 mb-6">
          {{ appointment.status === 'pending' 
            ? 'Proporciona un motivo para rechazar esta cita (opcional).' 
            : 'Proporciona un motivo para cancelar esta cita (opcional).' }}
        </p>
        <textarea
          v-model="rejectReason"
          rows="4"
          placeholder="Motivo..."
          class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-6 focus:outline-none focus:ring-2 focus:ring-red-600"
        ></textarea>
        <div class="flex gap-3">
          <button 
            @click="submitReject"
            :disabled="rejectLoading"
            class="flex-1 bg-red-600 hover:bg-red-700 disabled:bg-gray-400 text-white font-semibold py-2 px-4 rounded-lg transition"
          >
            {{ rejectLoading ? '⏳ Procesando...' : '✓ Confirmar' }}
          </button>
          <button 
            @click="showRejectModal = false"
            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-2 px-4 rounded-lg transition"
          >
            Cancelar
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  appointment: Object,
});

const showRejectModal = ref(false);
const rejectReason = ref('');
const rejectLoading = ref(false);

const formatDateTime = (datetime) => {
  // Parse the datetime - handle both ISO strings and Date objects
  let date;
  if (typeof datetime === 'string') {
    // For ISO strings like "2025-11-25T09:00:00Z", parse as UTC
    date = new Date(datetime);
  } else {
    date = datetime;
  }
  
  // Format as: dd/mm/yyyy a las HH:mm
  const day = String(date.getUTCDate()).padStart(2, '0');
  const month = String(date.getUTCMonth() + 1).padStart(2, '0');
  const year = date.getUTCFullYear();
  const hours = String(date.getUTCHours()).padStart(2, '0');
  const minutes = String(date.getUTCMinutes()).padStart(2, '0');
  
  return `${day}/${month}/${year} a las ${hours}:${minutes}`;
};

const getStatusLabel = (status) => {
  const labels = {
    pending: 'Pendiente',
    confirmed: 'Confirmada',
    completed: 'Completada',
    rejected: 'Rechazada',
    cancelled: 'Cancelada',
  };
  return labels[status] || status;
};

const getStatusClass = (status) => {
  const classes = {
    pending: 'px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold',
    confirmed: 'px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold',
    completed: 'px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold',
    rejected: 'px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-semibold',
    cancelled: 'px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold',
  };
  return classes[status] || 'px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold';
};

const acceptAppointment = () => {
  router.post(route('admin.appointments.accept', props.appointment.slug));
};

const completeAppointment = () => {
  router.post(route('admin.appointments.complete', props.appointment.slug));
};

const submitReject = async () => {
  rejectLoading.value = true;
  const route_name = props.appointment.status === 'pending' 
    ? 'admin.appointments.reject' 
    : 'admin.appointments.cancel';
  
  router.post(route(route_name, props.appointment.slug), {
    reason: rejectReason.value,
  }, {
    onFinish: () => {
      rejectLoading.value = false;
      showRejectModal.value = false;
    },
  });
};
</script>
