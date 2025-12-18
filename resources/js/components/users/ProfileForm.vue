<template>
    <VaModal :model-value="show" title="Edit Profile" size="medium" @ok="submit" @cancel="close">
        <div class="space-y-4">
            <VaInput v-model="form.name" label="Name" class="mb-4" />

            <VaInput v-model="form.password" type="password" label="New Password" class="mb-4" />

            <VaInput v-model="form.password_confirmation" type="password" label="Confirm Password" class="mb-4" />

        </div>
    </VaModal>
</template>

<script setup>
import { ref, watch } from "vue";
import axios from '@/src/plugins/axios'
import { useToast } from "vuestic-ui";

const { init } = useToast();

const props = defineProps({
    show: Boolean,
    profile: Object,
});

const emit = defineEmits(["update:show", "saved", "close"]);

const emptyForm = () => ({
  name: "",
  password: "",
  password_confirmation: "",
  avatar: null,
});

const form = ref({
    name: "",
    password: "",
    password_confirmation: "",
    avatar: null,
});

const preview = ref(null);

watch(
    () => props.profile,
    (val) => {
        if (!val) return;
        form.value = emptyForm();
        form.value.name = val.name;
        form.value.password = "";
        form.value.password_confirmation = "";
        form.value.avatar = null;
        preview.value = val.avatar_url;
    },
    { immediate: true }
);

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (!file) return;
    form.value.avatar = file;
    preview.value = URL.createObjectURL(file);
};

const submit = async () => {
    const formData = new FormData();
    formData.append("name", form.value.name);
    console.log(form.value.password);

    if (form.value.password) {
        formData.append("password", form.value.password);
        formData.append(
            "password_confirmation",
            form.value.password_confirmation
        );
    }

    if (form.value.avatar) {
        formData.append("avatar", form.value.avatar);
    }

    try {
        await axios.post("/api/profile", formData);

        init({
            message: "Cập nhật profile thành công",
            color: "success",
            position: "top-right",
            duration: 3000,
        });

        emit("saved");
    } catch (error) {
        init({
            message: error.response?.data?.message || "Cập nhật thất bại",
            color: "danger",
            position: "top-right",
            duration: 3000,
        });
    }
};

const close = () => {
    emit("update:show", false);
    emit("close");
};
</script>
