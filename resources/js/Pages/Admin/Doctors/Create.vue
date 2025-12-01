<template>
  <AdminLayout title="Crear Médico">
    <template #subtitle>Agrega un nuevo médico al sistema</template>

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
                  {{ loading ? '⏳ Creando...' : '✓ Crear Médico' }}
                </button>
                <Link :href="route('admin.doctors.index')" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-2 px-4 rounded-lg text-center transition">
                  Cancelar
                </Link>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Help Panel -->
      <div class="bg-blue-50 rounded-lg shadow-sm border border-blue-200 p-6 h-fit">
        <h3 class="text-lg font-bold text-gray-900 mb-4">📋 Requerimientos</h3>
        <ul class="space-y-3 text-sm text-gray-700">
          <li class="flex items-start gap-2">
            <span class="text-blue-600 font-bold mt-0.5">•</span>
            <span><strong>Nombre:</strong> Nombre completo del médico</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-blue-600 font-bold mt-0.5">•</span>
            <span><strong>Email:</strong> Correo único en el sistema</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-blue-600 font-bold mt-0.5">•</span>
            <span><strong>Teléfono:</strong> Opcional, para contacto</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-blue-600 font-bold mt-0.5">•</span>
            <span><strong>Estado:</strong> Activo para permitir citas</span>
          </li>
        </ul>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const form = reactive({
  name: '',
  email: '',
  phone: '',
  bio: '',
  is_active: true,
});

const errors = ref({});
const loading = ref(false);

const submitForm = () => {
  loading.value = true;
  errors.value = {};

  router.post(route('admin.doctors.store'), form, {
    onError: (error) => {
      errors.value = error;
      loading.value = false;
    },
  });
};
</script>
