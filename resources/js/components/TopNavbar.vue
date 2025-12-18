<template>
    <div class="iq-top-navbar">
        <div class="iq-navbar-custom flex items-center gap-6 justify-between">
            <div class="navbar-breadcrumb">
                <h5>Dashboard</h5>
            </div>

            <div
                class="nav-item nav-icon dropdown caption-content"
                ref="dropdownRef"
            >
                <a
                    href="#"
                    class="search-toggle dropdown-toggle d-flex align-items-center justify-end"
                    @click.stop.prevent="toggleDropdown"
                >
                    <img
                        :src="user.avatar_url || '/assets/images/user/1.jpg'"
                        class="img-fluid rounded-circle avatar-50"
                        alt="user"
                    />

                    <div class="caption ml-3">
                        <h6 class="mb-0 line-height">
                            {{ user.name || "User" }}
                            <!-- <i class="las la-angle-down ml-2"></i> -->
                        </h6>
                    </div>
                </a>

                <!-- Dropdown menu -->
                <ul
                    class="dropdown-menu dropdown-menu-right border-none"
                    :class="{ show: showDropdown }"
                    @click.stop
                >
                    <li class="dropdown-item d-flex svg-icon">
                        <a href="/profile">My Profile</a>
                    </li>

                    <li class="dropdown-item d-flex svg-icon border-top">
                        <button @click="logout" class="btn btn-link p-0 m-0">
                            Logout
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { ref, onMounted, onBeforeUnmount } from "vue";

const showDropdown = ref(false);
const dropdownRef = ref(null);
const user = ref({ name: "", avatar_url: "" });

// Toggle dropdown
const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};

const handleClickOutside = (e) => {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
        showDropdown.value = false;
    }
};

const logout = async () => {
    try {
        await axios.post(
            "/logout",
            {},
            {
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                },
            }
        );
        window.location.href = "/login";
    } catch (error) {
        console.error("Logout thất bại:", error);
    }
};

const loadUser = async () => {
    try {
        // const res = await axios.get("/dashboard");
        const res = await axios.get("/api/me");
        user.value = res.data;
    } catch (error) {
        console.error("Không thể load user:", error);
    }
};

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
    loadUser();
});

onBeforeUnmount(() => {
    document.removeEventListener("click", handleClickOutside);
});
</script>

<style scoped>
.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: 50px;
    background: white;
    width: 220px;
    z-index: 9999;
    padding: 0;
}

.dropdown-menu.show {
    display: block;
}
</style>
