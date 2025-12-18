<template>
  <nav id="sidebar" class="iq-sidebar sidebar-wrapper sidebar-default">
    <div class="iq-sidebar-logo sidebar-header d-flex align-items-center justify-content-center iq-sidebar-menu">
      <div class="iq-sidebar-logo d-flex align-items-center p-0 gap-2">
        <a href="/dashboard" class="header-logo">
          <img :src="'/assets/images/logo.png'" class="img-fluid rounded-normal light-logo" alt="logo" />
          <h5 class="logo-title ml-3">Admin</h5>
        </a>
      </div>
      <div class="iq-menu-bt-sidebar ml-0">
        <button class="iq-menu-toggle" @click="$emit('toggleSidebar')">
          <i class="las la-bars wrapper-menu"></i>
        </button>
      </div>
    </div>

    <div class="sidebar-content" data-scrollbar="true" tabindex="1">
      <ul id="iq-sidebar-toggle" class="side-menu iq-menu">

        <!-- Dashboard -->
        <li class="sidebar-layout">
          <a href="/dashboard" class="svg-icon">
            <i class="las la-home"></i>
            <span class="ml-3">Dashboard</span>
          </a>
        </li>

        <li class="active" v-if="hasPermission('manage users') || hasPermission('view dashboard')">
          <a href="#" class="svg-icon" @click="toggleMenu('user')">
            <i class="las la-user"></i>
            <span class="ml-3">Quản lý user</span>
            <i :class="[isOpen('user') ? 'las la-angle-down' : 'las la-angle-right']" class="ml-auto"></i>
          </a>

          <ul class="submenu" v-show="isOpen('user')">
            <li><a href="/users" class="submenu-item pl-4"><i class="las la-minus pr-2"></i>Danh sách user</a></li>
          </ul>
        </li>

        <!-- Roles & Permissions -->
        <li v-if="hasPermission('manage roles')">
          <a href="#" class="svg-icon" @click="toggleMenu('banners')">
            <i class="las la-images"></i>
            <span class="ml-3">Roles and Permission</span>
            <i :class="[isOpen('banners') ? 'las la-angle-down' : 'las la-angle-right']" class="ml-auto"></i>
          </a>

          <ul class="submenu" v-show="isOpen('banners')">
            <li><a href="/roles" class="submenu-item pl-4">Roles and Permission</a></li>
          </ul>
        </li>

        <li v-if="hasPermission('manage project') || hasPermission('view dashboard')">
          <a href="#" class="svg-icon" @click="toggleMenu('contacts')">
            <i class="las la-phone"></i>
            <span class="ml-3">Dự án</span>
            <i :class="[isOpen('contacts') ? 'las la-angle-down' : 'las la-angle-right']" class="ml-auto"></i>
          </a>

          <ul class="submenu" v-show="isOpen('contacts')">
            <li><a href="/projects" class="submenu-item pl-4">quản lý dự án</a></li>
          </ul>
        </li>

        <!-- Tasks -->
        <li v-if="hasPermission('manage task') || hasPermission('task.view') || hasPermission('view dashboard')">
          <a href="#" class="svg-icon" @click="toggleMenu('registration')">
            <i class="las la-notes-medical"></i>
            <span class="ml-3">Tasks</span>
            <i :class="[isOpen('registration') ? 'las la-angle-down' : 'las la-angle-right']" class="ml-auto"></i>
          </a>

          <ul class="submenu" v-show="isOpen('registration')">
            <li><a href="/tasks" class="submenu-item pl-4">Quản lý task</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const openMenus = ref({
  user: false,
  banners: false,
  contacts: false,
  registration: false,
  special: false,
  settings: false,
});

const toggleMenu = (key) => {
  openMenus.value[key] = !openMenus.value[key];
};

const isOpen = (key) => openMenus.value[key];

// ----------------------------
// Permissions
// ----------------------------
const userPermissions = ref([]);

const hasPermission = (permission) => {
  return Array.isArray(userPermissions.value) && userPermissions.value.includes(permission);
};


onMounted(async () => {
  try {
    const res = await axios.get("/me"); 
    userPermissions.value = res.data.permissions ?? [];
  } catch (err) {
    console.error("Failed to fetch user permissions:", err);
    userPermissions.value = [];
  }
});
</script>

<style scoped>
.sidebar-wrapper {
  background: #fff;
  width: 260px;
  min-height: 100vh;
  border-right: 1px solid #eee;
}

.side-menu>li>a {
  display: flex;
  padding: 12px 18px;
  cursor: pointer;
  align-items: center;
}

.submenu {
  padding-left: 35px;
}

.submenu-item {
  display: block;
  padding: 10px 0;
}
</style>
