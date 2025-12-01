<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
          <div class="text-2xl font-bold text-blue-600">💙</div>
          <div>
            <h1 class="text-xl font-bold text-gray-900">MedCitas Admin</h1>
            <p class="text-xs text-gray-500">Medicina Interna</p>
          </div>
        </div>
        <div class="flex items-center space-x-4">
          <div class="text-sm text-gray-600">
            <span class="font-semibold">{{ user.name }}</span>
          </div>
          <form @submit.prevent="logout" :action="route('logout')" method="POST">
            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 font-semibold py-2 px-4 rounded-lg transition text-sm">
              🚪 Salir
            </button>
          </form>
        </div>
      </div>
    </nav>

    <!-- Sidebar + Content -->
    <div class="flex h-[calc(100vh-73px)]">
      <!-- Sidebar -->
      <div class="w-64 bg-white border-r border-gray-200 p-6 overflow-y-auto">
        <div class="space-y-2">
          <Link :href="route('admin.dashboard')" class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
            📊 Dashboard
          </Link>
          <Link :href="route('admin.appointments.index')" class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
            📋 Citas
          </Link>
          <Link :href="route('admin.doctors.index')" class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium text-sm">
            👨‍⚕️ Doctores
          </Link>
        </div>
      </div>

      <!-- Main Content -->
      <div class="flex-1 overflow-y-auto">
        <!-- Page Header -->
        <div class="bg-white border-b border-gray-200 px-8 py-6">
          <div class="flex justify-between items-center">
            <div>
              <h2 class="text-2xl font-bold text-gray-900">{{ title }}</h2>
              <p class="text-gray-600 text-sm mt-1"><slot name="subtitle"></slot></p>
            </div>
            <slot name="header-action"></slot>
          </div>
        </div>

        <!-- Page Content -->
        <div class="px-8 py-8">
          <!-- Flash Messages -->
          <div v-if="$page.props.flash?.success" class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center">
            <span class="mr-3 text-xl">✓</span>
            <span>{{ $page.props.flash.success }}</span>
          </div>
          <div v-if="$page.props.flash?.error" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center">
            <span class="mr-3 text-xl">✗</span>
            <span>{{ $page.props.flash.error }}</span>
          </div>

          <slot></slot>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
  title: String,
});

const user = computed(() => usePage().props.auth.user);

const logout = () => {
  router.post(route('logout'));
};
</script>
