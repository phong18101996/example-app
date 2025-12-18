<template>
  <DashboardLayout>
    <h1 class="mb-4 text-2xl font-bold">Quản lý Roles & Permissions</h1>

    <VaButton color="primary" @click="openCreateModal" class="mb-4" v-can="'manage roles'">
      + Thêm Role
    </VaButton>

    <!-- Per page -->
    <div class="flex items-center mb-6" style="width: 200px; float: inline-end;">
      <VaSelect v-model="perPage" :options="[5, 10, 20]" label="Rows per page" />
    </div>

    <!-- Table -->
    <VaDataTable :items="paginatedRoles" :columns="columns" class="roles-table">
      <template #cell(actions)="{ rowIndex }">
        <VaButton preset="plain" icon="edit" @click="openEditModal(rowIndex)" v-can="'manage roles'" />
        <VaButton preset="plain" icon="delete" color="danger" class="ml-3" @click="openDeleteModal(rowIndex)" v-can="'manage roles'" />
      </template>
    </VaDataTable>

    <!-- Pagination -->
    <VaPagination v-model="currentPage" :pages="totalPages" class="mt-4 mb-4 justify-center" />

    <!-- Create / Edit Modal -->
    <VaModal v-model="showModal" title="Role" size="medium" @ok="saveRole">
      <VaInput v-model="form.name" label="Role name" class="mt-4" :error="!!errors.name"
        :error-messages="errors.name" />

      <h3 class="text-lg mt-4 mb-2">Permissions</h3>

      <div class="grid grid-cols-2 gap-2">
        <VaCheckbox class="mb-2" v-for="p in permissions" :key="p.id" v-model="form.permissions" :array-value="p.name"
          :label="p.name" />
      </div>
    </VaModal>

    <!-- Delete -->
    <VaModal v-model="deleteModal" title="Xóa Role" @ok="deleteRole">
      Bạn có chắc muốn xóa role này không?
    </VaModal>
  </DashboardLayout>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from '@/src/plugins/axios'
import { useToast } from "vuestic-ui";
import DashboardLayout from "@/src/layouts/DashboardLayout.vue";

const { init: toast } = useToast();

const roles = ref([]);
const permissions = ref([]);

const showModal = ref(false);
const deleteModal = ref(false);
const deleteIndex = ref(null);

const currentPage = ref(1);
const perPage = ref(10);

const errors = ref({});

const form = ref({
  id: null,
  name: "",
  permissions: [],
});

const columns = [
  { key: "name", label: "Role", sortable: true },
  { key: "permissionsText", label: "Permissions" },
  { key: "actions", label: "Actions", width: 120 },
];

// FETCH
const fetchData = async () => {
  const res = await axios.get("/api/roles-permissions");
  roles.value = res.data.roles ?? [];
  permissions.value = res.data.permissions ?? [];
};

// FORMAT TABLE
const rolesForTable = computed(() =>
  roles.value.map(r => ({
    id: r.id,
    name: r.name,
    permissionsText: r.permissions?.map(p => p.name).join(", ") || "",
  }))
);

const paginatedRoles = computed(() => {
  const start = (currentPage.value - 1) * perPage.value;
  return rolesForTable.value.slice(start, start + perPage.value);
});

const totalPages = computed(() =>
  Math.ceil(roles.value.length / perPage.value)
);

// CREATE
const openCreateModal = () => {
  form.value = { id: null, name: "", permissions: [] };
  errors.value = {};
  showModal.value = true;
};

// EDIT 
const openEditModal = index => {
  const roleId = paginatedRoles.value[index].id;
  const role = roles.value.find(r => r.id === roleId);

  form.value = {
    id: role.id,
    name: role.name,
    permissions: role.permissions?.map(p => p.name) || [],
  };

  errors.value = {};
  showModal.value = true;
};

// SAVE
const saveRole = async () => {
  errors.value = {};

  try {
    if (form.value.id) {
      await axios.put(`/api/roles/${form.value.id}`, form.value);
      toast({ message: "Cập nhật role thành công", color: "success" });
    } else {
      await axios.post("/api/roles", form.value);
      toast({ message: "Tạo role thành công", color: "success" });
    }

    showModal.value = false;
    fetchData();
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors || {};
      toast({
        message: "Dữ liệu không hợp lệ",
        color: "danger",
      });
    } else {
      toast({
        message: "Có lỗi hệ thống xảy ra",
        color: "danger",
      });
      console.error(err);
    }
  }
};

// DELETE
const openDeleteModal = index => {
  deleteIndex.value = index;
  deleteModal.value = true;
};

const deleteRole = async () => {
  const roleId = paginatedRoles.value[deleteIndex.value].id;
  await axios.delete(`/api/roles/${roleId}`);

  toast({ message: "Xóa role thành công", color: "success" });

  deleteModal.value = false;
  fetchData();
};

onMounted(fetchData);
</script>
