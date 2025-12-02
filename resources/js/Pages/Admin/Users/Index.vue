<template>
  <AdminLayout :user="user">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-2xl font-bold text-gray-800">Kelola User</h2>
          <p class="text-sm text-gray-600 mt-1">Tambah, edit, atau hapus akun user</p>
        </div>
        <button
          @click="openAddModal"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>Tambah User</span>
        </button>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="userItem in users" :key="userItem.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ userItem.nik }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ userItem.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ userItem.email }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  :class="[
                    'px-2 py-1 text-xs font-semibold rounded-full',
                    userItem.role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800'
                  ]"
                >
                  {{ userItem.role === 'admin' ? 'Admin' : 'User' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                <button
                  @click="openEditModal(userItem)"
                  class="text-blue-600 hover:text-blue-800 font-medium"
                >
                  Edit
                </button>
                <button
                  @click="confirmDelete(userItem)"
                  :disabled="userItem.id === user.id"
                  :class="[
                    'font-medium',
                    userItem.id === user.id 
                      ? 'text-gray-400 cursor-not-allowed' 
                      : 'text-red-600 hover:text-red-800'
                  ]"
                >
                  Hapus
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
          {{ isEditMode ? 'Edit User' : 'Tambah User Baru' }}
        </h3>
        
        <form @submit.prevent="submitForm" class="space-y-4">
          <!-- NIK -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
            <input
              v-model="form.nik"
              type="text"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Masukkan NIK"
            />
            <p v-if="errors.nik" class="text-red-600 text-xs mt-1">{{ errors.nik }}</p>
          </div>

          <!-- Nama -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Masukkan nama lengkap"
            />
            <p v-if="errors.name" class="text-red-600 text-xs mt-1">{{ errors.name }}</p>
          </div>

          <!-- PIN -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              PIN (6 digit) {{ isEditMode ? '- Kosongkan jika tidak ingin mengubah' : '' }}
            </label>
            <input
              v-model="form.pin"
              type="password"
              maxlength="6"
              :required="!isEditMode"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Masukkan PIN 6 digit"
            />
            <p v-if="errors.pin" class="text-red-600 text-xs mt-1">{{ errors.pin }}</p>
          </div>

          <!-- Role -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
            <select
              v-model="form.role"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
            <p v-if="errors.role" class="text-red-600 text-xs mt-1">{{ errors.role }}</p>
          </div>

          <!-- Buttons -->
          <div class="flex space-x-3 pt-4">
            <button
              type="button"
              @click="closeModal"
              class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors"
            >
              Batal
            </button>
            <button
              type="submit"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
            >
              {{ isEditMode ? 'Update' : 'Tambah' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Konfirmasi Hapus</h3>
        <p class="text-gray-600 mb-6">
          Apakah Anda yakin ingin menghapus user <strong>{{ userToDelete?.name }}</strong>?
          Tindakan ini tidak dapat dibatalkan.
        </p>
        
        <div class="flex space-x-3">
          <button
            @click="showDeleteModal = false"
            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors"
          >
            Batal
          </button>
          <button
            @click="deleteUser"
            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
          >
            Hapus
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  users: Array,
  user: Object,
});

const showModal = ref(false);
const isEditMode = ref(false);
const showDeleteModal = ref(false);
const userToDelete = ref(null);
const errors = ref({});

const form = ref({
  id: null,
  nik: '',
  name: '',
  pin: '',
  role: 'user',
});

const openAddModal = () => {
  isEditMode.value = false;
  form.value = {
    id: null,
    nik: '',
    name: '',
    pin: '',
    role: 'user',
  };
  errors.value = {};
  showModal.value = true;
};

const openEditModal = (userItem) => {
  isEditMode.value = true;
  form.value = {
    id: userItem.id,
    nik: userItem.nik,
    name: userItem.name,
    pin: '',
    role: userItem.role,
  };
  errors.value = {};
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  form.value = {
    id: null,
    nik: '',
    name: '',
    pin: '',
    role: 'user',
  };
  errors.value = {};
};

const submitForm = () => {
  errors.value = {};
  
  if (isEditMode.value) {
    router.put(`/admin/users/${form.value.id}`, form.value, {
      onSuccess: () => {
        closeModal();
        router.reload();
      },
      onError: (err) => {
        errors.value = err;
      },
    });
  } else {
    router.post('/admin/users', form.value, {
      onSuccess: () => {
        closeModal();
        router.reload();
      },
      onError: (err) => {
        errors.value = err;
      },
    });
  }
};

const confirmDelete = (userItem) => {
  userToDelete.value = userItem;
  showDeleteModal.value = true;
};

const deleteUser = () => {
  router.delete(`/admin/users/${userToDelete.value.id}`, {
    onSuccess: () => {
      showDeleteModal.value = false;
      userToDelete.value = null;
      router.reload();
    },
  });
};
</script>
