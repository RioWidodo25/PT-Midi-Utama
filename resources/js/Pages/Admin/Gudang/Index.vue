<template>
  <AdminLayout :user="user">
    <div class="max-w-7xl mx-auto">
      <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kelola Data Kendaraan SPJ</h2>
        <p class="text-sm text-gray-600 mt-1">Input dan kelola data kendaraan yang keluar dari gudang</p>
      </div>

      <!-- Form Input Section -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="mb-6">
          <h3 class="text-lg font-semibold text-gray-800">
            Tambah Data Kendaraan Baru
          </h3>
        </div>

        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- NO SPJ -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                NO SPJ <span class="text-red-500">*</span>
              </label>
              <input
                v-model="formData.noSpj"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Contoh: MU-001_G2500323"
              />
            </div>

            <!-- NO POLISI -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                NO POLISI <span class="text-red-500">*</span>
              </label>
              <input
                v-model="formData.noPolisi"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Contoh: B 9342 BXV"
              />
            </div>

            <!-- KM -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                KM <span class="text-red-500">*</span>
              </label>
              <input
                v-model="formData.km"
                type="number"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Contoh: 66788"
              />
            </div>

            <!-- TANGGAL -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                TANGGAL <span class="text-red-500">*</span>
              </label>
              <input
                v-model="formData.tanggal"
                type="date"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>

            <!-- JAM -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                JAM SCAN KELUAR DC <span class="text-red-500">*</span>
              </label>
              <input
                v-model="formData.jam"
                type="time"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end gap-3 pt-4">
            <button
              type="submit"
              class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium"
            >
              Simpan Data
            </button>
          </div>
        </form>
      </div>

      <!-- Data Table Section -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-lg font-semibold text-gray-800">Data Kendaraan</h3>
            <p class="text-sm text-gray-600 mt-1">Total: {{ trips.length }} kendaraan</p>
          </div>
          
          <div class="flex items-center space-x-3">
            <!-- Search Box -->
            <div class="w-64">
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Cari NO SPJ atau NO POLISI..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
              />
            </div>
            
            <!-- Reset Button -->
            <button
              @click="confirmReset"
              class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              <span>Reset Semua Data</span>
            </button>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO SPJ</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO POLISI</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KM</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scan Keluar DC</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Toko</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Sampai Di Toko</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KM Toko</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Berangkat Ke Toko</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Masuk DC</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-if="filteredTrips.length === 0">
                <td colspan="11" class="px-4 py-8 text-center text-gray-500">
                  {{ searchQuery ? 'Tidak ada data yang sesuai dengan pencarian' : 'Belum ada data kendaraan' }}
                </td>
              </tr>
              <tr v-for="(trip, index) in filteredTrips" :key="trip.id" class="hover:bg-gray-50">
                <td class="px-4 py-3 text-sm text-gray-900">{{ index + 1 }}</td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ trip.displaySpj }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ trip.nopol }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ trip.km }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.scan_keluar_dc) }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ trip.kode_toko || '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.jam_sampai_toko) }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ trip.km_toko || '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.jam_berangkat_toko) }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.masuk_dc) }}</td>
                <td class="px-4 py-3 text-sm">
                  <span v-if="trip.masuk_dc" class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                    Selesai
                  </span>
                  <span v-else class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                    Perjalanan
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
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
  user: Object,
  trips: Array,
});

const searchQuery = ref('');

// Initialize with current date and time
const getCurrentDateTime = () => {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, '0');
  const day = String(now.getDate()).padStart(2, '0');
  const hours = String(now.getHours()).padStart(2, '0');
  const minutes = String(now.getMinutes()).padStart(2, '0');
  
  return {
    tanggal: `${year}-${month}-${day}`,
    jam: `${hours}:${minutes}`
  };
};

const formData = ref({
  noSpj: '',
  noPolisi: '',
  km: '',
  ...getCurrentDateTime()
});

const filteredTrips = computed(() => {
  let trips = props.trips;
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    trips = trips.filter(trip => 
      trip.no_spj.toLowerCase().includes(query) ||
      trip.nopol.toLowerCase().includes(query)
    );
  }
  
  // Group by NO SPJ and show only first row per SPJ group OR rows with KODE TOKO
  const spjGroups = {};
  trips.forEach(trip => {
    if (!spjGroups[trip.no_spj]) {
      spjGroups[trip.no_spj] = [];
    }
    spjGroups[trip.no_spj].push(trip);
  });
  
  // Build final list: for each SPJ, show master record OR user records
  const finalTrips = [];
  Object.keys(spjGroups).forEach(spj => {
    const group = spjGroups[spj];
    // Filter: only show rows that have kode_toko (user scanned data)
    const userRecords = group.filter(t => t.kode_toko !== null && t.kode_toko !== '');
    
    if (userRecords.length > 0) {
      // If there are user records, show them
      finalTrips.push(...userRecords);
    } else {
      // If no user records yet, show the master record (SPJ baru dari admin)
      finalTrips.push(group[0]);
    }
  });
  
  // Add grouping logic - track last SPJ to show only once
  let lastSpj = null;
  return finalTrips.map(trip => {
    const currentSpj = trip.no_spj;
    const showSpj = currentSpj !== lastSpj;
    lastSpj = currentSpj;
    
    return {
      ...trip,
      displaySpj: showSpj ? trip.no_spj : '' // Empty string if same as previous
    };
  });
});

const formatDateTime = (datetime) => {
  if (!datetime) return '-';
  const date = new Date(datetime);
  return date.toLocaleString('id-ID', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const handleSubmit = () => {
  // Create new trip
  router.post('/admin/gudang', {
    no_spj: formData.value.noSpj,
    nopol: formData.value.noPolisi,
    km: formData.value.km,
    tanggal: formData.value.tanggal,
    jam: formData.value.jam
  }, {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Data Berhasil Disimpan!',
        text: 'Kendaraan telah ditambahkan ke database',
        confirmButtonColor: '#3b82f6'
      });
      resetForm();
    },
    onError: () => {
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menyimpan Data',
        text: 'NO SPJ mungkin sudah terdaftar atau ada kesalahan lain',
        confirmButtonColor: '#3b82f6'
      });
    }
  });
};

const resetForm = () => {
  formData.value = {
    noSpj: '',
    noPolisi: '',
    km: '',
    ...getCurrentDateTime()
  };
};

const confirmReset = () => {
  Swal.fire({
    icon: 'warning',
    title: 'Reset Semua Data?',
    text: 'Apakah Anda yakin ingin menghapus SEMUA data SPJ? Tindakan ini tidak dapat dibatalkan!',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      handleReset();
    }
  });
};

const handleReset = () => {
  router.post('/admin/gudang/reset', {}, {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Data Berhasil Direset!',
        text: 'Semua data SPJ telah dihapus',
        confirmButtonColor: '#3b82f6'
      });
    },
    onError: () => {
      Swal.fire({
        icon: 'error',
        title: 'Gagal Reset Data',
        text: 'Terjadi kesalahan saat menghapus data',
        confirmButtonColor: '#3b82f6'
      });
    }
  });
};
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
