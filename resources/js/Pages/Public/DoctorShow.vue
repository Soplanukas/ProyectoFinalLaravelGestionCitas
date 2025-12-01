<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Header -->
    <div class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 py-6">
        <Link :href="route('doctors.index')" class="text-indigo-600 hover:text-indigo-800 font-semibold mb-4 inline-block">
          ← Volver a médicos
        </Link>
        <h1 class="text-3xl font-bold text-gray-900">{{ doctor.name }}</h1>
        <p class="text-gray-600 mt-2">{{ doctor.specialty }}</p>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-12">
      <!-- Doctor Info -->
      <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Perfil del Doctor</h2>
        <p class="text-gray-700 mb-4">{{ doctor.bio }}</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <span class="font-semibold text-gray-900">Email:</span>
            <p class="text-gray-600">{{ doctor.email }}</p>
          </div>
          <div v-if="doctor.phone">
            <span class="font-semibold text-gray-900">Teléfono:</span>
            <p class="text-gray-600">{{ doctor.phone }}</p>
          </div>
        </div>
      </div>

      <!-- Calendar Schedule -->
      <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Selecciona Fecha y Hora</h2>
        
        <!-- Calendar Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <!-- Calendar -->
          <div class="lg:col-span-1">
            <div class="border rounded-lg p-4">
              <div class="flex items-center justify-between mb-4">
                <button @click="previousMonth" class="p-2 hover:bg-gray-100 rounded">
                  <span class="text-lg">←</span>
                </button>
                <h3 class="text-lg font-semibold text-gray-900">
                  {{ monthYear }}
                </h3>
                <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded">
                  <span class="text-lg">→</span>
                </button>
              </div>

              <!-- Days of week header -->
              <div class="grid grid-cols-7 gap-2 mb-2">
                <div v-for="day in ['Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa', 'Do']" :key="day" class="text-center text-xs font-semibold text-gray-600">
                  {{ day }}
                </div>
              </div>

              <!-- Calendar days -->
              <div class="grid grid-cols-7 gap-2">
                <div v-for="day in calendarDays" :key="day.date" 
                  @click="day.available && selectDate(day.date)"
                  :class="{
                    'bg-gray-100 text-gray-400 cursor-not-allowed': !day.available,
                    'bg-indigo-600 text-white font-semibold cursor-pointer hover:bg-indigo-700': day.selected,
                    'bg-green-50 text-green-700 cursor-pointer hover:bg-green-100 border border-green-300': day.available && !day.selected,
                    'bg-gray-50 text-gray-400 cursor-not-allowed': !day.inMonth,
                  }"
                  class="p-2 text-center rounded text-sm transition">
                  {{ day.dayNum }}
                </div>
              </div>
            </div>
          </div>

          <!-- Time slots for selected date -->
          <div class="lg:col-span-2">
            <div class="border rounded-lg p-4">
              <div v-if="selectedDate">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                  Horarios disponibles para {{ formatDateLong(selectedDate) }}
                </h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                  <button
                    v-for="time in getTimeSlotsForDate(selectedDate)"
                    :key="time"
                    @click="bookAppointment(selectedDate, time)"
                    class="px-4 py-3 rounded font-semibold text-white bg-green-500 hover:bg-green-600 transition shadow-sm hover:shadow-md"
                  >
                    {{ time }}
                  </button>
                </div>

                <div v-if="getTimeSlotsForDate(selectedDate).length === 0" class="text-center py-8">
                  <p class="text-gray-600">No hay horarios disponibles para esta fecha.</p>
                </div>
              </div>
              <div v-else class="text-center py-12">
                <p class="text-gray-500 text-lg">Selecciona una fecha en el calendario para ver horarios disponibles</p>
              </div>
            </div>
          </div>
        </div>

        <div v-if="Object.keys(available_dates).length === 0" class="text-center py-12">
          <p class="text-gray-600 text-lg">No hay horarios disponibles en las próximas semanas.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
  doctor: Object,
  available_dates: Object,
});

const currentDate = ref(new Date());
const selectedDate = ref(null);

const monthYear = computed(() => {
  const options = { month: 'long', year: 'numeric' };
  return currentDate.value.toLocaleDateString('es-ES', options);
});

const calendarDays = computed(() => {
  const year = currentDate.value.getFullYear();
  const month = currentDate.value.getMonth();
  
  const firstDay = new Date(year, month, 1);
  const lastDay = new Date(year, month + 1, 0);
  const prevLastDay = new Date(year, month, 0);
  
  const firstDayOfWeek = firstDay.getDay() === 0 ? 6 : firstDay.getDay() - 1;
  const lastDateOfMonth = lastDay.getDate();
  const lastDayOfPrevMonth = prevLastDay.getDate();
  
  const days = [];
  
  // Previous month days
  for (let i = firstDayOfWeek; i > 0; i--) {
    days.push({
      dayNum: lastDayOfPrevMonth - i + 1,
      date: null,
      inMonth: false,
      available: false,
      selected: false,
    });
  }
  
  // Current month days
  for (let i = 1; i <= lastDateOfMonth; i++) {
    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
    const isAvailable = dateStr in props.available_dates;
    const isSelected = selectedDate.value === dateStr;
    
    days.push({
      dayNum: i,
      date: dateStr,
      inMonth: true,
      available: isAvailable,
      selected: isSelected,
    });
  }
  
  // Next month days
  const remainingDays = 42 - days.length;
  for (let i = 1; i <= remainingDays; i++) {
    days.push({
      dayNum: i,
      date: null,
      inMonth: false,
      available: false,
      selected: false,
    });
  }
  
  return days;
});

const previousMonth = () => {
  currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() - 1, 1);
};

const nextMonth = () => {
  currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() + 1, 1);
};

const selectDate = (date) => {
  selectedDate.value = date;
};

const formatDate = (dateStr) => {
  const date = new Date(dateStr);
  const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
  return date.toLocaleDateString('es-ES', options);
};

const formatDateLong = (dateStr) => {
  const date = new Date(dateStr);
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  return date.toLocaleDateString('es-ES', options);
};

const getTimeSlotsForDate = (date) => {
  return props.available_dates[date] || [];
};

const bookAppointment = (date, time) => {
  const startTime = `${date} ${time}`;
  router.get(route('public.appointments.create', {
    doctor: props.doctor.slug,
    start: startTime,
  }));
};
</script>
