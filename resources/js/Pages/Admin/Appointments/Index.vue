<template>
  <AdminLayout title="Gestión de Citas">
    <template #subtitle>Administra y visualiza todas las citas médicas del sistema</template>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
      <h3 class="font-bold text-gray-900 mb-4">🔍 Filtros</h3>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Estado</label>
          <select 
            :value="filters.status"
            @change="updateFilter('status', $event.target.value)"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
          >
            <option value="">Todos</option>
            <option value="pending">⏳ Pendiente</option>
            <option value="confirmed">✓ Confirmada</option>
            <option value="completed">✓ Completada</option>
            <option value="rejected">✗ Rechazada</option>
            <option value="cancelled">✗ Cancelada</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Médico</label>
          <select 
            :value="filters.doctor_id"
            @change="updateFilter('doctor_id', $event.target.value)"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
          >
            <option value="">Todos</option>
            <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
              {{ doctor.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Desde</label>
          <input
            :value="filters.from_date"
            @change="updateFilter('from_date', $event.target.value)"
            type="date"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Hasta</label>
          <input
            :value="filters.to_date"
            @change="updateFilter('to_date', $event.target.value)"
            type="date"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>
      </div>
    </div>

    <!-- Appointments Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
      <table class="w-full">
        <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Paciente</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Médico</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Fecha y Hora</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Estado</th>
            <th class="px-6 py-4 text-center text-xs font-bold text-gray-900 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="appointment in appointments.data" :key="appointment.id" class="hover:bg-blue-50 transition">
            <td class="px-6 py-4 text-gray-900 font-semibold">{{ appointment.patient_name }}</td>
            <td class="px-6 py-4 text-gray-600">{{ appointment.doctor.name }}</td>
            <td class="px-6 py-4 text-gray-600 text-sm">{{ appointment.scheduled_at_display }}</td>
            <td class="px-6 py-4">
              <span :class="getStatusClass(appointment.status)">
                {{ getStatusLabel(appointment.status) }}
              </span>
            </td>
            <td class="px-6 py-4 text-center">
              <Link :href="route('admin.appointments.show', appointment.slug)" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition text-sm">
                👁️ Ver
              </Link>
            </td>
          </tr>
          <tr v-if="appointments.data.length === 0">
            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
              <div class="text-lg">📭 No hay citas registradas</div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="appointments.links && appointments.links.length > 3" class="mt-6 flex justify-center gap-2">
      <Link 
        v-for="link in appointments.links"
        :key="link.label"
        :href="link.url"
        :class="[
          'px-4 py-2 rounded-lg border transition font-semibold text-sm',
          link.active 
            ? 'bg-blue-600 text-white border-blue-600'
            : link.url
              ? 'bg-white text-gray-900 border-gray-300 hover:bg-blue-50 hover:border-blue-300'
              : 'bg-gray-100 text-gray-400 border-gray-300 cursor-not-allowed'
        ]"
        v-html="link.label"
      ></Link>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  appointments: Object,
  doctors: Array,
  filters: Object,
});

const getStatusLabel = (status) => {
  const labels = {
    pending: '⏳ Pendiente',
    confirmed: '✓ Confirmada',
    completed: '✓ Completada',
    rejected: '✗ Rechazada',
    cancelled: '✗ Cancelada',
  };
  return labels[status] || status;
};

const getStatusClass = (status) => {
  const classes = {
    pending: 'px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold',
    confirmed: 'px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold',
    completed: 'px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold',
    rejected: 'px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold',
    cancelled: 'px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold',
  };
  return classes[status] || 'px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold';
};

const updateFilter = (key, value) => {
  router.get(route('admin.appointments.index'), {
    ...props.filters,
    [key]: value,
    page: 1,
  }, {
    preserveState: true,
    preserveScroll: true,
  });
};
</script>
