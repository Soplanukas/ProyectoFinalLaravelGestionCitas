<template>
  <AdminLayout :title="'Editar: ' + doctor.name">
    <template #subtitle>Modifica la información del médico</template>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Form -->
      <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
          <form @submit.prevent="submitForm">
            <div class="space-y-6">
              <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">
                  Nombre Completo *
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  placeholder="Dr. Juan Pérez"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                  required
                />
                <p v-if="errors.name" class="text-red-600 text-sm mt-1">{{ errors.name }}</p>
              </div>

              <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">
                  Email *
                </label>
                <input
                  v-model="form.email"
                  type="email"
                  placeholder="doctor@example.com"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                  required
                />
                <p v-if="errors.email" class="text-red-600 text-sm mt-1">{{ errors.email }}</p>
              </div>

              <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">
                  Teléfono
                </label>
                <input
                  v-model="form.phone"
                  type="tel"
                  placeholder="+34 123 456 789"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                />
                <p v-if="errors.phone" class="text-red-600 text-sm mt-1">{{ errors.phone }}</p>
              </div>

              <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">
                  Biografía
                </label>
                <textarea
                  v-model="form.bio"
                  rows="5"
                  placeholder="Breve biografía profesional del médico..."
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 resize-none"
                ></textarea>
                <p v-if="errors.bio" class="text-red-600 text-sm mt-1">{{ errors.bio }}</p>
              </div>

              <div class="flex items-center gap-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <input
                  v-model="form.is_active"
                  type="checkbox"
                  id="is_active"
                  class="w-4 h-4 text-blue-600 rounded border-gray-300"
                />
                <label for="is_active" class="text-sm font-semibold text-gray-900">
                  ✓ Médico Activo (disponible para citas)
                </label>
              </div>

              <div class="flex gap-4 pt-4">
                <button
                  type="submit"
                  :disabled="loading"
                  class="flex-1 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold py-2 px-4 rounded-lg transition"
                >
                  {{ loading ? '⏳ Guardando...' : '✓ Guardar Cambios' }}
                </button>
                <Link :href="route('admin.doctors.show', doctor.id)" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-2 px-4 rounded-lg text-center transition">
                  Cancelar
                </Link>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Info Panel -->
      <div class="bg-indigo-50 rounded-lg shadow-sm border border-indigo-200 p-6 h-fit">
        <h3 class="text-lg font-bold text-gray-900 mb-4">👨‍⚕️ Médico Actual</h3>
        <div class="space-y-3 text-sm">
          <div>
            <p class="font-semibold text-gray-600">Nombre</p>
            <p class="text-gray-900">{{ doctor.name }}</p>
          </div>
          <div>
            <p class="font-semibold text-gray-600">Email</p>
            <p class="text-gray-900 break-all">{{ doctor.email }}</p>
          </div>
          <div v-if="doctor.phone">
            <p class="font-semibold text-gray-600">Teléfono</p>
            <p class="text-gray-900">{{ doctor.phone }}</p>
          </div>
          <div class="mt-4 pt-4 border-t border-indigo-200">
            <p class="font-semibold text-gray-600">Estado</p>
            <p v-if="doctor.is_active" class="text-green-600 font-semibold">✓ Activo</p>
            <p v-else class="text-gray-600">Inactivo</p>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  doctor: Object,
});

const form = useForm({
  name: props.doctor.name,
  email: props.doctor.email,
  phone: props.doctor.phone,
  bio: props.doctor.bio,
  is_active: props.doctor.is_active,
});

const errors = ref({});
const loading = ref(false);

const submitForm = () => {
  loading.value = true;
  form.patch(route('admin.doctors.update', props.doctor.id), {
    onError: (error) => {
      errors.value = error;
      loading.value = false;
    },
  });
};
</script>
