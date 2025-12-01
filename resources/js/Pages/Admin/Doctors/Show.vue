<template>
  <AdminLayout :title="'Dr. ' + doctor.name">
    <template #subtitle>Información completa del médico</template>
    <template #header-action>
      <div class="space-x-3">
        <Link :href="route('admin.doctors.edit', doctor.id)" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition">
          ✏️ Editar
        </Link>
        <Link :href="route('admin.doctors.index')" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-2 px-4 rounded-lg transition">
          ← Volver
        </Link>
      </div>
    </template>

    <!-- Doctor Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Main Info -->
      <div class="lg:col-span-2">
        <!-- General Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">👨‍⚕️ Información General</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Nombre</p>
              <p class="text-lg font-semibold text-gray-900">{{ doctor.name }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Slug</p>
              <p class="text-gray-700 bg-gray-50 px-3 py-2 rounded text-sm font-mono">{{ doctor.slug }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Especialidad</p>
              <p class="text-lg font-semibold text-gray-900">{{ doctor.specialty }}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Email</p>
              <p class="text-gray-700"><a :href="'mailto:' + doctor.email" class="text-blue-600 hover:underline">{{ doctor.email }}</a></p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Teléfono</p>
              <p v-if="doctor.phone" class="text-gray-700"><a :href="'tel:' + doctor.phone" class="text-blue-600 hover:underline">{{ doctor.phone }}</a></p>
              <p v-else class="text-gray-500">—</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Estado</p>
              <p v-if="doctor.is_active" class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                ✓ Activo
              </p>
              <p v-else class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold">
                Inactivo
              </p>
            </div>
          </div>
        </div>

        <!-- Biography -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">📝 Biografía</h3>
          <p class="text-gray-700 leading-relaxed">{{ doctor.bio || 'No hay información disponible.' }}</p>
        </div>
      </div>

      <!-- Sidebar -->
      <div>
        <!-- Availability Hours -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">⏰ Horarios Disponibles</h3>
          <div class="space-y-3">
            <div v-for="(hours, day) in doctor.available_hours" :key="day" class="p-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border border-gray-200 hover:border-blue-300 transition">
              <p class="font-semibold text-gray-900 capitalize text-sm">{{ formatDay(day) }}</p>
              <p v-if="hours.is_available" class="text-green-600 text-sm font-semibold mt-1">
                🕐 {{ hours.start }} - {{ hours.end }}
              </p>
              <p v-else class="text-gray-400 text-sm mt-1">
                No disponible
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  doctor: Object,
});

const formatDay = (day) => {
  const days = {
    monday: 'Lunes',
    tuesday: 'Martes',
    wednesday: 'Miércoles',
    thursday: 'Jueves',
    friday: 'Viernes',
    saturday: 'Sábado',
    sunday: 'Domingo',
  };
  return days[day] || day;
};
</script>
