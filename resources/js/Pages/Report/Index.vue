<template>
  <AppLayout :user="user">
    <div class="bg-gray-50">
        <div class="p-6">
          <!-- Breadcrumb -->
          <div class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
            <a href="/" class="text-blue-600 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Report OTD</span>
          </div>

          <!-- Report Card -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <!-- Card Header -->
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-semibold text-gray-900">Report OTD</h2>
            </div>

            <!-- Card Body -->
            <div class="p-6">
              <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Branch Filter (Fixed to BEKASI) -->
                <div class="grid grid-cols-12 gap-4 items-center">
                  <label class="col-span-2 text-sm font-medium text-gray-700">
                    Branch
                  </label>
                  <div class="col-span-10">
                    <input
                      type="text"
                      value="SCZ1 - BRANCH BEKASI"
                      disabled
                      class="w-full px-4 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-700 cursor-not-allowed"
                    />
                  </div>
                </div>

                <!-- Periode Filter -->
                <div class="grid grid-cols-12 gap-4 items-center">
                  <label class="col-span-2 text-sm font-medium text-gray-700">
                    Periode
                  </label>
                  <div class="col-span-10 flex items-center gap-3">
                    <div class="relative flex-1 max-w-xs">
                      <input
                        v-model="periode"
                        type="month"
                        class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                      />
                      <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </div>
                    </div>
                    <button
                      type="submit"
                      class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition-colors flex items-center gap-2 shadow-sm"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                      </svg>
                      Cari
                    </button>
                  </div>
                </div>
              </form>

              <!-- Result Section (akan tampil setelah submit) -->
              <div v-if="reportData" class="mt-8">
                <div class="border-t border-gray-200 pt-6">
                  <!-- Header dengan title dan buttons -->
                  <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      Data Report Kendaraan
                    </h3>
                    <div class="flex gap-2">
                      <button
                        type="button"
                        @click="handleCopy"
                        class="px-3 py-1.5 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded transition-colors"
                      >
                        Copy
                      </button>
                      <button
                        type="button"
                        @click="handleExportExcel"
                        class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded transition-colors"
                      >
                        Excel
                      </button>
                    </div>
                  </div>

                  <!-- Search Box -->
                  <div class="mb-4 flex justify-end">
                    <div class="relative">
                      <label class="text-sm text-gray-600 mr-2">Search:</label>
                      <input
                        v-model="searchQuery"
                        type="text"
                        class="px-3 py-1.5 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                        placeholder="Search..."
                      />
                    </div>
                  </div>
                  
                  <!-- Tabel Data Report Kendaraan -->
                  <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                      <thead class="bg-gray-50">
                        <tr>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            NO SPJ
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            NOPOL
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            KM
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            SCAN KELUAR_DC
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            KODE TOKO
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            JAM SAMPAI DI TOKO
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            KM TOKO
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-r border-gray-200">
                            JAM BERANGKAT KE TOKO
                          </th>
                          <th class="px-3 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            MASUK DC
                          </th>
                        </tr>
                      </thead>
                      <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Data dummy untuk tampilan -->
                        <tr v-if="filteredReportData.length === 0" class="hover:bg-gray-50">
                          <td colspan="9" class="px-3 py-8 text-center text-gray-500">
                            Tidak ada data untuk ditampilkan.
                          </td>
                        </tr>
                        <tr v-for="(item, index) in filteredReportData" :key="index" class="hover:bg-gray-50">
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200 font-medium">
                            {{ item.noSpj }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200">
                            {{ item.nopol }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200">
                            {{ item.km }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200 whitespace-nowrap">
                            {{ item.scanKeluarDc }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200">
                            {{ item.kodeToko }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200 whitespace-nowrap">
                            {{ item.jamSampaiToko }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200">
                            {{ item.kmToko }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 border-r border-gray-200 whitespace-nowrap">
                            {{ item.jamBerangkatToko }}
                          </td>
                          <td class="px-3 py-3 text-sm text-gray-900 whitespace-nowrap">
                            {{ item.masukDc }}
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- Pagination Info -->
                  <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                    <div>
                      Showing {{ reportData.items ? reportData.items.length : 0 }} entries
                    </div>
                    <div class="flex gap-2">
                      <!-- Pagination buttons bisa ditambahkan di sini -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  user: Object,
  branches: {
    type: Array,
    default: () => []
  },
  trips: {
    type: Array,
    default: () => []
  }
});

// Helper function to get current month in YYYY-MM format
const getCurrentMonth = () => {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, '0');
  return `${year}-${month}`;
};

const selectedBranch = ref('SCZ1'); // Fixed to BEKASI
const periode = ref(getCurrentMonth()); // Default bulan saat ini
const reportData = ref(null);
const searchQuery = ref('');

// Helper function to format datetime like "02-11-25 06:50:20 AM"
const formatDateTime = (dateString) => {
  if (!dateString) return '-';
  
  try {
    // Create date object and convert to local time (Asia/Jakarta)
    const date = new Date(dateString);
    
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = String(date.getFullYear()).slice(-2);
    
    let hours = date.getHours();
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    
    hours = hours % 12;
    hours = hours ? hours : 12; // 0 should be 12
    const hoursStr = String(hours).padStart(2, '0');
    
    return `${day}-${month}-${year} ${hoursStr}:${minutes}:${seconds} ${ampm}`;
  } catch (error) {
    console.error('Error formatting date:', dateString, error);
    return '-';
  }
};

// Filter trips berdasarkan periode yang dipilih
const filteredTripsByPeriode = computed(() => {
  if (!periode.value) {
    return props.trips; // Jika belum pilih periode, tampilkan semua
  }

  const [year, month] = periode.value.split('-');
  
  return props.trips.filter(trip => {
    if (!trip.scan_keluar_dc) return false;
    
    const tripDate = new Date(trip.scan_keluar_dc);
    const tripYear = tripDate.getFullYear();
    const tripMonth = String(tripDate.getMonth() + 1).padStart(2, '0');
    
    return tripYear === parseInt(year) && tripMonth === month;
  });
});

// Transform trips data untuk ditampilkan
const transformedTrips = computed(() => {
  let lastSpj = null;
  
  return filteredTripsByPeriode.value.map(trip => {
    // Cek apakah SPJ ini sama dengan SPJ sebelumnya
    const currentSpj = trip.no_spj || '-';
    const showSpj = currentSpj !== lastSpj;
    lastSpj = currentSpj;
    
    return {
      noSpj: showSpj ? currentSpj : '', // Tampilkan SPJ hanya jika berbeda dari sebelumnya
      userName: trip.user_name || '-', // Tampilkan nama user yang scan
      nopol: trip.nopol || '-',
      km: trip.km || '-',
      scanKeluarDc: formatDateTime(trip.scan_keluar_dc),
      kodeToko: trip.kode_toko || '-',
      jamSampaiToko: formatDateTime(trip.jam_sampai_toko),
      kmToko: trip.km_toko || '-',
      jamBerangkatToko: formatDateTime(trip.jam_berangkat_toko),
      masukDc: formatDateTime(trip.masuk_dc)
    };
  });
});

// Computed property untuk filter data berdasarkan search
const filteredReportData = computed(() => {
  if (!searchQuery.value) {
    return transformedTrips.value;
  }

  const query = searchQuery.value.toLowerCase();
  return transformedTrips.value.filter(item => {
    return Object.values(item).some(val => 
      String(val).toLowerCase().includes(query)
    );
  });
});

const handleSubmit = () => {
  if (!periode.value) {
    Swal.fire({
      icon: 'warning',
      title: 'Periode Belum Dipilih',
      text: 'Silakan pilih periode terlebih dahulu',
      confirmButtonColor: '#3b82f6'
    });
    return;
  }

  // Set reportData untuk menampilkan tabel
  reportData.value = {
    branch: selectedBranch.value,
    periode: periode.value,
    items: transformedTrips.value
  };
};

const handleCopy = () => {
  console.log('Copy table data');
  Swal.fire({
    icon: 'info',
    title: 'Fitur Segera Hadir',
    text: 'Fungsi Copy akan diimplementasikan',
    confirmButtonColor: '#3b82f6'
  });
  // Implementasi copy table ke clipboard
};

const handleExportExcel = () => {
  console.log('Export to Excel');
  // Implementasi export excel
  // window.location.href = '/report/export-excel?branch=' + selectedBranch.value + '&periode=' + periode.value;
  Swal.fire({
    icon: 'info',
    title: 'Fitur Segera Hadir',
    text: 'Export Excel akan diimplementasikan',
    confirmButtonColor: '#3b82f6'
  });
};

const handleExportPDF = () => {
  console.log('Export to PDF');
  // Implementasi export PDF
  Swal.fire({
    icon: 'info',
    title: 'Fitur Segera Hadir',
    text: 'Export PDF akan diimplementasikan',
    confirmButtonColor: '#3b82f6'
  });
};
</script>

<style scoped>
/* Custom styles untuk month picker */
input[type="month"]::-webkit-calendar-picker-indicator {
  opacity: 0;
  position: absolute;
  right: 0;
  width: 100%;
  height: 100%;
  cursor: pointer;
}
</style>
