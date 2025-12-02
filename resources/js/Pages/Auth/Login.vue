<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md overflow-hidden">
      <!-- Blue Header -->
      <div class="bg-blue-600 h-2"></div>
      
      <!-- Content -->
      <div class="p-8">
        <!-- Logo/Title -->
        <div class="text-center mb-8">
          <h1 class="text-3xl font-bold text-gray-800">OTD</h1>
          <p class="text-sm text-gray-600 mt-1">On Time Delivery</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="submit">
          <!-- NIK Input -->
          <div class="mb-6">
            <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
              NIK
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <input
                id="nik"
                v-model="form.nik"
                type="text"
                class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan NIK"
                required
              />
            </div>
            <div v-if="form.errors.nik" class="text-red-600 text-sm mt-1">
              {{ form.errors.nik }}
            </div>
          </div>

          <!-- PIN Input -->
          <div class="mb-6">
            <label for="pin" class="block text-sm font-medium text-gray-700 mb-2">
              PIN
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <input
                id="pin"
                v-model="form.pin"
                type="password"
                maxlength="6"
                class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan PIN (6 digit)"
                required
              />
            </div>
            <div v-if="form.errors.pin" class="text-red-600 text-sm mt-1">
              {{ form.errors.pin }}
            </div>
          </div>

          <!-- Error Message -->
          <div v-if="form.errors.auth" class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ form.errors.auth }}
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            :disabled="form.processing"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="form.processing">Loading...</span>
            <span v-else>Login</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  nik: '',
  pin: '',
})

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('pin'),
  })
}
</script>
