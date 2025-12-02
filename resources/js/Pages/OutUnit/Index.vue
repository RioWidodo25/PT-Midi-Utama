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
            <Link 
              href="/"
              class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
              <span class="text-sm font-medium">Dashboard</span>
            </Link>
            
            <Link 
              href="/report" 
              class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span class="text-sm font-medium">REPORT</span>
            </Link>
            
            <Link 
              href="/tracking" 
              class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors"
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
      <main class="flex-1 p-8">
        <div class="max-w-2xl">
          <h2 class="text-2xl font-bold text-gray-800 mb-8">
            SCAN UNIT KENDARAAN DATANG KE TOKO
          </h2>

          <div class="bg-white rounded-lg shadow-md p-6">
            <!-- Scan Input Section -->
            <div class="mb-6">
              <label for="scanInput" class="block text-sm font-medium text-gray-700 mb-2">
                SCAN
              </label>
              <input
                id="scanInput"
                ref="scanInputRef"
                v-model="scanValue"
                type="text"
                placeholder="SCAN"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none text-lg"
                @keyup.enter="handleScan"
                autofocus
              />
            </div>

            <!-- Detail Form - Muncul setelah scan -->
            <div v-if="showDetailForm" class="space-y-4 mb-6">
              <!-- NO SPJ -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">NO SPJ</label>
                <input
                  v-model="formData.no_spj"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan No SPJ"
                />
              </div>

              <!-- KODE STORE -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">KODE STORE</label>
                <input
                  v-model="formData.kode_store"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan Kode Store"
                />
              </div>

              <!-- NAMA STORE -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">NAMA STORE</label>
                <input
                  v-model="formData.nama_store"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan Nama Store"
                />
              </div>

              <!-- NO LAMBUNG -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">NO LAMBUNG</label>
                <input
                  v-model="formData.no_lambung"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan No Lambung"
                />
              </div>

              <!-- NO POLISI -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">NO POLISI</label>
                <input
                  v-model="formData.no_polisi"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan No Polisi"
                />
              </div>

              <!-- TANGGAL -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">TANGGAL</label>
                <input
                  v-model="formData.tanggal"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan Tanggal"
                />
              </div>

              <!-- HARI -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">HARI</label>
                <input
                  v-model="formData.hari"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan Hari"
                />
              </div>

              <!-- JAM -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">JAM</label>
                <input
                  v-model="formData.jam"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan Jam"
                />
              </div>

              <!-- KM -->
              <div class="grid grid-cols-3 gap-4 items-center">
                <label class="text-sm font-medium text-gray-700">KM</label>
                <input
                  v-model="formData.km"
                  type="text"
                  class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none"
                  placeholder="Masukkan KM"
                />
              </div>
            </div>

            <!-- Action Button -->
            <div v-if="showDetailForm" class="flex">
              <button
                type="button"
                @click="handleSubmit"
                class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors shadow-md hover:shadow-lg flex items-center justify-center gap-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                Save
              </button>
            </div>

            <!-- Error Message -->
            <div v-if="errorMessage" class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
              <h3 class="font-semibold text-red-800 mb-2">Error!</h3>
              <p class="text-sm text-red-700">{{ errorMessage }}</p>
            </div>

            <!-- Success / Warning Modal -->
            <div v-if="successModalVisible" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
              <div class="bg-white rounded-lg shadow-xl w-80 p-6 text-center">
                <div class="flex flex-col items-center gap-4">
                  <div v-if="successModalType === 'success'" class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                  <div v-else class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86l-7 12A1 1 0 004.18 17h15.64a1 1 0 00.89-1.5l-7-12a1 1 0 00-1.78 0z" />
                    </svg>
                  </div>
                  <h3 class="text-lg font-semibold text-gray-800">{{ successModalType === 'success' ? 'Kendaraan Sudah Keluar Toko!' : successModalMessage }}</h3>
                  <div class="mt-2">
                    <button @click="closeSuccessModal" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">OK</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router, Link } from '@inertiajs/vue3';

const props = defineProps({
  user: Object,
});

const scanValue = ref('');
const showDetailForm = ref(false);
const errorMessage = ref('');
const successMessage = ref('');
// Success / warning modal state
const successModalVisible = ref(false);
const successModalType = ref('success'); // 'success' | 'warning'
const successModalMessage = ref('');
const scanInputRef = ref(null);

