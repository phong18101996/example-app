<template>
  <div class="fixed inset-0 bg-white p-6 overflow-auto z-50">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-bold">Project: {{ project?.name }}</h2>
      <VaButton @click="$emit('close')">Close</VaButton>
    </div>

    <p class="mb-4">{{ project?.description }}</p>

    <div class="flex justify-between items-center mb-2">
      <h3 class="text-lg">Tasks</h3>
      <VaButton color="primary" @click="openCreateTask">+ New Task</VaButton>
    </div>

    <VaDataTable :items="tasks" :columns="taskColumns">
      <template #cell(actions)="{ rowIndex }">
        <VaButton preset="plain" icon="edit" @click="openEditTask(rowIndex)" />
        <VaButton preset="plain" icon="delete" color="danger" class="ml-2" @click="openDeleteTask(rowIndex)"  />
      </template>
    </VaDataTable>

    <!-- CREATE / EDIT TASK -->
    <VaModal v-model="showTaskModal" title="Task" size="medium" @ok="saveTask">
      <VaInput
        v-model="taskForm.title"
        label="Title"
        :error="!!errors.title"
        :error-messages="errors.title"
      />

      <VaTextarea
        v-model="taskForm.description"
        label="Description"
        :error="!!errors.description"
        :error-messages="errors.description"
      />

      <VaSelect
        v-model="taskForm.status"
        :options="taskStatus"
        label="Status"
        :error="!!errors.status"
        :error-messages="errors.status"
      />

      <VaSelect
        v-model="taskForm.priority"
        :options="['low','medium','high']"
        label="Priority"
        :error="!!errors.priority"
        :error-messages="errors.priority"
      />

      <VaSelect
        v-model="taskForm.assignee_id"
        :options="userOptions"
        label="Assignee"
        :error="!!errors.assignee_id"
        :error-messages="errors.assignee_id"
      />

      <VaInput
        type="date"
        v-model="taskForm.due_date"
        label="Due date"
        :error="!!errors.due_date"
        :error-messages="errors.due_date"
      />
    </VaModal>

    <!-- DELETE -->
    <VaModal v-model="showDeleteTask" title="Delete Task" size="small" @ok="deleteTask">
      Xóa task này?
    </VaModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from '@/src/plugins/axios'
import { useToast } from "vuestic-ui";

const { init } = useToast();

const props = defineProps({ projectId: [String, Number] });

const project = ref(null);
const tasks = ref([]);
const errors = ref({});

const taskColumns = [
  { key: "id", label: "ID" },
  { key: "title", label: "Title" },
  { key: "status", label: "Status" },
  { key: "assignee", label: "Assignee" },
  { key: "due_date", label: "Due Date" },
  { key: "priority", label: "Priority" },
  { key: "actions", label: "Actions", width: 160 },
];

const taskStatus = ["todo", "in_progress", "done", "blocked"];
const userOptions = ref([]);

const showTaskModal = ref(false);
const showDeleteTask = ref(false);
const editingTaskIndex = ref(null);

const taskForm = ref({
  id: null,
  title: "",
  description: "",
  status: "todo",
  assignee_id: null,
  due_date: null,
  priority: "medium",
});

// FETCH
const fetchProject = async () => {
  const res = await axios.get(`/api/projects/${props.projectId}`);
  project.value = res.data;
};

const fetchTasks = async () => {
  const res = await axios.get(`/api/projects/${props.projectId}/tasks`);
  tasks.value = res.data.map(t => ({
    ...t,
    assignee: t.assignee ? t.assignee.name : "",
  }));
};

const fetchUsers = async () => {
  const res = await axios.get("/api/users");
  userOptions.value = res.data.map(u => ({ label: u.name, value: u.id }));
};

// MODAL
const openCreateTask = () => {
  editingTaskIndex.value = null;
  errors.value = {};
  taskForm.value = {
    id: null,
    title: "",
    description: "",
    status: "todo",
    assignee_id: null,
    due_date: null,
    priority: "medium",
  };
  showTaskModal.value = true;
};

const openEditTask = (index) => {
  editingTaskIndex.value = index;
  errors.value = {};
  const t = tasks.value[index];
  taskForm.value = {
    id: t.id,
    title: t.title,
    description: t.description,
    status: t.status,
    assignee_id: t.assignee_id,
    due_date: t.due_date,
    priority: t.priority,
  };
  showTaskModal.value = true;
};

// SAVE
const saveTask = async () => {
  errors.value = {};

  try {
    if (taskForm.value.id) {
      const res = await axios.put(`/api/tasks/${taskForm.value.id}`, taskForm.value);
      const idx = tasks.value.findIndex(t => t.id === res.data.id);
      if (idx !== -1) {
        tasks.value[idx] = { ...res.data, assignee: res.data.assignee?.name || "" };
      }
      init({ message: "Cập nhật task thành công", color: "success" });
    } else {
      const res = await axios.post(`/api/projects/${props.projectId}/tasks`, taskForm.value);
      tasks.value.unshift({ ...res.data, assignee: res.data.assignee?.name || "" });
      init({ message: "Tạo task thành công", color: "success" });
    }

    showTaskModal.value = false;
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors || {};
      init({ message: "Dữ liệu không hợp lệ", color: "danger" });
    } else {
      init({ message: "Có lỗi xảy ra", color: "danger" });
    }
  }
};

// DELETE
const openDeleteTask = (index) => {
  editingTaskIndex.value = index;
  showDeleteTask.value = true;
};

const deleteTask = async () => {
  const t = tasks.value[editingTaskIndex.value];
  await axios.delete(`/api/tasks/${t.id}`);
  tasks.value.splice(editingTaskIndex.value, 1);

  init({ message: "Đã xóa task", color: "success" });
  showDeleteTask.value = false;
};

onMounted(async () => {
  await fetchProject();
  await fetchTasks();
  await fetchUsers();
});
</script>
