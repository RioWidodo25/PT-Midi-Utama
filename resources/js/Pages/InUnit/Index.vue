<template>
  <div class="min-h-screen bg-gray-100 flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <img src="/logo.svg" alt="Logo" class="w-10 h-10 rounded" />
          <h1 class="text-xl font-semibold text-gray-800">ON TIME DELIVERY</h1>
        </div>
        
        <div class="flex items-center space-x-4">
          <button class="text-gray-600 hover:text-gray-800 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
          <button class="text-gray-600 hover:text-gray-800 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <button class="text-gray-600 hover:text-gray-800 flex items-center space-x-1 transition-colors">
            <span class="text-sm font-medium">Sign Out</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
          </button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 p-8">
      <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            SCAN UNIT KENDARAAN DATANG KE TOKO
          </h2>

          <!-- Scan Input Section -->
          <div class="mb-6">
            <div class="flex gap-4">
              <div class="flex-1">
                <input
                  v-model="scanCode"
                  @keyup.enter="handleScan"
                  type="text"
                  placeholder="Scan Kode Disini..."
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                  autofocus
                />
              </div>
              <button
                @click="handleScan"
                class="px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium"
              >
                Scan
              </button>
            </div>
          </div>

          <!-- Detail Form (shown after scan) -->
          <div v-if="showDetailForm" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <!-- NO SPJ -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  NO SPJ
                </label>
                <input
                  v-model="formData.noSpj"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- KODE STORE -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  KODE STORE
                </label>
                <input
                  v-model="formData.kodeStore"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- NAMA STORE -->
              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  NAMA STORE
                </label>
                <input
                  v-model="formData.namaStore"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- NO LAMBUNG -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  NO LAMBUNG
                </label>
                <input
                  v-model="formData.noLambung"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- NO POLISI -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  NO POLISI
                </label>
                <input
                  v-model="formData.noPolisi"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- TANGGAL -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  TANGGAL
                </label>
                <input
                  v-model="formData.tanggal"
                  type="date"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- HARI -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  HARI
                </label>
                <input
                  v-model="formData.hari"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- JAM -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  JAM
                </label>
                <input
                  v-model="formData.jam"
                  type="time"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>

              <!-- KM -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  KM
                </label>
                <input
                  v-model="formData.km"
                  type="number"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                />
              </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end mt-6">
              <button
                @click="handleSubmit"
                class="px-8 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium"
              >
                Simpan Data
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const scanCode = ref('');
const showDetailForm = ref(false);
const formData = ref({
  noSpj: '',
  kodeStore: '',
  namaStore: '',
  noLambung: '',
  noPolisi: '',
  tanggal: '',
  hari: '',
  jam: '',
  km: ''
});

const handleScan = () => {
  if (scanCode.value.trim()) {
    // Simulate fetching data based on scan code
    fetchDataFromScan(scanCode.value);
    showDetailForm.value = true;
  }
};

const fetchDataFromScan = async (code) => {
  try {
    const axios = window.axios;
    const response = await axios.post('/in-unit/scan', {
      scan_code: code
    });

    const result = response.data;

    if (result.success) {
      const currentDate = new Date();
      const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      
      formData.value = {
        noSpj: result.data.no_spj,
        kodeStore: result.data.kode_toko || '',
        namaStore: result.data.nama_toko || '',
        noLambung: result.data.no_lambung || '',
        noPolisi: result.data.nopol,
        tanggal: currentDate.toISOString().split('T')[0],
        hari: days[currentDate.getDay()],
        jam: currentDate.toTimeString().slice(0, 5),
        km: result.data.km || ''
      };
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Data Tidak Ditemukan',
        text: result.message || 'Data tidak ditemukan dengan kode: ' + code,
        confirmButtonColor: '#3b82f6'
      });
      showDetailForm.value = false;
    }
  } catch (error) {
    console.error('Error fetching data:', error);
    
    // Handle CSRF token mismatch - refresh page to get new token
    if (error.response && error.response.status === 419) {
      Swal.fire({
        icon: 'warning',
        title: 'Session Expired',
        text: 'Session expired. Halaman akan di-refresh...',
        timer: 2000,
        timerProgressBar: true,
        showConfirmButton: false
      }).then(() => {
        window.location.reload();
      });
      return;
    }
    
    // Show better error message from server if available
    let errorMessage = 'Terjadi kesalahan saat mengambil data';
    if (error.response && error.response.data && error.response.data.message) {
      errorMessage = error.response.data.message;
    }
    
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: errorMessage,
      confirmButtonColor: '#3b82f6'
    });
    showDetailForm.value = false;
  }
};

const handleSubmit = () => {
  // Validate form
  if (!formData.value.noSpj || !formData.value.kodeStore) {
    Swal.fire({
      icon: 'warning',
      title: 'Data Belum Lengkap',
      text: 'Please fill in all required fields',
      confirmButtonColor: '#3b82f6'
    });
    return;
  }

  // Submit data to backend
  router.post('/in-unit/store', {
    scan_code: scanCode.value,
    ...formData.value
  }, {
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data berhasil disimpan!',
        confirmButtonColor: '#3b82f6'
      });
      // Reset form
      scanCode.value = '';
      showDetailForm.value = false;
      formData.value = {
        noSpj: '',
        kodeStore: '',
        namaStore: '',
        noLambung: '',
        noPolisi: '',
        tanggal: '',
        hari: '',
        jam: '',
        km: ''
      };
    },
    onError: (errors) => {
      console.error('Error:', errors);
      
      // Handle CSRF token mismatch (419 error)
      if (errors && errors.message && errors.message.includes('CSRF')) {
        Swal.fire({
          icon: 'warning',
          title: 'Session Expired',
          text: 'Session expired. Halaman akan di-refresh...',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false
        }).then(() => {
          window.location.reload();
        });
        return;
      }
      
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menyimpan',
        text: 'Terjadi kesalahan saat menyimpan data',
        confirmButtonColor: '#3b82f6'
      });
    }
  });
};
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
