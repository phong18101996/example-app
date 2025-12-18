<template>
    <DashboardLayout>
        <h1 class="mb-4 text-2xl font-bold">Quản lý Users</h1>

        <VaButton color="primary" class="mb-4" @click="openCreateModal" v-can="'manage users'">
            Tạo User
        </VaButton>

        <!-- FILTER -->
        <div class="grid md:grid-cols-2 gap-6 mb-6" style="max-width: 50%;">
            <VaInput v-model="filter" placeholder="Filter..." class="mr-4" />
            <VaSelect v-model="filterByFields" placeholder="Select filter fields" :options="columnsWithName"
                value-by="value" multiple />
        </div>

        <div class="flex items-center mb-4" style="width:200px;float:right;">
            <VaSelect v-model="perPage" :options="[5, 10, 20, 50]" label="Rows per page" />
        </div>

        <!-- TABLE -->
        <VaDataTable :items="paginatedUsers" :columns="columns">
            <template #cell(actions)="{ rowIndex }">
                <VaButton preset="plain" icon="edit" @click="openEditModal(rowIndex)" v-can="'manage users'" />
                <VaButton preset="plain" icon="delete" color="danger" class="ml-2" @click="openDeleteModal(rowIndex)" v-can="'manage users'" />
            </template>
        </VaDataTable>


        <!-- PAGINATION -->
        <div class="flex justify-center mt-4 mb-4">
            <VaPagination class="justify-center" v-model="currentPage"
                :pages="Math.ceil(filteredUsers.length / perPage)" />
        </div>

        <!-- CREATE / EDIT MODAL -->
        <VaModal :model-value="!!formUser" :title="isEdit ? 'Edit User' : 'Create User'" size="small" @ok="submitForm"
            @cancel="resetForm">
            <VaInput v-model="formUser.name" label="Name" class="mb-3 mr-2" :error="!!errors.name"
                :error-messages="errors.name" />

            <VaInput v-model="formUser.email" label="Email" class="mb-3 mr-2" :error="!!errors.email"
                :error-messages="errors.email" />

            <VaInput v-model="formUser.password" type="password" label="Password" class="mb-3 mr-2"
                :error="!!errors.password" :error-messages="errors.password" />

            <!-- ROLE SELECT -->
            <VaSelect v-model="formUser.roles" label="Roles" :options="roles" text-by="name" value-by="name" multiple
                class="mb-3 mr-2" :error="!!errors.roles" :error-messages="errors.roles" />
        </VaModal>

        <!-- DELETE MODAL -->
        <VaModal :model-value="deleteIndex !== null" title="Confirm Delete" size="small" @ok="deleteUser"
            @cancel="closeDeleteModal">
            Bạn có chắc muốn xóa user này không?
        </VaModal>

    </DashboardLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useToast } from 'vuestic-ui'
import DashboardLayout from '@/src/layouts/DashboardLayout.vue'
import axios from '@/src/plugins/axios'


const { init: toast } = useToast()

const users = ref([])
const roles = ref([])

const filter = ref('')
const filterByFields = ref([])

const currentPage = ref(1)
const perPage = ref(10)

const formUser = ref(null)
const isEdit = ref(false)
const deleteIndex = ref(null)
const errors = ref({})

/* TABLE */
const columns = [
    { key: 'id', label: 'ID' },
    { key: 'name', label: 'Name' },
    { key: 'email', label: 'Email' },
    { key: 'roleNames', label: 'Roles' },
    { key: 'actions', width: 120 },
]

const columnsWithName = [
    { value: 'id', text: 'ID' },
    { value: 'name', text: 'Name' },
    { value: 'email', text: 'Email' },
    { value: 'roleNames', text: 'Roles' },
]

/* FETCH */
const fetchUsers = async () => {
    const res = await axios.get('/api/users')
    users.value = res.data.map(u => ({
        ...u,
        roleNames: u.roles?.map(r => r.name).join(', ') || '',
    }))
}

const fetchRoles = async () => {
    const res = await axios.get('/api/get-roles')
    roles.value = res.data
}

/* FILTER */
const filteredUsers = computed(() => {
    if (!filter.value) return users.value
    currentPage.value = 1

    const search = filter.value.toLowerCase()
    return users.value.filter(u => {
        const fields = filterByFields.value.length
            ? filterByFields.value
            : Object.keys(u)

        return fields.some(f =>
            String(u[f] || '').toLowerCase().includes(search)
        )
    })
})

const paginatedUsers = computed(() => {
    const start = (currentPage.value - 1) * perPage.value
    return filteredUsers.value.slice(start, start + perPage.value)
})

/* CREATE */
const openCreateModal = () => {
    isEdit.value = false
    errors.value = {}
    formUser.value = {
        name: '',
        email: '',
        password: '',
        roles: ['user'], // default role
    }
}

/* EDIT */
const openEditModal = (index) => {
    isEdit.value = true
    errors.value = {}
    const user = paginatedUsers.value[index]

    formUser.value = {
        ...user,
        password: '',
        roles: user.roles?.map(r => r.name) || [],
    }
}

/* SUBMIT */
const submitForm = async () => {
    errors.value = {}

    try {
        if (isEdit.value) {
            const res = await axios.put(`/api/users/${formUser.value.id}`, formUser.value)
            const idx = users.value.findIndex(u => u.id === res.data.id)
            users.value[idx] = {
                ...res.data,
                roleNames: res.data.roles.map(r => r.name).join(', '),
            }
            toast({ message: 'Cập nhật user thành công', color: 'success' })
        } else {
            const res = await axios.post('/api/users', formUser.value)
            users.value.unshift({
                ...res.data,
                roleNames: res.data.roles.map(r => r.name).join(', '),
            })
            toast({ message: 'Tạo user thành công', color: 'success' })
        }

        resetForm()
    } catch (err) {
        if (err.response?.status === 422) {
            errors.value = err.response.data.errors
            toast({ message: 'Dữ liệu không hợp lệ', color: 'danger' })
        } else {
            toast({ message: 'Có lỗi xảy ra', color: 'danger' })
        }
    }
}

/* DELETE */
const openDeleteModal = (index) => (deleteIndex.value = index)

const deleteUser = async () => {
    const id = paginatedUsers.value[deleteIndex.value].id
    await axios.delete(`/api/users/${id}`)
    users.value = users.value.filter(u => u.id !== id)

    toast({ message: 'Đã xóa user', color: 'success' })
    deleteIndex.value = null
}

const closeDeleteModal = () => (deleteIndex.value = null)

/* RESET */
const resetForm = () => {
    formUser.value = null
    errors.value = {}
}

onMounted(() => {
    fetchUsers()
    fetchRoles()
})
</script>
