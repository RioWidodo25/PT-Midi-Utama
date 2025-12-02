<template>
  <div class="min-h-screen bg-gray-100 flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="px-4 py-3 flex items-center justify-between">
        <div class="flex items-center space-x-2">
          <img src="/logo.png" alt="Logo" class="w-10 h-10 rounded" />
          <h1 class="text-xl font-semibold text-gray-800">ON TIME DELIVERY</h1>
        </div>
        
        <div class="flex items-center space-x-4">
          <button @click="handleSignOut" class="text-gray-600 hover:text-gray-800 flex items-center space-x-1 transition-colors">
            <span class="text-sm font-medium">Sign Out</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
          </button>
        </div>
      </div>
    </header>

    <div class="flex flex-1 min-h-[calc(100vh-73px)]">
      <!-- Sidebar -->
      <aside class="w-64 bg-gray-800 text-white flex-shrink-0">
        <div class="p-4">
          <div class="flex items-center space-x-3 mb-6">
            <div class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center">
              <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-medium">{{ user?.name || 'User' }}</p>
            </div>
          </div>

          <nav class="space-y-1">
            <Link 
              href="/"
              :class="currentRoute === 'dashboard' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'"
              class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
              <span class="text-sm font-medium">Dashboard</span>
            </Link>
            
            <Link 
              href="/report"
              :class="currentRoute === 'report' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'"
              class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span class="text-sm font-medium">REPORT</span>
            </Link>
            
            <Link 
              href="/tracking"
              :class="currentRoute === 'tracking' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'"
              class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span class="text-sm font-medium">TRACKING</span>
            </Link>
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 overflow-auto">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';

defineProps({
  user: Object,
});

const page = usePage();
const currentRoute = computed(() => {
  const url = page.url;
  if (url === '/') return 'dashboard';
  if (url.startsWith('/report')) return 'report';
  if (url.startsWith('/tracking')) return 'tracking';
  if (url.startsWith('/out-unit')) return 'out-unit';
  return '';
});

const handleSignOut = () => {
  // Create a form and submit it to logout
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '/logout';
  
  const csrfToken = document.head.querySelector('meta[name="csrf-token"]');
  if (csrfToken) {
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken.content;
    form.appendChild(csrfInput);
  }
  
  document.body.appendChild(form);
  form.submit();
};
</script>
