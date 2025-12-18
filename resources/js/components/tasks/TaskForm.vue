<template>
  <VaModal
    :model-value="show"
    title="Task Form"
    size="small"
    @cancel="handleClose"
    @ok="save"
  >
    <div class="flex flex-col gap-4">
      <!-- Project -->
      <VaSelect
        v-model="taskData.project_id"
        :options="projectOptions"
        value-by="value"
        text-by="text"
        label="Project"
        placeholder="Select project"
        class="mb-3"
        :error="!!errors.project_id"
        :error-messages="errors.project_id"
      />

      <!-- Assigned To -->
      <VaSelect
        v-model="taskData.assigned_to"
        :options="userOptions"
        value-by="value"
        text-by="text"
        label="Assigned To"
        placeholder="Select user"
        class="mb-3"
        :error="!!errors.assigned_to"
        :error-messages="errors.assigned_to"
      />

      <!-- Title -->
      <VaInput
        v-model="taskData.title"
        label="Title"
        placeholder="Task title"
        class="mb-3"
        :error="!!errors.title"
        :error-messages="errors.title"
      />

      <!-- Description -->
      <VaTextarea
        v-model="taskData.description"
        label="Description"
        placeholder="Task description"
        class="mb-3"
        :error="!!errors.description"
        :error-messages="errors.description"
      />

      <!-- Status -->
      <VaSelect
        v-model="taskData.status"
        :options="statusOptions"
        value-by="value"
        text-by="text"
        label="Status"
        class="mb-3"
        :error="!!errors.status"
        :error-messages="errors.status"
      />

      <!-- Priority -->
      <VaSelect
        v-model="taskData.priority"
        :options="priorityOptions"
        value-by="value"
        text-by="text"
        label="Priority"
        class="mb-3"
        :error="!!errors.priority"
        :error-messages="errors.priority"
      />

      <!-- Due Date -->
      <VaInput
        v-model="taskData.due_date"
        type="date"
        label="Due Date"
        class="mb-3"
        :error="!!errors.due_date"
        :error-messages="errors.due_date"
      />
    </div>
  </VaModal>
</template>

<script setup>
import { ref, watch } from "vue";
import axios from "@/src/plugins/axios";
import { useToast } from "vuestic-ui";

const { init } = useToast();

/* PROPS */
const props = defineProps({
  task: {
    type: Object,
    default: null,
  },
  projectOptions: {
    type: Array,
    required: true,
  },
  userOptions: {
    type: Array,
    required: true,
  },
  show: {
    type: Boolean,
    required: true,
  },
});

const emit = defineEmits(["saved", "close"]);

/* OPTIONS */
const statusOptions = [
  { text: "To Do", value: "todo" },
  { text: "In Progress", value: "in_progress" },
  { text: "Done", value: "done" },
];

const priorityOptions = [
  { text: "Low", value: "low" },
  { text: "Medium", value: "medium" },
  { text: "High", value: "high" },
];

/* ERRORS */
const errors = ref({});

/* EMPTY FORM */
const emptyForm = () => ({
  project_id: null,
  assigned_to: null,
  title: "",
  description: "",
  status: "todo",
  priority: "medium",
  due_date: null,
});

/* FORM STATE */
const taskData = ref(emptyForm());

/* WATCH TASK (edit / create) */
watch(
  () => props.task,
  (task) => {
    if (task) {
      taskData.value = {
        project_id: task.project_id ?? null,
        assigned_to: task.assigned_to ?? null,
        title: task.title ?? "",
        description: task.description ?? "",
        status: task.status ?? "todo",
        priority: task.priority ?? "medium",
        due_date: task.due_date ?? null,
      };
    } else {
      taskData.value = emptyForm();
    }
    errors.value = {};
  },
  { immediate: true }
);

/* WATCH MODAL CLOSE → RESET FORM */
watch(
  () => props.show,
  (show) => {
    if (!show) {
      taskData.value = emptyForm();
      errors.value = {};
    }
  }
);

/* SAVE */
const save = async () => {
  errors.value = {};

  try {
    const payload = { ...taskData.value };
    if (!payload.assigned_to) payload.assigned_to = null;

    if (props.task?.id) {
      await axios.put(`/api/tasks/${props.task.id}`, payload);
      init({ message: "Cập nhật task thành công", color: "success" });
    } else {
      await axios.post("/api/tasks", payload);
      init({ message: "Tạo task thành công", color: "success" });
    }

    emit("saved");
    emit("close");
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors || {};
      init({ message: "Dữ liệu không hợp lệ", color: "danger" });
    } else {
      init({ message: "Có lỗi xảy ra", color: "danger" });
    }
  }
};

/* CLOSE */
const handleClose = () => {
  emit("close");
};
</script>
