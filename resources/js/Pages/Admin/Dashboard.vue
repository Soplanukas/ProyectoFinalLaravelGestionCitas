<template>
  <AdminLayout title="Panel de Administración">
    <template #subtitle>
      Bienvenido al sistema de gestión de citas
    </template>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-semibold">Citas Pendientes</p>
            <p class="text-4xl font-bold text-yellow-600 mt-2">{{ stats.pending }}</p>
            <p class="text-xs text-gray-500 mt-1">Esperando confirmación</p>
          </div>
          <div class="text-5xl opacity-20">⏳</div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-semibold">Citas Confirmadas</p>
            <p class="text-4xl font-bold text-green-600 mt-2">{{ stats.confirmed }}</p>
            <p class="text-xs text-gray-500 mt-1">Listas para atender</p>
          </div>
          <div class="text-5xl opacity-20">✅</div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-semibold">Citas Completadas</p>
            <p class="text-4xl font-bold text-blue-600 mt-2">{{ stats.completed }}</p>
            <p class="text-xs text-gray-500 mt-1">Atendidas hoy</p>
          </div>
          <div class="text-5xl opacity-20">📊</div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-semibold">Total Doctores</p>
            <p class="text-4xl font-bold text-indigo-600 mt-2">{{ stats.doctors }}</p>
            <p class="text-xs text-gray-500 mt-1">En el sistema</p>
          </div>
          <div class="text-5xl opacity-20">👨‍⚕️</div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      <Link :href="route('admin.appointments.index')" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-blue-300 transition cursor-pointer">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-bold text-gray-900">Gestionar Citas</h3>
            <p class="text-gray-600 text-sm mt-1">Consultar, aceptar o rechazar solicitudes</p>
          </div>
          <div class="text-4xl">📋</div>
        </div>
      </Link>

      <Link :href="route('admin.doctors.index')" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-blue-300 transition cursor-pointer">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-bold text-gray-900">Gestionar Doctores</h3>
            <p class="text-gray-600 text-sm mt-1">Crear, editar o gestionar especialistas</p>
          </div>
          <div class="text-4xl">👨‍⚕️</div>
        </div>
      </Link>
    </div>

    <!-- Recent Appointments -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-900">Citas Recientes</h2>
      </div>
      
      <div v-if="appointments.length > 0" class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Paciente</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Doctor</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Fecha</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Estado</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Acción</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="appointment in appointments" :key="appointment.id" class="hover:bg-gray-50 transition">
              <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ appointment.patient_name }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ appointment.doctor.name }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ appointment.scheduled_at_display }}</td>
              <td class="px-6 py-4 text-sm">
                <span :class="getStatusBadge(appointment.status)" class="inline-block px-3 py-1 rounded-full text-xs font-semibold">
                  {{ getStatusLabel(appointment.status) }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm">
                <Link :href="route('admin.appointments.show', appointment.slug)" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline">
                  Ver detalles
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-else class="text-center py-12">
        <div class="text-gray-400 text-lg mb-2">📭</div>
        <p class="text-gray-500">No hay citas registradas</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  stats: {
    type: Object,
    default: () => ({
      pending: 0,
      confirmed: 0,
      completed: 0,
      doctors: 0,
    })
  },
  recentAppointments: {
    type: Array,
    default: () => [],
  },
});

const appointments = computed(() => props.recentAppointments || []);

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString('es-ES', {
    weekday: 'short',
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const getStatusLabel = (status) => {
  const labels = {
    pending: '⏳ Pendiente',
    confirmed: '✅ Confirmada',
    completed: '✓ Completada',
    rejected: '✗ Rechazada',
    cancelled: '⊗ Cancelada',
  };
  return labels[status] || status;
};

const getStatusBadge = (status) => {
  const badges = {
    pending: 'bg-yellow-100 text-yellow-800',
    confirmed: 'bg-green-100 text-green-800',
    completed: 'bg-blue-100 text-blue-800',
    rejected: 'bg-red-100 text-red-800',
    cancelled: 'bg-gray-100 text-gray-800',
  };
  return badges[status] || 'bg-gray-100 text-gray-800';
};
</script>
