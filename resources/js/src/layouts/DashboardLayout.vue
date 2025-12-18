<template>
  <div id="loading" ref="loading" v-if="showLoadingScreen">
    <div id="loading-center"></div>
  </div>

  <div v-else id="app-dashboard" class="wrapper">

    <!-- Navbar -->
    <TopNavbar />

    <!-- Sidebar -->
    <SideBar />

    <div class="content-page">
      <div class="container-fluid">
        <slot></slot>
      </div>
    </div>

    <!-- Modal -->
    <ModalList />

    <!-- Footer -->
    <footer class="iq-footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6">
            <ul class="list-inline mb-0">
              <li class="list-inline-item">
                <a href="/privacy-policy">Privacy Policy</a>
              </li>
              <li class="list-inline-item">
                <a href="/terms-of-service">Terms of Use</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-6 text-right">
            <span class="mr-1">{{ year }} ©</span>
            <a href="#">Webkit</a>.
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";

import TopNavbar from "@/components/TopNavbar.vue";
import SideBar from "@/components/SideBar.vue";
import ModalList from "@/components/Modal.vue";

const loading = ref(null);
const showLoadingScreen = ref(true);

const year = new Date().getFullYear();

onMounted(() => {
  if (loading.value) {
    setTimeout(() => {
    loading.value.style.transition = "opacity 1s ease";
    loading.value.style.opacity = 0;
      setTimeout(() => {
        showLoadingScreen.value = false;
      }, 1000);
    }, 200);
  }
});
</script>
