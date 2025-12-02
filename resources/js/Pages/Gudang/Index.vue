<template>
  <div class="min-h-screen bg-gray-100 flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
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

    <div class="flex min-h-[calc(100vh-73px)]">
      <!-- Sidebar -->
      <aside class="w-64 bg-gray-800 text-white">
        <div class="p-4">
          <div class="flex items-center space-x-3 mb-6">
            <div class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center">
              <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-medium">{{ user.name }}</p>
            </div>
          </div>

          <nav class="space-y-1">
            <a 
              href="/" 
              class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
              <span class="text-sm font-medium">Dashboard</span>
            </a>

            <a 
              href="/gudang" 
              class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-blue-600 text-white"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
              <span class="text-sm font-medium">GUDANG</span>
            </a>
            
            <a 
              href="/report" 
              class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span class="text-sm font-medium">REPORT</span>
            </a>
            
            <a 
              href="#" 
              class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span class="text-sm font-medium">TRACKING</span>
              <svg class="w-4 h-4 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 p-8 pb-24">
        <div class="max-w-7xl mx-auto">
          <!-- Form Input Section -->
          <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-gray-800">
                INPUT DATA KENDARAAN KELUAR GUDANG
              </h2>
            </div>

            <!-- Scan Input Section -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Scan NO SPJ (Opsional - untuk cek duplikasi)
              </label>
              <div class="flex gap-4">
                <div class="flex-1">
                  <input
                    v-model="scanCode"
                    @keyup.enter="handleScan"
                    type="text"
                    placeholder="Scan atau ketik NO SPJ..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  />
                </div>
                <button
                  @click="handleScan"
                  class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium"
                >
                  Cek
                </button>
              </div>
              <p v-if="scanMessage" :class="['text-sm mt-2', scanMessageType === 'error' ? 'text-red-600' : 'text-green-600']">
                {{ scanMessage }}
              </p>
            </div>

            <!-- Detail Form -->
            <div class="space-y-4">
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
                  JAM KELUAR GUDANG <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="formData.jam"
                  type="time"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
              </div>

              <!-- Submit Button -->
              <div class="flex justify-end mt-6">
                <button
                  @click="handleSubmit"
                  class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium"
                >
                  Simpan Data
                </button>
              </div>
            </div>
          </div>

          <!-- Data Table Section -->
          <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-xl font-bold text-gray-800">
                DATA KENDARAAN AKTIF
              </h2>
              <span class="text-sm text-gray-600">Total: {{ trips.length }} kendaraan</span>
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
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keluar Gudang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Toko</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Toko</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-if="trips.length === 0">
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                      Belum ada data kendaraan
                    </td>
                  </tr>
                  <tr v-for="(trip, index) in trips" :key="trip.id" class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-900">{{ index + 1 }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ trip.no_spj }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ trip.nopol }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ trip.km }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ formatDateTime(trip.scan_keluar_dc) }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ trip.kode_toko || '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-900">{{ trip.nama_toko || '-' }}</td>
                    <td class="px-4 py-3 text-sm">
                      <span v-if="trip.jam_berangkat_toko" class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        Selesai
                      </span>
                      <span v-else-if="trip.jam_sampai_toko" class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                        Di Toko
                      </span>
                      <span v-else class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        Dalam Perjalanan
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Success Modal -->
  <div v-if="successModalVisible" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-lg shadow-xl w-80 p-6 text-center">
      <div class="flex flex-col items-center gap-4">
        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
          <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800">Data Berhasil Disimpan!</h3>
        <p class="text-sm text-gray-600">Kendaraan telah keluar dari gudang</p>
        <div class="mt-2">
          <button @click="closeSuccessModal" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">OK</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const props = defineProps({
  user: Object,
  trips: Array,
});

const scanCode = ref('');
const scanMessage = ref('');
const scanMessageType = ref(''); // 'error' or 'success'
const formData = ref({
  noSpj: '',
  noPolisi: '',
  km: '',
  tanggal: '',
  jam: ''
});

const successModalVisible = ref(false);

const formatDateTime = (datetime) => {
  if (!datetime) return '-';
  const date = new Date(datetime);
  return date.toLocaleString('id-ID', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  });
};

onMounted(() => {
  // Set default values to current date and time
  const now = new Date();
  formData.value.tanggal = now.toISOString().split('T')[0];
  formData.value.jam = now.toTimeString().slice(0, 5);
});

const handleScan = async () => {
  if (!scanCode.value.trim()) {
    scanMessage.value = 'Masukkan NO SPJ terlebih dahulu';
    scanMessageType.value = 'error';
    return;
  }

  try {
    const response = await fetch('/gudang/scan', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({ scan_code: scanCode.value })
    });

    const result = await response.json();

    if (result.exists) {
      scanMessage.value = 'NO SPJ sudah terdaftar! Silakan gunakan nomor lain.';
      scanMessageType.value = 'error';
      formData.value.noSpj = '';
    } else {
      scanMessage.value = 'NO SPJ tersedia, dapat digunakan.';
      scanMessageType.value = 'success';
      formData.value.noSpj = scanCode.value;
    }
  } catch (error) {
    console.error('Error checking scan:', error);
    scanMessage.value = 'Terjadi kesalahan saat mengecek data';
    scanMessageType.value = 'error';
  }
};

const handleSubmit = () => {
  // Validate required fields
  if (!formData.value.noSpj || !formData.value.noPolisi || !formData.value.km || !formData.value.tanggal || !formData.value.jam) {
    Swal.fire({
      icon: 'warning',
      title: 'Data Belum Lengkap',
      text: 'Mohon lengkapi semua field yang wajib diisi (*)',
      confirmButtonColor: '#3b82f6'
    });
    return;
  }

  router.post('/gudang', {
    no_spj: formData.value.noSpj,
    nopol: formData.value.noPolisi,
    km: formData.value.km,
    tanggal: formData.value.tanggal,
    jam: formData.value.jam
  }, {
    onSuccess: () => {
      successModalVisible.value = true;
    },
    onError: (errors) => {
      console.error('Error:', errors);
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menyimpan Data',
        text: 'Terjadi kesalahan saat menyimpan data: ' + JSON.stringify(errors),
        confirmButtonColor: '#3b82f6'
      });
    }
  });
};

const closeSuccessModal = () => {
  successModalVisible.value = false;
  // Reset form
  scanCode.value = '';
  scanMessage.value = '';
  formData.value = {
    noSpj: '',
    noPolisi: '',
    km: '',
    tanggal: new Date().toISOString().split('T')[0],
    jam: new Date().toTimeString().slice(0, 5)
  };
};

const handleSignOut = () => {
  console.log('Sign Out clicked');
};
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
