<template>
  <AdminLayout :user="user">
    <div class="max-w-7xl mx-auto">
      <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Input Masuk DC</h2>
        <p class="text-sm text-gray-600 mt-1">Scan atau input NO SPJ untuk menandai kendaraan sudah kembali ke DC</p>
      </div>

      <!-- Search/Scan Section -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Cari NO SPJ <span class="text-red-500">*</span>
          </label>
          <div class="flex gap-3">
            <input
              v-model="searchSpj"
              type="text"
              placeholder="Masukkan NO SPJ atau scan barcode..."
              class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              @keyup.enter="handleSearch"
            />
            <button
              @click="handleSearch"
              class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium flex items-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              Cari
            </button>
          </div>
        </div>

        <!-- Result Section -->
        <div v-if="foundTrip" class="mt-6 border-t pt-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Kendaraan Ditemukan</h3>
          
          <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
              <div>
                <span class="font-medium text-gray-700">NO SPJ:</span>
                <span class="ml-2 text-gray-900">{{ foundTrip.no_spj }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">NO POLISI:</span>
                <span class="ml-2 text-gray-900">{{ foundTrip.nopol }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">KM Awal:</span>
                <span class="ml-2 text-gray-900">{{ foundTrip.km }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">Scan Keluar DC:</span>
                <span class="ml-2 text-gray-900">{{ formatDateTime(foundTrip.scan_keluar_dc) }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">Kode Toko:</span>
                <span class="ml-2 text-gray-900">{{ foundTrip.kode_toko || '-' }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">Jam Sampai Toko:</span>
                <span class="ml-2 text-gray-900">{{ formatDateTime(foundTrip.jam_sampai_toko) }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">KM Toko:</span>
                <span class="ml-2 text-gray-900">{{ foundTrip.km_toko || '-' }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-700">Jam Berangkat Toko:</span>
                <span class="ml-2 text-gray-900">{{ formatDateTime(foundTrip.jam_berangkat_toko) }}</span>
              </div>
            </div>

            <!-- Status Badge -->
            <div class="mt-4">
              <span 
                :class="[
                  'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium',
                  foundTrip.masuk_dc 
                    ? 'bg-green-100 text-green-800' 
                    : foundTrip.jam_berangkat_toko
                      ? 'bg-yellow-100 text-yellow-800'
                      : 'bg-gray-100 text-gray-800'
                ]"
              >
                {{ getStatusText(foundTrip) }}
              </span>
            </div>
          </div>

          <!-- Input Masuk DC Section -->
          <div v-if="!foundTrip.masuk_dc && foundTrip.jam_berangkat_toko" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="text-md font-semibold text-gray-800 mb-3">Input Waktu Masuk DC</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Tanggal
                </label>
                <input
                  v-model="masukDcTanggal"
                  type="date"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Waktu
                </label>
                <input
                  v-model="masukDcWaktu"
                  type="time"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
              </div>
            </div>

            <div class="flex justify-end">
              <button
                @click="handleMasukDc"
                class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors font-medium flex items-center gap-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Konfirmasi Masuk DC
              </button>
            </div>
          </div>

          <!-- Already Masuk DC -->
          <div v-else-if="foundTrip.masuk_dc" class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center gap-2 text-green-800">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="font-medium">Kendaraan sudah masuk DC pada {{ formatDateTime(foundTrip.masuk_dc) }}</span>
            </div>
          </div>

          <!-- Belum Out Unit -->
          <div v-else class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-center gap-2 text-yellow-800">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
              <span class="font-medium">Kendaraan belum melakukan scan Out Unit dari toko</span>
            </div>
          </div>
        </div>

        <!-- No Result -->
        <div v-if="searchAttempted && !foundTrip" class="mt-6 border-t pt-6">
          <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center gap-2 text-red-800">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="font-medium">Data tidak ditemukan dengan NO SPJ: {{ searchSpj }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Entries Table -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
          <h3 class="text-lg font-semibold text-gray-800">Kendaraan yang Sudah Masuk DC Hari Ini</h3>
          <p class="text-sm text-gray-600 mt-1">Total: {{ recentEntries.length }} kendaraan</p>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NO SPJ</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NO POLISI</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keluar DC</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Masuk DC</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-if="recentEntries.length === 0">
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                  Belum ada kendaraan yang masuk DC hari ini
                </td>
              </tr>
              <tr v-for="trip in recentEntries" :key="trip.id" class="hover:bg-gray-50">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ trip.displaySpj }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ trip.nopol }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.scan_keluar_dc) }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.masuk_dc) }}</td>
                <td class="px-4 py-3 text-sm">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Selesai
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
  user: Object,
  trips: {
    type: Array,
    default: () => []
  }
});

