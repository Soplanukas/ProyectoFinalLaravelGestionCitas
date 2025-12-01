<template>
  <AdminLayout title="Gestión de Médicos">
    <template #subtitle>Administra los médicos del sistema</template>
    <template #header-action>
      <Link :href="route('admin.doctors.create')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition inline-flex items-center gap-2">
        + Crear Médico
      </Link>
    </template>

    <!-- Doctors Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
      <table class="w-full">
        <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Nombre</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Email</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Teléfono</th>
            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Estado</th>
            <th class="px-6 py-4 text-center text-xs font-bold text-gray-900 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="doctor in doctors.data" :key="doctor.id" class="hover:bg-blue-50 transition">
            <td class="px-6 py-4 text-gray-900 font-semibold">👨‍⚕️ {{ doctor.name }}</td>
            <td class="px-6 py-4 text-gray-600 text-sm">{{ doctor.email }}</td>
            <td class="px-6 py-4 text-gray-600 text-sm">{{ doctor.phone || '—' }}</td>
            <td class="px-6 py-4">
              <span v-if="doctor.is_active" class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                ✓ Activo
              </span>
              <span v-else class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">
                Inactivo
              </span>
            </td>
            <td class="px-6 py-4 text-center space-x-2">
              <Link :href="route('admin.doctors.show', doctor.id)" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-3 rounded transition text-xs">
                👁️ Ver
              </Link>
              <Link :href="route('admin.doctors.edit', doctor.id)" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-1 px-3 rounded transition text-xs">
                ✏️ Editar
              </Link>
              <button @click="deleteDoctor(doctor)" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 rounded transition text-xs">
                🗑️ Eliminar
              </button>
            </td>
          </tr>
          <tr v-if="doctors.data.length === 0">
            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
              <div class="text-lg">📭 No hay médicos registrados</div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="doctors.links && doctors.links.length > 3" class="mt-6 flex justify-center gap-2">
      <Link 
        v-for="link in doctors.links"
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
  doctors: Object,
});

const deleteDoctor = (doctor) => {
  if (confirm(`¿Está seguro de que desea eliminar al médico ${doctor.name}?`)) {
    router.delete(route('admin.doctors.destroy', doctor.id));
  }
};
</script>