// Form data yang akan muncul setelah scan
const formData = ref({
  no_spj: '',
  kode_store: '',
  nama_store: '',
  no_lambung: '',
  no_polisi: '',
  tanggal: '',
  hari: '',
  jam: '',
  km: ''
});

onMounted(() => {
  // Auto focus pada input saat halaman dimuat
  if (scanInputRef.value) {
    scanInputRef.value.focus();
  }
});

const handleScan = () => {
  if (!scanValue.value.trim()) {
    errorMessage.value = 'Silakan scan barcode terlebih dahulu!';
    return;
  }

  // Reset messages
  errorMessage.value = '';
  successMessage.value = '';
  
  // Simulasi fetch data dari backend berdasarkan scan
  // Nanti akan diganti dengan API call ke backend
  fetchDataFromScan(scanValue.value);
};

const fetchDataFromScan = async (scanCode) => {
  try {
    const axios = window.axios;
    const response = await axios.post('/out-unit/scan', {
      scan_code: scanCode
    });

    const result = response.data;

    if (result.success) {
      // populate form with returned data
      const now = new Date();
      const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

      formData.value = {
        no_spj: result.data.no_spj,
        kode_store: result.data.kode_toko || '',
        nama_store: result.data.nama_toko || '',
        no_lambung: result.data.no_lambung || '',
        no_polisi: result.data.nopol || '',
        tanggal: now.toLocaleDateString('id-ID'),
        hari: days[now.getDay()],
        jam: now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }),
        km: result.data.km || ''
      };

      showDetailForm.value = true;
    } else {
      // show warning modal
      const msg = result.message || 'Data tidak ditemukan';
      successModalType.value = 'warning';
      successModalMessage.value = msg;
      successModalVisible.value = true;
    }
  } catch (err) {
    console.error('Fetch scan error', err);
    
    // Handle CSRF token mismatch - refresh page to get new token
    if (err.response && err.response.status === 419) {
      successModalType.value = 'warning';
      successModalMessage.value = 'Session expired. Halaman akan di-refresh untuk mendapatkan token baru...';
      successModalVisible.value = true;
      
      // Refresh page after 2 seconds
      setTimeout(() => {
        window.location.reload();
      }, 2000);
      return;
    }
    
    errorMessage.value = 'Terjadi kesalahan saat mengambil data scan';
  }
};

const handleSubmit = () => {
  // Validasi KM harus diisi
  if (!formData.value.km) {
    errorMessage.value = 'Silakan masukkan KM!';
    return;
  }

  // Reset error
  errorMessage.value = '';
  
  // Simulasi simpan data ke backend
  console.log('Saving data:', {
    scan_code: scanValue.value,
    ...formData.value
  });

  // Di sini Anda bisa menambahkan logic untuk:
  // 1. Kirim data ke backend
  // 2. Simpan ke database
  // 3. Update status
  
  // axios.post('/api/out-unit/save', {
  //   scan_code: scanValue.value,
  //   ...formData.value
  // }).then(response => {
  //   successMessage.value = 'Data berhasil disimpan!';
  //   // Reset form setelah 2 detik
  //   setTimeout(resetForm, 2000);
  // }).catch(error => {
  //   errorMessage.value = 'Gagal menyimpan data!';
  // });

  // Simulasi sukses: tampilkan modal sesuai permintaan UI
  successMessage.value = '';
  successModalType.value = 'success';
  successModalMessage.value = 'Kendaraan Sudah Keluar Toko!';
  successModalVisible.value = true;
};

const resetForm = () => {
  scanValue.value = '';
  showDetailForm.value = false;
  successMessage.value = '';
  errorMessage.value = '';
  formData.value = {
    no_spj: '',
    kode_store: '',
    nama_store: '',
    no_lambung: '',
    no_polisi: '',
    tanggal: '',
    hari: '',
    jam: '',
    km: ''
  };
  
  // Focus kembali ke input scan
  if (scanInputRef.value) {
    scanInputRef.value.focus();
  }
};

const closeSuccessModal = () => {
  successModalVisible.value = false;
  // setelah menutup modal, reset form
  resetForm();
};

const handleSignOut = () => {
  console.log('Sign Out clicked');
  // Implementasi logout
};
</script>

<style scoped>
/* Additional custom styles if needed */
input::placeholder {
  color: #9CA3AF;
}
</style>
