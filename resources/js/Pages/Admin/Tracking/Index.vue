<template>
  <AdminLayout :user="user">
    <div class="max-w-5xl mx-auto">
      <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tracking Kendaraan</h2>
        <p class="text-sm text-gray-600 mt-1">Pantau perjalanan kendaraan dari DC hingga kembali ke DC</p>
      </div>

      <!-- Search Box -->
      <div class="mb-6">
        <div class="bg-white rounded-lg shadow-md p-4">
          <div class="flex gap-4">
            <div class="flex-1">
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Cari No SPJ..."
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
              />
            </div>
            <button
              @click="clearSearch"
              v-if="searchQuery"
              class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors font-medium"
            >
              Clear
            </button>
          </div>
        </div>
      </div>

      <!-- Tracking List -->
      <div class="space-y-6">
        <div v-if="filteredTrackingList.length === 0" class="bg-gray-50 rounded-lg p-8 text-center">
          <p class="text-gray-500">{{ searchQuery ? 'Tidak ada data yang cocok dengan pencarian' : 'Belum ada data kendaraan' }}</p>
        </div>

        <!-- Each SPJ Card -->
        <div v-for="item in filteredTrackingList" :key="item.no_spj" class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
          <!-- Card Header with Badge -->
          <div class="bg-white px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <div>
                <div class="inline-block bg-blue-600 text-white px-4 py-1 rounded-full text-sm font-semibold mb-2">
                  Rute / Tujuan Kendaraan
                </div>
                <h3 class="text-xl font-bold text-gray-900">SPJ {{ item.no_spj }}</h3>
              </div>
            </div>
          </div>

          <!-- Timeline Content -->
          <div class="px-6 py-6">
            <div class="relative">
              <!-- Vertical Line -->
              <div class="absolute left-[23px] top-0 bottom-0 w-1 bg-gradient-to-b from-blue-500 via-red-500 to-red-500"></div>
              
              <div class="space-y-0 flex flex-col-reverse">
                <!-- Start Point: SPJ Info -->
                <div class="flex gap-4 relative">
                  <div class="flex flex-col items-center z-10">
                    <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center text-white border-4 border-white shadow-md">
                      <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 pb-6">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                      <p class="font-bold text-gray-900 mb-2">SPJ /{{ item.no_spj }}</p>
                      <div class="space-y-1 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          <span>{{ formatDate(item.scan_keluar_dc) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          <span>{{ formatTime(item.scan_keluar_dc) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                          </svg>
                          <span>{{ item.km }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- DC OUT -->
                <div class="flex gap-4 relative">
                  <div class="flex flex-col items-center z-10">
                    <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center text-white border-4 border-white shadow-md">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 pb-6">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                      <p class="font-bold text-gray-900 mb-2">DC OUT</p>
                      <div class="space-y-1 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          <span>{{ formatDate(item.scan_keluar_dc) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          <span>{{ formatTime(item.scan_keluar_dc) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                          </svg>
                          <span>{{ item.km }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Timeline Events (Toko yang scan) -->
                <div v-for="(event, index) in item.timeline" :key="index" class="flex gap-4 relative">
                  <div class="flex flex-col items-center z-10">
                    <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center text-white border-4 border-white shadow-md">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 pb-6">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                      <p class="font-bold text-gray-900 mb-2">{{ event.kode_toko }} /{{ event.nama_toko }}</p>
                      <div class="space-y-1 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          <span>{{ formatDate(event.jam_sampai_toko) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          <span>{{ formatTime(event.jam_sampai_toko) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                          </svg>
                          <span>{{ event.km_toko || '-' }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- IN DC (if exists) -->
                <div v-if="item.masuk_dc" class="flex gap-4 relative">
                  <div class="flex flex-col items-center z-10">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white border-4 border-white shadow-md">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1 pb-6">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                      <p class="font-bold text-gray-900 mb-2">IN DC</p>
                      <div class="space-y-1 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          <span>{{ formatDate(item.masuk_dc) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          <span>{{ formatTime(item.masuk_dc) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                          </svg>
                          <span>-</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Status Badge -->
                <div class="flex gap-4 relative">
                  <div class="flex flex-col items-center z-10">
                    <div class="w-12 h-12 rounded-full bg-yellow-500 flex items-center justify-center text-white border-4 border-white shadow-md">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                    </div>
                  </div>
                  <div class="flex-1">
                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                      <p class="font-bold text-gray-900 mb-1">STATUS TERAKHIR KENDARAAN</p>
                      <div class="flex items-center gap-2 text-sm text-gray-700">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>{{ item.status === 'Selesai' ? 'UNIT SUDAH KEMBALI KE DC' : 'UNIT KELUAR TOKO' }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  user: Object,
  trackingList: {
    type: Array,
    default: () => []
  }
});

const searchQuery = ref('');

const filteredTrackingList = computed(() => {
  if (!searchQuery.value) {
    return props.trackingList;
  }
  
  return props.trackingList.filter(item => 
    item.no_spj.toLowerCase().includes(searchQuery.value.toLowerCase())
  );
});

const clearSearch = () => {
  searchQuery.value = '';
};

const formatDate = (dateString) => {
  if (!dateString) return '-';
  
  try {
    const date = new Date(dateString);
    const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
    const months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
    
    const dayName = days[date.getDay()];
    const day = String(date.getDate()).padStart(2, '0');
    const month = months[date.getMonth()];
    const year = String(date.getFullYear()).slice(-2);
    
    return `${dayName} ${day}-${month}-${year}`;
  } catch (error) {
    return '-';
  }
};

const formatTime = (dateString) => {
  if (!dateString) return '-';
  
  try {
    const date = new Date(dateString);
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    
    return `${hours}:${minutes}:${seconds} AM`;
  } catch (error) {
    return '-';
  }
};
</script>

