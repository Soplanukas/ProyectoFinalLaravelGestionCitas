<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Header -->
    <div class="bg-white shadow-sm">
      <div class="max-w-2xl mx-auto px-4 py-6">
        <Link :href="route('doctors.show', doctor.slug)" class="text-indigo-600 hover:text-indigo-800 font-semibold mb-4 inline-block">
          ← Volver
        </Link>
        <h1 class="text-3xl font-bold text-gray-900">Confirmar Cita Médica</h1>
      </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-12">
      <div class="bg-white rounded-lg shadow-md p-8">
        <!-- Summary -->
        <div class="mb-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
          <h2 class="font-bold text-gray-900 mb-4">Resumen de la Cita</h2>
          <div class="space-y-2 text-gray-700">
            <p><span class="font-semibold">Doctor:</span> {{ doctor.name }}</p>
            <p><span class="font-semibold">Especialidad:</span> {{ doctor.specialty }}</p>
            <p><span class="font-semibold">Fecha y Hora:</span> {{ formatDateTime(scheduled_at) }}</p>
          </div>
        </div>

        <!-- Form -->
        <form @submit.prevent="submitForm">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">
                Nombre Completo *
              </label>
              <input
                v-model="form.patient_name"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600"
                required
              />
              <p v-if="errors.patient_name" class="text-red-600 text-sm mt-1">{{ errors.patient_name }}</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">
                Correo Electrónico *
              </label>
              <input
                v-model="form.patient_email"
                type="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600"
                required
              />
              <p v-if="errors.patient_email" class="text-red-600 text-sm mt-1">{{ errors.patient_email }}</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">
                Teléfono
              </label>
              <input
                v-model="form.patient_phone"
                type="tel"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600"
              />
              <p v-if="errors.patient_phone" class="text-red-600 text-sm mt-1">{{ errors.patient_phone }}</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">
                Notas Adicionales
              </label>
              <textarea
                v-model="form.notes"
                rows="4"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600"
                placeholder="Información adicional sobre tu cita..."
              ></textarea>
              <p v-if="errors.notes" class="text-red-600 text-sm mt-1">{{ errors.notes }}</p>
            </div>

            <div v-if="errors.scheduled_at" class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
              {{ errors.scheduled_at }}
            </div>

            <div class="flex gap-4">
              <button
                type="submit"
                :disabled="loading"
                class="flex-1 bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 text-white font-semibold py-3 px-4 rounded-lg transition"
              >
                {{ loading ? 'Agendando...' : 'Confirmar Cita' }}
              </button>
              <Link :href="route('doctors.show', doctor.slug)" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-3 px-4 rounded-lg text-center transition">
                Cancelar
              </Link>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';

const props = defineProps({
  doctor: Object,
  scheduled_at: String,
});

const form = reactive({
  doctor_slug: props.doctor.slug,
  patient_name: '',
  patient_email: '',
  patient_phone: '',
  scheduled_at: props.scheduled_at,
  notes: '',
});

const errors = ref({});
const loading = ref(false);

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

const submitForm = () => {
  loading.value = true;
  errors.value = {};

  router.post(route('public.appointments.store'), form, {
    onSuccess: (response) => {
      // Appointment created successfully, redirect to show page
      const appointmentSlug = response.props.appointment?.slug;
      if (appointmentSlug) {
        router.get(route('public.appointments.show', appointmentSlug));
      }
    },
    onError: (errors) => {
      errors.value = errors;
    },
    onFinish: () => {
      loading.value = false;
    },
  });
};
</script>
