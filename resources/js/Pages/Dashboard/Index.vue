<template>
  <AppLayout :user="user">
    <div class="p-8 pb-24">
      <div class="max-w-4xl mx-auto">
          <!-- Button Selection (Show when no scan mode active) -->
          <div v-if="!activeScanMode">
            <h2 class="text-2xl font-semibold text-gray-800 mb-8">
              Store Application Buttons On Time Delivery - OTD
            </h2>

            <div class="flex gap-6">
              <!-- In Unit Button -->
              <button 
                @click="handleInUnit"
                class="flex flex-col items-center justify-center w-32 h-32 bg-teal-500 hover:bg-teal-600 text-white rounded-lg shadow-lg transition-all hover:shadow-xl hover:scale-105"
              >
                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                <span class="text-sm font-medium">In Unit</span>
              </button>

              <!-- Out Unit Button -->
              <button 
                @click="handleOutUnit"
                class="flex flex-col items-center justify-center w-32 h-32 bg-green-500 hover:bg-green-600 text-white rounded-lg shadow-lg transition-all hover:shadow-xl hover:scale-105"
              >
                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="text-sm font-medium">Out Unit</span>
              </button>
            </div>
          </div>

          <!-- Scan Form (Show when scan mode is active) -->
          <div v-else class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-gray-800">
                {{ activeScanMode === 'in' ? 'SCAN UNIT KENDARAAN DATANG KE TOKO' : 'SCAN UNIT KENDARAAN KELUAR DARI TOKO' }}
              </h2>
              <button 
                @click="resetToButtons"
                class="text-gray-600 hover:text-gray-800 transition-colors"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <!-- Scan Input Section -->
            <div class="mb-6">
              <div class="flex gap-4">
                <div class="flex-1">
                  <input
                    v-model="scanCode"
                    @keyup.enter="handleScan"
                    type="text"
                    placeholder="Scan Kode Disini..."
                    :class="[
                      'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                      activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                    ]"
                    autofocus
                  />
                </div>
                <button
                  @click="handleScan"
                  :class="[
                    'px-6 py-3 text-white rounded-lg transition-colors font-medium',
                    activeScanMode === 'in' ? 'bg-teal-600 hover:bg-teal-700' : 'bg-green-600 hover:bg-green-700'
                  ]"
                >
                  Scan
                </button>
              </div>
            </div>

            <!-- Detail Form (shown after scan) -->
            <div v-if="showDetailForm" class="space-y-4">
              <!-- NO SPJ -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  NO SPJ
                </label>
                <input
                  v-model="formData.noSpj"
                  type="text"
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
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
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
                />
              </div>

              <!-- NAMA STORE -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  NAMA STORE
                </label>
                <input
                  v-model="formData.namaStore"
                  type="text"
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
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
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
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
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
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
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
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
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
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
                  :class="[
                    'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent',
                    activeScanMode === 'in' ? 'focus:ring-teal-500' : 'focus:ring-green-500'
                  ]"
                />
              </div>

              <!-- Submit Button -->
              <div class="flex justify-end mt-6">
                <button
                  @click="handleSubmit"
                  :class="[
                    'px-8 py-3 text-white rounded-lg transition-colors font-medium',
                    activeScanMode === 'in' ? 'bg-teal-600 hover:bg-teal-700' : 'bg-green-600 hover:bg-green-700'
                  ]"
                >
                  Simpan Data
                </button>
              </div>
            </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  user: Object,
});

const activeScanMode = ref(null); // 'in' or 'out' or null
const scanCode = ref('');
const showDetailForm = ref(false);
const formData = ref({
  noSpj: '',
  kodeStore: '',
  namaStore: '',
  noPolisi: '',
  tanggal: '',
  hari: '',
  jam: '',
  km: ''
});

const handleInUnit = () => {
  activeScanMode.value = 'in';
  resetForm();
};

const handleOutUnit = () => {
  activeScanMode.value = 'out';
  resetForm();
};

const handleScan = () => {
  if (scanCode.value.trim()) {
    fetchDataFromScan(scanCode.value);
    showDetailForm.value = true;
  }
};

const fetchDataFromScan = async (code) => {
  try {
    // Call API to get data from database using axios (already configured with CSRF token)
    const axios = window.axios;
    const response = await axios.post(`/${activeScanMode.value}-unit/scan`, {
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
        noPolisi: result.data.nopol,
        tanggal: getCurrentLocalDate(),
        hari: days[currentDate.getDay()],
        jam: currentDate.toTimeString().slice(0, 5),
        // For In Unit scans we want the KM to be entered manually by user
        km: activeScanMode.value === 'in' ? '' : (result.data.km || '')
      };
    } else {
      // show warning modal with server message when present
      const msg = result.message || ('Data tidak ditemukan dengan kode: ' + code);
      Swal.fire({
        icon: 'warning',
        title: 'Peringatan',
        text: msg,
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
  if (!formData.value.noSpj || !formData.value.kodeStore || !formData.value.noPolisi) {
    Swal.fire({
      icon: 'warning',
      title: 'Data Belum Lengkap',
      text: 'Please fill in all required fields',
      confirmButtonColor: '#3b82f6'
    });
    return;
  }

  const endpoint = activeScanMode.value === 'in' ? '/in-unit/store' : '/out-unit/store';
  
  router.post(endpoint, {
    scan_code: scanCode.value,
    ...formData.value
  }, {
    onSuccess: () => {
      // show success modal instead of classic alert
      // Use contextual title for Out Unit vs In Unit
      const title = activeScanMode.value === 'out' ? 'Kendaraan Sudah Keluar Toko!' : 'Proses Berhasil';
      Swal.fire({
        icon: 'success',
        title: title,
        text: 'Data berhasil disimpan!',
        confirmButtonColor: '#3b82f6'
      }).then(() => {
        resetToButtons();
      });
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

const resetForm = () => {
  scanCode.value = '';
  showDetailForm.value = false;
  formData.value = {
    noSpj: '',
    kodeStore: '',
    namaStore: '',
    noPolisi: '',
    tanggal: '',
    hari: '',
    jam: '',
    km: ''
  };
};

const resetToButtons = () => {
  activeScanMode.value = null;
  resetForm();
};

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

// Helper function to get current local date in YYYY-MM-DD format
const getCurrentLocalDate = () => {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, '0');
  const day = String(now.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
};

</script>

<style scoped>
/* Additional custom styles if needed */
</style>

