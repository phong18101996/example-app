<template>
    <DashboardLayout>
        <h1 class="mb-4 text-2xl font-bold">Profile</h1>

        <div v-if="loading" class="text-gray-500">Loading...</div>

        <div v-else class="p-6">
            <div class="flex items-center gap-4 mb-4" style="width: fit-content">
                <VaButton color="primary" @click="openModal">
                    Edit Profile
                </VaButton>
            </div>
            <div class="bg-white p-4 rounded shadow max-w-xl">
                <p><b>Name:</b> {{ profile.name }}</p>
                <p><b>Email:</b> {{ profile.email }}</p>
                <p><b>Created:</b> {{ formatDate(profile.created_at) }}</p>
            </div>

        </div>

        <!-- EDIT MODAL -->
        <ProfileForm v-model:show="modalOpen" :profile="profile" @saved="reloadProfile" @close="closeModal" />
    </DashboardLayout>
   
    
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from '@/src/plugins/axios'
import DashboardLayout from "@/src/layouts/DashboardLayout.vue";
import ProfileForm from "@/components/users/ProfileForm.vue";

const profile = ref(null);
const loading = ref(true);
const modalOpen = ref(false);

const fetchProfile = async () => {
    loading.value = true;
    try {
        const res = await axios.get("/api/profile");
        profile.value = res.data;
        console.log(res.data);
    } finally {
        loading.value = false;
    }
};

const reloadProfile = async () => {
    await fetchProfile();
    modalOpen.value = false;
};

const openModal = () => (modalOpen.value = true);
const closeModal = () => (modalOpen.value = false);

const formatDate = (date) =>
    new Date(date).toLocaleString("vi-VN");

onMounted(() => {
    fetchProfile();
});
</script>