const searchSpj = ref('');
const foundTrip = ref(null);
const searchAttempted = ref(false);
const masukDcTanggal = ref('');
const masukDcWaktu = ref('');

// Get current date and time on mount
onMounted(() => {
  updateCurrentDateTime();
});

const updateCurrentDateTime = () => {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, '0');
  const day = String(now.getDate()).padStart(2, '0');
  masukDcTanggal.value = `${year}-${month}-${day}`;
  
  const hours = String(now.getHours()).padStart(2, '0');
  const minutes = String(now.getMinutes()).padStart(2, '0');
  masukDcWaktu.value = `${hours}:${minutes}`;
};

// Recent entries (today's masuk DC)
const recentEntries = computed(() => {
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  
  const filteredTrips = props.trips
    .filter(trip => {
      if (!trip.masuk_dc) return false;
      const masukDate = new Date(trip.masuk_dc);
      masukDate.setHours(0, 0, 0, 0);
      return masukDate.getTime() === today.getTime();
    })
    .sort((a, b) => {
      // Sort by no_spj first (ascending), then by masuk_dc (descending)
      if (a.no_spj !== b.no_spj) {
        return a.no_spj.localeCompare(b.no_spj);
      }
      return new Date(b.masuk_dc) - new Date(a.masuk_dc);
    });
  
  // Add grouping logic - show SPJ only once per group
  let lastSpj = null;
  return filteredTrips.map(trip => {
    const currentSpj = trip.no_spj;
    const showSpj = currentSpj !== lastSpj;
    lastSpj = currentSpj;
    
    return {
      ...trip,
      displaySpj: showSpj ? trip.no_spj : '' // Empty string if same as previous
    };
  });
});

const formatDateTime = (dateString) => {
  if (!dateString) return '-';
  
  try {
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    return `${day}/${month}/${year} ${hours}:${minutes}`;
  } catch (error) {
    return '-';
  }
};

const getStatusText = (trip) => {
  if (trip.masuk_dc) return 'Selesai';
  if (trip.jam_berangkat_toko) return 'Dalam Perjalanan ke DC';
  if (trip.jam_sampai_toko) return 'Di Toko';
  return 'Dalam Perjalanan ke Toko';
};

const handleSearch = () => {
  searchAttempted.value = true;
  
  if (!searchSpj.value.trim()) {
    foundTrip.value = null;
    return;
  }

  // Search with partial match
  const found = props.trips.find(trip => 
    trip.no_spj.toLowerCase().includes(searchSpj.value.toLowerCase())
  );

  foundTrip.value = found || null;
  
  if (found) {
    // Update datetime to current when trip is found
    updateCurrentDateTime();
  }
};

const handleMasukDc = () => {
  if (!masukDcTanggal.value || !masukDcWaktu.value) {
    Swal.fire({
      icon: 'error',
      title: 'Data Tidak Lengkap',
      text: 'Mohon isi tanggal dan waktu masuk DC',
      confirmButtonColor: '#3b82f6'
    });
    return;
  }

  const masukDcDateTime = `${masukDcTanggal.value} ${masukDcWaktu.value}:00`;

  router.put(`/admin/gudang/${foundTrip.value.id}`, {
    no_spj: foundTrip.value.no_spj,
    nopol: foundTrip.value.nopol,
    km: foundTrip.value.km,
    tanggal: new Date(foundTrip.value.scan_keluar_dc).toISOString().split('T')[0],
    jam: new Date(foundTrip.value.scan_keluar_dc).toTimeString().slice(0, 5),
    masuk_dc: masukDcDateTime
  }, {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: `Kendaraan ${foundTrip.value.no_spj} telah dikonfirmasi masuk DC`,
        confirmButtonColor: '#3b82f6'
      }).then(() => {
        searchSpj.value = '';
        foundTrip.value = null;
        searchAttempted.value = false;
        router.reload();
      });
    },
    onError: () => {
      Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: 'Terjadi kesalahan saat menyimpan data',
        confirmButtonColor: '#3b82f6'
      });
    }
  });
};
</script>
