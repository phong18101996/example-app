<template>
  <!-- -------------------- NEW PROJECT MODAL -------------------- -->
  <BaseModal v-if="showProject" @close="showProject = false">
    <template #title>New Project</template>

    <div class="row">
      <div class="col-lg-12">
        <div class="form-group mb-3">
          <label class="h5">Project Name*</label>
          <input type="text" class="form-control" v-model="project.name" placeholder="Project Name">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Categories *</label>
          <select class="form-control" v-model="project.category">
            <option>Category</option>
            <option>Android</option>
            <option>IOS</option>
            <option>Ui/Ux Design</option>
            <option>Development</option>
          </select>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Due Dates*</label>
          <input type="date" class="form-control" v-model="project.due">
        </div>
      </div>

      <div class="col-lg-12">
        <div class="form-group mb-3">
          <label class="h5">Assign Members*</label>
          <input type="text" class="form-control" v-model="project.assign">
        </div>
      </div>

      <div class="col-lg-12">
        <div class="d-flex flex-wrap align-items-ceter justify-content-center mt-2">
          <div class="btn btn-primary mr-3" @click="saveProject">Save</div>
          <div class="btn btn-primary" @click="showProject = false">Cancel</div>
        </div>
      </div>
    </div>
  </BaseModal>

  <!-- -------------------- NEW TASK MODAL -------------------- -->
  <BaseModal v-if="showTask" @close="showTask = false" size="lg">
    <template #title>New Task</template>

    <div class="row">
      <div class="col-lg-12">
        <div class="form-group mb-3">
          <label class="h5">Task Name</label>
          <input type="text" class="form-control" v-model="task.name" placeholder="Enter task Name">
        </div>
      </div>

      <div class="col-lg-4">
        <div class="form-group mb-3">
          <label class="h5">Assigned to</label>
          <select class="form-control" v-model="task.assigned">
            <option>Memebers</option>
            <option>Kianna Septimus</option>
            <option>Jaxson Herwitz</option>
            <option>Ryan Schleifer</option>
          </select>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="form-group mb-3">
          <label class="h5">Due Dates*</label>
          <input type="date" class="form-control" v-model="task.due">
        </div>
      </div>

      <div class="col-lg-4">
        <div class="form-group mb-3">
          <label class="h5">Category</label>
          <select class="form-control" v-model="task.category">
            <option>Design</option>
            <option>Android</option>
            <option>IOS</option>
            <option>Ui/Ux Design</option>
            <option>Development</option>
          </select>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="form-group mb-3">
          <label class="h5">Description</label>
          <textarea class="form-control" rows="2" v-model="task.desc"></textarea>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="form-group mb-0">
          <label class="h5">Attachments</label>
          <input type="file" class="custom-file-input" @change="taskFileUpload">
        </div>
      </div>

      <div class="col-lg-12">
        <div class="d-flex flex-wrap align-items-ceter justify-content-center mt-4">
          <div class="btn btn-primary mr-3" @click="saveTask">Save</div>
          <div class="btn btn-primary" @click="showTask = false">Cancel</div>
        </div>
      </div>
    </div>
  </BaseModal>

  <!-- -------------------- NEW USER MODAL -------------------- -->
  <BaseModal v-if="showUser" @close="showUser = false" size="lg">
    <template #title>New User</template>

    <div class="row">
      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Upload Profile Picture</label>
          <input type="file" class="custom-file-input" @change="userFileUpload">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Full Name</label>
          <input type="text" class="form-control" v-model="user.name">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Phone Number</label>
          <input type="text" class="form-control" v-model="user.phone">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Email</label>
          <input type="text" class="form-control" v-model="user.email">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Type</label>
          <select class="form-control" v-model="user.type">
            <option>Type</option>
            <option>Trainee</option>
            <option>Employee</option>
          </select>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Role</label>
          <select class="form-control" v-model="user.role">
            <option>Role</option>
            <option>Designer</option>
            <option>Developer</option>
            <option>Manager</option>
            <option>BDE</option>
            <option>SEO</option>
          </select>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="d-flex flex-wrap align-items-ceter justify-content-center mt-2">
          <div class="btn btn-primary mr-3" @click="saveUser">Save</div>
          <div class="btn btn-primary" @click="showUser = false">Cancel</div>
        </div>
      </div>
    </div>
  </BaseModal>

  <!-- -------------------- CREATE TASK MODAL -------------------- -->
  <BaseModal v-if="showCreate" @close="showCreate = false" size="lg">
    <template #title>New Task</template>

    <div class="row">
      <div class="col-lg-12">
        <div class="form-group mb-3">
          <label class="h5">Task Name</label>
          <input type="text" class="form-control" v-model="create.name">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Assigned to</label>
          <select class="form-control" v-model="create.assigned">
            <option>Memebers</option>
            <option>Kianna Septimus</option>
            <option>Jaxson Herwitz</option>
            <option>Ryan Schleifer</option>
          </select>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-group mb-3">
          <label class="h5">Project Name</label>
          <select class="form-control" v-model="create.project">
            <option>Enter your project Name</option>
            <option>Ui/Ux Design</option>
            <option>Dashboard Templates</option>
            <option>Wordpress Themes</option>
          </select>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="form-group mb-3">
          <label class="h5">Description</label>
          <textarea class="form-control" rows="2" v-model="create.desc"></textarea>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="form-group mb-0">
          <label class="h5">Attachments</label>
          <input type="file" class="custom-file-input" @change="createFileUpload">
        </div>
      </div>

      <div class="col-lg-12">
        <div class="d-flex flex-wrap align-items-ceter justify-content-center mt-4">
          <div class="btn btn-primary mr-3" @click="saveCreate">Save</div>
          <div class="btn btn-primary" @click="showCreate = false">Cancel</div>
        </div>
      </div>
    </div>
  </BaseModal>
</template>

<script setup>
import { ref } from "vue";
import BaseModal from "./BaseModal.vue";

const showProject = ref(false);
const showTask = ref(false);
const showUser = ref(false);
const showCreate = ref(false);

// Data models
const project = ref({});
const task = ref({});
const user = ref({});
const create = ref({});

// Save handlers
const saveProject = () => showProject.value = false;
const saveTask = () => showTask.value = false;
const saveUser = () => showUser.value = false;
const saveCreate = () => showCreate.value = false;

// Upload handlers
const taskFileUpload = () => {};
const userFileUpload = () => {};
const createFileUpload = () => {};
</script>
