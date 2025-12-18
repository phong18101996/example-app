<template>
  <DashboardLayout>
    <h1 class="mb-4 text-2xl font-bold">Quản lý Task</h1>

    <!-- ACTION + FILTER -->
    <div class="flex flex-col mb-4" style="max-width: 50%;">
      <VaButton
        @click="openModal()"
        color="primary"
        class="mb-4"
        style="width: fit-content"
        v-can="'task.create'"
      >
        Tạo Task mới
      </VaButton>

      <VaInput v-model="filter" placeholder="Filter..." class="w-1/3" />
    </div>

    <!-- ROWS PER PAGE -->
    <div class="flex items-center mb-4" style="width:200px;float:right;">
      <VaSelect
        v-model="perPage"
        :options="[5, 10, 20, 50]"
        label="Tasks per page"
      />
    </div>

    <!-- KANBAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div
        v-for="col in columns"
        :key="col.status"
        class="p-4 rounded-lg bg-gray-100 shadow"
        :data-status="col.status"
      >
        <h2 class="text-xl font-semibold mb-3">{{ col.label }}</h2>

        <draggable
          :list="taskLists[col.status]"
          group="tasks"
          item-key="id"
          class="min-h-[200px]"
          v-bind="dragOptions"
          @end="onDragEnd"
        >
          <template #item="{ element }">
            <div
              class="p-3 mb-3 bg-white rounded shadow cursor-pointer hover:bg-gray-50"
              @click="openModalToEdit(element)"
            >
              <p class="font-bold mb-4">Task: {{ element.title }}</p>
              <p class="text-sm text-gray-500 mb-4">
                Dự án : {{ element.project_name }}
              </p>

              <span class="inline-block mt-2 px-2 py-1 text-xs rounded bg-blue-100">
                Trạng thái : {{ element.priority }}
              </span>
            </div>
          </template>
        </draggable>
      </div>
    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center mt-4 mb-4">
      <VaPagination class="justify-center"
        v-model="currentPage"
        :pages="Math.ceil(filteredTasks.length / perPage)"
      />
    </div>

    <!-- FORM MODAL -->
    <TaskForm
      v-model:show="modalOpen"
      :task="editedTask"
      @saved="onSavedTask"
      @close="resetModal"
      :project-options="projectOptions"
      :user-options="userOptions"
    />

    <!-- DELETE CONFIRM -->
    <VaModal
      :model-value="deleteIndex !== null"
      title="Confirm Delete"
      size="small"
      @ok="deleteTask"
      @cancel="closeDeleteModal"
    >
      Bạn có chắc muốn xóa task này không?
    </VaModal>
  </DashboardLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import axios from "@/src/plugins/axios";
import draggable from "vuedraggable";
import DashboardLayout from "@/src/layouts/DashboardLayout.vue";
import TaskForm from "@/components/tasks/TaskForm.vue";
import { useToast } from "vuestic-ui";

const { init } = useToast();

/* ================= DATA ================= */
const filter = ref("");

const currentPage = ref(1);
const perPage = ref(10);

const modalOpen = ref(false);
const editedTask = ref(null);
const deleteIndex = ref(null);

const projectOptions = ref([]);
const userOptions = ref([]);
const errors = ref({});

const allTasks = ref([]);

/* ================= DRAG ================= */
const dragOptions = {
  animation: 150,
  fallbackOnBody: true,
  swapThreshold: 0.65,
};

/* ================= KANBAN ================= */
const taskLists = reactive({
  todo: [],
  in_progress: [],
  done: [],
});

const columns = [
  { status: "todo", label: "To Do" },
  { status: "in_progress", label: "In Progress" },
  { status: "done", label: "Done" },
];

/* ================= FETCH ================= */
const loadDependencies = async () => {
  const [projectsRes, usersRes] = await Promise.all([
    axios.get("/api/projects"),
    axios.get("/api/users"),
  ]);

  projectOptions.value = projectsRes.data.map(p => ({
    text: p.name,
    value: p.id,
  }));

  userOptions.value = usersRes.data.map(u => ({
    text: u.name,
    value: u.id,
  }));
};

const fetchTasks = async () => {
  const res = await axios.get("/api/tasks");
  allTasks.value = res.data;
  applyTasks();
};

/* ================= FILTER ================= */
const filteredTasks = computed(() => {
  if (!filter.value) return allTasks.value;

  currentPage.value = 1;
  const search = filter.value.toLowerCase();

  return allTasks.value.filter(t =>
    [
      t.title,
      t.project_name,
      t.priority,
      t.assigned_name,
      t.status,
    ]
      .join(" ")
      .toLowerCase()
      .includes(search)
  );
});

/* ================= PAGINATION ================= */
const paginatedTasks = computed(() => {
  const start = (currentPage.value - 1) * perPage.value;
  return filteredTasks.value.slice(start, start + perPage.value);
});

/* ================= APPLY TO KANBAN ================= */
const applyTasks = () => {
  taskLists.todo = [];
  taskLists.in_progress = [];
  taskLists.done = [];

  paginatedTasks.value.forEach(t => {
    if (taskLists[t.status]) {
      taskLists[t.status].push(t);
    }
  });
};

/* ================= WATCH ================= */
import { watch } from "vue";
watch([filteredTasks, currentPage, perPage], applyTasks);

/* ================= CRUD ================= */
const updateTaskStatus = async (task, newStatus) => {
  try {
    await axios.put(`/api/tasks/${task.id}`, {
      ...task,
      status: newStatus,
    });
    task.status = newStatus;
    init({ message: "Cập nhật task thành công", color: "success" });
  } catch {
    init({ message: "Có lỗi xảy ra", color: "danger" });
  }
};

const onDragEnd = async (event) => {
  const newStatus = event.to.closest("[data-status]")?.dataset?.status;
  const movedTask = event.item.__draggable_context.element;

  if (newStatus && movedTask.status !== newStatus) {
    await updateTaskStatus(movedTask, newStatus);
  }
};

const openModal = () => {
  editedTask.value = null;
  modalOpen.value = true;
};

const openModalToEdit = (task) => {
  editedTask.value = { ...task };
  modalOpen.value = true;
};

const resetModal = () => {
  editedTask.value = null;
  modalOpen.value = false;
};

const closeDeleteModal = () => (deleteIndex.value = null);

const deleteTask = async () => {
  await axios.delete(`/api/tasks/${deleteIndex.value.id}`);
  allTasks.value = allTasks.value.filter(
    t => t.id !== deleteIndex.value.id
  );
  deleteIndex.value = null;
  applyTasks();
};

const onSavedTask = async () => {
  await fetchTasks();
};

/* ================= INIT ================= */
onMounted(async () => {
  await loadDependencies();
  await fetchTasks();
});
</script>

<style scoped>
.sortable-chosen {
  opacity: 0.6;
}
</style>
