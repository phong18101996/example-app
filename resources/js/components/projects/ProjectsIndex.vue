<template>
  <DashboardLayout>
    <h1 class="mb-4 text-2xl font-bold">Dự án</h1>

    <VaButton
      color="primary"
      class="mb-4"
      @click="openCreateProject"
      v-can="'project.create'"
    >
      + Tạo dự án
    </VaButton>

    <!-- FILTER -->
    <div class="grid md:grid-cols-2 gap-6 mb-6" style="max-width: 50%;">
      <VaInput v-model="filter" placeholder="Filter..." class="mr-4" />
      <VaSelect
        v-model="filterByFields"
        placeholder="Select filter fields"
        :options="columnsWithName"
        value-by="value"
        multiple
      />
    </div>

    <!-- ROWS PER PAGE -->
    <div class="flex items-center mb-4" style="width:200px;float:right;">
      <VaSelect
        v-model="perPage"
        :options="[5, 10, 20, 50]"
        label="Rows per page"
      />
    </div>

    <!-- TABLE -->
    <VaDataTable :items="paginatedProjects" :columns="columns">
      <template #cell(actions)="{ rowIndex, row }">
        <VaButton preset="plain" icon="eye" @click="openProject(row.id)" />
        <VaButton
          preset="plain"
          icon="edit"
          class="ml-2"
          @click="openEditProject(rowIndex)"
          v-can="'project.edit'"
        />
        <VaButton
          preset="plain"
          icon="delete"
          class="ml-2"
          color="danger"
          @click="openDeleteProject(rowIndex)"
          v-can="'project.delete'"
        />
      </template>
    </VaDataTable>

    <!-- PAGINATION -->
    <div class="flex justify-center mt-4 mb-4">
      <VaPagination class="justify-center"
        v-model="currentPage"
        :pages="Math.ceil(filteredProjects.length / perPage)"
      />
    </div>

    <!-- CREATE / EDIT MODAL -->
    <VaModal
      v-model="showProjectModal"
      title="Project"
      size="medium"
      @ok="saveProject"
    >
      <div class="flex flex-col gap-4">
        <VaInput
          v-model="form.name"
          label="Name"
          :error="!!errors.name"
          :error-messages="errors.name"
        />

        <VaTextarea
          v-model="form.description"
          label="Description"
          :error="!!errors.description"
          :error-messages="errors.description"
        />

        <VaSelect
          v-model="form.status"
          :options="statusOptions"
          label="Status"
          :error="!!errors.status"
          :error-messages="errors.status"
        />

        <VaInput
          type="date"
          v-model="form.started_at"
          label="Start date"
          :error="!!errors.started_at"
          :error-messages="errors.started_at"
        />

        <VaInput
          type="date"
          v-model="form.ended_at"
          label="End date"
          :error="!!errors.ended_at"
          :error-messages="errors.ended_at"
        />
      </div>
    </VaModal>

    <!-- DELETE CONFIRM -->
    <VaModal
      v-model="showDeleteConfirm"
      title="Delete project"
      size="small"
      @ok="deleteProject"
    >
      Bạn có muốn xóa dự án này không?
    </VaModal>

    <!-- DETAIL -->
    <ProjectDetail
      v-if="openedProjectId"
      :project-id="openedProjectId"
      @close="openedProjectId = null"
    />
  </DashboardLayout>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "@/src/plugins/axios";
import { useToast } from "vuestic-ui";

import DashboardLayout from "@/src/layouts/DashboardLayout.vue";
import ProjectDetail from "@/components/projects/ProjectsDetail.vue";

const { init } = useToast();

/* DATA */
const projects = ref([]);
const errors = ref({});

/* FILTER & PAGINATION */
const filter = ref("");
const filterByFields = ref([]);
const currentPage = ref(1);
const perPage = ref(10);

/* TABLE */
const columns = [
  { key: "id", label: "ID" },
  { key: "name", label: "Name" },
  { key: "status", label: "Status" },
  { key: "started_at", label: "Started" },
  { key: "ended_at", label: "Ended" },
  { key: "actions", label: "Actions", width: 160 },
];

const columnsWithName = [
  { value: "id", text: "ID" },
  { value: "name", text: "Name" },
  { value: "status", text: "Status" },
  { value: "started_at", text: "Started" },
  { value: "ended_at", text: "Ended" },
];

const statusOptions = ["planned", "active", "completed", "archived"];

/* MODAL */
const showProjectModal = ref(false);
const showDeleteConfirm = ref(false);
const editingIndex = ref(null);

const form = ref({
  id: null,
  name: "",
  description: "",
  status: "planned",
  started_at: null,
  ended_at: null,
});

const openedProjectId = ref(null);

/* FETCH */
const fetchProjects = async () => {
  const res = await axios.get("/api/projects");
  projects.value = res.data;
};

/* FILTER */
const filteredProjects = computed(() => {
  if (!filter.value) return projects.value;

  currentPage.value = 1;
  const search = filter.value.toLowerCase();

  return projects.value.filter(p => {
    const fields = filterByFields.value.length
      ? filterByFields.value
      : Object.keys(p);

    return fields.some(f =>
      String(p[f] || "").toLowerCase().includes(search)
    );
  });
});

/* PAGINATION */
const paginatedProjects = computed(() => {
  const start = (currentPage.value - 1) * perPage.value;
  return filteredProjects.value.slice(start, start + perPage.value);
});

/* CRUD */
const openCreateProject = () => {
  editingIndex.value = null;
  errors.value = {};
  form.value = {
    id: null,
    name: "",
    description: "",
    status: "planned",
    started_at: null,
    ended_at: null,
  };
  showProjectModal.value = true;
};

const openEditProject = (index) => {
  editingIndex.value = index;
  errors.value = {};
  form.value = { ...paginatedProjects.value[index] };
  showProjectModal.value = true;
};

const saveProject = async () => {
  errors.value = {};

  try {
    if (form.value.id) {
      const res = await axios.put(`/api/projects/${form.value.id}`, form.value);
      const idx = projects.value.findIndex(p => p.id === res.data.id);
      if (idx !== -1) projects.value[idx] = res.data;

      init({ message: "Cập nhật dự án thành công", color: "success" });
    } else {
      const res = await axios.post("/api/projects", form.value);
      projects.value.unshift(res.data);

      init({ message: "Tạo dự án thành công", color: "success" });
    }

    showProjectModal.value = false;
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors || {};
      init({ message: "Dữ liệu không hợp lệ", color: "danger" });
    } else {
      init({ message: "Có lỗi xảy ra", color: "danger" });
    }
  }
};

const openDeleteProject = (index) => {
  editingIndex.value = index;
  showDeleteConfirm.value = true;
};

const deleteProject = async () => {
  const project = paginatedProjects.value[editingIndex.value];
  await axios.delete(`/api/projects/${project.id}`);
  projects.value = projects.value.filter(p => p.id !== project.id);

  init({ message: "Đã xóa dự án", color: "success" });
  showDeleteConfirm.value = false;
};

const openProject = (id) => {
  openedProjectId.value = id;
};

onMounted(fetchProjects);
</script>
